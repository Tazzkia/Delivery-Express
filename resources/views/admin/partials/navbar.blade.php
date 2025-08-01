@php
    $role = Auth::user()->profile->role;
@endphp

<div class="flex space-x-4 mb-6">
  {{-- Tombol Profile --}}
  <a href="{{ $role === 'admin' ? '/admin' : '/courier' }}">
    <button class="{{ Request::is(ltrim($role === 'admin' ? 'admin' : 'courier')) ? 'bg-white font-bold' : 'bg-gray-100' }} px-4 py-2 shadow rounded-lg">
      PROFILE
    </button>
  </a>

  {{-- Tombol Khusus Role --}}
  @if ($role === 'courier')
    <a href="/courier/shipping">
      <button class="{{ Request::is('courier/shipping') ? 'bg-white font-bold' : 'bg-gray-100' }} px-4 py-2 shadow rounded-lg">
        COURIER
      </button>
    </a>
  @elseif ($role === 'admin')
    <a href="/admin/shipping">
      <button class="{{ Request::is('admin/shipping') ? 'bg-white font-bold' : 'bg-gray-100' }} px-4 py-2 shadow rounded-lg">
        SHIPPING DATA
      </button>
    </a>

    <a href="/admin/register-courier">
      <button class="{{ Request::is('admin/register-courier') ? 'bg-white font-bold' : 'bg-gray-100' }} px-4 py-2 shadow rounded-lg">
        REGISTER COURIER
      </button>
    </a>
  @endif

  {{-- Logout --}}
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="bg-gray-100 px-4 py-2 shadow rounded-lg">LOGOUT</button>
  </form>
</div>
