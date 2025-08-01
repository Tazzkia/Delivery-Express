<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\PacketDetail;
use Illuminate\Support\Str;

do {
    $orderNumber = 'ORD-' . strtoupper(Str::random(6));
} while (Payment::where('order_number', $orderNumber)->exists());
class PaymentController extends Controller
{
    public function index()
    {
        $packetDetailId = session('packet_detail_id');

        if (!$packetDetailId) {
            return redirect('/packetdetail')->with('error', 'Please complete packet detail first.');
        }

        $packetDetail = PacketDetail::with('pickup')->find($packetDetailId);

        if (!$packetDetail) {
            return redirect('/packetdetail')->with('error', 'Packet detail not found.');
        }

        return view('layouts.payment', [
            'packetDetail' => $packetDetail
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'packet_detail_id' => 'required|exists:packet_details,id',
            'method' => 'required|in:CASH,GOPAY',
        ]);

        // 🔥 Generate order number
        $orderNumber = 'ORD-' . strtoupper(Str::random(6));

        do {
            $orderNumber = 'ORD-' . strtoupper(Str::random(6));
        } while (Payment::where('order_number', $orderNumber)->exists());
        $packetDetail = PacketDetail::find($request->packet_detail_id);
        $shipping = $request->method === 'CASH' ? 8000 : 10000;
        $service = $request->method === 'CASH' ? 200 : 500;
        $total = $packetDetail->total_price + $shipping + $service;

        $payment = Payment::create([
            'packet_detail_id' => $packetDetail->id,
            'method' => $request->method,
            'shipping_fee' => $shipping,
            'service_fee' => $service,
            'total' => $total,
            'status' => 'UNPAID', // Jangan langsung PAID
            // 'order_number' => ... <-- jangan isi ini di sini
        ]);

        // Simpan ke session agar bisa diakses di paymentdetail.index
        session([
            'payment_id' => $payment->id,
            'order_number' => $orderNumber,
            'selected_payment_method' => $request->method, // <-- tambahkan ini
        ]);

        return redirect()->route('paymentdetail.index');
    }

    public function confirm($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'PAID') {
            $payment->status = 'PAID';

            if (!$payment->order_number) {
                do {
                    $orderNumber = 'ORD-' . strtoupper(Str::random(6));
                } while (Payment::where('order_number', $orderNumber)->exists());

                $payment->order_number = $orderNumber;
            }

            $payment->save();
        }

        session()->forget([
            'pickup_data',
            'pickup_id',
            'packet_detail_id',
            'payment_id',
            'order_number',
            'selected_payment_method',
        ]);

        return redirect('/order-detail')->with('success', 'Payment confirmed successfully.');
    }
}
