<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function create()
    {
        return Inertia::render('Auth/Login', ['loginType' => 'customer']);
    }

    public function createSeller()
    {
        return Inertia::render('Auth/Login', ['loginType' => 'seller']);
    }

    public function createAdmin()
    {
        return Inertia::render('Auth/Login', ['loginType' => 'admin']);
    }

    public function store(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => Str::lower(trim($request->input('email'))),
            ]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'login_type' => ['nullable', 'string'],
        ]);

        $loginType = $request->input('login_type', 'customer');
        $credentials = Arr::only($validated, ['email', 'password']);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($loginType === 'admin' && ! $user->isAdmin()) {
                Auth::logout();

                return redirect()->route('admin.login')
                    ->withErrors(['email' => 'Please sign in with an admin account for this portal.'])
                    ->onlyInput('email');
            }

            if ($loginType === 'seller' && ! $user->isSeller()) {
                Auth::logout();

                return redirect()->route('seller.login')
                    ->withErrors(['email' => 'Please sign in with a seller account for this portal.'])
                    ->onlyInput('email');
            }

            if ($user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            }

            if ($user->isSeller()) {
                return redirect()->intended('/seller/dashboard');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function registerView(Request $request)
    {
        $rawRole = $request->query('role', 'customer');
        $defaultRole = (is_string($rawRole) && $rawRole === 'seller') ? 'seller' : 'customer';

        return Inertia::render('Auth/Register', ['defaultRole' => $defaultRole]);
    }

    public function registerStore(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => Str::lower(trim($request->input('email'))),
            ]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['nullable', 'in:customer,seller'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $role = $request->input('role', 'customer');
        if (! in_array($role, ['customer', 'seller'], true)) {
            $role = 'customer';
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $role,
        ]);

        Auth::login($user);

        if ($user->isSeller()) {
            return redirect()->route('seller.dashboard')->with('success', 'Welcome! Your seller account is ready.');
        }

        return redirect()->route('home')->with('success', 'Welcome! Your account has been created.');
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
