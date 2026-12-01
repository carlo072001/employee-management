<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Attendance scanner · {{ config('app.name', 'MarcoHR') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8f9fc] font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-4 sm:px-7 lg:px-10">
            <a href="{{ route('scanner') }}" class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-600 text-white"><x-icon name="users" size="19" /></span><span class="text-[19px] font-bold tracking-tight">Marco<span class="text-violet-600">HR</span></span></a>
            <div class="flex items-center gap-3 sm:gap-5"><span class="hidden items-center gap-2 text-xs font-semibold text-emerald-700 sm:flex"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Attendance station</span><a href="{{ route('login') }}" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-violet-200 hover:text-violet-700">Admin sign in</a></div>
        </div>
    </header>

    <main class="mx-auto max-w-[1180px] px-4 py-8 sm:px-7 sm:py-12 lg:px-10" x-data="attendanceScanner" data-models-url="{{ asset('models') }}" data-match-url="{{ route('attendance.recognize') }}">
        <div class="mx-auto max-w-2xl text-center"><span class="inline-flex items-center gap-2 rounded-full border border-violet-100 bg-violet-50 px-3 py-1.5 text-[11px] font-bold text-violet-700"><x-icon name="camera" size="14" /> FACE ATTENDANCE</span><h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-[40px]">Clock in and out, hands free.</h1><p class="mx-auto mt-3 max-w-lg text-sm leading-6 text-slate-500">Look toward the camera to record your attendance. You can clock in once and clock out once per day. We’ll announce the result aloud.</p></div>

        <div class="mt-8 grid gap-5 lg:grid-cols-[minmax(0,1.55fr)_minmax(280px,.8fr)]">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_12px_36px_rgba(15,23,42,.055)]">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6"><div><h2 class="text-sm font-bold">Attendance scanner</h2><p class="mt-1 text-xs text-slate-500">Camera preview</p></div><span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500" :class="cameraActive ? 'bg-emerald-50 text-emerald-700' : ''"><span class="h-1.5 w-1.5 rounded-full" :class="cameraActive ? 'bg-emerald-500' : 'bg-slate-400'"></span><span x-text="cameraActive ? 'Camera connected' : 'Camera off'"></span></span></div>
                <div class="relative mx-4 mt-4 aspect-[16/9] overflow-hidden rounded-xl bg-slate-950 sm:mx-6 sm:mt-5">
                    <video x-ref="video" class="absolute inset-0 h-full w-full object-cover" autoplay muted playsinline></video>
                    <div x-show="!cameraActive" class="absolute inset-0 grid place-items-center bg-[radial-gradient(ellipse_at_center,_#20243a_0%,_#111421_70%)]">
                        <div class="text-center"><div class="relative mx-auto grid h-24 w-24 place-items-center rounded-full border border-white/15 bg-white/[.04] text-white/70"><x-icon name="camera" size="32" /><span class="absolute inset-2 rounded-full border border-dashed border-white/20"></span></div><p class="mt-4 text-sm font-semibold text-white">Camera preview will appear here</p><p class="mt-1 text-xs text-white/50">Allow camera access when your browser asks.</p></div>
                    </div>
                    <div x-show="cameraActive" x-cloak class="pointer-events-none absolute inset-0 grid place-items-center"><div class="h-[76%] w-[47%] max-w-[240px] rounded-[46%] border-2 border-violet-300/80 shadow-[0_0_0_999px_rgba(8,11,23,.1)]"></div><span class="absolute bottom-4 rounded-full bg-slate-950/50 px-3 py-1.5 text-[10px] font-semibold text-white backdrop-blur" x-text="cameraMessage"></span></div>
                    <div x-show="cameraError" x-cloak class="absolute inset-x-3 bottom-3 rounded-lg bg-rose-500/90 px-3 py-2 text-xs font-medium text-white" x-text="cameraError"></div>
                    <div class="absolute left-3 top-3 flex items-center gap-1.5 rounded-lg bg-slate-950/40 px-2.5 py-1.5 text-[10px] font-semibold text-white/80 backdrop-blur"><span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>LIVE PREVIEW</div>
                </div>
                <div class="flex flex-col items-center gap-3 px-4 py-5 sm:px-6 sm:py-6">
                    <button @click="cameraActive ? stopCamera() : startCamera()" class="inline-flex w-full max-w-xs items-center justify-center gap-2 rounded-xl bg-violet-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-violet-200 transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-200"><x-icon name="camera" size="18" /><span x-text="cameraActive ? 'Turn camera off' : 'Start camera'"></span></button>
                    <p class="text-center text-[11px] text-slate-400" x-text="cameraActive ? 'Face recognition is active. Your video stays in this browser.' : 'The browser sends a face descriptor for matching; it does not upload video.'"></p>
                </div>
            </section>

            <aside class="space-y-5">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_8px_rgba(15,23,42,.025)] sm:p-6"><div class="flex items-center justify-between"><div><h2 class="text-sm font-bold">Today at a glance</h2><p class="mt-1 text-xs text-slate-500">{{ now()->format('l, F j') }}</p></div><span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600"><x-icon name="clock" size="18" /></span></div><div class="mt-5 rounded-xl bg-slate-50 p-4"><p class="text-[10px] font-bold uppercase tracking-[.12em] text-slate-400">Local time</p><p class="mt-1 text-2xl font-bold tabular-nums text-slate-900" x-text="currentTime">--:--</p></div><div x-show="result" x-cloak class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4"><p class="text-xs font-bold text-emerald-900" x-text="result?.employee?.name"></p><p class="mt-1 text-[11px] text-emerald-800"><span x-text="result?.action === 'time_in' ? 'Time in recorded' : (result?.action === 'time_out' ? 'Time out recorded' : 'Attendance is complete for today')"></span> <template x-if="result?.action !== 'complete'"><span>at <span x-text="result?.time"></span></span></template></p><p x-show="result?.action === 'complete'" class="mt-2 text-[11px] font-medium text-emerald-800">No more attendance scans can be recorded today.</p></div><div class="mt-4 flex items-center justify-between border-b border-slate-100 pb-3 text-xs"><span class="text-slate-500">Attendance status</span><span class="font-semibold capitalize text-slate-700" x-text="result ? (result.action === 'complete' ? 'Complete' : result.action.replace('_', ' ')) : 'Ready to scan'"></span></div><div class="flex items-center justify-between border-b border-slate-100 py-3 text-xs"><span class="text-slate-500">Verification</span><span class="font-semibold text-slate-700">Face recognition</span></div><p class="pt-3 text-[11px] leading-5 text-slate-500">One daily record includes a time in and time out. Once both are recorded, repeat scans are blocked until tomorrow.</p></section>
                <section class="rounded-2xl border border-violet-100 bg-violet-50/70 p-5 sm:p-6"><div class="flex gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-violet-600 shadow-sm"><x-icon name="shield" size="18" /></span><div><h2 class="text-xs font-bold text-slate-800">A quick tip</h2><p class="mt-1.5 text-xs leading-5 text-slate-600">Face the camera directly and remove anything that covers your face. If the scanner cannot recognize you, ask an administrator for help.</p></div></div></section>
                <p class="px-1 text-center text-[10px] leading-4 text-slate-400">By using the scanner, you consent to face verification for attendance purposes.</p>
            </aside>
        </div>
        <p class="mt-8 text-center text-[10px] text-slate-400">© {{ now()->year }} MarcoHR · Employee attendance system</p>
    </main>
</body>
</html>
