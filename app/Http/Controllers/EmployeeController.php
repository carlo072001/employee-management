<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::query()
            ->with(['department:id,department_name', 'position:id,position_name'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('department'), fn ($query) => $query->where('department_id', $request->integer('department')))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('department_name')->get(['id', 'department_name']),
        ]);
    }

    public function create(): View
    {
        return view('admin.employees.create', [
            'departments' => Department::orderBy('department_name')->get(['id', 'department_name']),
            'positions' => Position::orderBy('position_name')->get(['id', 'position_name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:employees,email'],
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:5000'],
            'hire_date' => ['required', 'date'],
            'employment_status' => ['required', Rule::in(['active', 'inactive', 'on_leave'])],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $employeeNumber = $this->generateEmployeeNumber();
        $temporaryPassword = Str::random(14);

        $employee = DB::transaction(function () use ($validated, $employeeNumber, $temporaryPassword, $request): Employee {
            $employeeAttributes = $validated;
            unset($employeeAttributes['profile_image']);

            $user = User::create([
                'name' => $validated['first_name'].' '.$validated['last_name'],
                'email' => $validated['email'],
                'password' => $temporaryPassword,
                'role' => 'employee',
                'email_verified_at' => now(),
            ]);

            $employee = Employee::create([
                ...$employeeAttributes,
                'user_id' => $user->id,
                'employee_number' => $employeeNumber,
            ]);

            if ($request->hasFile('profile_image')) {
                $employee->update([
                    'profile_image' => $request->file('profile_image')->store('employee-profiles', 'public'),
                ]);
            }

            return $employee;
        });

        return redirect()->route('employees.show', $employee)
            ->with('created_credentials', [
                'email' => $validated['email'],
                'password' => $temporaryPassword,
            ]);
    }

    public function show(Employee $employee): View
    {
        $validated = request()->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'status' => ['nullable', Rule::in(['present', 'late', 'absent', 'on_leave'])],
        ]);
        $selectedMonth = Carbon::createFromFormat('Y-m', $validated['month'] ?? now()->format('Y-m'))->startOfMonth();
        $attendanceQuery = $employee->attendanceRecords()
            ->whereBetween('attendance_date', [$selectedMonth->toDateString(), $selectedMonth->copy()->endOfMonth()->toDateString()])
            ->when($validated['status'] ?? null, fn ($query, string $status) => $query->where('status', $status));
        $workSessions = $employee->attendanceRecords()
            ->whereNotNull('time_in')
            ->whereNotNull('time_out')
            ->latest('attendance_date')
            ->limit(30)
            ->get(['attendance_date', 'time_in', 'time_out']);
        $officeEnd = SystemSetting::where('key', 'office_end_time')->first()?->value['value'] ?? '17:00';
        $totalWorkMinutes = 0;
        $totalOvertimeMinutes = 0;

        foreach ($workSessions as $session) {
            $totalWorkMinutes += max(0, intdiv($session->time_out->getTimestamp() - $session->time_in->getTimestamp(), 60));
            $expectedEnd = $session->attendance_date->copy()->setTimeFromTimeString($officeEnd);
            $totalOvertimeMinutes += max(0, intdiv($session->time_out->getTimestamp() - $expectedEnd->getTimestamp(), 60));
        }

        $sessionCount = $workSessions->count();
        $attendanceRecords = $attendanceQuery->orderByDesc('attendance_date')->get();

        $attendanceRecords->each(function (Attendance $record) use ($officeEnd): void {
            $workMinutes = $record->time_in && $record->time_out
                ? max(0, intdiv($record->time_out->getTimestamp() - $record->time_in->getTimestamp(), 60))
                : null;
            $scheduledEnd = $record->attendance_date->copy()->setTimeFromTimeString($officeEnd);
            $overtimeMinutes = $record->time_out
                ? max(0, intdiv($record->time_out->getTimestamp() - $scheduledEnd->getTimestamp(), 60))
                : null;

            $record->setAttribute('work_minutes', $workMinutes);
            $record->setAttribute('overtime_minutes', $overtimeMinutes);
        });

        return view('admin.employees.show', [
            'employee' => $employee,
            'hasFaceEnrollment' => $employee->faceData()->exists(),
            'attendanceRecords' => $attendanceRecords,
            'selectedMonth' => $selectedMonth,
            'selectedStatus' => $validated['status'] ?? '',
            'presentDays' => $employee->attendanceRecords()->whereIn('status', ['present', 'late'])->count(),
            'absentDays' => $employee->attendanceRecords()->where('status', 'absent')->count(),
            'leaveDays' => $employee->attendanceRecords()->where('status', 'on_leave')->count(),
            'averageWorkMinutes' => $sessionCount ? (int) round($totalWorkMinutes / $sessionCount) : 0,
            'averageOvertimeMinutes' => $sessionCount ? (int) round($totalOvertimeMinutes / $sessionCount) : 0,
            'companyName' => SystemSetting::where('key', 'company_name')->first()?->value['value'] ?? config('app.name', 'MarcoHR'),
        ]);
    }

    public function idCard(Employee $employee): View
    {
        $employee->load(['department', 'position']);

        return view('admin.employees.id-card', [
            'employee' => $employee,
            'companyName' => SystemSetting::where('key', 'company_name')->first()?->value['value'] ?? config('app.name', 'MarcoHR'),
        ]);
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', [
            'employee' => $employee,
            'departments' => Department::orderBy('department_name')->get(['id', 'department_name']),
            'positions' => Position::orderBy('position_name')->get(['id', 'position_name']),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employee->id), Rule::unique('users', 'email')->ignore($employee->user_id)],
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:5000'],
            'hire_date' => ['required', 'date'],
            'employment_status' => ['required', Rule::in(['active', 'inactive', 'on_leave'])],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        DB::transaction(function () use ($validated, $request, $employee): void {
            $employeeAttributes = $validated;
            unset($employeeAttributes['profile_image']);

            $employee->update($employeeAttributes);
            $employee->user?->update([
                'name' => $validated['first_name'].' '.$validated['last_name'],
                'email' => $validated['email'],
            ]);

            if ($request->hasFile('profile_image')) {
                $oldProfile = $employee->profile_image;
                $employee->update([
                    'profile_image' => $request->file('profile_image')->store('employee-profiles', 'public'),
                ]);

                if ($oldProfile) {
                    Storage::disk('public')->delete($oldProfile);
                }
            }
        });

        return redirect()->route('employees.show', $employee)->with('status', 'Employee details updated.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        DB::transaction(function () use ($employee): void {
            $user = $employee->user;
            $profileImage = $employee->profile_image;
            $employee->delete();
            $user?->delete();

            if ($profileImage) {
                Storage::disk('public')->delete($profileImage);
            }
        });

        return redirect()->route('employees.index')->with('status', 'Employee and linked account deleted.');
    }

    private function generateEmployeeNumber(): string
    {
        do {
            $employeeNumber = 'EMP-'.random_int(100000, 999999);
        } while (Employee::where('employee_number', $employeeNumber)->exists());

        return $employeeNumber;
    }
}
