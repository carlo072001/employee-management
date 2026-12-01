@extends('layouts.admin')
@section('title', $title)
@section('breadcrumb', $title)
@section('content')
    <div class="mb-6"><a href="{{ route($resource.'.index') }}" class="text-xs font-semibold text-slate-500 hover:text-violet-600">← {{ ucfirst($resource) }}</a><h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $title }}</h1></div>
    <form method="POST" action="{{ $item->exists ? route($resource.'.update', $item) : route($resource.'.store') }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">@csrf @if($item->exists) @method('PUT') @endif
        <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-600">{{ $nameField === 'department_name' ? 'Department name' : 'Position name' }}</span><input required maxlength="100" name="{{ $nameField }}" value="{{ old($nameField, $item->{$nameField}) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-violet-400 focus:ring-violet-200"><x-input-error :messages="$errors->get($nameField)" class="mt-1" /></label>
        <label class="mt-4 block"><span class="mb-1.5 block text-xs font-semibold text-slate-600">Description</span><textarea name="description" rows="4" class="w-full rounded-xl border-slate-200 text-sm focus:border-violet-400 focus:ring-violet-200">{{ old('description', $item->description) }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-1" /></label>
        <div class="mt-6 flex justify-end gap-3"><a href="{{ route($resource.'.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600">Cancel</a><button class="rounded-xl bg-violet-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-violet-700">Save</button></div>
    </form>
@endsection
