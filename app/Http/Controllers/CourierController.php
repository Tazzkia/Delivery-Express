<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function index()
    {
        // Ambil pickup terbaru beserta relasi yang dibutuhkan
        $pickup = Pickup::with([
            'user.profile',               // pengirim
            'packetDetail.payment'        // detail pembayaran
        ])->latest()->first();

        // Jika pickup tidak ditemukan
        if (!$pickup || !$pickup->user) {
            return view('courier.layouts.courier', [
                'pickup' => null,
                'sender' => null,
            ]);
        }

        $sender = $pickup->user;

        return view('courier.layouts.courier', compact('pickup', 'sender'));
    }
}
