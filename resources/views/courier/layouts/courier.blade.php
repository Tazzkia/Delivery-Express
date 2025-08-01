<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Courier</title>
  @vite('resources/css/app.css')
</head>
<div class="flex h-screen bg-gray-200 font-sans">
  <!-- Sidebar -->
  @include('admin.partials.sidebar')

  <!-- Content -->
  <div class="flex-1 p-6">
    <!-- Navbar -->

    @include('admin.partials.navbar')

    <!-- Content -->
    <div class="w-full p-8 bg-gray-300 rounded-lg shadow overflow-x-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">PICKUP OF GOODS</h1>

        <div class="flex flex-col md:flex-row gap-6">

            @if (!$pickup || $pickup->shipping_status === 'Done')
                <div class="w-full bg-white p-8 rounded-lg shadow text-center">
                    <span class="text-gray-600 text-lg italic">No orders at the moment.</span>
                </div>
            @else
                <div class="flex-grow">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        @if ($pickup && $sender)
                        <!-- SENDER -->
                        <div class="bg-white p-4 rounded-lg shadow">
                            <h2 class="font-bold text-gray-500 mb-2">SENDER</h2>
                            <p class="font-semibold text-gray-800">{{ $sender->name }}</p>
                            <p class="text-gray-600">{{ $sender->phone}}</p>
                            <p class="text-gray-600">{{ $sender->profile->address ?? 'Belum ada alamat' }}</p>
                        </div>

                        <!-- RECIPIENT -->
                        <div class="bg-white p-4 rounded-lg shadow">
                            <h2 class="font-bold text-gray-500 mb-2">RECIPIENT</h2>
                            <p class="font-semibold text-gray-800">{{ $pickup->recipient_name }}</p>
                            <p class="text-gray-600">{{ $pickup->recipient_phone }}</p>
                            <p class="text-gray-600">{{ $pickup->recipient_address }}</p>
                        </div>
                        @else
                            <p class="text-gray-700">No pickup data available.</p>
                        @endif
                    </div>


                    <div class="flex items-center gap-4">
                        <div class="w-1/2 justify-between flex items-center gap-2 bg-white p-4 rounded-lg shadow">
                            <div>
                                <p class="text-xs font-bold text-gray-500">PAYMENT</p>
                                @if ($pickup->packetDetail && $pickup->packetDetail->payment)
                                    <p class="font-bold text-gray-800">{{ $pickup->packetDetail->payment->method ?? '-' }}</p>
                                    <p class="text-sm font-semibold text-gray-700">
                                        Rp {{ number_format($pickup->packetDetail->payment->total ?? 0, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-sm font-semibold text-gray-700">Payment is not yet available</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('pickup.updateStatus', $pickup->id) }}">
                                @csrf
                                {{-- <div class="bg-white p-4 rounded-lg shadow flex-grow text-center">
                                    <button type="submit" class="font-bold text-gray-600 tracking-wider">ACCEPTED</button>
                                </div> --}}
                                @if (!$pickup->isStatusFinal())
                                    <input type="hidden" name="shipping_status" value="{{ $pickup->nextStatus() }}">
                                    <button type="submit"
                                        class="bg-blue-500 text-white font-bold py-2 px-4 rounded shadow hover:bg-blue-600">
                                        {{ $pickup->statusLabel() }}
                                    </button>
                                @else
                                    <button type="button" disabled
                                        class="bg-gray-400 text-white font-bold py-2 px-4 rounded shadow cursor-not-allowed">
                                        {{ $pickup->statusLabel() }}
                                    </button>
                                @endif
                            </form>
                        </div>

                    </div>
                </div>

                <div class="w-full md:w-1/3 bg-gray-300 p-4 rounded-lg">
                    <h2 class="font-bold text-gray-800 mb-4 text-center">ORDER DETAIL</h2>
                    <div class="space-y-3">
                        <div class="bg-gray-600 text-white p-3 rounded-md">
                            <p><span class="font-semibold">Item Type: </span>{{ $pickup->packetDetail->item_type ?? '-' }}</p>
                        </div>
                        <div class="bg-gray-600 text-white p-3 rounded-md">
                            <p><span class="font-semibold">Item Name: </span>{{ $pickup->packetDetail->item_name ?? '-' }}</p>
                        </div>
                        <div class="bg-gray-600 text-white p-3 rounded-md">
                            <p><span class="font-semibold">Package Amount: </span> {{ number_format($pickup->packetDetail->amount ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-gray-600 text-white p-3 rounded-md">
                            <p><span class="font-semibold">Type Of Service: </span>{{ $pickup->packetDetail->service_type ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>






