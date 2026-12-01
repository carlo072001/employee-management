<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $query = $this->attendanceQuery($filters['from'], $filters['to'], $filters['employee_id']);

        return view('admin.reports.index', [
            ...$filters,
            'records' => (clone $query)->orderByDesc('attendance_date')->orderBy('employee_id')->paginate(25)->withQueryString(),
            'summary' => (clone $query)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'employees' => Employee::orderBy('last_name')->get(['id', 'first_name', 'last_name', 'employee_number']),
        ]);
    }

    public function export(Request $request)
    {
        $filters = $this->filters($request);
        $query = $this->attendanceQuery($filters['from'], $filters['to'], $filters['employee_id']);
        $fileName = 'attendance-report-'.$filters['from']->toDateString().'-to-'.$filters['to']->toDateString().'.csv';

        return Response::streamDownload(function () use ($query): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Date', 'Employee ID', 'Employee name', 'Department', 'Position', 'Time in', 'Time out', 'Status', 'Verification', 'Remarks']);

            $query->with('employee.department', 'employee.position')->orderBy('id')->chunkById(500, function ($records) use ($output): void {
                foreach ($records as $record) {
                    fputcsv($output, [
                        $record->attendance_date->toDateString(),
                        $record->employee->employee_number,
                        $record->employee->first_name.' '.$record->employee->last_name,
                        $record->employee->department->department_name,
                        $record->employee->position->position_name,
                        $record->time_in?->format('H:i'),
                        $record->time_out?->format('H:i'),
                        $record->status,
                        $record->verification_method,
                        $record->remarks,
                    ]);
                }
            });

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{period: string, selected_date: Carbon, from: Carbon, to: Carbon, employee_id: ?int} */
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:daily,weekly,monthly'],
            'date' => ['nullable', 'date'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
        ]);
        $period = $validated['period'] ?? 'monthly';
        $date = Carbon::parse($validated['date'] ?? today()->toDateString());
        $from = $date->copy();
        $to = $date->copy();

        if ($period === 'weekly') {
            $from->startOfWeek();
            $to->endOfWeek();
        } elseif ($period === 'monthly') {
            $from->startOfMonth();
            $to->endOfMonth();
        }

        return [
            'period' => $period,
            'selected_date' => $date,
            'from' => $from,
            'to' => $to,
            'employee_id' => isset($validated['employee_id']) ? (int) $validated['employee_id'] : null,
        ];
    }

    private function attendanceQuery(Carbon $from, Carbon $to, ?int $employeeId): Builder
    {
        return Attendance::query()
            ->with('employee:id,first_name,last_name,employee_number,department_id,position_id', 'employee.department:id,department_name', 'employee.position:id,position_name')
            ->whereBetween('attendance_date', [$from->toDateString(), $to->toDateString()])
            ->when($employeeId, fn (Builder $query) => $query->where('employee_id', $employeeId));
    }
}
