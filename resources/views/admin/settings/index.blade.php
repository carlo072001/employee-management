@extends('layouts.admin')
@section('title', 'Settings')
@section('breadcrumb', 'Settings')
@section('content')
    <div>
        <p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-600">Administration</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">Settings</h1>
        <p class="mt-1 text-sm text-slate-500">Company information and attendance rules.</p>
    </div>
    @if (session('status'))
        <div class="mt-5 rounded-xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('status') }}
        </div>
    @endif
    <form method="POST" action="{{ route('settings.update') }}" class="mt-6 max-w-3xl space-y-5">@csrf @method('PUT')
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
            <h2 class="text-sm font-bold">Company details</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2"><label class="text-xs font-semibold text-slate-600">Company
                    name<input required name="company_name" value="{{ old('company_name', $settings['company_name']) }}"
                        class="mt-1.5 block w-full rounded-xl border-slate-200 text-sm"></label><label
                    class="text-xs font-semibold text-slate-600 sm:col-span-2">Company address
                    <textarea name="company_address" rows="2" class="mt-1.5 block w-full rounded-xl border-slate-200 text-sm">{{ old('company_address', $settings['company_address']) }}</textarea>
                </label></div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
            <h2 class="text-sm font-bold">Attendance rules</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2"><label class="text-xs font-semibold text-slate-600">Office start
                    time<input type="time" required name="office_start_time"
                        value="{{ old('office_start_time', $settings['office_start_time']) }}"
                        class="mt-1.5 block w-full rounded-xl border-slate-200 text-sm"></label><label
                    class="text-xs font-semibold text-slate-600">Office end time<input type="time" required
                        name="office_end_time" value="{{ old('office_end_time', $settings['office_end_time']) }}"
                        class="mt-1.5 block w-full rounded-xl border-slate-200 text-sm"></label><label
                    class="text-xs font-semibold text-slate-600">Late grace period (minutes)<input type="number"
                        min="0" max="240" required name="late_grace_minutes"
                        value="{{ old('late_grace_minutes', $settings['late_grace_minutes']) }}"
                        class="mt-1.5 block w-full rounded-xl border-slate-200 text-sm"></label><label
                    class="flex items-center gap-3 self-end rounded-xl border border-slate-200 p-3 text-xs font-semibold text-slate-700"><input
                        type="checkbox" name="allow_manual_attendance" value="1" @checked(old('allow_manual_attendance', $settings['allow_manual_attendance']))
                        class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">Allow manual attendance
                    records</label></div>
        </section>
        <div class="flex justify-end"><button
                class="rounded-xl bg-violet-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-violet-700">Save
                settings</button></div>
    </form>
@endsection
