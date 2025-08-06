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
  @include('admin.partials.sidebar')

  <!-- Content -->
  <div class="flex-1 p-6">
    <!-- Navbar -->
    @include('admin.partials.navbar')

    <!-- Edit Profile Form -->

        {{-- @include('admin.layouts.register') --}}

  </div>
</div>

