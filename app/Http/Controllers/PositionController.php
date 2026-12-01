<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        return view('admin.catalog.index', [
            'title' => 'Positions',
            'description' => 'Manage the job titles used across your organization.',
            'items' => Position::withCount('employees')->orderBy('position_name')->paginate(12),
            'nameField' => 'position_name',
            'resource' => 'positions',
        ]);
    }

    public function create(): View
    {
        return view('admin.catalog.form', ['title' => 'Add position', 'item' => new Position, 'nameField' => 'position_name', 'resource' => 'positions']);
    }

    public function store(Request $request): RedirectResponse
    {
        Position::create($request->validate([
            'position_name' => ['required', 'string', 'max:100', 'unique:positions,position_name'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]));

        return redirect()->route('positions.index')->with('status', 'Position created.');
    }

    public function edit(Position $position): View
    {
        return view('admin.catalog.form', ['title' => 'Edit position', 'item' => $position, 'nameField' => 'position_name', 'resource' => 'positions']);
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $position->update($request->validate([
            'position_name' => ['required', 'string', 'max:100', Rule::unique('positions', 'position_name')->ignore($position->id)],
            'description' => ['nullable', 'string', 'max:5000'],
        ]));

        return redirect()->route('positions.index')->with('status', 'Position updated.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        if ($position->employees()->exists()) {
            return back()->withErrors(['delete' => 'Reassign this position’s employees before deleting it.']);
        }

        $position->delete();

        return redirect()->route('positions.index')->with('status', 'Position deleted.');
    }
}
