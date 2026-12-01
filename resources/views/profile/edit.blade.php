@extends('layouts.admin')

@section('title', 'My profile')
@section('breadcrumb', 'My profile')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
        <div><p class="text-xs font-bold uppercase tracking-[.16em] text-violet-600">Account settings</p><h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Your profile</h1><p class="mt-2 text-sm text-slate-500">Manage your personal details, profile photo, and account security.</p></div>
        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Account active</span>
    </div>

    @if (session('status') === 'profile-updated')<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">Your profile was saved successfully.</div>@endif
    @if (session('status') === 'password-updated')<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">Your password was changed successfully.</div>@endif

    <section class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="h-28 bg-gradient-to-r from-violet-700 via-violet-600 to-indigo-500"></div>
        <div class="relative flex flex-wrap items-end gap-4 px-5 pb-5 sm:px-8">
            <div class="-mt-12 grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-2xl border-4 border-white bg-violet-100 text-3xl font-bold text-violet-700 shadow-md">
                @if ($user->profile_image)<img src="{{ Storage::disk('public')->url($user->profile_image) }}" alt="{{ $user->name }} profile photo" class="h-full w-full object-cover">@else{{ strtoupper(substr($user->name, 0, 1)) }}@endif
            </div>
            <div class="min-w-0 flex-1 pb-1"><h2 class="truncate text-xl font-bold text-slate-900">{{ $user->name }}</h2><p class="mt-1 truncate text-sm text-slate-500">{{ $user->email }}</p></div>
            <span class="mb-1 rounded-full bg-violet-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-violet-700">{{ ucfirst($user->role) }}</span>
        </div>
        <div class="grid border-t border-slate-100 sm:grid-cols-3">
            <div class="border-b border-slate-100 px-5 py-4 sm:border-b-0 sm:px-8"><p class="text-[10px] font-bold uppercase tracking-[.12em] text-slate-400">Account email</p><p class="mt-1 truncate text-sm font-semibold text-slate-800">{{ $user->email }}</p></div>
            <div class="border-b border-slate-100 px-5 py-4 sm:border-b-0 sm:border-l sm:px-8"><p class="text-[10px] font-bold uppercase tracking-[.12em] text-slate-400">Access role</p><p class="mt-1 text-sm font-semibold capitalize text-slate-800">{{ $user->role }}</p></div>
            <div class="px-5 py-4 sm:border-l sm:px-8"><p class="text-[10px] font-bold uppercase tracking-[.12em] text-slate-400">Member since</p><p class="mt-1 text-sm font-semibold text-slate-800">{{ $user->created_at?->format('M j, Y') ?? '—' }}</p></div>
        </div>
    </section>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[1.1fr_.9fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-600"><x-icon name="users" size="19" /></span><div><h2 class="text-base font-bold text-slate-900">Personal information</h2><p class="mt-1 text-xs text-slate-500">Your name and email are used across the system.</p></div></div>
            @include('profile.partials.update-profile-information-form')
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="shield" size="19" /></span><div><h2 class="text-base font-bold text-slate-900">Password and security</h2><p class="mt-1 text-xs text-slate-500">Change your password using your current credentials.</p></div></div>
            @include('profile.partials.update-password-form')
        </section>
    </div>

    <section class="mt-6 rounded-2xl border border-rose-200 bg-white p-5 shadow-sm sm:p-7"><div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-600"><x-icon name="shield" size="18" /></span><div><h2 class="text-sm font-bold text-rose-700">Danger zone</h2><p class="mt-1 text-xs leading-5 text-slate-500">Delete this account and end its access to the system.</p></div></div>@include('profile.partials.delete-user-form')</section>
@endsection
