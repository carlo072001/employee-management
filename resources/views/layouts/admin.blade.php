<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'MarcoHR') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f8f9fc] font-sans text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden"></div>
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-[258px] flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">
            <div class="flex h-[82px] items-center justify-between border-b border-slate-100 px-6">
                <a href="{{ strtolower((string) Auth::user()->role) === 'admin' ? route('dashboard') : route('employee.dashboard') }}"
                    class="flex items-center gap-3">
                    <span
                        class="grid h-9 w-9 place-items-center rounded-xl bg-violet-600 text-white shadow-sm shadow-violet-200"><x-icon
                            name="users" size="19" /></span>
                    <span class="text-[19px] font-bold tracking-tight text-slate-900">Marco<span
                            class="text-violet-600">HR</span></span>
                </a>
                <button @click="sidebarOpen = false" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 lg:hidden"
                    aria-label="Close navigation"><x-icon name="menu" /></button>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-6">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[.16em] text-slate-400">Workspace</p>
                @php($isAdmin = strtolower((string) Auth::user()->role) === 'admin')
                @if ($isAdmin)
                    @php($navigation = [['Dashboard', 'dashboard', 'grid', 'dashboard'], ['Employees', 'employees.index', 'users', 'employees.*'], ['Departments', 'departments.index', 'building', 'departments.*'], ['Positions', 'positions.index', 'briefcase', 'positions.*'], ['Attendance', 'attendance.index', 'clock', 'attendance.*'], ['Reports', 'reports.index', 'chart', 'reports.*']])
                @else
                    @php($navigation = [['My attendance', 'employee.dashboard', 'clock', 'employee.dashboard']])
                @endif
                @foreach ($navigation as [$label, $routeName, $icon, $activeRoute])
                    <a href="{{ route($routeName) }}" @click="sidebarOpen = false"
                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition {{ request()->routeIs($activeRoute) ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <x-icon :name="$icon" size="18"
                            class="{{ request()->routeIs($activeRoute) ? 'text-violet-600' : 'text-slate-400 group-hover:text-slate-600' }}" />
                        {{ $label }}
                        @if (request()->routeIs($activeRoute))
                            <span class="ml-auto h-1.5 w-1.5 rounded-full bg-violet-600"></span>
                        @endif
                    </a>
                @endforeach
                @if ($isAdmin)
                    <p class="px-3 pb-2 pt-7 text-[10px] font-bold uppercase tracking-[.16em] text-slate-400">
                        Administration</p>
                    @foreach ([['User accounts', 'user-accounts.index', 'shield', 'user-accounts.*'], ['Settings', 'settings.index', 'settings', 'settings.*']] as [$label, $routeName, $icon, $activeRoute])
                        <a href="{{ route($routeName) }}" @click="sidebarOpen = false"
                            class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition {{ request()->routeIs($activeRoute) ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <x-icon :name="$icon" size="18" class="text-slate-400" />{{ $label }}
                        </a>
                    @endforeach
                @endif
            </nav>
            <div class="border-t border-slate-100 p-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 hover:bg-slate-50">
                    <span class="grid h-9 w-9 place-items-center overflow-hidden rounded-full bg-violet-100 text-xs font-bold text-violet-700">@if (Auth::user()->profile_image)<img src="{{ Storage::disk('public')->url(Auth::user()->profile_image) }}" alt="" class="h-full w-full object-cover">@else{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}@endif</span>
                    <span class="min-w-0 flex-1"><span
                            class="block truncate text-xs font-bold text-slate-800">{{ Auth::user()->name }}</span><span
                            class="block truncate text-[11px] text-slate-500">{{ Auth::user()->email }}</span></span>
                    <x-icon name="chevron" size="16" class="rotate-90 text-slate-400" />
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">@csrf<button
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-xs font-semibold text-slate-500 hover:bg-slate-50 hover:text-slate-800"><x-icon
                            name="logout" size="17" />Sign out</button></form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header
                class="sticky top-0 z-30 flex h-[70px] items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur sm:px-7 lg:px-10">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true"
                        class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                        aria-label="Open navigation"><x-icon name="menu" /></button>
                    <div class="hidden items-center gap-2 text-xs text-slate-400 sm:flex"><span>Workspace</span><x-icon
                            name="chevron" size="14" /><span
                            class="font-semibold text-slate-700">@yield('breadcrumb', 'Overview')</span></div>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    <span
                        class="hidden text-xs font-medium text-slate-500 sm:inline">{{ now()->format('D, M j, Y') }}</span>
                    <a href="{{ route('profile.edit') }}" aria-label="Open profile settings" class="grid h-9 w-9 place-items-center overflow-hidden rounded-full bg-violet-100 text-xs font-bold text-violet-700 ring-offset-2 transition hover:ring-2 hover:ring-violet-300">@if (Auth::user()->profile_image)<img src="{{ Storage::disk('public')->url(Auth::user()->profile_image) }}" alt="" class="h-full w-full object-cover">@else{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}@endif</a>
                </div>
            </header>
            <main class="mx-auto w-full max-w-[1440px] px-4 py-7 sm:px-7 sm:py-9 lg:px-10">@yield('content')</main>
        </div>
    </div>
</body>

</html>
