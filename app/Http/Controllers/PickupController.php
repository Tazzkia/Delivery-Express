<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pickup;
use App\Models\UserProfiles;

class PickupController extends Controller
{
    /**
     * Show pickup form with sender info from logged-in user
     */
    public function index()
    {
        // Reset session pickup_id agar selalu isi ulang
        session()->forget('pickup_id');

        // Ambil profile user untuk isi otomatis form
        $profile = UserProfiles::where('user_id', Auth::id())
            ->join('users', 'user_profiles.user_id', '=', 'users.id')
            ->select('user_profiles.username', 'user_profiles.address', 'users.phone')
            ->first();

        $pickup = Pickup::where('user_id', Auth::id())->latest()->first();

        return view('layouts.pickup', compact('profile', 'pickup'));
    }

    public function shippingPage()
    {
        $pickups = Pickup::latest()->get(); // atau filter berdasarkan status
        return view('courier.dashboard', compact('pickups'));
    }

    /**
     * Store recipient info and redirect to packet detail
     */
    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|digits_between:8,15|numeric',
            'recipient_address' => 'required|string',
        ]);

        // Simpan pickup baru
        $pickup = Pickup::create([
            'user_id' => Auth::id(),
            'recipient_name' => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'recipient_address' => $request->recipient_address,
            'shipping_status' => 'Shipping',
        ]);

        // Simpan ke session
        session([
            'pickup_id' => $pickup->id,
            'pickup_data' => [
                'recipient_name' => $pickup->recipient_name,
                'recipient_phone' => $pickup->recipient_phone,
                'recipient_address' => $pickup->recipient_address,
            ]
        ]);

        return redirect()->route('packetdetail.index');
    }

    public function orderDetail()
    {
        $user = Auth::user();

        // Ambil pickup terbaru dan relasi packet_detail-nya
        $pickup = Pickup::with('packetDetail')->where('user_id', $user->id)->latest()->first();

        return view('layouts.orderdetail', compact('user', 'pickup'));
    }

    public function getStatus($id)
    {
        $pickup = Pickup::findOrFail($id);

        return response()->json([
            'shipping_status' => $pickup->shipping_status,
        ]);
    }

    // public function updateStatus(Request $request, $id)
    // {
    //     $request->validate([
    //         'shipping_status' => 'required|string',
    //     ]);

    //     $pickup = Pickup::findOrFail($id);
    //     $pickup->shipping_status = $request->shipping_status;
    //     $pickup->save();

    //     return response()->json(['message' => 'Status updated']);
    // }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'shipping_status' => 'required|string|in:Pickup,Arrived,Done',
        ]);

        $pickup = Pickup::findOrFail($id);
        $pickup->shipping_status = $request->shipping_status;
        $pickup->save();

        return redirect('/courier/shipping')->with('status', 'Status updated to ' . $pickup->shipping_status);
    }
}
