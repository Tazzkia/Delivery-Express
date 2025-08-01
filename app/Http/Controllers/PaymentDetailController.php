<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentDetailController extends Controller
{
    public function index()
    {
        $paymentId = session('payment_id');

        if (!$paymentId) {
            return redirect('/payment')->with('error', 'No payment found.');
        }

        $payment = Payment::with('packetDetail.pickup')->find($paymentId);

        if (!$payment) {
            return redirect('/payment')->with('error', 'Payment not found.');
        }

        return view('layouts.paymentdetail', [
            'payment' => $payment
        ]);
    }

}
