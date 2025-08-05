<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use App\Models\UserProfile;
use App\Models\PacketDetail;
use App\Models\Pickup;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ShippingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Ambil semua kurir
        $couriers = UserProfile::with('user')
            ->where('role', 'courier')
            ->get();

        $query = Payment::with([
            'packetDetail.pickup.user.profile',
            'packetDetail.pickup'
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('packetDetail', function ($q) use ($search) {
                        $q->where('service_type', 'like', "%{$search}%");
                    })
                    ->orWhereHas('packetDetail.pickup', function ($q) use ($search) {
                        $q->where('recipient_name', 'like', "%{$search}%")
                            ->orWhere('recipient_address', 'like', "%{$search}%");
                    })
                    ->orWhereHas('packetDetail.pickup.user.userProfile', function ($q) use ($search) {
                        $q->where('username', 'like', "%{$search}%")
                            ->orWhere('address', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->get();

        return view('admin.layouts.shipping', compact('payments', 'couriers'));
    }

    public function updateCourier(Request $request, $id)
    {
        $request->validate([
            'courier' => 'required|exists:users,id',
        ]);

        $payment = Payment::findOrFail($id);

        // Pastikan packetDetail dan pickup tersedia
        if ($payment->packetDetail && $payment->packetDetail->pickup) {
            $pickup = $payment->packetDetail->pickup;
            $pickup->user_id = $request->courier; // update kurir
            $pickup->save();
        }

        return back()->with('success', 'Kurir berhasil diperbarui.');
    }

    public function create()
    {
        $couriers = UserProfile::with('user')
            ->where('role', 'courier')
            ->get();

        return view('yourform', compact('couriers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'courier_id' => 'required|exists:users,id',
            'item_type' => 'required|string',
            'item_name' => 'required|string',
            'weight' => 'required|numeric',
            'height' => 'required|numeric',
            'width' => 'required|numeric',
            'length' => 'required|numeric',
            'amount' => 'required|numeric',
            'service_type' => 'required|string',
            'message' => 'nullable|string',
            'total_price' => 'required|numeric',
        ]);

        // Buat pickup untuk kurir tersebut
        $pickup = Pickup::create([
            'user_id' => $request->courier_id,
            // tambahkan recipient_name/address jika ada
        ]);

        // Simpan packet detail dan hubungkan ke pickup tadi
        PacketDetail::create([
            'pickup_id' => $pickup->id,
            'item_type' => $request->item_type,
            'item_name' => $request->item_name,
            'weight' => $request->weight,
            'height' => $request->height,
            'width' => $request->width,
            'length' => $request->length,
            'amount' => $request->amount,
            'service_type' => $request->service_type,
            'message' => $request->message,
            'total_price' => $request->total_price,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan untuk kurir yang dipilih.');
    }
}
