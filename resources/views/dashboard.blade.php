@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-600">{{ now()->format('l') }} overview</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">Good
                {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }},
                {{ strtok(Auth::user()->name, ' ') }} <span aria-hidden="true">✦</span></h1>
            <p class="mt-1 text-sm text-slate-500">Here’s what’s happening across your team today.</p>
        </div>
        <a href="{{ route('scanner') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-violet-200 transition hover:bg-violet-700"><x-icon
                name="camera" size="17" /> Open attendance scanner</a>
    </div>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Total employees', number_format($employeeCount), 'users', 'Across all departments'], ['Present today', number_format($presentToday), 'clock', 'Checked in so far'], ['Departments', number_format($departmentCount), 'building', 'Teams in your organization'], ['Attendance rate', $employeeCount ? number_format(($presentToday / $employeeCount) * 100, 1) . '%' : '0%', 'chart', 'Based on active headcount']] as [$label, $value, $icon, $hint])
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_2px_8px_rgba(15,23,42,.025)]">
                <div class="flex items-start justify-between"><span
                        class="text-xs font-semibold text-slate-500">{{ $label }}</span><span
                        class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600"><x-icon
                            :name="$icon" size="18" /></span></div>
                <p class="mt-4 text-[28px] font-bold tracking-tight text-slate-900">{{ $value }}</p>
                <p class="mt-1 text-[11px] text-slate-400">{{ $hint }}</p>
            </section>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.55fr_1fr]">
        <section
            class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_2px_8px_rgba(15,23,42,.025)]">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Recent attendance</h2>
                    <p class="mt-1 text-xs text-slate-500">Latest check-ins recorded today</p>
                </div>
                <a href="{{ route('attendance.index') }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-700">View
                    all <x-icon name="chevron" size="14" /></a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left">
                    <thead class="bg-slate-50/80 text-[10px] font-bold uppercase tracking-[.1em] text-slate-400">
                        <tr>
                            <th class="px-6 py-3">Employee</th>
                            <th class="px-4 py-3">Employee ID</th>
                            <th class="px-4 py-3">Time in</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($attendanceToday as $record)
                            <tr class="text-xs">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3"><span
                                            class="grid h-8 w-8 place-items-center rounded-full bg-violet-50 font-bold text-violet-700">{{ strtoupper(substr($record->employee->first_name, 0, 1) . substr($record->employee->last_name, 0, 1)) }}</span><span
                                            class="font-semibold text-slate-800">{{ $record->employee->first_name }}
                                            {{ $record->employee->last_name }}</span></div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-500">{{ $record->employee->employee_number }}</td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $record->time_in?->format('g:i A') ?? '—' }}</td>
                                <td class="px-6 py-3.5"><span
                                        class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ strtolower($record->status) === 'late' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">{{ ucfirst($record->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center"><span
                                        class="mx-auto grid h-11 w-11 place-items-center rounded-2xl bg-slate-50 text-slate-400"><x-icon
                                            name="clock" /></span>
                                    <p class="mt-3 text-sm font-semibold text-slate-700">No attendance yet today</p>
                                    <p class="mt-1 text-xs text-slate-400">Check-ins will appear here as your team arrives.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_2px_8px_rgba(15,23,42,.025)] sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Team distribution</h2>
                    <p class="mt-1 text-xs text-slate-500">Employees by department</p>
                </div><span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600"><x-icon
                        name="building" size="18" /></span>
            </div>
            <div class="mt-6 space-y-5">
                @forelse ($departmentStats as $department)
                    @php($percent = $employeeCount ? (int) round(($department->employees_count / $employeeCount) * 100) : 0)
                    <div>
                        <div class="mb-2 flex items-center justify-between text-xs"><span
                                class="font-semibold text-slate-700">{{ $department->department_name }}</span><span
                                class="text-slate-400">{{ $department->employees_count }} <span
                                    class="text-slate-300">·</span> {{ $percent }}%</span></div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-violet-500" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl bg-slate-50 px-4 py-8 text-center">
                        <p class="text-xs font-medium text-slate-500">Add departments to see your team distribution.</p><a
                            href="{{ route('departments.index') }}"
                            class="mt-2 inline-block text-xs font-semibold text-violet-600">Explore departments</a>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('departments.index') }}"
                class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-semibold text-slate-500 hover:text-violet-600"><span>Manage
                    departments</span><x-icon name="chevron" size="15" /></a>
        </section>
    </div>
@endsection
