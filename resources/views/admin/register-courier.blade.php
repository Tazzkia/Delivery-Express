<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  @vite('resources/css/app.css')
  <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body>
  <div class="flex min-h-screen bg-gray-200 font-sans">

    {{-- Sidebar --}}
    @include('admin.partials.sidebar')

    {{-- Content --}}
    <div class="flex-1 p-6" x-data="{ openModal: false }">

      {{-- Navbar --}}
      @include('admin.partials.navbar')

      {{-- Judul --}}
      <h1 class="text-2xl font-bold mb-4">Daftar Kurir Terdaftar</h1>

      {{-- Button Tambah Kurir --}}
      <button
        @click="openModal = true"
        class="mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        + Tambah Kurir
      </button>

      {{-- Modal Tambah Kurir --}}
      <div
        x-show="openModal"
        x-transition
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-cloak
      >
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg relative">
          {{-- Tombol Close --}}
          <button
            @click="openModal = false"
            class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-xl">
            &times;
          </button>

          {{-- Include Form --}}
          @include('admin.layouts.register')
        </div>
      </div>

      {{-- Tabel Kurir --}}
      <table class="min-w-full bg-white rounded shadow mt-4">
        <thead>
          <tr class="bg-gray-100 text-left">
            <th class="py-2 px-4">#</th>
            <th class="py-2 px-4">Nama Kurir</th>
            <th class="py-2 px-4">Email</th>
            <th class="py-2 px-4">Telepon</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($couriers as $index => $courier)
            <tr class="border-t">
              <td class="py-2 px-4">{{ $index + 1 }}</td>
              <td class="py-2 px-4">{{ $courier->name }}</td>
              <td class="py-2 px-4">{{ $courier->email }}</td>
              <td class="py-2 px-4">{{ $courier->phone ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="py-4 px-4 text-center text-gray-500">
                Tidak ada kurir terdaftar.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

    </div>
  </div>
</body>
</html>
