 <!-- Sidebar -->
  <div class="w-64 bg-white shadow-lg p-6 flex flex-col items-center">
    <div class="text-blue-600 text-2xl font-bold mb-4 text-center">
      {{-- DELIVERY <br><span class="text-sm text-blue-500 font-normal">express</span> --}}
      <img class="w-96 h-96 items-center justify-center flex" src="/img/assets/logo.svg" alt="logo">
    </div>
    <div class="w-24 h-24 bg-black rounded-full mb-2 flex items-center justify-center">
      <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 10a4 4 0 100-8 4 4 0 000 8zM2 18a8 8 0 1116 0H2z" />
      </svg>
    </div>
    <h2 class="font-bold mb-1">{{ $user->profile->username ?? '-' }}</h2>
    <p class="text-sm mb-1">{{ $user->email}}</p>
    <p class="text-sm">{{ $user->phone}}</p>
  </div>
