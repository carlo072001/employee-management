<form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>
<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @method('patch')
    <div>
        <x-input-label for="profile_image" :value="__('Profile photo')" class="text-xs font-semibold text-slate-700" />
        <div class="mt-2 flex flex-wrap items-center gap-3"><input id="profile_image" name="profile_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full max-w-sm cursor-pointer rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-600 file:mr-4 file:border-0 file:bg-violet-50 file:px-4 file:py-3 file:text-xs file:font-bold file:text-violet-700 hover:file:bg-violet-100"><span class="text-[11px] text-slate-400">JPG, PNG or WebP · up to 2 MB</span></div>
        <x-input-error class="mt-2" :messages="$errors->get('profile_image')" />
    </div>
    <div><x-input-label for="name" :value="__('Full name')" class="text-xs font-semibold text-slate-700" /><x-text-input id="name" name="name" type="text" class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-violet-500 focus:ring-violet-500" :value="old('name', $user->name)" required autocomplete="name" /><x-input-error class="mt-2" :messages="$errors->get('name')" /></div>
    <div><x-input-label for="email" :value="__('Work email')" class="text-xs font-semibold text-slate-700" /><x-text-input id="email" name="email" type="email" class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-violet-500 focus:ring-violet-500" :value="old('email', $user->email)" required autocomplete="username" /><x-input-error class="mt-2" :messages="$errors->get('email')" />
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())<p class="mt-2 text-xs text-amber-700">Your email address is not verified. <button form="send-verification" class="font-semibold underline">Send a new verification link</button></p>@endif
        @if (session('status') === 'verification-link-sent')<p class="mt-2 text-xs font-medium text-emerald-700">A new verification link was sent to your email.</p>@endif
    </div>
    <div class="flex items-center gap-3 border-t border-slate-100 pt-5"><x-primary-button class="!rounded-xl !bg-violet-600 !px-5 !py-3 !text-xs !font-bold !text-white hover:!bg-violet-700">Save changes</x-primary-button><span class="text-[11px] text-slate-400">Changes apply to your account immediately.</span></div>
</form>
