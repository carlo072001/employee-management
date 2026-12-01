<x-guest-layout>
    <span class="inline-flex rounded-full bg-violet-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[.14em] text-violet-700">Account recovery</span>
    <h1 class="mt-4 text-2xl font-bold tracking-tight">Forgot your password?</h1>
    <p class="mt-2 mb-5 text-sm leading-6 text-slate-500">Enter your work email and we’ll send a secure link to choose a new password.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Work email')" class="font-semibold text-slate-700" />
            <x-text-input id="email" class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-violet-500 focus:ring-violet-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5 flex items-center justify-between"><a class="text-xs font-semibold text-slate-500 hover:text-violet-700" href="{{ route('login') }}">Back to sign in</a>
            <x-primary-button class="!rounded-xl !bg-violet-600 !px-4 !py-3 !text-xs !font-bold hover:!bg-violet-700">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
