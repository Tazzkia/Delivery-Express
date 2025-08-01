<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('home');
    }

    public function createAdminOrCourier(): View
    {
        return view('admin.admin');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Incorrect credentials'])->onlyInput('email');
        }

        $user = Auth::user();

        if (!$user->profile || $user->profile->role !== 'user') {
            Auth::logout();
            return back()->withErrors(['email' => 'This account is not a user.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect('/home');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($request->only('name', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['name' => 'Incorrect credentials'])->onlyInput('name');
        }

        $user = Auth::user();
        $role = $user->profile->role ?? 'unknown';

        if (!in_array($role, ['admin', 'courier'])) {
            Auth::logout();
            return back()->withErrors(['name' => 'This account is not an admin or courier.'])->onlyInput('name');
        }

        $request->session()->regenerate();

        return match ($role) {
            'admin' => redirect('/admin'),
            'courier' => redirect('/courier'),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $role = Auth::user()->profile->role ?? 'user'; // Simpan role dulu

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return match ($role) {
            'admin', 'courier' => redirect('/admin-login'),
            default => redirect('/register-user'),
        };
    }
}
