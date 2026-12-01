<x-guest-layout>
    <span class="inline-flex rounded-full bg-violet-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[.14em] text-violet-700">Account recovery</span>
    <h1 class="mt-4 text-2xl font-bold tracking-tight">Choose a new password</h1>
    <p class="mt-2 mb-5 text-sm leading-6 text-slate-500">Create a strong password you haven’t used before.</p>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div><x-input-label for="email" :value="__('Work email')" class="font-semibold text-slate-700" /><x-text-input id="email" class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-violet-500 focus:ring-violet-500" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
        <div><x-input-label for="password" :value="__('New password')" class="font-semibold text-slate-700" /><x-text-input id="password" class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-violet-500 focus:ring-violet-500" type="password" name="password" required autocomplete="new-password" /><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
        <div><x-input-label for="password_confirmation" :value="__('Confirm new password')" class="font-semibold text-slate-700" /><x-text-input id="password_confirmation" class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-violet-500 focus:ring-violet-500" type="password" name="password_confirmation" required autocomplete="new-password" /><x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /></div>
        <x-primary-button class="!flex !w-full !justify-center !rounded-xl !bg-violet-600 !px-4 !py-3 !text-sm !font-bold hover:!bg-violet-700">{{ __('Reset password') }}</x-primary-button>
    </form>
</x-guest-layout>
