<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('orders.index') }}" class="transition hover:text-slate-600">Orders</a>
            <span>/</span>
            <span class="text-slate-600">{{ $order->order_number }}</span>
        </nav>
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Order details</h1>
            <x-status-badge :status="$order->status" class="self-start sm:self-auto" />
        </div>
    </x-slot>

    @php
        $steps = ['pending', 'processing', 'shipped', 'delivered'];
        $normalized = $order->status === 'completed' ? 'delivered' : $order->status;
        $currentIndex = array_search($normalized, $steps);
        $isCancelled = $order->status === 'cancelled';
    @endphp

    <div class="container-page py-8 sm:py-10">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                {{-- Meta --}}
                <div class="card card-pad" data-reveal>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div>
                            <p class="text-xs font-medium text-slate-400">Order number</p>
                            <p class="mt-1 font-bold text-slate-900">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400">Placed on</p>
                            <p class="mt-1 font-bold text-slate-900">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400">Items</p>
                            <p class="mt-1 font-bold text-slate-900">{{ $order->items->count() }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400">Total</p>
                            <p class="mt-1 font-bold text-slate-900">${{ number_format((float) $order->total, 2) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Items --}}
                <div class="card card-pad" data-reveal>
                    <h2 class="text-lg font-bold text-slate-900">Items</h2>
                    <div class="mt-5 divide-y divide-slate-100">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4 py-4 first:pt-0 last:pb-0">
                                <a href="{{ $item->product ? route('products.show', $item->product) : '#' }}" class="block h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                    @if($item->product && $item->product->image_url)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-xs text-slate-400">N/A</div>
                                    @endif
                                </a>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $item->product->name ?? 'Product unavailable' }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">${{ number_format((float) $item->price, 2) }} × {{ $item->quantity }}</p>
                                </div>
                                <p class="font-bold text-slate-900">${{ number_format($item->subtotal, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Shipping --}}
                <div class="card card-pad" data-reveal>
                    <h2 class="text-lg font-bold text-slate-900">Shipping address</h2>
                    <div class="mt-4 flex items-start gap-3 text-sm text-slate-600">
                        <x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" />
                        <address class="not-italic leading-relaxed">
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_city }}@if($order->shipping_state), {{ $order->shipping_state }}@endif {{ $order->shipping_zip }}<br>
                            {{ $order->shipping_country }}
                        </address>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="space-y-6 lg:sticky lg:top-24">
                    {{-- Summary --}}
                    <div class="card card-pad" data-reveal>
                        <h2 class="text-lg font-bold text-slate-900">Summary</h2>
                        <div class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Subtotal</span>
                                <span class="font-semibold text-slate-900">${{ number_format((float) $order->total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Shipping</span>
                                <span class="font-semibold text-emerald-600">Free</span>
                            </div>
                            <div class="flex justify-between border-t border-slate-200 pt-3">
                                <span class="font-bold text-slate-900">Total</span>
                                <span class="text-xl font-extrabold text-slate-900">${{ number_format((float) $order->total, 2) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-6 w-full">Back to orders</a>
                    </div>

                    {{-- Timeline --}}
                    <div class="card card-pad" data-reveal>
                        <h2 class="text-lg font-bold text-slate-900">Order status</h2>

                        @if($isCancelled)
                            <div class="alert alert-error mt-4">This order was cancelled.</div>
                        @else
                            <ol class="mt-5">
                                @foreach($steps as $index => $step)
                                    @php
                                        $done = $currentIndex !== false && $index <= $currentIndex;
                                        $active = $currentIndex !== false && $index === $currentIndex;
                                    @endphp
                                    <li class="flex gap-3 {{ $loop->last ? '' : 'pb-6' }}">
                                        <div class="flex flex-col items-center">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-400' }}">
                                                @if($done)
                                                    <x-icon name="check" variant="solid" class="h-3.5 w-3.5" />
                                                @else
                                                    {{ $index + 1 }}
                                                @endif
                                            </span>
                                            @unless($loop->last)
                                                <span class="mt-1 w-px flex-1 {{ $index < $currentIndex ? 'bg-brand-600' : 'bg-slate-200' }}"></span>
                                            @endunless
                                        </div>
                                        <div class="pb-0.5 pt-0.5">
                                            <p class="text-sm font-semibold {{ $done ? 'text-slate-900' : 'text-slate-400' }}">{{ ucfirst($step) }}</p>
                                            @if($active)
                                                <p class="mt-0.5 text-xs text-brand-600">Current status</p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
