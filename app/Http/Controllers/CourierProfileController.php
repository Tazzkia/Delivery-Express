<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\UserProfiles;
use Illuminate\Support\Str;
use App\Models\User;

class CourierProfileController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Simpan ke tabel users
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        // Simpan ke tabel user_profiles
        $profile = new UserProfiles([
            'user_id' => $user->id,
            'username' => 'user_' . Str::random(8),
            'role' => 'courier',
        ]);
        $profile->save();

        return redirect()->route('admin.store-courier')->with('success', 'Courier registered successfully.');
    }


    public function edit()
    {
        $user = Auth::user();
        return view('courier.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'old_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        /** @var \App\Models\UserProfiles $profile */
        $profile = $user->profile;

        if (!$profile) {
            return back()->with('error', 'Profile not found.');
        }

        // Update profile.username
        $profile->username = $request->username;
        $profile->save();

        // Update user email, phone, password
        $user->email = $request->email;
        $user->phone = $request->phone_number;

        if ($request->filled('old_password') && $request->filled('new_password')) {
            if (Hash::check($request->old_password, $user->password)) {
                $user->password = Hash::make($request->new_password);
            } else {
                return back()->with('error', 'Old password is incorrect.');
            }
        }

        $user->save();

        return back()->with('success', 'Courier profile updated.');
    }
}
