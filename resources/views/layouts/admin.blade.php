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

<body class="font-sans antialiased text-slate-900">
    @php
        $pageTitle = match (true) {
            request()->routeIs('admin.dashboard') => 'Dashboard',
            request()->routeIs('admin.users*') => 'Users',
            request()->routeIs('admin.products*') => 'Products',
            request()->routeIs('admin.orders*') => 'Orders',
            request()->routeIs('admin.activity-logs') => 'Activity logs',
            request()->routeIs('admin.settings') => 'Settings',
            default => 'Admin',
        };

        $navigation = [
            ['Main', [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'home'],
            ]],
            ['Catalog', [
                ['Products', 'admin.products', 'admin.products*', 'shopping-bag'],
            ]],
            ['Sales', [
                ['Orders', 'admin.orders', 'admin.orders*', 'clipboard'],
            ]],
            ['People', [
                ['Users', 'admin.users', 'admin.users*', 'users'],
            ]],
            ['System', [
                ['Activity logs', 'admin.activity-logs', 'admin.activity-logs', 'clipboard-document-list'],
                ['Settings', 'admin.settings', 'admin.settings', 'cog-6-tooth'],
            ]],
        ];
    @endphp

    <div class="min-h-screen lg:flex">
        {{-- Sidebar --}}
        <aside id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-900 transition-transform duration-300 ease-out lg:static lg:translate-x-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-5">
                <x-application-logo class="h-9 w-9" />
                <div>
                    <p class="font-jakarta text-base font-extrabold leading-none text-white">{{ config('app.name', 'NEXSHOP') }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">Admin panel</p>
                </div>
            </a>

            <nav class="nice-scroll mt-2 flex-1 space-y-6 overflow-y-auto px-3 pb-4">
                @foreach($navigation as [$group, $items])
                    <div>
                        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $group }}</p>
                        <div class="space-y-1">
                            @foreach($items as [$label, $route, $pattern, $icon])
                                <a href="{{ route($route) }}"
                                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs($pattern) ? 'bg-brand-600 text-white shadow-lg shadow-brand-900/40' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <x-icon name="globe-alt" class="h-5 w-5" />
                    View store
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-400">
                        <x-icon name="arrow-left-on-rectangle" class="h-5 w-5" />
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Overlay --}}
        <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden" onclick="toggleSidebar()"></div>

        {{-- Content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
                <button onclick="toggleMobileMenu()" class="btn-icon lg:hidden" aria-label="Open menu">
                    <x-icon name="bars-3" class="h-5 w-5" />
                </button>

                <h1 class="font-jakarta text-lg font-bold text-slate-900">{{ $pageTitle }}</h1>

                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ route('home') }}" class="btn-icon" title="View store">
                        <x-icon name="globe-alt" class="h-5 w-5" />
                    </a>

                    <x-dropdown align="right" width="w-56">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white py-1.5 pl-1.5 pr-3 transition hover:bg-slate-50">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                </span>
                                <span class="hidden text-sm font-semibold text-slate-700 sm:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                                <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-3 py-2">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email ?? '' }}</p>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('admin.settings') }}" class="dropdown-item">Settings</a>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">My profile</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-rose-600 hover:bg-rose-50 hover:text-rose-700">Log out</button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            {{-- Main --}}
            <main class="flex-1 bg-slate-50 p-4 sm:p-6 lg:p-8">
                @isset($header)
                    <div class="mb-6">{{ $header }}</div>
                @endisset

                @if(session('success'))
                    <div class="alert alert-success mb-6">
                        <x-icon name="check" class="h-5 w-5 shrink-0" />
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error mb-6">
                        <x-icon name="exclamation-triangle" class="h-5 w-5 shrink-0" />
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function toggleMobileMenu() {
            toggleSidebar();
        }
    </script>
</body>

</html>
