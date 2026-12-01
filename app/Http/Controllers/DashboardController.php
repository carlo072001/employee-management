<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();

        return view('dashboard', [
            'employeeCount' => Employee::count(),
            'departmentCount' => Department::count(),
            'presentToday' => Attendance::whereDate('attendance_date', $today)
                ->whereIn('status', ['present', 'late'])
                ->count(),
            'attendanceToday' => Attendance::with('employee:id,first_name,last_name,employee_number')
                ->whereDate('attendance_date', $today)
                ->latest('time_in')
                ->limit(6)
                ->get(),
            'departmentStats' => Department::withCount('employees')->orderBy('department_name')->limit(5)->get(),
        ]);
    }
}
