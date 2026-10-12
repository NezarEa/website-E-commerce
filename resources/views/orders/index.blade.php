<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
                    <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
                    <span>/</span>
                    <span class="text-slate-600">Orders</span>
                </nav>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">My orders</h1>
                <p class="mt-1.5 text-sm text-slate-500">Track and manage all your purchases</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm self-start sm:self-auto">Continue shopping</a>
        </div>
    </x-slot>

    <div class="container-page py-8 sm:py-10">
        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="card card-pad transition hover:border-brand-200 hover:shadow-lg hover:shadow-brand-600/5" data-reveal>
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-center gap-5">
                                {{-- Thumbnails --}}
                                <div class="hidden -space-x-3 sm:flex">
                                    @foreach($order->items->take(3) as $item)
                                        <span class="flex h-12 w-12 overflow-hidden rounded-xl border-2 border-white bg-slate-100">
                                            @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                            @endif
                                        </span>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <span class="flex h-12 w-12 items-center justify-center rounded-xl border-2 border-white bg-slate-900 text-xs font-bold text-white">+{{ $order->items->count() - 3 }}</span>
                                    @endif
                                </div>

                                <div>
                                    <p class="font-bold text-slate-900">{{ $order->order_number }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $order->created_at->format('M d, Y') }} · {{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-8 gap-y-3">
                                <div>
                                    <p class="text-xs font-medium text-slate-400">Total</p>
                                    <p class="mt-0.5 font-bold text-slate-900">${{ number_format((float) $order->total, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-slate-400">Status</p>
                                    <div class="mt-0.5"><x-status-badge :status="$order->status" /></div>
                                </div>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm ml-auto lg:ml-0">
                                    View details
                                    <x-icon name="chevron-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">{{ $orders->links() }}</div>
        @else
            <div class="empty-state">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <x-icon name="clipboard-document-list" class="h-9 w-9" />
                </span>
                <h2 class="mt-5 text-xl font-bold text-slate-900">No orders yet</h2>
                <p class="mt-2 text-sm text-slate-500">When you place an order, it will show up here.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-6">Start shopping</a>
            </div>
        @endif
    </div>
</x-app-layout>
