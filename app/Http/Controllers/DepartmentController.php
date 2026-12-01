<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        return view('admin.catalog.index', [
            'title' => 'Departments',
            'description' => 'Organize employees into teams across your organization.',
            'items' => Department::withCount('employees')->orderBy('department_name')->paginate(12),
            'nameField' => 'department_name',
            'resource' => 'departments',
        ]);
    }

    public function create(): View
    {
        return view('admin.catalog.form', ['title' => 'Add department', 'item' => new Department, 'nameField' => 'department_name', 'resource' => 'departments']);
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($request->validate([
            'department_name' => ['required', 'string', 'max:100', 'unique:departments,department_name'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]));

        return redirect()->route('departments.index')->with('status', 'Department created.');
    }

    public function edit(Department $department): View
    {
        return view('admin.catalog.form', ['title' => 'Edit department', 'item' => $department, 'nameField' => 'department_name', 'resource' => 'departments']);
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($request->validate([
            'department_name' => ['required', 'string', 'max:100', Rule::unique('departments', 'department_name')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:5000'],
        ]));

        return redirect()->route('departments.index')->with('status', 'Department updated.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if ($department->employees()->exists()) {
            return back()->withErrors(['delete' => 'Move or remove this department’s employees before deleting it.']);
        }

        $department->delete();

        return redirect()->route('departments.index')->with('status', 'Department deleted.');
    }
}
