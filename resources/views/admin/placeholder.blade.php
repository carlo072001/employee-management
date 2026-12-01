@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
    <div><p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-600">Workspace</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">{{ $pageTitle }}</h1><p class="mt-1 text-sm text-slate-500">This section is ready for the workflows you outlined.</p></div>
    <section class="mt-7 grid min-h-72 place-items-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
        <div><span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-violet-50 text-violet-600"><x-icon name="grid" size="21" /></span><h2 class="mt-4 text-sm font-bold text-slate-800">{{ $pageTitle }} workspace</h2><p class="mx-auto mt-1 max-w-md text-xs leading-5 text-slate-500">The page structure is in place. Its data and actions will be added in the next implementation pass.</p></div>
    </section>
@endsection
