<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $rawRole = $request->input('role', 'all');
        $role = is_scalar($rawRole) ? (string) $rawRole : 'all';
        $query = User::withCount(['orders', 'products'])->orderByDesc('created_at');

        if (in_array($role, ['customer', 'seller', 'admin'], true)) {
            $query->where('role', $role);
        }

        $rawSearch = $request->input('search', '');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term);
            });
        }

        $users = $query->paginate(12)->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'role' => $role,
            'search' => $search,
        ]);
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
