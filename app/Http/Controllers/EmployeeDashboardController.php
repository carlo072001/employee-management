<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployeeDashboardController extends Controller
{
    public function __invoke(): View
    {
        $employee = Auth::user()->employee;

        abort_unless($employee, 403, 'No employee profile is linked to this account.');

        $today = Carbon::today();

        return view('employee.dashboard', [
            'employee' => $employee,
            'presentThisMonth' => Attendance::whereBelongsTo($employee)
                ->whereBetween('attendance_date', [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()])
                ->whereIn('status', ['present', 'late'])
                ->count(),
            'attendanceHistory' => Attendance::whereBelongsTo($employee)
                ->latest('attendance_date')
                ->limit(8)
                ->get(),
        ]);
    }
}
