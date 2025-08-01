@extends('home')

@section('layout')
<div class="container mx-auto bg-[#f5f5f5] rounded-3xl p-6 space-y-6">
<a href="/packetdetail" class="text-gray-600 font-semibold">&larr; PACKET DETAIL</a>
    <div class="flex items-start gap-4">
        <img src="{{ asset('images/payment-wait.png') }}" alt="Waiting Icon" class="h-10">
        <div>
            <h2 class="text-xl font-semibold">Waiting for Payment</h2>
            <p class="text-sm text-gray-600">Complete your payment to avoid automatic order cancellation</p>
        </div>
    </div>

    @php
        $packetDetailId = session('packet_detail_id');
        $selected = session('selected_payment_method');
    @endphp


    <form action="{{ route('payment.store') }}" method="POST">
        @csrf
        <input type="hidden" name="packet_detail_id" value="{{ $packetDetailId }}">
        <input type="hidden" name="method" id="payment-method" value="{{ $selected }}">

        <div class="bg-white p-6 rounded-xl shadow space-y-4">

            <div>
                <h3 class="text-sm text-gray-500">Choose Payment Method</h3>
                <div class="flex gap-4 mt-2">
                    <button type="button"
                        onclick="selectMethod('CASH')"
                        class="method-btn px-4 py-2 rounded hover:bg-gray-200 {{ $selected === 'CASH' ? 'bg-blue-200' : 'bg-gray-100' }}"
                        id="btn-cash">
                        CASH
                    </button>

                    <button type="button"
                        onclick="selectMethod('GOPAY')"
                        class="hidden method-btn px-4 py-2 rounded hover:bg-gray-200 {{ $selected === 'GOPAY' ? 'bg-blue-200' : 'bg-gray-100' }}"
                        id="btn-gopay">
                        GOPAY
                    </button>

                </div>
            </div>

            <div class="flex justify-between border-t border-gray-300 pt-2">
                <span class="text-sm text-gray-500">Order Time</span>
                <span class="text-sm font-medium text-gray-800">{{ now()->format('Y-m-d H:i') }}</span>
            </div>
<div class="flex justify-between text-sm">
    <span>Packet Price</span>
    <span>Rp {{ number_format($packetDetail->total_price) }}</span>
</div>

            <div class="flex justify-between border-t border-gray-300 pt-2 text-sm">
                <span>Shipping Fee</span>
                <span id="shipping-fee">Rp 0</span>
            </div>

            <div class="flex justify-between text-sm">
                <span>Service Fee</span>
                <span id="service-fee">Rp 0</span>
            </div>

            <div class="flex justify-between text-lg border-t border-gray-300 pt-2">
                <span class="font-semibold">Total</span>
                <span class="font-bold" id="total-fee">Rp 0</span>
            </div>

            <a href="/order-detail">
            <div class="flex items-center justify-between bg-gray-100 p-3 rounded-xl cursor-pointer hover:bg-gray-200">
                <div class="flex gap-2 items-center">
                    <img src="{{ asset('images/order-details.png') }}" alt="Details" class="h-6">
                    <div>
                        <div class="text-sm font-medium">Order Details</div>
                        <div class="text-xs text-gray-500">View order details</div>
                    </div>
                </div>
                <span class="text-xl">&rarr;</span>
            </div>
            </a>
        </div>

        <button id="submit-btn" type="submit" disabled class="w-full bg-gray-300 text-white text-lg font-semibold py-3 rounded-xl mt-4">
    Confirm Payment
</button>

    </form>
</div>

{{-- SCRIPT --}}
<script>
    function selectMethod(method) {
        // Tetapkan nilai metode ke hidden input
        document.getElementById('payment-method').value = method;

        // Ganti tampilan tombol
        document.getElementById('btn-cash').classList.remove('bg-blue-200');
        document.getElementById('btn-gopay').classList.remove('bg-blue-200');

        if (method === 'CASH') {
            document.getElementById('btn-cash').classList.add('bg-blue-200');
            updateFees(8000, 200);
        } else {
            document.getElementById('btn-gopay').classList.add('bg-blue-200');
            updateFees(10000, 500);
        }

        document.getElementById('submit-btn').disabled = false;
        document.getElementById('submit-btn').classList.remove('bg-gray-300');
        document.getElementById('submit-btn').classList.add('bg-gray-500');
    }

    function updateFees(shipping, service) {
    const packetPrice = {{ $packetDetail->total_price ?? 0 }};
    const total = packetPrice + shipping + service;

    document.getElementById('shipping-fee').innerText = 'Rp ' + shipping.toLocaleString();
    document.getElementById('service-fee').innerText = 'Rp ' + service.toLocaleString();
    document.getElementById('total-fee').innerText = 'Rp ' + total.toLocaleString();
}

</script>
<script>
    window.onload = function () {
        const selected = "{{ $selected }}";
        if (selected) {
            selectMethod(selected);
        }
    }
</script>

@endsection