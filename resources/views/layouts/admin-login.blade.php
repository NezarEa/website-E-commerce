<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NEXSHOP') }} · Admin</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak]{display:none!important;}</style>
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-slate-950 px-4 py-10">
            <div class="pointer-events-none absolute -top-24 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-brand-600/30 blur-3xl"></div>

            <div class="relative w-full max-w-md">
                <div class="mb-6 flex flex-col items-center text-center">
                    <x-application-logo class="h-11 w-11" />
                    <h1 class="mt-4 font-jakarta text-xl font-extrabold text-white">Admin access</h1>
                    <p class="mt-1 text-sm text-slate-400">{{ config('app.name', 'NEXSHOP') }} control panel</p>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white p-6 shadow-2xl sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-slate-500">
                    <a href="{{ route('home') }}" class="transition hover:text-slate-300">← Back to store</a>
                </p>
            </div>
        </div>
    </body>
</html>
