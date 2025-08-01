@extends('home')

@section('layout')
    <script src="https://unpkg.com/alpinejs" defer></script>
    <div class="bg-[#f5f5f5] w-full mx-auto h-full p-6 rounded-3xl shadow-md" x-data="{ showDeleteModal: false }">
        <div class="flex items-center mb-6">
            <a href="/home" class="mr-2 text-3xl">&larr;</a>
            <h2 class="text-lg font-semibold">MY ACCOUNT</h2>
        </div>


        @if (session('status') === 'profile-updated')
            <div class="mb-4 text-green-600 text-sm">✅ Profile updated successfully!</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <!-- Username -->

            <div x-data="{ edit: false }">
                <label class="text-xs font-semibold block mb-1">USERNAME</label>
                <div class="flex items-center bg-[#e0e0e0] px-3 py-2 rounded">
                    <input name="username" type="text" :readonly="!edit" :class="edit ? 'bg-[#e0e0e0]' : 'bg-transparent'" value="{{ old('username', $user->profile->username ?? '') }}" class="w-full border-none focus:ring-0 text-sm" />
                    <svg @click="edit = true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </div>
            </div>

            <!-- Name -->
            <div x-data="{ edit: false }">
                <label class="text-xs font-semibold block mb-1">NAME</label>
                <div class="flex items-center bg-[#e0e0e0] px-3 py-2 rounded">
                    <input name="name" type="text" :readonly="!edit" :class="edit ? 'bg-[#e0e0e0]' : 'bg-transparent'" value="{{ old('name', $user->name) }}" class="w-full border-none focus:ring-0 text-sm" />
                    <svg @click="edit = true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </div>
            </div>

            <!-- Address -->
            <div x-data="{ edit: false }">
                <label class="text-xs font-semibold block mb-1">ADDRESS</label>
                <div class="flex items-center bg-[#e0e0e0] px-3 py-2 rounded">
                    <input name="address" type="text" :readonly="!edit" :class="edit ? 'bg-[#e0e0e0]' : 'bg-transparent'" value="{{ old('address', $user->profile->address ?? '') }}" class="w-full border-none focus:ring-0 text-sm" />
                    <svg @click="edit = true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </div>
            </div>

            <!-- Phone -->
            <div x-data="{ edit: false }">
                <label class="text-xs font-semibold block mb-1">PHONE NUMBER</label>
                <div class="flex items-center bg-[#e0e0e0] px-3 py-2 rounded">
                    <input name="phone" type="text" :readonly="!edit" :class="edit ? 'bg-[#e0e0e0]' : 'bg-transparent'" value="{{ old('phone', $user->phone) }}" class="w-full border-none focus:ring-0 text-sm" />
                    <svg @click="edit = true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="text-xs font-semibold block mb-1">EMAIL</label>
                <div class="flex items-center bg-[#e0e0e0] px-3 py-2 rounded">
                    <input type="email" value="{{ $user->email }}" readonly class="bg-transparent w-full text-sm border-none focus:ring-0" />
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row justify-start md:justify-between pt-5 gap-5">
                <button type="button" @click="showDeleteModal = true" class="flex justify-start items-center w-fit gap-1 text-sm bg-[#e0e0e0] px-4 py-2 rounded hover:bg-neutral-400">
                    🗑️ Delete Account
                </button>
                <button type="submit" class="bg-[#e0e0e0] px-6 py-2 text-sm items-start flex w-fit rounded hover:bg-neutral-400">Save</button>
            </div>
        </form>
        <!-- ✅ Modal Konfirmasi Delete -->
        <div x-show="showDeleteModal" x-cloak x-transition class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white p-6 rounded-lg w-full max-w-sm">
                <h2 class="text-lg font-semibold mb-4">Confirm Deletion</h2>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <label class="block mb-2 text-sm">Enter your password:</label>
                    <input type="password" name="password" required class="w-full mb-4 border px-3 py-2 rounded" />

                    <div class="flex justify-between">
                        <button type="button" @click="showDeleteModal = false" class="text-sm text-gray-600 hover:bg-neutral-400 w-20 rounded">Cancel</button>
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded text-sm">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
