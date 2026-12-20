<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withTrashed();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('department_or_id', 'like', "%{$search}%");
            });
        }

        if ($role = trim((string) $request->query('role', ''))) {
            if (in_array($role, User::ROLES, true)) {
                $query->where('role', $role);
            }
        }

        $users = $query->orderByRaw('deleted_at IS NOT NULL ASC')
            ->latest('id')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(User::ROLES)],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_or_id' => ['nullable', 'string', 'max:100'],
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?: null,
            'department_or_id' => $validated['department_or_id'] ?: null,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Account for {$validated['name']} ({$validated['role']}) created successfully.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('danger', 'Security policy: Administrators cannot change their own role.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        $user->update(['role' => $validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', "Updated role for {$user->name} to {$validated['role']}.");
    }

    public function toggleStatus(Request $request, int $id): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($id);

        if ((int) $user->id === (int) $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('danger', 'Security policy: Administrators cannot deactivate their own account.');
        }

        if ($user->trashed()) {
            $user->restore();
            return redirect()->route('admin.users.index')
                ->with('success', "Account for {$user->name} reactivated.");
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('info', "Account for {$user->name} deactivated.");
    }
}
