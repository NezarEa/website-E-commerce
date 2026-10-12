<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
            <span>/</span>
            <span class="text-slate-600">Dashboard</span>
        </nav>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Welcome back, {{ Auth::user()->name }}</h1>
        <p class="mt-1.5 text-sm text-slate-500">Here's a quick overview of your account and shopping activity.</p>
    </x-slot>

    @php
        $user = Auth::user();
        $stats = [
            ['Total orders', $totalOrders ?? $user->orders()->count(), 'bg-brand-50 text-brand-600', 'clipboard-document-list'],
            ['Cart items', $cartItemsCount ?? $user->cartItems()->count(), 'bg-violet-50 text-violet-600', 'shopping-cart'],
            ['Total spent', '$' . number_format((float) ($totalSpent ?? $user->orders()->sum('total')), 2), 'bg-emerald-50 text-emerald-600', 'currency-dollar'],
            ['Member since', $user->created_at->format('M Y'), 'bg-amber-50 text-amber-600', 'calendar-days'],
        ];
    @endphp

    <div class="container-page py-8 sm:py-10">
        {{-- Stats --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($stats as [$label, $value, $color, $icon])
                <div class="stat-card" data-reveal>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                            <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">{{ $value }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $color }}">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
            {{-- Main --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Quick actions --}}
                <div class="card card-pad" data-reveal>
                    <h2 class="text-lg font-bold text-slate-900">Quick actions</h2>
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @php
                            $actions = [
                                ['Browse products', 'Explore the full catalog', route('products.index'), 'magnifying-glass', 'bg-brand-50 text-brand-600 group-hover:bg-brand-600'],
                                ['My orders', 'Track your purchases', route('orders.index'), 'clipboard-document-list', 'bg-violet-50 text-violet-600 group-hover:bg-violet-600'],
                                ['Shopping cart', 'Review your items', route('cart.index'), 'shopping-cart', 'bg-amber-50 text-amber-600 group-hover:bg-amber-600'],
                                ['Account settings', 'Update your profile', route('profile.edit'), 'cog-6-tooth', 'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600'],
                            ];
                        @endphp
                        @foreach($actions as [$title, $desc, $href, $icon, $color])
                            <a href="{{ $href }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-brand-200 hover:bg-slate-50">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $color }} transition group-hover:text-white">
                                    <x-icon :name="$icon" class="h-5 w-5" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900">{{ $title }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $desc }}</p>
                                </div>
                                <x-icon name="chevron-right" class="ml-auto h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-brand-600" />
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Recent orders --}}
                <div class="card card-pad" data-reveal>
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900">Recent orders</h2>
                        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">View all</a>
                    </div>

                    @if(isset($recentOrders) && $recentOrders->count() > 0)
                        <div class="mt-4 divide-y divide-slate-100">
                            @foreach($recentOrders as $order)
                                <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between gap-4 py-3.5 transition hover:text-brand-700">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $order->order_number }}</p>
                                        <p class="mt-0.5 text-xs text-slate-400">{{ $order->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-3">
                                        <x-status-badge :status="$order->status" />
                                        <span class="text-sm font-bold text-slate-900">${{ number_format((float) $order->total, 2) }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-4 rounded-xl border border-dashed border-slate-200 py-10 text-center">
                            <p class="text-sm text-slate-500">You haven't placed any orders yet.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm mt-4">Start shopping</a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="card card-pad lg:sticky lg:top-24" data-reveal>
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-lg font-bold text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-900">{{ $user->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                    </div>

                    <dl class="mt-6 space-y-4 border-t border-slate-100 pt-5 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Name</dt>
                            <dd class="font-semibold text-slate-900">{{ $user->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Email</dt>
                            <dd class="max-w-[60%] truncate font-semibold text-slate-900">{{ $user->email }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Role</dt>
                            <dd class="font-semibold text-slate-900">{{ $user->isAdmin() ? 'Administrator' : 'Customer' }}</dd>
                        </div>
                    </dl>

                    <a href="{{ route('profile.edit') }}" class="btn btn-secondary mt-6 w-full">Edit profile</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
