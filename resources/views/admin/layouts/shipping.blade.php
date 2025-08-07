<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  @vite('resources/css/app.css')
</head>
<body>
<div class="flex min-h-screen bg-gray-200 font-sans">
  <!-- Sidebar -->
  @include('admin.partials.sidebar')

  <!-- Content -->
  <div class="flex-1 p-6">
    <!-- Navbar -->
    @include('admin.partials.navbar')
  <!-- Search Bar -->
  <form method="GET" action="{{ route('admin.shipping') }}" class="flex mb-4">
    <input
      type="text"
      name="search"
      value="{{ request('search') }}"
      placeholder="SEARCH FOR ORDER NUMBER"
      class="w-full max-w-md px-4 py-2 border border-gray-400 rounded-l"
    />
    <button type="submit" class="px-6 py-2 bg-white border border-gray-400 border-l-0 rounded-r shadow">
      Cari
    </button>
  </form>


  <!-- Table -->
  @if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

  <div class="bg-gray-300 p-4 rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm border border-gray-400 bg-white">
      <thead class="bg-gray-100 text-left">
        <tr>
          <th class="border px-3 py-2">No.</th>
          <th class="border px-3 py-2">Date</th>
          <th class="border px-3 py-2">Order Number</th>
          <th class="border px-3 py-2">Sender's Name and Address</th>
          <th class="border px-3 py-2">Recipient's Name and Address</th>
          <th class="border px-3 py-2">Kurir</th>
          <th class="border px-3 py-2">Service</th>
          <th class="border px-3 py-2">Payment Status</th>
          <th class="border px-3 py-2">Shipping Status</th>
        </tr>
      </thead>
      <tbody>
  @foreach ($payments as $index => $payment)
    <tr>
      <td class="border px-3 py-2">{{ $index + 1 }}.</td>
      <td class="border px-3 py-2">{{ \Carbon\Carbon::parse($payment->created_at)->format('d/m/y') }}</td>
      <td class="border px-3 py-2">{{ $payment->order_number }}</td>
      <td class="border px-3 py-2">
        {{ $payment->packetDetail->pickup->user->profile->username ?? '-' }}<br>
        ({{ $payment->packetDetail->pickup->user->profile->address ?? '-' }})
        </td>

      <td class="border px-3 py-2">
  {{ $payment->packetDetail->pickup->recipient_name ?? '-' }}<br>
  ({{ $payment->packetDetail->pickup->recipient_address ?? '-' }})
</td>
<td class="border px-3 py-2">
  <form method="POST" action="{{ route('admin.updateCourier', $payment->id) }}">
  @csrf
  @method('PUT') <!-- Ini wajib agar route PUT bisa dipanggil -->
  <select name="courier" class="form-select">
      @foreach ($couriers as $courier)
          <option value="{{ $courier->user->id }}"
              @if ($payment->packetDetail->pickup->user_id === $courier->user->id) selected @endif>
              {{ $courier->user->name }}
          </option>
      @endforeach
  </select>
  <button type="submit" class="btn btn-primary">Update Kurir</button>
</form>

</td>

      <td class="border px-3 py-2">{{ $payment->packetDetail->service_type ?? '-' }}</td>
      <td class="border px-3 py-2">{{ strtoupper($payment->status) }}</td>
      <td class="border px-3 py-2">{{ strtoupper($payment->packetDetail->pickup->shipping_status ?? '-') }}</td>
    </tr>
  @endforeach
</tbody>
    </table>
  </div>
  </div>
</div>






