<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/alpinejs" defer></script>
    <title>Delivery Express</title>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-neutral-300 columns-2 w-full h-full flex justify-start items-center px-5 sm:px-10 py-5">
    <div class="columns-2 w-full h-full flex flex-col lg:flex-row items-start justify-start gap-5 lg:gap-0">
        <div class="bg-white columns-4 w-[100%] lg:w-[30%] h-fit lg:h-[850px] justify-between items-start flex lg:flex-col rounded-3xl py-5 lg:py-36 px-4 lg:px-10">
            <div class="w-full md:w-[50%] lg:w-full h-full flex flex-col justify-between gap-2">
                <button class="md:hidden bg-gray-300 w-[50%] h-12 flex justify-center items-center rounded-md hover:bg-gray-400" onclick="toggleMenu()">
                    ☰ Menu
                </button>

                <div id="navAtas" class="atas hidden md:flex md:flex-row md:flex-wrap lg:flex-col space-y-2 w-full lg:flex h-full justify-between">
                    <a class="bg-gray-300 sm:w-[30%] lg:w-full lg:h-16 h-10 lg:text-lg text-xs justify-center items-center flex hover:bg-gray-400" href="/pickup">PICKUP</a>
                    <a class="bg-gray-300 sm:w-[30%] lg:w-full lg:h-16 h-10 lg:text-lg text-xs justify-center items-center flex hover:bg-gray-400" href="/account">MY ACCOUNT</a>
                    <a class="bg-gray-300 sm:w-[30%] lg:w-full lg:h-16 h-10 lg:text-lg text-xs justify-center items-center flex hover:bg-gray-400" href="/order-detail">ORDER DETAIL</a>
                    <form method="POST" action="{{ route('logout') }}" class="sm:w-[30%] bg-gray-300 lg:w-full lg:h-16 h-10 lg:text-lg text-xs justify-center items-center flex hover:bg-gray-400">
                        @csrf
                        <button type="submit" class="bg-gray-300 lg:w-full lg:h-16 h-10 lg:text-lg text-xs justify-center items-center flex hover:bg-gray-400">
                            LOGOUT
                        </button>
                    </form>
                </div>
            </div>
            <div class="columns-2 bg-neutral-400 flex lg:hidden w-[60%] md:w-[40%] h-16 justify-star items-center">
                <div class="flex w-28 h-full justify-center items-center">
                    <img class="w-7 h-7 rounded-full items-center justify-center flex" src="img/assets/user.svg" alt="profile">
                </div>
                <div class="columns-3 w-full h-full justify-center items-start flex flex-col">
                    @php
                        $user = Auth::user();
                    @endphp

                    <div class="columns-3 w-full h-full justify-center items-start flex flex-col">
                        <p class="text-xs lg:text-md">{{ $user->profile->username }}</p>
                        <p class="text-xs lg:text-md">{{ $user->phone }}</p>
                        <p class="text-xs lg:text-md">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="columns-2 w-full h-full flex items-start justify-start flex-col">
            <div class="columns-1 w-full h-20 justify-end items-end hidden lg:flex">
                <div class="columns-2 bg-neutral-400 hidden lg:flex md:w-[50%] lg:w-[40%] xl:w-[30%] h-full justify-star items-center">
                    <div class="flex w-28 h-full justify-center items-center">
                        <img class="w-16 h-16 rounded-full items-center justify-center flex" src="img/assets/user.svg" alt="profile">
                    </div>
                    <div class="columns-3 w-full h-full justify-center items-start flex flex-col">
                        @php
                            $user = Auth::user();
                        @endphp

                        <div class="columns-3 w-full h-full justify-center items-start flex flex-col">
                            <p class="text-md">{{ $user->profile->username }}</p>
                            <p class="text-md">{{ $user->phone }}</p>
                            <p class="text-md">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="columns-4 w-full h-[90%] justify-center items-center flex lg:p-5">
                 @hasSection('layout')
                    @yield('layout')
                @else
                    <img class="w-[700px] h-[700px] items-center justify-center flex" src="img/assets/logo.svg" alt="profile">
                @endif
            </div>
        </div>
    </div>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>
