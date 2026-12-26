<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-sky-200">
            
            <div class="mb-6 text-center">
                <a href="/" class="flex flex-col items-center">
                    <img src="{{ asset('images/logo-del.jpg') }}" alt="Logo Institut Teknologi Del" class="w-32 h-32 object-contain rounded-full shadow-lg mb-4">
                    <span class="text-3xl font-bold text-blue-800 drop-shadow-md">Management Laundry Del</span>
                </a>
                <p class="text-blue-700 mt-2 text-lg">Sistem Informasi Pengelolaan Laundry</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-xl">
                {{ $slot }}
            </div>

            <div class="mt-8 text-blue-800 text-sm opacity-80">
                &copy; 2025 Laundry Del Team. All rights reserved.
            </div>
        </div>
    </body>
</html>