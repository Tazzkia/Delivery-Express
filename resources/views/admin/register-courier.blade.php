<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  @vite('resources/css/app.css')
  <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body>
<div class="flex min-h-screen bg-gray-200 font-sans"
     x-data="{
    openModal: {{ session('form_error') === 'register' ? 'true' : 'false' }},
    editModalOpen: {{ session('form_error') === 'edit' ? 'true' : 'false' }},
    selectedCourier: {{ session('form_error') === 'edit' ? json_encode([
        'id' => old('id'),
        'name' => old('name'),
        'email' => old('email'),
        'phone' => old('phone'),
    ]) : 'null' }}
}"


     @keydown.escape.window="openModal = false">

  {{-- Sidebar --}}
  @include('admin.partials.sidebar')

  {{-- Content --}}
  <div class="flex-1 p-6">

    {{-- Navbar --}}
    @include('admin.partials.navbar')

    {{-- Title --}}
    <h1 class="text-2xl font-bold mb-4">Daftar Kurir Terdaftar</h1>

    {{-- Button Tambah Kurir --}}
    <a href="#"
       @click.prevent="openModal = true"
       class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
       id="openRegisterModal">
       + Tambah Kurir
    </a>

    {{-- MODAL: Tambah Kurir --}}
    <div
      x-show="openModal"
      x-transition
      x-cloak
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
      id="registerModal"
      @click.self="() => {}"
    >
      <div class="relative w-full max-w-lg bg-white rounded-lg shadow-lg p-6">
        <button
  @click="openModal = false; window.location.href = window.location.pathname"
  id="closeModal"
  class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-2xl"
>
  &times;
</button>


        {{-- Modal Register Content --}}
        @include('admin.layouts.register')
      </div>
    </div>

    {{-- MODAL: Edit Kurir --}}
    <div x-show="editModalOpen"
         x-transition
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
      <div class="relative w-full max-w-lg bg-white rounded-lg shadow-lg p-6">
        <button
  @click="editModalOpen = false; window.location.href = window.location.pathname"
  class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-2xl"
>
  &times;
</button>


        {{-- Modal Edit Content --}}
        <div class="mt-2" x-show="selectedCourier">
          <h2 class="text-xl font-semibold mb-4">Edit Kurir</h2>
          @if ($errors->any() && session('form_error') === 'edit')
  <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded">
    <ul class="list-disc list-inside text-sm">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif


          <form :action="'/admin/courier/update/' + selectedCourier.id" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
              <label class="block mb-1">Nama</label>
              <input type="text" name="name" class="w-full border rounded p-2"
                     x-model="selectedCourier.name" required>
            </div>

            <div class="mb-4">
              <label class="block mb-1">Email</label>
              <input type="email" name="email" class="w-full border rounded p-2"
                     x-model="selectedCourier.email" required>
            </div>

            <div class="mb-4">
              <label class="block mb-1">Telepon</label>
              <input type="text" name="phone" class="w-full border rounded p-2"
                     x-model="selectedCourier.phone" required>
            </div>

            <div class="flex justify-end gap-2">
              <button type="button"
        @click="openModal = false; window.location.href = window.location.pathname"
        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">
  Batal
</button>


              <button type="submit"
                      class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Simpan Perubahan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- TABEL KURIR --}}
    <table class="min-w-full bg-white rounded shadow mt-4">
      <thead class="bg-gray-100 text-left">
        <tr>
          <th class="py-2 px-4">No.</th>
          <th class="py-2 px-4">Nama Kurir</th>
          <th class="py-2 px-4">Email</th>
          <th class="py-2 px-4">Telepon</th>
          <th class="py-2 px-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($couriers as $index => $courier)
          <tr class="border-t">
            <td class="py-2 px-4">{{ $index + 1 }}</td>
            <td class="py-2 px-4">{{ $courier->name }}</td>
            <td class="py-2 px-4">{{ $courier->email }}</td>
            <td class="py-2 px-4">{{ $courier->phone ?? '-' }}</td>
            <td class="py-2 px-4 flex gap-2">
              {{-- Button Edit --}}
              <button
                @click.prevent="editModalOpen = true; selectedCourier = {{ $courier->toJson() }}"
                class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                Edit
              </button>

              {{-- Button Delete --}}
              <form action="{{ route('admin.courier.delete', $courier->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus kurir ini?')"
                    style="display: inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                  Delete
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-gray-500 py-4">Tidak ada kurir terdaftar.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

  </div>
</div>
</body>
</html>
