<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Planner</title>

    <!-- Fonts and Tailwind -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,600,700" rel="stylesheet" />
    {{-- <script src="https://cdn.tailwindcss.com/4.0.0"></script> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @extends('layouts.app')
    <!-- Vite runtime reference and small inline font style removed. Use compiled assets and Tailwind utilities. -->
</head>

<body class="bg-white text-gray-800 dark:bg-gray-900 dark:text-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="w-full px-6 py-4 shadow-md bg-white dark:bg-gray-800 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-indigo-600">Event Planner</h1>
        @if (Route::has('login'))
            <nav class="space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 transition">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- Hero Section -->
    <main class="flex-1 flex items-center justify-center p-10">
        <div class="max-w-3xl text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-6">
                Plan Your Events Seamlessly
            </h2>
            <p class="text-lg mb-8">
                Manage guest lists, schedules, and vendors — all from one powerful platform.
            </p>
            <div class="space-x-4">
                @guest
                    <a href="{{ route('register') }}"
                        class="px-6 py-3 bg-indigo-600 text-white text-lg rounded hover:bg-indigo-700 transition">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-gray-200 text-gray-800 text-lg rounded hover:bg-gray-300 transition">
                        Already a user?
                    </a>
                @endguest
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-4 text-sm text-gray-500 dark:text-gray-400">
        © {{ date('Y') }} Event Planner. All rights reserved.
    </footer>

</body>

</html>
