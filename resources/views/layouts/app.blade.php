<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NEXSHOP') }}</title>
        <meta name="description" content="{{ config('app.name', 'NEXSHOP') }} — quality products, fast delivery, secure checkout.">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak]{display:none!important}</style>
    </head>
    <body class="font-sans antialiased">
        <a href="#main" class="skip-link">Skip to content</a>

        <div class="flex min-h-screen flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-slate-200 bg-white">
                    <div class="container-page py-8 sm:py-10">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main id="main" class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="container-page py-14">
                    <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-4">
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                                <x-application-logo class="h-9 w-9" />
                                <span class="text-lg font-extrabold tracking-tight text-slate-900">{{ config('app.name', 'NEXSHOP') }}</span>
                            </a>
                            <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-500">
                                Everything you need, delivered fast. Quality products, transparent pricing and reliable shipping — all in one place.
                            </p>
                            <div class="mt-6 flex items-center gap-2">
                                <span class="chip">Secure checkout</span>
                                <span class="chip">Free returns</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-8">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Shop</h4>
                                <ul class="mt-4 space-y-2.5 text-sm">
                                    <li><a href="{{ route('products.index') }}" class="text-slate-500 transition hover:text-slate-900">All products</a></li>
                                    <li><a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="text-slate-500 transition hover:text-slate-900">Deals</a></li>
                                    <li><a href="{{ route('home') }}#categories" class="text-slate-500 transition hover:text-slate-900">Categories</a></li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Account</h4>
                                <ul class="mt-4 space-y-2.5 text-sm">
                                    @auth
                                        <li><a href="{{ route('dashboard') }}" class="text-slate-500 transition hover:text-slate-900">Dashboard</a></li>
                                        <li><a href="{{ route('orders.index') }}" class="text-slate-500 transition hover:text-slate-900">Orders</a></li>
                                        <li><a href="{{ route('profile.edit') }}" class="text-slate-500 transition hover:text-slate-900">Settings</a></li>
                                    @else
                                        <li><a href="{{ route('login') }}" class="text-slate-500 transition hover:text-slate-900">Sign in</a></li>
                                        <li><a href="{{ route('register') }}" class="text-slate-500 transition hover:text-slate-900">Create account</a></li>
                                    @endauth
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Support</h4>
                                <ul class="mt-4 space-y-2.5 text-sm">
                                    <li><a href="#" class="text-slate-500 transition hover:text-slate-900">Help center</a></li>
                                    <li><a href="#" class="text-slate-500 transition hover:text-slate-900">Shipping</a></li>
                                    <li><a href="#" class="text-slate-500 transition hover:text-slate-900">Privacy</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-8 sm:flex-row">
                        <p class="text-sm text-slate-500">&copy; {{ date('Y') }} {{ config('app.name', 'NEXSHOP') }}. All rights reserved.</p>
                        <div class="flex items-center gap-3 text-xs font-semibold text-slate-400">
                            <span class="rounded border border-slate-200 px-2 py-1">VISA</span>
                            <span class="rounded border border-slate-200 px-2 py-1">MASTERCARD</span>
                            <span class="rounded border border-slate-200 px-2 py-1">PAYPAL</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        {{-- Flash toasts --}}
        @if(session('success') || session('error') || session('status'))
            <div class="pointer-events-none fixed inset-x-0 bottom-0 z-[90] flex flex-col items-center gap-3 p-4 sm:items-end sm:p-6">
                @if(session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-4 opacity-0"
                         x-transition:leave="transition ease-in duration-200" x-transition:leave-end="translate-y-4 opacity-0"
                         class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border border-emerald-200 bg-white p-4 shadow-xl">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                            <x-icon name="check" class="h-5 w-5" />
                        </span>
                        <p class="pt-1.5 text-sm font-medium text-slate-700">{{ session('success') }}</p>
                        <button @click="show = false" class="ml-auto text-slate-400 hover:text-slate-600" aria-label="Dismiss">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-4 opacity-0"
                         x-transition:leave="transition ease-in duration-200" x-transition:leave-end="translate-y-4 opacity-0"
                         class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border border-rose-200 bg-white p-4 shadow-xl">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                            <x-icon name="exclamation-triangle" class="h-5 w-5" />
                        </span>
                        <p class="pt-1.5 text-sm font-medium text-slate-700">{{ session('error') }}</p>
                        <button @click="show = false" class="ml-auto text-slate-400 hover:text-slate-600" aria-label="Dismiss">&times;</button>
                    </div>
                @endif

                @if(session('status'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-4 opacity-0"
                         x-transition:leave="transition ease-in duration-200" x-transition:leave-end="translate-y-4 opacity-0"
                         class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border border-sky-200 bg-white p-4 shadow-xl">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-600">
                            <x-icon name="information-circle" class="h-5 w-5" />
                        </span>
                        <p class="pt-1.5 text-sm font-medium text-slate-700">{{ session('status') }}</p>
                        <button @click="show = false" class="ml-auto text-slate-400 hover:text-slate-600" aria-label="Dismiss">&times;</button>
                    </div>
                @endif
            </div>
        @endif
    </body>
</html>
