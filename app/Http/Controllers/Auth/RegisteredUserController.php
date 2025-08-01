<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function createUser(): View
    {
        return view('main'); // Buat file ini untuk user
    }

    public function createAdminOrCourier(): View
    {
        return view('admin.admin'); // Buat file ini untuk admin
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:6',
        ]);

        // Deteksi asal role: jika dari halaman admin-login maka bisa manual, jika dari halaman main langsung 'user'
        $role = $request->has('role') ? $request->role : 'user';

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->profile()->create([
            'username' => 'user_' . Str::random(8),
            'address' => '',
            'role' => $role,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return match ($role) {
            'admin' => redirect('/admin'),
            default => redirect('/home'),
        };
    }
}
