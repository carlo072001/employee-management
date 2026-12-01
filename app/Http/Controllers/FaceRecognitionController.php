<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FaceData;
use App\Services\FaceDescriptorMatcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FaceRecognitionController extends Controller
{
    public function edit(Employee $employee): View
    {
        return view('admin.employees.face-enrollment', ['employee' => $employee]);
    }

    public function store(Request $request, Employee $employee): JsonResponse
    {
        $validated = $request->validate([
            'descriptor' => ['required', 'array', 'size:128'],
            'descriptor.*' => ['required', 'numeric', 'between:-2,2'],
        ]);

        $descriptor = array_map('floatval', $validated['descriptor']);

        DB::transaction(function () use ($employee, $descriptor): void {
            $otherEnrollments = FaceData::query()
                ->where('employee_id', '!=', $employee->id)
                ->lockForUpdate()
                ->get(['employee_id', 'face_descriptor']);

            foreach ($otherEnrollments as $enrollment) {
                $storedDescriptor = json_decode($enrollment->face_descriptor, true);

                if (is_array($storedDescriptor) && FaceDescriptorMatcher::distance($descriptor, $storedDescriptor) <= FaceDescriptorMatcher::MATCH_THRESHOLD) {
                    throw ValidationException::withMessages([
                        'descriptor' => 'This face is already enrolled for another employee. Remove the existing enrollment before using it on a different account.',
                    ]);
                }
            }

            $employee->faceData()->delete();
            $employee->faceData()->create([
                'face_descriptor' => json_encode($descriptor, JSON_THROW_ON_ERROR),
                'enrolled_at' => now(),
            ]);
        });

        return response()->json(['message' => 'Face enrollment saved.']);
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->faceData()->delete();

        return redirect()->route('employees.show', $employee)->with('status', 'Face enrollment removed.');
    }
}
