<x-admin-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('admin.orders') }}" class="transition hover:text-slate-600">Orders</a>
            <span>/</span>
            <span class="text-slate-600">#{{ $order->id }}</span>
        </nav>
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Order #{{ $order->id }}</h2>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="text-sm text-slate-500">Placed {{ $order->created_at->diffForHumans() }}</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Items --}}
            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="font-bold text-slate-900">Items</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                                            @else
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-[10px] text-slate-400">N/A</div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-slate-900">{{ $item->product->name ?? 'Product unavailable' }}</p>
                                                <p class="truncate text-xs text-slate-500">{{ $item->product->slug ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>${{ number_format((float) $item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-right font-semibold text-slate-900">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Customer --}}
            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Customer &amp; shipping</h3>
                <div class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Customer</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $order->user->name ?? 'Guest' }}</p>
                        <p class="text-sm text-slate-500">{{ $order->user->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Shipping address</p>
                        <address class="mt-2 not-italic text-sm leading-relaxed text-slate-600">
                            {{ $order->shipping_address ?? 'Not provided' }}<br>
                            {{ trim(($order->shipping_city ?? '') . ' ' . ($order->shipping_state ?? '') . ' ' . ($order->shipping_zip ?? '')) }}<br>
                            {{ $order->shipping_country ?? '' }}
                        </address>
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="lg:col-span-1">
            <div class="card card-pad lg:sticky lg:top-24">
                <h3 class="font-bold text-slate-900">Summary</h3>
                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $order->total, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Shipping</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) ($order->shipping_cost ?? 0), 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tax</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) ($order->tax ?? 0), 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-3">
                        <span class="font-bold text-slate-900">Total</span>
                        <span class="text-xl font-extrabold text-slate-900">${{ number_format($order->total + ($order->shipping_cost ?? 0) + ($order->tax ?? 0), 2) }}</span>
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-3">
                    <button onclick="window.print()" class="btn btn-secondary w-full">
                        <x-icon name="printer" class="h-4 w-4" />
                        Print order
                    </button>
                    <a href="{{ route('admin.orders') }}" class="btn btn-ghost w-full">Back to orders</a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
