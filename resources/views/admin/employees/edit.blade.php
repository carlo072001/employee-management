@extends('layouts.admin')
@section('title', 'Edit employee')
@section('breadcrumb', 'Employees / Edit')
@section('content')
    <div class="mb-6"><a href="{{ route('employees.show', $employee) }}" class="text-xs font-semibold text-slate-500 hover:text-violet-600">← Employee profile</a><h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Edit employee</h1><p class="mt-1 text-sm text-slate-500">Update personal or employment information.</p></div>
    @include('admin.employees._form')
@endsection
