@extends('layouts.admin')

@section('title', 'My attendance')
@section('breadcrumb', 'My attendance')

@section('content')
    <div><p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-600">Employee workspace</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">Welcome, {{ $employee->first_name }}</h1><p class="mt-1 text-sm text-slate-500">Here are your attendance records and monthly overview.</p></div>
    <div class="mt-7 grid gap-4 sm:grid-cols-2">
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_2px_8px_rgba(15,23,42,.025)]"><p class="text-xs font-semibold text-slate-500">Present this month</p><p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $presentThisMonth }}</p><p class="mt-1 text-[11px] text-slate-400">Days marked present or late</p></section>
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_2px_8px_rgba(15,23,42,.025)]"><p class="text-xs font-semibold text-slate-500">Your employee ID</p><p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $employee->employee_number }}</p><p class="mt-1 text-[11px] text-slate-400">{{ $employee->department->department_name }} · {{ $employee->position->position_name }}</p></section>
    </div>
    <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_2px_8px_rgba(15,23,42,.025)]">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6"><h2 class="text-sm font-bold">My attendance history</h2><p class="mt-1 text-xs text-slate-500">Only your own attendance records are shown here.</p></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left"><thead class="bg-slate-50/80 text-[10px] font-bold uppercase tracking-[.1em] text-slate-400"><tr><th class="px-6 py-3">Date</th><th class="px-4 py-3">Time in</th><th class="px-4 py-3">Time out</th><th class="px-6 py-3">Status</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse ($attendanceHistory as $record)
                <tr class="text-xs"><td class="px-6 py-3.5 font-semibold text-slate-700">{{ $record->attendance_date->format('D, M j, Y') }}</td><td class="px-4 py-3.5 text-slate-600">{{ $record->time_in?->format('g:i A') ?? '—' }}</td><td class="px-4 py-3.5 text-slate-600">{{ $record->time_out?->format('g:i A') ?? '—' }}</td><td class="px-6 py-3.5"><span class="rounded-full bg-violet-50 px-2.5 py-1 text-[10px] font-bold text-violet-700">{{ ucfirst($record->status) }}</span></td></tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-xs text-slate-500">You don’t have attendance records yet.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
@endsection
