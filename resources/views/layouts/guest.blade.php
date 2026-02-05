<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-gradient-to-b from-gray-50 via-white to-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="py-10">
                    <div class="flex items-center justify-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-3">
                            <x-application-logo class="h-10 w-auto" />
                            <span class="text-sm font-semibold text-gray-900">{{ config('app.name', 'Saneyo') }}</span>
                        </a>
                    </div>

                    <div class="mt-8 flex justify-center">
                        <div class="w-full max-w-md">
                            <div class="bg-white border border-gray-200 shadow-xl rounded-3xl p-6 sm:p-8">
                                {{ $slot }}
                            </div>

                            <div class="mt-6 text-center text-xs text-gray-500">
                                <a href="{{ route('products.index') }}" class="hover:text-gray-900">Browse products</a>
                                <span class="mx-2">·</span>
                                <a href="{{ route('home') }}" class="hover:text-gray-900">Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
