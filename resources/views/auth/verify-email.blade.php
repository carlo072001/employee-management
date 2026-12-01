<x-guest-layout>
    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-violet-50 text-violet-700"><x-icon name="mail" size="22" /></span>
    <h1 class="mt-5 text-2xl font-bold tracking-tight">Verify your work email</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500">Open the verification link sent to your inbox to finish setting up secure access.</p>
    @if (session('status') == 'verification-link-sent')<p class="mt-5 rounded-xl border border-emerald-100 bg-emerald-50 p-3 text-sm text-emerald-700">A fresh verification link has been sent to your email.</p>@endif
    <div class="mt-6 flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<x-primary-button class="!flex !w-full !justify-center !rounded-xl !bg-violet-600 !px-4 !py-3 !text-sm !font-bold hover:!bg-violet-700">Send a new verification link</x-primary-button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Sign out</button></form>
    </div>
</x-guest-layout>
