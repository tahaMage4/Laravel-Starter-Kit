<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen">
    <nav class="bg-white dark:bg-[#161615] shadow-[inset_0px_-1px_0px_0px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_-1px_0px_0px_#fffaed2d]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold">{{ config('app.name') }}</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-1.5 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm font-medium hover:border-[#1b1b18] dark:hover:border-[#eeeeec] transition-colors"
                        >
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-sm text-green-800 dark:text-green-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-[#161615] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-lg p-8">
            <h2 class="text-2xl font-semibold mb-4">Welcome to Your Dashboard!</h2>
            <p class="text-[#706f6c] dark:text-[#A1A09A] mb-6">
                You're logged in and your email is verified. This is your protected dashboard area.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-medium">Profile</h3>
                        <svg class="w-5 h-5 text-[#f53003] dark:text-[#FF4433]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ auth()->user()->email }}</p>
                </div>

                <div class="p-6 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-medium">Account Status</h3>
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Email Verified</p>
                </div>

                <div class="p-6 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-medium">Member Since</h3>
                        <svg class="w-5 h-5 text-[#f53003] dark:text-[#FF4433]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <div class="mt-8 p-6 bg-[#fff2f2] dark:bg-[#1D0002] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm">
                <h3 class="font-medium mb-2">Getting Started</h3>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-4">
                    Your authentication system is fully set up and working! Here's what you have:
                </p>
                <ul class="space-y-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-[#f53003] dark:text-[#FF4433] mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        User registration with email verification
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-[#f53003] dark:text-[#FF4433] mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Session-based authentication for web
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-[#f53003] dark:text-[#FF4433] mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Token-based authentication for API (Sanctum)
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-[#f53003] dark:text-[#FF4433] mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Social authentication (Google, Facebook, Slack)
                    </li>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>
