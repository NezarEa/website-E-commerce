<nav
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 8"
    class="sticky top-0 z-50"
>
    {{-- Announcement bar --}}
    <div class="bg-slate-900 text-slate-200">
        <div class="container-page flex h-9 items-center justify-center gap-2 text-xs font-medium">
            <x-icon name="truck" class="h-3.5 w-3.5 text-brand-300" />
            <span>Free shipping on orders over <span class="text-white">$50</span></span>
            <span class="mx-2 hidden h-3 w-px bg-white/20 sm:block"></span>
            <span class="hidden sm:inline">30-day returns · Secure checkout</span>
        </div>
    </div>

    {{-- Main header --}}
    <div class="border-b border-slate-200 bg-white/90 backdrop-blur-md transition-shadow" :class="scrolled ? 'shadow-sm' : ''">
        <div class="container-page flex h-16 items-center gap-3 lg:gap-6">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <x-application-logo class="h-9 w-9" />
                <span class="hidden text-lg font-extrabold tracking-tight text-slate-900 sm:inline">{{ config('app.name', 'NEXSHOP') }}</span>
            </a>

            {{-- Primary links --}}
            <div class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'nav-link-active' : '' }}">Shop</a>
                <a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="nav-link">Deals</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'nav-link-active' : '' }}">Orders</a>
                @endauth
            </div>

            {{-- Search --}}
            <form action="{{ route('products.index') }}" method="GET" class="relative ml-auto hidden max-w-xl flex-1 md:block">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search products, categories…"
                    class="w-full rounded-full border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-800 transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                >
            </form>

            {{-- Actions --}}
            <div class="ml-auto flex items-center gap-1.5 md:ml-0">
                @auth
                    <div class="hidden lg:block">
                        <x-dropdown align="right" width="w-56">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition hover:bg-slate-100">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span class="max-w-[8rem] truncate text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</span>
                                    <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-3 py-2">
                                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="dropdown-divider"></div>
                                <x-dropdown-link :href="route('dashboard')">Dashboard</x-dropdown-link>
                                <x-dropdown-link :href="route('orders.index')">My orders</x-dropdown-link>
                                <x-dropdown-link :href="route('profile.edit')">Account settings</x-dropdown-link>
                                @if(Auth::user()->isAdmin())
                                    <div class="dropdown-divider"></div>
                                    <x-dropdown-link :href="route('admin.dashboard')">Admin panel</x-dropdown-link>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Log out
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <a href="{{ route('cart.index') }}" class="relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 transition hover:bg-slate-100 hover:text-slate-900" aria-label="Cart">
                        <x-icon name="shopping-cart" class="h-5 w-5" />
                        @php $cartCount = Auth::user()->cartItems()->sum('quantity'); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-600 px-1 text-[11px] font-bold text-white">{{ $cartCount }}</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-semibold text-slate-600 transition hover:text-slate-900 sm:inline">Sign in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex btn btn-primary btn-sm">
                            Create account
                        </a>
                    @endif
                @endauth

                {{-- Mobile toggle --}}
                <button @click="open = !open" class="flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 transition hover:bg-slate-100 lg:hidden" aria-label="Menu">
                    <x-icon name="bars-3" x-show="!open" class="h-6 w-6" />
                    <x-icon name="x-mark" x-show="open" x-cloak class="h-6 w-6" />
                </button>
            </div>
        </div>

        {{-- Mobile panel --}}
        <div x-show="open" x-cloak x-transition.opacity class="border-t border-slate-200 bg-white lg:hidden">
            <div class="container-page space-y-1 py-4">
                <form action="{{ route('products.index') }}" method="GET" class="relative mb-3 md:hidden">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products…" class="input pl-10">
                </form>

                <a href="{{ route('products.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Shop</a>
                <a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Deals</a>

                @auth
                    <a href="{{ route('cart.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cart</a>
                    <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Dashboard</a>
                    <a href="{{ route('orders.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Orders</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Account settings</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-brand-700 hover:bg-brand-50">Admin panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-2">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-rose-600 hover:bg-rose-50">Log out</button>
                    </form>
                @else
                    <div class="flex gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ route('login') }}" class="btn btn-secondary flex-1">Sign in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary flex-1">Create account</a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
