@extends('layouts.admin')

@section('title', 'Employees')
@section('breadcrumb', 'Employees')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div><p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-600">People</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">Employees</h1><p class="mt-1 text-sm text-slate-500">Manage your people, roles, and employee records.</p></div>
        <a href="{{ route('employees.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-violet-200 transition hover:bg-violet-700"><x-icon name="plus" size="17" /> Add employee</a>
    </div>
    @if(session('status'))<div class="mt-5 rounded-xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="mt-5 rounded-xl bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">{{ $errors->first() }}</div>@endif
    <section class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-4 sm:p-5 lg:flex-row lg:items-center lg:justify-between">
            <div><h2 class="text-sm font-bold text-slate-900">Your people <span class="ml-1 rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500">{{ $employees->total() }}</span></h2><p class="mt-1 text-xs text-slate-500">A directory of everyone in your organization.</p></div>
            <form method="GET" action="{{ route('employees.index') }}" class="flex flex-col gap-2 sm:flex-row">
                <label class="relative block"><span class="sr-only">Search employees</span><x-icon name="search" size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" /><input name="search" value="{{ request('search') }}" placeholder="Search by name, email or ID" class="w-full rounded-xl border-slate-200 py-2.5 pl-9 pr-3 text-xs placeholder:text-slate-400 focus:border-violet-400 focus:ring-violet-200 sm:w-64"></label>
                <label><span class="sr-only">Department</span><select name="department" class="w-full rounded-xl border-slate-200 py-2.5 pl-3 pr-8 text-xs text-slate-600 focus:border-violet-400 focus:ring-violet-200 sm:w-44"><option value="">All departments</option>@foreach ($departments as $department)<option value="{{ $department->id }}" @selected((string) request('department') === (string) $department->id)>{{ $department->department_name }}</option>@endforeach</select></label>
                <button class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Search</button>
            </form>
        </div>
        <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left">
            <thead class="bg-slate-50/80 text-[10px] font-bold uppercase tracking-[.1em] text-slate-400"><tr><th class="px-5 py-3.5 sm:px-6">Employee</th><th class="px-4 py-3.5">Employee ID</th><th class="px-4 py-3.5">Department</th><th class="px-4 py-3.5">Position</th><th class="px-4 py-3.5">Status</th><th class="px-5 py-3.5"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($employees as $employee)
                    <tr class="transition hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 sm:px-6"><a href="{{ route('employees.show', $employee) }}" class="flex items-center gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-full bg-violet-50 text-xs font-bold text-violet-700">@if ($employee->profile_image)<img class="h-full w-full object-cover" src="{{ Storage::disk('public')->url($employee->profile_image) }}" alt="">@else{{ strtoupper(substr($employee->first_name, 0, 1).substr($employee->last_name, 0, 1)) }}@endif</span><span class="min-w-0"><span class="block truncate text-xs font-bold text-slate-800">{{ $employee->first_name }} {{ $employee->last_name }}</span><span class="mt-0.5 block truncate text-[11px] text-slate-500">{{ $employee->email }}</span></span></a></td>
                        <td class="px-4 py-3.5 text-xs font-medium text-slate-600">{{ $employee->employee_number }}</td><td class="px-4 py-3.5 text-xs text-slate-600">{{ $employee->department->department_name }}</td><td class="px-4 py-3.5 text-xs text-slate-600">{{ $employee->position->position_name }}</td>
                        <td class="px-4 py-3.5"><span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ strtolower($employee->employment_status) === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ str_replace('_', ' ', ucfirst($employee->employment_status)) }}</span></td><td class="px-5 py-3.5 text-right"><a href="{{ route('employees.show', $employee) }}" class="rounded-lg px-3 py-2 text-[11px] font-semibold text-violet-600 hover:bg-violet-50">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center"><span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-violet-50 text-violet-600"><x-icon name="users" size="21" /></span><p class="mt-4 text-sm font-bold text-slate-800">No employees found</p><p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-slate-500">Add your first employee to start building your people directory and managing attendance.</p><a href="{{ route('employees.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-violet-700"><x-icon name="plus" size="15" /> Add employee</a></td></tr>
                @endforelse
            </tbody>
        </table></div>
        @if ($employees->hasPages())<div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $employees->links() }}</div>@endif
    </section>
@endsection
