@extends('layouts.admin')

@section('title', 'User accounts')
@section('breadcrumb', 'User accounts')

@section('content')
    <div>
        <p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-600">Administration</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">User accounts</h1>
        <p class="mt-1 text-sm text-slate-500">Manage sign-in access and administrator roles.</p>
        <p class="mt-2 max-w-3xl text-xs leading-5 text-slate-500">Disable an account to block both sign-in and face attendance. Employee profiles and attendance history are preserved, and access can be restored at any time.</p>
    </div>

    @if (session('status'))<div class="mt-5 rounded-xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="mt-5 rounded-xl bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">{{ $errors->first() }}</div>@endif

    <form method="GET" class="mt-6 flex flex-wrap gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Search name or email" class="w-full max-w-sm rounded-xl border-slate-200 text-xs">
        <select name="role" class="rounded-xl border-slate-200 text-xs"><option value="">All roles</option><option value="admin" @selected(request('role') === 'admin')>Admin</option><option value="employee" @selected(request('role') === 'employee')>Employee</option></select>
        <button class="rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold">Filter</button>
    </form>

    <section class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[880px] text-left">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400"><tr><th class="px-5 py-3">Account</th><th class="px-3 py-3">Linked employee</th><th class="px-3 py-3">Role</th><th class="px-3 py-3">Status</th><th class="px-5 py-3 text-right">Access</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="text-xs">
                            <td class="px-5 py-4"><span class="font-bold text-slate-800">{{ $user->name }}</span><span class="mt-1 block text-slate-500">{{ $user->email }}</span></td>
                            <td class="px-3 py-4 text-slate-600">{{ $user->employee?->employee_number ?? '—' }}</td>
                            <td class="px-3 py-4"><form method="POST" action="{{ route('user-accounts.role', $user) }}">@csrf @method('PATCH')<select name="role" onchange="this.form.submit()" class="rounded-lg border-slate-200 py-1.5 text-[11px]"><option value="admin" @selected($user->role === 'admin')>Admin</option><option value="employee" @selected($user->role === 'employee')>Employee</option></select></form></td>
                            <td class="px-3 py-4"><span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}"><span class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>{{ $user->is_active ? 'Enabled' : 'Disabled' }}</span></td>
                            <td class="px-5 py-4 text-right">
                                @if (! $user->is(auth()->user()))
                                    <form method="POST" action="{{ route('user-accounts.status', $user) }}" onsubmit="return {{ $user->is_active ? 'confirm(\'Disable this account? The user will lose sign-in and face attendance access.\')' : 'true' }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}"><button class="text-[11px] font-semibold {{ $user->is_active ? 'text-rose-600 hover:text-rose-700' : 'text-violet-700 hover:text-violet-900' }}">{{ $user->is_active ? 'Disable' : 'Enable' }}</button></form>
                                @else
                                    <span class="text-[10px] text-slate-400">Current account</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
    </section>
@endsection
