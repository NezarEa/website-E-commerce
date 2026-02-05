<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-600">
                    <a href="{{ route('orders.index') }}" class="hover:text-gray-900">Orders</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-900">{{ $order->order_number }}</span>
                </div>
                <h2 class="mt-1 font-bold text-3xl text-gray-900 leading-tight">Order Details</h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-white to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Items -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Info -->
                    <div class="card">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Order Information</h3>
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold
                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Order Number</p>
                                <p class="font-semibold text-gray-900 mt-1">{{ $order->order_number }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Order Date</p>
                                <p class="font-semibold text-gray-900 mt-1">{{ $order->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Order Items</h3>
                        
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex items-start gap-4 pb-4 border-b border-gray-200 last:border-0 last:pb-0">
                                    <div class="flex-shrink-0 w-20 h-20 rounded-lg bg-gray-100 overflow-hidden">
                                        @if($item->product->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No image</div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <a href="{{ route('products.show', $item->product) }}" class="block">
                                            <h4 class="font-semibold text-gray-900 hover:text-blue-600 transition-colors">{{ $item->product->name }}</h4>
                                        </a>
                                        <p class="text-sm text-gray-600 mt-1">Quantity: {{ $item->quantity }}</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-2">${{ number_format($item->price, 2) }} each</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Subtotal</p>
                                        <p class="text-lg font-bold text-gray-900">${{ number_format($item->subtotal, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="card sticky top-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium text-gray-900">${{ number_format($order->total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-medium text-gray-900">Free</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between">
                                <span class="font-bold text-gray-900">Total</span>
                                <span class="font-bold text-xl text-gray-900">${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary w-full text-center">
                                Back to Orders
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
