@extends('home')

@section('layout')
<div class="container mx-auto bg-[#f5f5f5] rounded-3xl h-full p-6 space-y-6">
        <div>
        <a href="/pickup" class="text-gray-600 font-semibold">&larr; PICK UP</a>
    </div>

    <h2 class="font-semibold px-3 py-1 bg-white inline-block rounded">Package Details</h2>

    {{-- Error Display --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $pickupId = session('pickup_id');
        $pickup = \App\Models\Pickup::find($pickupId);

        $packetDetailId = session('packet_detail_id');
        $packetDetail = \App\Models\PacketDetail::find($packetDetailId);
    @endphp


    {{-- SECTION 1: Recipient Information --}}
    <div class="bg-white p-6 rounded-xl shadow space-y-3 text-sm">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-base">Recipient Information</h3>
            <a href="/pickup">
                <button type="submit" class="text-xs bg-yellow-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Edit
                </button>
            </a>
        </div>

        @if (!$pickup || !$pickup->recipient_name || !$pickup->recipient_phone || !$pickup->recipient_address)
            <div class="text-red-600 font-medium bg-red-100 p-3 rounded">
                ❗ Incomplete recipient info. Please go to <a href="/pickup" class="underline font-semibold">Pick Up</a>.
            </div>
        @else
            <div class="space-y-1">
                <p><strong>Name:</strong> {{ $pickup->recipient_name }}</p>
                <p><strong>Phone:</strong> {{ $pickup->recipient_phone }}</p>
                <p><strong>Address:</strong> {{ $pickup->recipient_address }}</p>
            </div>
        @endif
    </div>

    {{-- SECTION 2: Packet Form --}}
    <form id="packet-form" action="{{ route('packetdetail.store') }}" method="POST">
        @csrf
        <input type="hidden" name="pickup_id" value="{{ $pickupId }}">
        <input type="hidden" name="total_price" id="total_price_input" value="0">

        <div class="bg-white p-6 rounded-xl shadow space-y-6 text-sm">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-medium">Item Type<span class="text-red-500">*</span></label>
                    <select name="item_type" id="item_type" class="w-full p-2 border rounded" required>
                        <option value="" disabled {{ old('item_type', $packetDetail->item_type ?? '') == '' ? 'selected' : '' }}>Select Item Type</option>
                        <option value="Document" {{ old('item_type', $packetDetail->item_type ?? '') == 'Document' ? 'selected' : '' }}>Document</option>
                        <option value="Other" {{ old('item_type', $packetDetail->item_type ?? '') == 'Other' ? 'selected' : '' }}>Goods</option>
                    </select>

                    <div class="text-gray-600 mt-1">Item Type Fee: <span id="item_type_fee">Rp 0</span></div>
                </div>

                <div>
                    <label class="font-medium">Item Name<span class="text-red-500">*</span></label>
                    <input type="text" name="item_name" class="w-full p-2 border rounded" value="{{ old('item_name', $packetDetail->item_name ?? '') }}" required>

                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
    <div>
        <label class="font-medium">Weight<span class="text-red-500">*</span></label>
        <div class="flex items-center gap-2">
            <input type="number" name="weight" step="0.01" class="w-full p-2 border rounded" value="{{ old('weight', $packetDetail->weight ?? '') }}" required>
            <span class="text-gray-700">kg</span>
        </div>
        <div class="text-gray-600 mt-1">Weight Fee: <span id="weight_fee">Rp 0</span></div>
    </div>

    <div>
        <label class="font-medium">Height<span class="text-red-500">*</span></label></label>
        <div class="flex items-center gap-2">
            <input type="number" name="height" step="0.01" class="w-full p-2 border rounded" value="{{ old('height', $packetDetail->height ?? '') }}">
            <span class="text-gray-700">cm</span>
        </div>
        <div class="text-gray-600 mt-1">Dimension Fee: <span id="dimension_fee">Rp 0</span></div>
    </div>

    <div>
        <label class="font-medium">Width<span class="text-red-500">*</span></label>
        <div class="flex items-center gap-2">
            <input type="number" name="width" step="0.01" class="w-full p-2 border rounded" value="{{ old('width', $packetDetail->width ?? '') }}">
            <span class="text-gray-700">cm</span>
        </div>
    </div>

    <div>
        <label class="font-medium">Length<span class="text-red-500">*</span></label>
        <div class="flex items-center gap-2">
            <input type="number" name="length" step="0.01" class="w-full p-2 border rounded" value="{{ old('length', $packetDetail->length ?? '') }}">
            <span class="text-gray-700">cm</span>
        </div>
    </div>
</div>


            <div>
                <label class="font-medium">Package Amount<span class="text-red-500">*</span></label>
                <input type="number" name="amount" class="w-full p-2 border rounded" value="{{ old('amount', $packetDetail->amount ?? '') }}" required>
            </div>

            <div>
                <label class="font-medium">Type of Service<span class="text-red-500">*</span></label>
                <select name="service_type" id="service_type" class="w-full p-2 border rounded" required>
                    <option value="REGULER" {{ old('service_type', $packetDetail->service_type ?? '') == 'REGULER' ? 'selected' : '' }}>REGULER</option>
                    <option value="NEXTDAY" {{ old('service_type', $packetDetail->service_type ?? '') == 'NEXTDAY' ? 'selected' : '' }}>NEXTDAY</option>
                    <option value="SAMEDAY" {{ old('service_type', $packetDetail->service_type ?? '') == 'SAMEDAY' ? 'selected' : '' }}>SAMEDAY</option>
                </select>
                <div class="text-gray-600 mt-1">Service Fee: <span id="service_fee">Rp 0</span></div>
            </div>


            <div>
                <label class="font-medium">Message</label>
                <textarea name="message" rows="4" class="w-full p-2 border rounded">{{ old('message', $packetDetail->message ?? '') }}</textarea>

            </div>

            <div class="text-right font-bold">
                Total Price: <span id="total_price">Rp 0</span>
            </div>

            <div class="flex justify-between items-center">


                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">
                    Save & Continue
                </button>
            </div>
        </div>
    </form>
    <form action="{{ route('packetdetail.reset') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded shadow hover:bg-yellow-600">
                        Reset Packet Detail
                    </button>
                </form>
</div>

{{-- JS --}}
<script>
function calculateTotal() {
    const itemType = document.getElementById('item_type').value;
    const weight = parseFloat(document.querySelector('[name="weight"]').value) || 0;
    const height = parseFloat(document.querySelector('[name="height"]').value) || 10;
    const width  = parseFloat(document.querySelector('[name="width"]').value) || 10;
    const length = parseFloat(document.querySelector('[name="length"]').value) || 10;
    const amount = parseInt(document.querySelector('[name="amount"]').value) || 1;
    const service = document.getElementById('service_type').value;

        const itemTypePrices = {
            Document: 5000, Electronic: 15000, Clothing: 8000,
            Food: 10000, Fragile: 20000, Gift: 12000, Other: 7000
        };
        const serviceFees = {
            REGULER: 0, DOCUMENT: 2000, NEXTDAY: 5000, SAMEDAY: 10000
        };

    const baseItemPrice = itemTypePrices[itemType] || 0;

        let weightFee = 10000;
        if (weight > 5) weightFee += Math.ceil((weight - 5) / 2) * 2000;

    let dimensionFee = 10000;
    [height, width, length].forEach(val => {
        if (val > 10) dimensionFee += Math.ceil((val - 10) / 5) * 2000;
    });

        const serviceFee = serviceFees[service] || 0;
        const perItemTotal = baseItemPrice + weightFee + dimensionFee + serviceFee;
        const total = perItemTotal * amount;

        document.getElementById('item_type_fee').innerText = 'Rp ' + baseItemPrice.toLocaleString();
        document.getElementById('weight_fee').innerText = 'Rp ' + weightFee.toLocaleString();
        document.getElementById('dimension_fee').innerText = 'Rp ' + dimensionFee.toLocaleString();
        document.getElementById('service_fee').innerText = 'Rp ' + serviceFee.toLocaleString();
        document.getElementById('total_price').innerText = 'Rp ' + total.toLocaleString();
        document.getElementById('total_price_input').value = total;
    }

    document.querySelectorAll('select, input').forEach(el => {
        el.addEventListener('input', calculateTotal);
    });

    document.getElementById('packet-form').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') e.preventDefault();
    });

window.onload = calculateTotal;
</script>
@endsection
