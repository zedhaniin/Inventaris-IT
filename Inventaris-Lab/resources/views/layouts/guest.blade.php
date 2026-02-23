<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Inventaris-IT') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-lany-black text-gray-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 hero-gradient">

            {{-- Logo / Branding --}}
            <div class="mb-2">
                <a href="/" class="flex flex-col items-center group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-lany-blue to-lany-blue-accent flex items-center justify-center shadow-lg group-hover:shadow-lany-blue/30 transition-shadow duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <span class="mt-3 text-xl font-bold gradient-text">INVENTARIS-IT</span>
                </a>
            </div>

            {{-- Auth Card --}}
            <div class="w-full sm:max-w-md mt-4 px-6 py-6 glass-card glow-border">
                {{ $slot }}
            </div>

            {{-- Back to home --}}
            <div class="mt-6">
                <a href="/" class="text-sm text-gray-500 hover:text-lany-blue-accent transition-colors">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </body>
</html>
