<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ShippingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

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

        return view('admin.layouts.shipping', compact('payments'));
    }
    public function updateCourier(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        // Update courier in related packetDetail
        if ($payment->packetDetail) {
            $payment->packetDetail->courier = $request->courier;
            $payment->packetDetail->save();
        }

        return back()->with('success', 'Kurir berhasil diperbarui.');
    }

}
