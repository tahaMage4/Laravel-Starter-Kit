<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex items-center justify-center min-h-screen p-6">
    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-[#161615] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-lg p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold mb-2">Create Account</h1>
                <p class="text-[#706f6c] dark:text-[#A1A09A] text-sm">Get started with your new account</p>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-sm text-green-800 dark:text-green-200 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium mb-2">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-4 py-2.5 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#eeeeec] transition-colors @error('name') border-red-500 dark:border-red-500 @enderror"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium mb-2">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-2.5 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#eeeeec] transition-colors @error('email') border-red-500 dark:border-red-500 @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium mb-2">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-2.5 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#eeeeec] transition-colors @error('password') border-red-500 dark:border-red-500 @enderror"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium mb-2">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full px-4 py-2.5 bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#eeeeec] transition-colors"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full px-5 py-2.5 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded-sm text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors"
                >
                    Register
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-[#f53003] dark:text-[#FF4433] font-medium hover:underline">
                        Log in
                    </a>
                </p>
            </div>

            @if (config('services.google.client_id') || config('services.facebook.client_id') || config('services.slack.client_id'))
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-[#e3e3e0] dark:border-[#3E3E3A]"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-2 bg-white dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A]">Or continue with</span>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @if (config('services.google.client_id'))
                            <a href="{{ route('social.redirect', 'google') }}" class="flex items-center justify-center px-4 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm font-medium hover:border-[#1b1b18] dark:hover:border-[#eeeeec] transition-colors">
                                Google
                            </a>
                        @endif
                        @if (config('services.facebook.client_id'))
                            <a href="{{ route('social.redirect', 'facebook') }}" class="flex items-center justify-center px-4 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm font-medium hover:border-[#1b1b18] dark:hover:border-[#eeeeec] transition-colors">
                                Facebook
                            </a>
                        @endif
                        @if (config('services.slack.client_id'))
                            <a href="{{ route('social.redirect', 'slack') }}" class="flex items-center justify-center px-4 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm font-medium hover:border-[#1b1b18] dark:hover:border-[#eeeeec] transition-colors">
                                Slack
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
