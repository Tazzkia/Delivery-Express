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
        <div class="columns-3 bg-neutral-400 w-[80%] h-[50%] justify-between items-center flex flex-col px-10 md:px-16 py-7">
            <div class="columns-2 w-[80%] h-auto justify-center items-center flex flex-col">
                <h1 class="text-2xl w-full text-center">LOGIN</h1>
                <hr class="w-[90%] bg-black h-[2px]">
            </div>
            <button
                @click="loginModal = true"
            <button
                @click="loginModal = true"
                class="columns-2 bg-gray-300 w-full h-16 justify-center items-center flex">
                EMAIL
            </button>


            <div class="columns-2 w-full justify-center items-center flex flex-col">
                <p class="text-center">Don't Have an Account?</p>
                <a href="#" @click.prevent="registerModal = true" class="text-red-500 text-center">Register Now</a>
            </div>
        </div>
    </div>

    <!-- Modal LOGIN -->
    <div
    <div
        class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
        x-show="loginModal"
        x-transition
        x-cloak
    >
        <div class="bg-white p-8 rounded-lg w-[400px] relative">
            <button class="absolute top-2 right-2 text-xl" @click="loginModal = false">✕</button>
            <h2 class="text-center text-2xl">LOGIN</h2>
            <hr class="mb-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required autofocus
                    placeholder="Email"
                    class="w-full mb-3 p-2 border border-gray-300 rounded">
                @error('email')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror
                <div class="relative w-full">
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Password"
                        class="w-full px-4 py-2 border border-gray-300 rounded"
                    >
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-gray-300 mt-4 py-2 rounded">LOGIN</button>
            </form>
        </div>
    </div>

    <!-- Modal REGISTER -->
    <div
        class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
        x-show="registerModal"
        x-transition
        x-cloak
    >
        <form method="POST" action="{{ route('register') }}" >
            @csrf
            <input type="hidden" name="role" value="user">
            <div class="bg-white p-8 rounded-lg w-[400px] relative">
                <!-- Tombol kembali dan close -->
                <button class="absolute top-2 right-2 text-xl" @click="registerModal = false">✕</button>
                <h2 class="text-center text-2xl">REGISTER</h2>
                <hr class="mb-4">

                <!-- Name -->
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Name"
                    class="w-full mb-2 p-2 border border-gray-300 rounded">
                @error('name')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Phone -->
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Phone Number (08xxxxxxxxxx)"
                    class="w-full mb-2 p-2 border border-gray-300 rounded">
                @error('phone')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Email -->
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email"
                    class="w-full mb-2 p-2 border border-gray-300 rounded">
                @error('email')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Password -->
                <input type="password" name="password" required placeholder="Password"
                    class="w-full mb-2 p-2 border border-gray-300 rounded">
                @error('password')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror

                <!-- Confirm Password -->
                <input type="password" name="password_confirmation" required placeholder="Confirm Password"
                    class="w-full mb-4 p-2 border border-gray-300 rounded">
                    
                <button class="w-full bg-gray-300 mt-2 py-2 rounded">Confirm Register</button>
            </div>
        </form>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>

