<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('admin.layouts.profile', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
        ]);

        $profile = Auth::user()->profile;

        if (!$profile) {
            return back()->with('error', 'User profile not found.');
        }

        $profile->username = $request->username;
        $profile->save();

        return back()->with('success', 'Username updated successfully.');
    }
}
