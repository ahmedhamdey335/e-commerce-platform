<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->input('role', 'all');
        $query = User::withCount(['orders', 'products'])->orderByDesc('created_at');

        if (in_array($role, ['customer', 'seller', 'admin'], true)) {
            $query->where('role', $role);
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->input('search')).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term);
            });
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users', compact('users', 'role'));
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:customer,seller,admin'],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'You cannot remove your own admin privileges.');
        }

        if ($user->isAdmin() && $validated['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Cannot demote the last remaining administrator.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Updated {$user->name}'s role to ".ucfirst($validated['role']).'.');
    }
}
