<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NEXSHOP') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak]{display:none!important;}</style>
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            {{-- Brand panel --}}
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-slate-900 p-12 text-white lg:flex">
                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-600/40 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-indigo-500/20 blur-3xl"></div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <x-application-logo class="h-9 w-9" />
                    <span class="font-jakarta text-lg font-extrabold">{{ config('app.name', 'NEXSHOP') }}</span>
                </a>

                <div class="relative">
                    <h2 class="font-jakarta text-3xl font-extrabold leading-tight">Shopping made simple, secure and delightful.</h2>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-400">
                        Join thousands of happy customers. Track orders, save favourites and check out in seconds.
                    </p>

                    <ul class="mt-8 space-y-3">
                        @foreach(['Fast, tracked delivery on every order', 'Secure encrypted checkout', 'Free 30-day returns, no questions asked'] as $item)
                            <li class="flex items-center gap-3 text-sm text-slate-300">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400">
                                    <x-icon name="check" class="h-3.5 w-3.5" />
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="relative flex items-center gap-3 text-sm text-slate-400">
                    <div class="flex text-amber-400">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" /></svg>
                        @endfor
                    </div>
                    Rated 4.9/5 by 2,400+ customers
                </div>
            </aside>

            {{-- Form panel --}}
            <main class="flex min-h-screen flex-col justify-center bg-white px-4 py-10 sm:px-8 lg:px-16">
                <div class="mx-auto w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                        <x-application-logo class="h-9 w-9" />
                        <span class="font-jakarta text-lg font-extrabold text-slate-900">{{ config('app.name', 'NEXSHOP') }}</span>
                    </a>

                    {{ $slot }}

                    <div class="mt-8 flex items-center justify-center gap-3 text-xs text-slate-400">
                        <a href="{{ route('products.index') }}" class="transition hover:text-slate-600">Browse products</a>
                        <span>·</span>
                        <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
