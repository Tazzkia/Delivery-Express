@extends('home')

@section('layout')
<div class="container mx-auto bg-white p-6 rounded-3xl shadow space-y-6">
    <h2 class="text-2xl font-bold border-b pb-2">Payment Detail</h2>

    @if ($payment && $payment->packetDetail && $payment->packetDetail->pickup)
        <div class="space-y-3">
            <h3 class="text-lg font-semibold">Recipient Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <p><span class="font-medium">Name:</span> {{ $payment->packetDetail->pickup->recipient_name }}</p>
                <p><span class="font-medium">Phone:</span> {{ $payment->packetDetail->pickup->recipient_phone }}</p>
                <p class="md:col-span-2"><span class="font-medium">Address:</span> {{ $payment->packetDetail->pickup->recipient_address }}</p>
            </div>
            @if ($payment->order_number)
                <div class="font-bold text-blue-700">
                    Order Number: {{ $payment->order_number }}
                </div>
            @endif

        </div>

        <div class="space-y-3">
            <h3 class="text-lg font-semibold mt-4">Package Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <p><span class="font-medium">Item:</span> {{ $payment->packetDetail->item_name }} ({{ $payment->packetDetail->item_type }})</p>
                <p><span class="font-medium">Weight:</span> {{ $payment->packetDetail->weight }} kg</p>
                <p><span class="font-medium">Height:</span> {{ $payment->packetDetail->height }} cm</p>
                <p><span class="font-medium">Width:</span> {{ $payment->packetDetail->width }} cm</p>
                <p><span class="font-medium">Length:</span> {{ $payment->packetDetail->length }} cm</p>
                <p><span class="font-medium">Service:</span> {{ $payment->packetDetail->service_type }}</p>
                <p class="md:col-span-2"><span class="font-medium">Message:</span> {{ $payment->packetDetail->message ?? '-' }}</p>
            </div>
        </div>

        <div class="space-y-3">
            <h3 class="text-lg font-semibold mt-4">Payment Summary</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <p><span class="font-medium">Payment Method:</span> {{ $payment->method }}</p>
                <p><span class="font-medium">Shipping Fee:</span> Rp {{ number_format($payment->shipping_fee) }}</p>
                <p><span class="font-medium">Service Fee:</span> Rp {{ number_format($payment->service_fee) }}</p>
                <p><span class="font-medium">Packet Price:</span> Rp {{ number_format($payment->packetDetail->total_price ?? 0) }}</p>
                @php
                    $totalPayment = ($payment->packetDetail->total_price ?? 0) + $payment->shipping_fee + $payment->service_fee;
                @endphp
                <p class="text-lg font-bold md:col-span-2">
                    Total Payment: Rp. {{ number_format($totalPayment) }}
                </p>

            </div>
            <div class="bg-cyan-200 text-sm p-3 rounded text-center">
                <span class="font-semibold text-blue-800">❗ Complete payment at the latest<br>
                    <span class="text-black">{{ now()->addMinutes(30)->format('Y-m-d H:i') }}</span></span>
            </div>
        </div>

        <form action="{{ route('payment.confirm', $payment->id) }}" method="POST" class="mt-6">
            @csrf
            @method('PATCH')
            <button type="submit" class="px-6 py-2 bg-green-500 text-white font-semibold rounded hover:bg-green-600">
                Mark as Paid
            </button>
        </form>
    @else
        <div class="text-red-500 font-medium">❗ Payment data is incomplete or not found.</div>
    @endif

    <a href="/payment">
        <button class="mt-6 px-6 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">← Back to Payment</button>
    </a>
</div>
@endsection