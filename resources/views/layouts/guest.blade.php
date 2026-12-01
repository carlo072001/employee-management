<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MarcoHR') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f8fc] font-sans text-slate-900 antialiased">
    <main class="flex min-h-screen flex-col px-5 py-6 sm:px-8 sm:py-8">
        <header class="mx-auto flex w-full max-w-6xl items-center justify-between">
            <a href="{{ route('scanner') }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight"><span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-600 text-white shadow-sm shadow-violet-200"><x-icon name="users" size="18" /></span>Marco<span class="-ml-2 text-violet-600">HR</span></a>
            <a href="{{ route('scanner') }}" class="text-xs font-medium text-slate-500 transition hover:text-violet-700">Back to attendance</a>
        </header>
        <div class="flex flex-1 items-center justify-center py-10">
            <div class="w-full max-w-[440px] rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_12px_40px_rgba(15,23,42,.06)] sm:p-9">
                {{ $slot }}
            </div>
        </div>
        <footer class="text-center text-[11px] text-slate-400">© {{ now()->year }} MarcoHR · Secure employee access</footer>
    </main>
</body>
</html>
