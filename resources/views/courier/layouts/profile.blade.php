<div x-data="{ open: false }" class="bg-gray-300 p-6 rounded shadow w-full max-w-2xl ">
  <h3 class="font-bold text-lg mb-4">COURIER PROFILE</h3>

  @if(session('success'))
    <div class="mb-4 text-green-600 font-semibold">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="mb-4 text-red-600 font-semibold">{{ session('error') }}</div>
  @endif

  <div class="space-y-4">
    <div>
      <label class="block text-sm font-bold text-gray-700 mb-1">Username</label>
      <div>{{ Auth::user()->profile->username ?? '-' }}</div>
    </div>
    <div>
      <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
      <div>{{ Auth::user()->email }}</div>
    </div>
    <div>
      <label class="block text-sm font-bold text-gray-700 mb-1">Phone</label>
      <div>{{ Auth::user()->phone }}</div>
    </div>
    <div>
      <label class="block text-sm font-bold text-gray-700 mb-1">Role</label>
      <div>{{ Auth::user()->profile->role ?? '-' }}</div>
    </div>
    <div class="text-right">
      <button type="button" @click="open = true" class="bg-white font-bold px-6 py-2 shadow rounded">EDIT</button>
    </div>
  </div>

  {{-- Modal Overlay --}}
  <div x-show="open" class="fixed inset-0 bg-black bg-opacity-50 z-40" @click="open = false"></div>

  {{-- Modal Popup --}}
  <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded shadow w-full max-w-md relative">
      <h3 class="text-lg font-bold mb-4">Edit Profile</h3>

      <form method="POST" action="{{ route('courier.profile.update') }}" class="space-y-4">
        @csrf

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-1">Username</label>
          <input type="text" name="username" value="{{ old('username', Auth::user()->profile->username) }}" class="w-full px-4 py-2 border border-gray-300 rounded bg-gray-100" />
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
          <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="w-full px-4 py-2 border border-gray-300 rounded bg-gray-100" />
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number</label>
          <input type="text" name="phone_number" value="{{ old('phone_number', Auth::user()->phone) }}" class="w-full px-4 py-2 border border-gray-300 rounded bg-gray-100" />
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-1">Old Password (optional)</label>
          <input type="password" name="old_password" class="w-full px-4 py-2 border border-gray-300 rounded bg-gray-100" />
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-1">New Password (optional)</label>
          <input type="password" name="new_password" class="w-full px-4 py-2 border border-gray-300 rounded bg-gray-100" />
        </div>

        <div class="flex justify-end space-x-4 mt-4">
          <button type="button" @click="open = false" class="text-sm text-gray-500 hover:underline">Cancel</button>
          <button type="submit" class="bg-orange-400 text-white font-bold px-6 py-2 rounded shadow">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
