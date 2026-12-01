@extends('layouts.admin')
@section('title', 'Add employee')
@section('breadcrumb', 'Employees / Add')
@section('content')
    <div class="mb-6"><a href="{{ route('employees.index') }}" class="text-xs font-semibold text-slate-500 hover:text-violet-600">← Employees</a><h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Add employee</h1><p class="mt-1 text-sm text-slate-500">Create an employee profile and login account.</p></div>
    @include('admin.employees._form', ['employee' => new App\Models\Employee])
@endsection
