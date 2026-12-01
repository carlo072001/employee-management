<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAccountController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with('employee:id,user_id,employee_number,first_name,last_name')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')->toString()))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.user-accounts.index', compact('users'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(['role' => ['required', Rule::in(['admin', 'employee'])]]);

        if ($user->is(Auth::user()) && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'You cannot remove your own administrator access.']);
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['role' => 'At least one administrator account must remain.']);
        }

        $user->update($validated);

        return back()->with('status', 'Account role updated.');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        $isActive = (bool) $validated['is_active'];

        if ($user->is(Auth::user()) && ! $isActive) {
            return back()->withErrors(['account' => 'You cannot disable the account you are currently using.']);
        }

        if ($user->role === 'admin' && ! $isActive && ! User::query()->where('role', 'admin')->where('is_active', true)->where('id', '!=', $user->id)->exists()) {
            return back()->withErrors(['account' => 'At least one enabled administrator account must remain.']);
        }

        $user->is_active = $isActive;
        $user->save();

        return redirect()->route('user-accounts.index')->with('status', $isActive
            ? 'Account enabled. The user can sign in and record face attendance again.'
            : 'Account disabled. Sign-in and face attendance are blocked; employee history is preserved.');
    }
}
