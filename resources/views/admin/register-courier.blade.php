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

      {{-- Title --}}
      <h1 class="text-2xl font-bold mb-4">Daftar Kurir Terdaftar</h1>

      {{-- Button Tambah Kurir --}}
      <a href="#"
         @click.prevent="openModal = true"
         class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
         + Tambah Kurir
      </a>

      {{-- Modal Tambah Kurir --}}
      <div x-show="openModal"
           x-transition
           x-cloak
           class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">

        {{-- Modal Box --}}
        <div class="relative w-full max-w-lg bg-white rounded-lg shadow-lg p-6">

          {{-- Close Button --}}
          <button @click="openModal = false"
                  class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-2xl"
                  aria-label="Close">
            &times;
          </button>

          {{-- Modal Content --}}
          <div class="mt-2">
            @if(session('success'))
              <div class="mb-4 text-green-600 font-semibold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
              <div class="mb-4 text-red-600 font-semibold">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.store-courier') }}">
              @csrf
              <input type="hidden" name="role" value="courier">

              <div class="bg-gray-300 p-8 rounded-lg w-[600px] mx-auto flex flex-col items-center">
                <h2 class="text-center text-2xl font-semibold mb-4">COURIER REGISTER</h2>
                <hr class="mb-4 w-full bg-black h-[2px]">

                <div class="w-[400px] p-6 gap-4 flex flex-col rounded bg-neutral-400">

                  {{-- Name --}}
                  <div class="w-full border-b border-black">
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Name"
                           class="w-full p-2 border-none bg-transparent rounded">
                  </div>
                  @error('name')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                  @enderror

                  {{-- Email --}}
                  <div class="w-full border-b border-black">
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="Email"
                           class="w-full p-2 border-none bg-transparent rounded">
                  </div>
                  @error('email')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                  @enderror

                  {{-- Phone --}}
                  <div class="w-full border-b border-black">
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           required
                           placeholder="Phone Number (08xxxxxxxxxx)"
                           class="w-full p-2 border-none bg-transparent rounded">
                  </div>
                  @error('phone')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                  @enderror

                  {{-- Password --}}
                  <div class="w-full border-b border-black">
                    <input type="password"
                           name="password"
                           required
                           placeholder="Password"
                           class="w-full p-2 border-none bg-transparent rounded">
                  </div>
                  @error('password')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                  @enderror

                  {{-- Confirm Password --}}
                  <div class="w-full border-b border-black">
                    <input type="password"
                           name="password_confirmation"
                           required
                           placeholder="Confirm Password"
                           class="w-full p-2 border-none bg-transparent rounded">
                  </div>

                  {{-- Submit Button --}}
                  <button type="submit"
                          class="w-full bg-gray-300 mt-4 py-2 rounded hover:bg-gray-400 transition">
                    Confirm Register
                  </button>

                </div>
              </div>
            </form>
          </div>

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
