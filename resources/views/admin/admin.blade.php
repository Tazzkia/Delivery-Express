<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Delivery Express</title>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-neutral-300 w-full h-screen flex justify-center items-center"
    x-data="{ loginModal: false, registerModal: false, showPassword: false }">
    <div class="bg-white columns-2 w-[60%] lg:w-[40%] h-[80%] justify-center items-center flex flex-col py-4">
        <img src="img/assets/logo.svg" alt="">
        <div class="columns-3 bg-neutral-400 w-[80%] h-[50%] justify-center items-center flex flex-col px-10 md:px-16 py-7 gap-5">
            <div class="columns-2 w-[80%] h-auto justify-center items-center flex flex-col">
                <h1 class="text-2xl w-full text-center">ADMIN & COURIER LOGIN</h1>
                <hr class="w-[90%] bg-black h-[2px]">
            </div>
            <button
                @click="loginModal = true"
                class="columns-2 bg-gray-300 w-full h-16 justify-center items-center flex">
                LOGIN
            </button>

            {{-- <button
                @click="registerModal = true"
                class="columns-2 bg-gray-300 w-full h-16 justify-center items-center flex">
                REGISTER
            </button> --}}
        </div>
    </div>

    <!-- Modal LOGIN -->
    <div
        class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
        x-show="loginModal"
        x-transition
        x-cloak
    >
        <form method="POST" action="{{ route('login.admin.submit') }}">
            @csrf
            <div class="bg-neutral-300 p-8 rounded-lg relative w-[600px] justify-center items-center flex flex-col">
                <!-- Tombol kembali dan close -->
                <button class="absolute top-2 right-2 text-xl" @click="loginModal = false">✕</button>
                <h2 class="text-center text-2xl">ADMIN & COURIER LOGIN</h2>
                <hr class="mb-4 w-full bg-black h-[2px]">

                <div class="w-[400px] justify-center items-center flex flex-col bg-neutral-400 p-8 gap-3">
                    <!-- Name -->
                    <div class="w-full border-b border-black">
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="Name"
                            class="w-full border-none p-2 bg-transparent">
                    </div>
                    @error('name')
                        <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                    @enderror

                    <!-- Password -->
                    <div class="w-full border-b border-black">
                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="Password"
                            class="w-full border-none p-2 bg-transparent"
                        >
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="w-full bg-gray-300 mt-4 py-2 rounded">LOGIN</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Modal REGISTER -->
    <div
        class="fixed inset-0 bg-black h-full bg-opacity-50 flex justify-center items-center z-50"
        x-show="registerModal"
        x-transition
        x-cloak
    >
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="bg-neutral-300 p-8 rounded-lg relative w-[600px] justify-center items-center flex flex-col">
                <input type="hidden" name="role" value="admin">
                <!-- Tombol kembali dan close -->
                <button class="absolute top-2 right-2 text-xl" @click="registerModal = false">✕</button>
                <h2 class="text-center text-2xl">ADMIN REGISTER</h2>
                <hr class="mb-4 w-full bg-black h-[2px]">

                <div class="w-[400px] justify-center items-center flex flex-col bg-neutral-400  p-8 gap-3">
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

                    <button type="submit" class="w-full bg-gray-300 mt-2 py-2 rounded">Confirm Register</button>
                </div>

            </div>
        </form>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>

