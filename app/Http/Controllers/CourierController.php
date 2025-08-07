<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    // Untuk halaman kurir (pickup terakhir)
    public function index()
    {
        $user = Auth::user();

        // Ambil pickup yang ditugaskan ke kurir yang sedang login
        $pickup = Pickup::with([
            'user.profile',
            'packetDetail.payment'
        ])
            ->where('user_id', $user->id) // hanya pickup yang ditugaskan ke kurir ini
            ->latest()
            ->first();

        if (!$pickup || !$pickup->user) {
            return view('courier.layouts.courier', [
                'pickup' => null,
                'sender' => null,
            ]);
        }

        $sender = $pickup->user;

        return view('courier.layouts.courier', compact('pickup', 'sender'));
    }


    // Untuk halaman admin melihat daftar kurir
    public function registeredCouriers()
    {
        $couriers = User::whereHas('profile', function ($query) {
            $query->where('role', 'courier');
        })->with('profile')->get();

        return view('admin.register-courier', compact('couriers'));
    }
    public function editCourier($id)
    {
        $courier = User::whereHas('profile', fn($q) => $q->where('role', 'courier'))->findOrFail($id);
        return view('admin.edit-courier', compact('courier'));
    }
    public function deleteCourier($id)
    {
        $courier = User::whereHas('profile', fn($q) => $q->where('role', 'courier'))->findOrFail($id);
        $courier->delete();

        return redirect()->route('admin.register-courier')->with('success', 'Kurir berhasil dihapus.');
    }

    public function updateCourier(Request $request, $id)
    {
        $courier = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|numeric',
        ]);

        $courier->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.register-courier')->with('success');
    }

}
