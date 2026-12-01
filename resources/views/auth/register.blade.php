<x-guest-layout>
    <span class="inline-flex rounded-full bg-violet-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[.14em] text-violet-700">Employee access</span>
    <h1 class="mt-4 text-2xl font-bold tracking-tight">Set up your account</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500">Employee accounts are created by your company administrator so your profile and attendance records are connected securely.</p>
    <div class="mt-6 rounded-xl border border-violet-100 bg-violet-50/70 p-4"><p class="text-sm font-semibold text-slate-800">Already received your sign-in details?</p><p class="mt-1 text-xs leading-5 text-slate-600">Sign in with your work email and temporary password. You can update your password from your account profile.</p></div>
    <a href="{{ route('login') }}" class="mt-6 inline-flex w-full justify-center rounded-xl bg-violet-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-violet-700">Continue to sign in</a>
    <p class="mt-5 text-center text-xs text-slate-500">Need an account? Contact your administrator.</p>
</x-guest-layout>
