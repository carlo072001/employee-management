<x-guest-layout>
    <div class="mb-7">
        <p class="text-xs font-semibold text-violet-700">Welcome back</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Sign in to MarcoHR</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Enter your work account details to continue.</p>
    </div>

    <x-auth-session-status class="mb-4 rounded-xl border border-emerald-100 bg-emerald-50 px-3.5 py-3 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-xs font-semibold text-slate-700">Work email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@company.com" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <div class="mb-2 flex items-center justify-between"><label for="password" class="block text-xs font-semibold text-slate-700">Password</label>@if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="text-xs font-semibold text-violet-700 hover:text-violet-900">Forgot password?</a>@endif</div>
            <div class="relative"><input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="Enter your password" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 pr-16 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-violet-500 focus:ring-4 focus:ring-violet-100"><button type="button" x-on:click="showPassword = !showPassword" x-text="showPassword ? 'Hide' : 'Show'" class="absolute inset-y-0 right-0 rounded-r-xl px-4 text-xs font-semibold text-slate-500 hover:text-violet-700" aria-label="Toggle password visibility"></button></div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="flex cursor-pointer items-center gap-2.5 text-xs text-slate-600"><input id="remember_me" type="checkbox" class="rounded border-slate-300 text-violet-600 shadow-sm focus:ring-violet-500" name="remember"><span>Keep me signed in</span></label>
        </div>
        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-violet-600 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-violet-200 transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-200">Sign in</button>
    </form>

    <div class="mt-6 border-t border-slate-100 pt-5 text-center">
        <p class="text-xs text-slate-500">New employee? <a class="font-semibold text-violet-700 hover:text-violet-900" href="{{ route('register') }}">Set up your access</a></p>
        <p class="mt-2 text-[11px] text-slate-400">Your account is provided by your company administrator.</p>
    </div>
</x-guest-layout>
