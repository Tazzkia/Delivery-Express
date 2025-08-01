@extends('home')

@section('layout')
    <meta name="payment-status" content="{{ $pickup->packetDetail->payment->status ?? '' }}">
    <div class="bg-[#f5f5f5] rounded-3xl w-full h-fit p-6 shadow-md justify-center items-center flex">
        @if($pickup && $pickup->packetDetail && $pickup->packetDetail->payment)
            <div class="w-full mx-auto p-5 justify-center items-center flex flex-col">
                <input type="hidden" id="pickup-id" value="{{ $pickup->id }}">
                <!-- Header -->
                <div class="flex items-center mb-4 w-full">
                    <a href="/home" class="text-xl mr-2 cursor-pointer">&larr;</a>
                    <h2 class="text-lg font-semibold">ORDER DETAIL</h2>
                </div>

                <!-- Shipping Status -->
                <div class="w-[90%] flex justify-between items-center bg-[#e0e0e0] rounded-3xl px-4 py-2 mb-4">
                    <span class="text-sm font-medium">Shipping Status</span>
                    <span id="shipping-status" class="bg-gray-300 text-sm px-3 py-1 rounded">{{ $pickup->shipping_status }}</span>
                </div>

                <!-- Order Info -->
                <div class="bg-[#e0e0e0] p-4 rounded-3xl mb-4 w-full ">
                    <div class=" items-center text-sm mb-2 w-full">
                        <div class="flex justify-between items-center">
                            <p class="font-medium">Pick-Up</p>
                            <p class="text-xs text-gray-500">{{ $pickup->packetDetail->payment->created_at }}</p>
                        </div>
                        <hr class="bg-black h-[2px]">
                        <div class="justify-start items-start flex">
                            <p class="text-gray-500">Order No:<br>
                                <span class="font-mono text-black">
                                    @if($pickup->packetDetail->payment->status === 'PAID' && $pickup->packetDetail->payment->order_number)
                                        {{ $pickup->packetDetail->payment->order_number }}
                                    @else
                                        <span class="italic text-gray-400">Waiting for Payment</span>
                                    @endif
                                </span>
                            </p>
                        </div>
                        <hr class="bg-black h-[2px]">
                    </div>
                    <div class="justify-between items-center flex">
                        <p class="text-sm text-gray-700 mt-2">Service Options:</p>
                        <span class="pr-10">{{ $pickup->packetDetail->service_type }}</span>
                    </div>
                </div>

                <!-- Sender & Recipient -->
                <div class="flex flex-col lg:grid lg:[grid-template-columns:1fr_1px_1fr] gap-4 lg:gap-2 mb-4 text-sm bg-[#e0e0e0] p-4 rounded-3xl w-full">
                    <div class="columns-2 justify-center items-center flex flex-col w-full">
                        <div class="justify-center items-start flex w-full h-[20%]">
                            <p class="font-bold mb-1 text-xl">SENDER</p>
                        </div>
                        <div class="justify-start items-center flex flex-row w-full h-[80%]">
                            <img class="w-10 h-10 items-center justify-center flex" src="img/assets/sender.svg" alt="profile">
                            <div class="justify-center items-start flex flex-col pl-5">
                                <p class="font-semibold">{{ $user->name }}</p>
                                <p>{{ $user->phone}}</p>
                                <p>{{ $user->profile->address }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[1px] flex justify-center items-center">
                        <div class="w-px h-full bg-black"></div>
                    </div>

                    <div class="columns-2 justify-center items-center flex flex-col w-full">
                        <div class="justify-center items-start flex w-full h-[20%]">
                            <p class="font-bold mb-1 text-xl">RECIPIENT</p>
                        </div>
                        <div class="justify-start items-center flex flex-row w-full h-[80%]">
                            <img class="w-10 h-10 items-center justify-center flex" src="img/assets/recipient.svg" alt="profile">
                            <div class="justify-center items-start flex flex-col pl-5">
                                <p class="font-semibold">{{ $pickup->recipient_name }}</p>
                                <p>{{ $pickup->recipient_phone }}</p>
                                <p>{{ $pickup->recipient_address }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item Details -->
                <div class="bg-[#e0e0e0] rounded-3xl p-4 mb-4 text-sm w-full">
                    <p class="font-medium mb-2">Item Details</p>
                    @if($pickup && $pickup->packetDetail)
                        <div class="grid grid-cols-3 gap-2">
                            <div><strong>Type:</strong><br>{{ $pickup->packetDetail->item_type }}</div>
                            <div><strong>Weight:</strong><br>{{ $pickup->packetDetail->weight }} KG</div>
                            <div>
                                <strong>Dimension:</strong><br>
                                {{ $pickup->packetDetail->length ?? 0.0 }} ×
                                {{ $pickup->packetDetail->width ?? 0.0 }} ×
                                {{ $pickup->packetDetail->height ?? 0.0 }}
                            </div>
                            <div><strong>Item Name:</strong><br>{{ $pickup->packetDetail->item_name }}</div>
                            <div><strong>Service:</strong><br>{{ $pickup->packetDetail->service_type }}</div>
                            <div><strong>Message:</strong><br>{{ $pickup->packetDetail->message ?? '-' }}</div>
                        </div>
                    @else
                        <p class="text-gray-500 italic">No item detail found.</p>
                    @endif
                </div>

                <!-- Payment Details -->
                <div class="bg-[#e0e0e0] rounded-3xl p-4 text-sm w-full">
                    <p class="font-medium mb-2">Payment Method 
                        <span class="float-right font-normal">{{ $pickup->packetDetail->payment->method ?? '-' }}</span>
                    </p>
                    <hr class="bg-black h-[2px]">
                    @if($pickup && $pickup->packetDetail && $pickup->packetDetail->payment)
                        <div class="mt-2 pt-2 space-y-1">
                            <div class="flex justify-between">
                                <span>Shipping Fee</span>
                                <span>Rp {{ number_format($pickup->packetDetail->payment->shipping_fee, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Service Fee</span>
                                <span>Rp {{ number_format($pickup->packetDetail->payment->service_fee, 0, ',', '.') }}</span>
                            </div>
                            <hr class="bg-black h-[2px]">
                            <div class="flex justify-between font-bold pt-2">
                                <span>Total</span>
                                <span>Rp {{ number_format($pickup->packetDetail->payment->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-500 italic mt-2">No payment data available.</p>
                    @endif
                </div>
            </div>
        @else
            <div class="h-full w-full">
                <div class="flex items-center w-full">
                    <a href="/home" class="text-3xl mr-2 cursor-pointer">&larr;</a>
                </div>
                <div class="w-full h-full justify-center items-center flex text-center py-10 text-gray-600 text-lg italic">
                    No orders have been placed yet.
                </div>
            </div>
        @endif
    </div>
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <script src="{{ asset('js/status.js') }}"></script>

@endsection