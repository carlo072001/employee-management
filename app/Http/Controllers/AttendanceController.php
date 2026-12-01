<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\SystemSetting;
use App\Services\FaceDescriptorMatcher;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->date('date') ?? Carbon::today();

        return view('admin.attendance.index', [
            'date' => $date,
            'records' => Attendance::with('employee:id,first_name,last_name,employee_number')
                ->whereDate('attendance_date', $date)
                ->orderBy('time_in')
                ->paginate(20)
                ->withQueryString(),
            'employees' => Employee::where('employment_status', 'active')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'employee_number']),
        ]);
    }

    public function storeManual(Request $request): RedirectResponse
    {
        $manualAttendanceEnabled = SystemSetting::where('key', 'allow_manual_attendance')->first()?->value['value'] ?? true;

        if (! $manualAttendanceEnabled) {
            return back()->withErrors(['manual' => 'Manual attendance records are disabled in system settings.']);
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'attendance_date' => ['required', 'date'],
            'time_in' => ['nullable', 'date_format:H:i'],
            'time_out' => ['nullable', 'date_format:H:i', 'after:time_in'],
            'status' => ['required', Rule::in(['present', 'late', 'absent', 'on_leave'])],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $date = Carbon::parse($validated['attendance_date']);
        $record = Attendance::firstOrNew([
            'employee_id' => $validated['employee_id'],
            'attendance_date' => $date->toDateString(),
        ]);

        $record->fill([
            'time_in' => $validated['time_in'] ? $date->copy()->setTimeFromTimeString($validated['time_in']) : null,
            'time_out' => $validated['time_out'] ? $date->copy()->setTimeFromTimeString($validated['time_out']) : null,
            'status' => $validated['status'],
            'verification_method' => 'manual',
            'remarks' => $validated['remarks'] ?? null,
        ])->save();

        return redirect()->route('attendance.index', ['date' => $date->toDateString()])->with('status', 'Manual attendance record saved.');
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $validated = $request->validate([
            'time_in' => ['nullable', 'date_format:H:i'],
            'time_out' => ['nullable', 'date_format:H:i', 'after:time_in'],
            'status' => ['required', Rule::in(['present', 'late', 'absent', 'on_leave'])],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $date = $attendance->attendance_date;
        $attendance->update([
            'time_in' => $validated['time_in'] ? $date->copy()->setTimeFromTimeString($validated['time_in']) : null,
            'time_out' => $validated['time_out'] ? $date->copy()->setTimeFromTimeString($validated['time_out']) : null,
            'status' => $validated['status'],
            'verification_method' => 'manual',
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('attendance.index', ['date' => $date->toDateString()])->with('status', 'Attendance record corrected.');
    }

    public function recognize(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'descriptor' => ['required', 'array', 'size:128'],
            'descriptor.*' => ['required', 'numeric', 'between:-2,2'],
        ]);

        $queryDescriptor = array_map('floatval', $validated['descriptor']);
        $employees = Employee::query()
            ->where('employment_status', 'active')
            ->whereHas('faceData')
            ->with('faceData:id,employee_id,face_descriptor')
            ->with('user:id,is_active')
            ->get(['id', 'first_name', 'last_name', 'employee_number']);

        $employeeDistances = [];

        foreach ($employees as $employee) {
            foreach ($employee->faceData as $faceData) {
                $storedDescriptor = json_decode($faceData->face_descriptor, true);

                if (! is_array($storedDescriptor) || count($storedDescriptor) !== 128) {
                    continue;
                }

                $distance = FaceDescriptorMatcher::distance($queryDescriptor, $storedDescriptor);
                $employeeDistances[$employee->id] = min($employeeDistances[$employee->id] ?? INF, $distance);
            }
        }

        asort($employeeDistances);
        $bestEmployeeId = array_key_first($employeeDistances);
        $bestDistance = $bestEmployeeId !== null ? $employeeDistances[$bestEmployeeId] : INF;
        $nextDistance = count($employeeDistances) > 1 ? array_values($employeeDistances)[1] : INF;

        if ($bestEmployeeId === null || $bestDistance > FaceDescriptorMatcher::MATCH_THRESHOLD) {
            return response()->json(['message' => 'We could not match that face. Please try again or ask an administrator for help.'], 422);
        }

        if ($nextDistance <= FaceDescriptorMatcher::MATCH_THRESHOLD) {
            return response()->json(['message' => 'This face matches more than one employee account. Ask an administrator to remove the duplicate face enrollment.'], 422);
        }

        $match = $employees->firstWhere('id', $bestEmployeeId);

        if ($match->user && ! $match->user->is_active) {
            return response()->json(['message' => 'This employee account is disabled. Contact an administrator to restore attendance access.'], 403);
        }

        try {
            $result = DB::transaction(function () use ($match): array {
                $today = Carbon::today();
                $record = Attendance::whereBelongsTo($match)
                    ->whereDate('attendance_date', $today)
                    ->lockForUpdate()
                    ->first();

                if (! $record) {
                    $now = Carbon::now();
                    $officeStart = SystemSetting::where('key', 'office_start_time')->first()?->value['value'] ?? '09:00';
                    $gracePeriod = (int) (SystemSetting::where('key', 'late_grace_minutes')->first()?->value['value'] ?? 0);
                    $lateAfter = Carbon::parse($today->toDateString().' '.$officeStart)->addMinutes($gracePeriod);
                    $status = $now->greaterThan($lateAfter) ? 'late' : 'present';

                    $record = Attendance::create([
                        'employee_id' => $match->id,
                        'attendance_date' => $today,
                        'time_in' => $now,
                        'status' => $status,
                        'verification_method' => 'face',
                    ]);

                    return ['action' => 'time_in', 'status' => $status, 'time' => $record->time_in->format('g:i A')];
                }

                if (! $record->time_in) {
                    $now = Carbon::now();
                    $officeStart = SystemSetting::where('key', 'office_start_time')->first()?->value['value'] ?? '09:00';
                    $gracePeriod = (int) (SystemSetting::where('key', 'late_grace_minutes')->first()?->value['value'] ?? 0);
                    $lateAfter = Carbon::parse($today->toDateString().' '.$officeStart)->addMinutes($gracePeriod);
                    $status = $now->greaterThan($lateAfter) ? 'late' : 'present';
                    $record->update([
                        'time_in' => $now,
                        'status' => $status,
                        'verification_method' => 'face',
                        'remarks' => null,
                    ]);

                    return ['action' => 'time_in', 'status' => $status, 'time' => $record->fresh()->time_in->format('g:i A')];
                }

                if (! $record->time_out) {
                    $record->update(['time_out' => Carbon::now()]);

                    return ['action' => 'time_out', 'status' => $record->status, 'time' => $record->fresh()->time_out->format('g:i A')];
                }

                return ['action' => 'complete', 'status' => $record->status, 'time' => $record->time_out->format('g:i A')];
            });
        } catch (QueryException $exception) {
            $record = Attendance::whereBelongsTo($match)->whereDate('attendance_date', Carbon::today())->first();

            if (! $record) {
                throw $exception;
            }

            $result = ['action' => $record->time_out ? 'complete' : 'time_in', 'status' => $record->status, 'time' => ($record->time_out ?? $record->time_in)?->format('g:i A')];
        }

        return response()->json([
            'employee' => [
                'name' => $match->first_name.' '.$match->last_name,
                'employee_number' => $match->employee_number,
            ],
            'distance' => round($bestDistance, 4),
            ...$result,
        ]);
    }
}
