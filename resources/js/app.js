import Alpine from 'alpinejs';

window.Alpine = Alpine;

let faceApiPromise;

async function loadFaceApi(modelsUrl) {
    if (!faceApiPromise) {
        faceApiPromise = (async () => {
            const [faceApi, tensorflow] = await Promise.all([
                import('face-api.js'),
                import('@tensorflow/tfjs'),
            ]);

            try {
                await tensorflow.setBackend('webgl');
            } catch {
                await tensorflow.setBackend('cpu');
            }

            await tensorflow.ready();
            await Promise.all([
                faceApi.nets.tinyFaceDetector.loadFromUri(modelsUrl),
                faceApi.nets.faceLandmark68TinyNet.loadFromUri(modelsUrl),
                faceApi.nets.faceRecognitionNet.loadFromUri(modelsUrl),
            ]);

            return faceApi;
        })();
    }

    return faceApiPromise;
}

function averageDescriptors(descriptors) {
    return Array.from({ length: 128 }, (_, index) => (
        descriptors.reduce((sum, descriptor) => sum + descriptor[index], 0) / descriptors.length
    ));
}

function announceAttendance(result) {
    if (!('speechSynthesis' in window) || !result?.employee?.name) {
        return;
    }

    const message = result.action === 'time_in'
        ? `Attendance recorded successfully. ${result.employee.name}, your time in is ${result.time}.`
        : result.action === 'time_out'
            ? `Attendance recorded successfully. ${result.employee.name}, your time out is ${result.time}.`
            : `${result.employee.name}, your attendance is already complete for today. You cannot record attendance again today.`;

    window.speechSynthesis.cancel();
    window.speechSynthesis.speak(new SpeechSynthesisUtterance(message));
}

async function postDescriptor(url, descriptor) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify({ descriptor }),
    });
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'The request could not be completed.');
    }

    return data;
}

Alpine.data('attendanceScanner', () => ({
    stream: null,
    cameraActive: false,
    cameraError: '',
    cameraMessage: 'Position your face in the frame',
    currentTime: '--:--',
    recognitionState: 'idle',
    result: null,
    scanInProgress: false,
    destroyed: false,

    async startCamera() {
        this.cameraError = '';
        this.result = null;

        if (!navigator.mediaDevices?.getUserMedia) {
            this.cameraError = 'Camera access requires HTTPS or localhost in a supported browser.';
            return;
        }

        try {
            this.recognitionState = 'loading';
            this.cameraMessage = 'Loading face recognition models…';
            this.faceApi = await loadFaceApi(this.$root.dataset.modelsUrl);
            this.stream = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } },
            });
            this.$refs.video.srcObject = this.stream;
            await this.$refs.video.play();
            this.cameraActive = true;
            this.recognitionState = 'scanning';
            this.cameraMessage = 'Looking for one face…';
            this.scanLoop();
        } catch (error) {
            this.cameraError = error.name === 'NotAllowedError'
                ? 'Camera access was blocked. Allow camera access in your browser and try again.'
                : 'Face models or camera could not be started. Check your connection and camera permissions.';
            this.recognitionState = 'error';
            this.stopCamera();
        }
    },

    async scanLoop() {
        if (!this.cameraActive || this.destroyed || this.scanInProgress) {
            return;
        }

        this.scanInProgress = true;

        try {
            const detections = await this.faceApi
                .detectAllFaces(this.$refs.video, new this.faceApi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.55 }))
                .withFaceLandmarks(true)
                .withFaceDescriptors();

            if (detections.length > 1) {
                this.cameraMessage = 'Only one person should stand in the frame';
            } else if (detections.length === 1) {
                this.cameraMessage = 'Face detected · verifying…';
                this.recognitionState = 'matching';
                const match = await postDescriptor(this.$root.dataset.matchUrl, Array.from(detections[0].descriptor));
                this.result = match;
                announceAttendance(match);
                this.recognitionState = 'success';
                this.cameraActive = false;
                this.stopCamera();
                return;
            } else {
                this.cameraMessage = 'Move into the frame and look at the camera';
            }
        } catch (error) {
            this.cameraError = error.message;
            this.recognitionState = 'error';
            this.stopCamera();
            return;
        } finally {
            this.scanInProgress = false;
        }

        window.setTimeout(() => this.scanLoop(), 700);
    },

    stopCamera() {
        this.stream?.getTracks().forEach((track) => track.stop());
        this.stream = null;
        this.cameraActive = false;
        if (this.$refs.video) {
            this.$refs.video.srcObject = null;
        }
    },

    init() {
        const updateTime = () => {
            this.currentTime = new Intl.DateTimeFormat(undefined, {
                hour: 'numeric',
                minute: '2-digit',
                second: '2-digit',
            }).format(new Date());
        };

        updateTime();
        this.timeInterval = window.setInterval(updateTime, 1000);
    },

    destroy() {
        this.destroyed = true;
        this.stopCamera();
        window.clearInterval(this.timeInterval);
    },
}));

Alpine.data('faceEnrollment', () => ({
    stream: null,
    cameraActive: false,
    isSaving: false,
    isReady: false,
    message: 'Start the camera, then capture a few clear views.',
    error: '',
    sampleCount: 3,

    async startCamera() {
        this.error = '';

        try {
            this.faceApi = await loadFaceApi(this.$root.dataset.modelsUrl);
            this.stream = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } },
            });
            this.$refs.video.srcObject = this.stream;
            await this.$refs.video.play();
            this.cameraActive = true;
            this.isReady = true;
            this.message = 'Camera ready. Center the employee’s face in the frame.';
        } catch (error) {
            this.error = error.name === 'NotAllowedError'
                ? 'Allow camera access in your browser and try again.'
                : 'Face models or camera could not be started.';
            this.stopCamera();
        }
    },

    async enroll() {
        this.error = '';
        this.isSaving = true;
        this.isReady = false;
        const descriptors = [];

        try {
            for (let index = 0; index < this.sampleCount; index += 1) {
                this.message = `Capturing face sample ${index + 1} of ${this.sampleCount}…`;
                let detection;

                for (let attempt = 0; attempt < 6 && !detection; attempt += 1) {
                    detection = await this.faceApi
                        .detectSingleFace(this.$refs.video, new this.faceApi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.55 }))
                        .withFaceLandmarks(true)
                        .withFaceDescriptor();

                    if (!detection) {
                        await new Promise((resolve) => window.setTimeout(resolve, 400));
                    }
                }

                if (!detection) {
                    throw new Error('No clear face was found. Improve the lighting and try again.');
                }

                descriptors.push(Array.from(detection.descriptor));
                await new Promise((resolve) => window.setTimeout(resolve, 350));
            }

            await postDescriptor(this.$root.dataset.enrollUrl, averageDescriptors(descriptors));
            this.message = 'Face enrollment saved successfully.';
            this.cameraActive = false;
            this.stopCamera();
            window.setTimeout(() => window.location.assign(this.$root.dataset.returnUrl), 900);
        } catch (error) {
            this.error = error.message;
            this.message = 'Enrollment did not finish.';
        } finally {
            this.isSaving = false;
            this.isReady = true;
        }
    },

    stopCamera() {
        this.stream?.getTracks().forEach((track) => track.stop());
        this.stream = null;
        this.cameraActive = false;
        if (this.$refs.video) {
            this.$refs.video.srcObject = null;
        }
    },

    destroy() {
        this.stopCamera();
    },
}));

Alpine.start();
