<div class="min-h-screen flex justify-start items-start">
    @if(session('success'))
        <div class="mb-4 text-green-600 font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 text-red-600 font-semibold">{{ session('error') }}</div>
    @endif
    <form method="POST" action="{{ route('admin.store-courier') }}">
        @csrf
        <div class="bg-gray-300 p-8 rounded-lg w-[600px] flex flex-col items-center">
            <input type="hidden" name="role" value="courier">
            <h2 class="text-center text-2xl font-semibold mb-2">COURIER REGISTER</h2>
            <hr class="mb-4 w-full bg-black h-[2px]">

            <div class="w-[400px] p-8 gap-3 flex flex-col rounded bg-neutral-400">
                <!-- Name -->
                <div class="w-full border-b border-black">
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Name"
                        class="w-full p-2 border-none bg-transparent rounded">
                </div>
                @error('name')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Email -->
                <div class="w-full border-b border-black">
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email"
                        class="w-full p-2 border-none bg-transparent rounded">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Phone -->
                <div class="w-full border-b border-black">
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Phone Number (08xxxxxxxxxx)"
                        class="w-full p-2 border-none bg-transparent rounded">
                </div>
                @error('phone')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Password -->
                <div class="w-full border-b border-black">
                    <input type="password" name="password" required placeholder="Password"
                        class="w-full p-2 border-none bg-transparent rounded">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Confirm Password -->
                <div class="w-full border-b border-black">
                    <input type="password" name="password_confirmation" required placeholder="Confirm Password"
                        class="w-full p-2 border-none bg-transparent rounded">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-gray-300 mt-4 py-2 rounded hover:bg-gray-400 transition">Confirm Register</button>
            </div>
        </div>
    </form>
</div>