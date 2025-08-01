@extends('home')

@section('layout')
<div class="container mx-auto bg-[#f5f5f5] rounded-3xl shadow-md p-6 space-y-6">

    <div class="flex items-center mb-6">
        <a href="/home" class="mr-2 text-3xl">&larr;</a>
        <h2 class="text-lg font-semibold">PICKUP</h2>
    </div>
    @if(empty($profile->address))
        <p class="text-sm text-red-500 mt-2 text-left flex lg:hidden">
            ❗ You have not filled in your address. Please complete it in the menu <a href="/account" class="underline text-blue-600">My Account</a> first.
        </p>
    @endif

    <div class="flex justify-between items-center">
        <img src="{{ asset('img/delivery.png') }}" alt="Scooter" class="h-28">
    </div>

    <form action="{{ route('pickup.store') }}" method="POST">
        @csrf
    
        <!-- Sender (readonly) -->
        <div class="bg-[#eaeaea] rounded-xl p-4 space-y-3">
            <h2 class="font-semibold px-2 py-1 bg-white inline-block rounded">Sender Information</h2>
            <input type="text" readonly value="{{ $profile->username ?? $user->name }}"class="w-full bg-[#e0e0e0] p-2 rounded border border-gray-300">
            <div class="flex items-center bg-[#e0e0e0] rounded px-2">
                <img src="{{ asset('img/flag-id.png') }}" alt="ID Flag" class="h-5 mr-2">
                <span class="text-sm text-gray-600 mr-2">+62</span>
                <input type="text" readonly value="{{ $profile->phone ?? $user->phone }}" class="flex-1 bg-transparent p-2 outline-none">
            </div>
            <input type="text" readonly value="{{ $profile->address ?? 'Alamat belum tersedia' }}" class="w-full bg-[#e0e0e0] p-2 rounded border border-gray-300">
        </div>
    
        <!-- Recipient -->
        <div class="bg-[#eaeaea] rounded-xl p-4 space-y-3">
            <h2 class="font-semibold px-2 py-1 bg-white inline-block rounded">Recipient Information</h2>
            <input type="text" name="recipient_name" placeholder="Name" class="w-full bg-[#e0e0e0] p-2 rounded border border-gray-300" required value="{{ old('recipient_name', session('pickup_data.recipient_name')) }}">
    
            <div class="flex items-center bg-[#e0e0e0] rounded px-2">
                <img src="{{ asset('img/flag-id.png') }}" alt="ID Flag" class="h-5 mr-2">
                <span class="text-sm text-gray-600 mr-2">+62</span>
           <input type="text" name="recipient_phone" placeholder="8xxxxxxxxxx" class="flex-1 bg-transparent p-2 outline-none" required pattern="[0-9]+" inputmode="numeric" title="Hanya boleh angka" value="{{ old('recipient_phone', session('pickup_data.recipient_phone')) }}">
    
            </div>
            <textarea name="recipient_address" placeholder="Address" class="w-full bg-[#e0e0e0] p-2 rounded border border-gray-300" rows="3" required>{{ old('recipient_address', session('pickup_data.recipient_address')) }}</textarea>
    
        </div>
    
        <div class="text-right">
        <button type="submit"
            class="bg-[#e0e0e0] px-6 py-2 rounded shadow {{ empty($profile->address) ? 'opacity-50 cursor-not-allowed' : '' }}"
            {{ empty($profile->address) ? 'disabled' : '' }}>
            NEXT
        </button>
    </div>
    
    @if(empty($profile->address))
        <p class="text-sm text-red-500 mt-2 text-right">
            ❗ You have not filled in your address. Please complete it in the menu <a href="/account" class="underline text-blue-600">My Account</a> first.
        </p>
    @endif
    </form>

</div>
@endsection
