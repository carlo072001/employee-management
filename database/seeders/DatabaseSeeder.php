<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with starter records.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => 'admin123',
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        $departments = collect([
            'Information Technology' => 'Technology, infrastructure, and internal systems.',
            'Human Resources' => 'People operations and employee support.',
            'Finance' => 'Accounting, planning, and financial operations.',
            'Operations' => 'Day-to-day business operations and service delivery.',
        ])->mapWithKeys(fn (string $description, string $name): array => [
            $name => Department::firstOrCreate(
                ['department_name' => $name],
                ['description' => $description],
            ),
        ]);

        $positions = collect([
            'Manager' => 'Leads a team and coordinates department work.',
            'Software Developer' => 'Builds and maintains internal software.',
            'HR Officer' => 'Supports hiring and employee administration.',
            'Accountant' => 'Maintains financial records and reporting.',
            'Operations Coordinator' => 'Coordinates daily operational tasks.',
        ])->mapWithKeys(fn (string $description, string $name): array => [
            $name => Position::firstOrCreate(
                ['position_name' => $name],
                ['description' => $description],
            ),
        ]);

        $sampleEmployees = [
            ['EMP-1001', 'Avery', 'Morgan', 'avery.morgan@example.test', 'Information Technology', 'Software Developer'],
            ['EMP-1002', 'Jordan', 'Lee', 'jordan.lee@example.test', 'Human Resources', 'HR Officer'],
            ['EMP-1003', 'Riley', 'Patel', 'riley.patel@example.test', 'Finance', 'Accountant'],
            ['EMP-1004', 'Casey', 'Nguyen', 'casey.nguyen@example.test', 'Operations', 'Operations Coordinator'],
            ['EMP-1005', 'Taylor', 'Brooks', 'taylor.brooks@example.test', 'Information Technology', 'Manager'],
            ['EMP-1006', 'Quinn', 'Garcia', 'quinn.garcia@example.test', 'Human Resources', 'Manager'],
            ['EMP-1007', 'Cameron', 'Kim', 'cameron.kim@example.test', 'Finance', 'Manager'],
            ['EMP-1008', 'Reese', 'Wilson', 'reese.wilson@example.test', 'Operations', 'Manager'],
        ];

        foreach ($sampleEmployees as $index => [$employeeNumber, $firstName, $lastName, $email, $departmentName, $positionName]) {
            $employee = Employee::updateOrCreate(
                ['employee_number' => $employeeNumber],
                [
                    'department_id' => $departments[$departmentName]->id,
                    'position_id' => $positions[$positionName]->id,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => sprintf('+1 555 010 %04d', $index + 1),
                    'address' => null,
                    'hire_date' => Carbon::today()->subMonths(3 + $index)->toDateString(),
                    'employment_status' => 'active',
                    'profile_image' => null,
                ],
            );

            $attendanceDate = Carbon::today();
            $weekdaysSeeded = 0;

            while ($weekdaysSeeded < 10) {
                if ($attendanceDate->isWeekday()) {
                    $isAbsent = ($weekdaysSeeded + $index) % 13 === 0;
                    $isLate = ! $isAbsent && ($weekdaysSeeded + $index) % 5 === 0;

                    Attendance::firstOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'attendance_date' => $attendanceDate->toDateString(),
                        ],
                        [
                            'time_in' => $isAbsent ? null : $attendanceDate->copy()->setTime($isLate ? 9 : 8, $isLate ? 17 : 55),
                            'time_out' => $isAbsent ? null : ($attendanceDate->isToday() ? null : $attendanceDate->copy()->setTime(17, 0)),
                            'status' => $isAbsent ? 'absent' : ($isLate ? 'late' : 'present'),
                            'verification_method' => $isAbsent ? 'manual' : 'face',
                            'remarks' => null,
                        ],
                    );

                    $weekdaysSeeded++;
                }

                $attendanceDate->subDay();
            }
        }
    }
}
