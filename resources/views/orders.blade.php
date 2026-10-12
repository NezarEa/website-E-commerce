<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 leading-tight">My Orders 📦</h2>
                <p class="mt-2 text-gray-600">Track all your purchases in one place</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-white to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="card group hover:shadow-lg">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 items-center">
                                <!-- Order Number -->
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Order Number</p>
                                    <p class="text-lg font-bold text-gray-900 mt-1">{{ $order->order_number }}</p>
                                </div>

                                <!-- Total -->
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Total Amount</p>
                                    <p class="text-lg font-bold text-gray-900 mt-1">${{ number_format($order->total, 2) }}</p>
                                </div>

                                <!-- Status -->
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Status</p>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold mt-1
                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                        @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                        @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        @if($order->status === 'pending')
                                            <x-icon name="clock" class="w-3 h-3" />
                                        @elseif($order->status === 'processing')
                                            <x-icon name="arrow-path" class="w-3 h-3 animate-spin" />
                                        @elseif($order->status === 'shipped')
                                            <x-icon name="truck" class="w-3 h-3" />
                                        @elseif($order->status === 'delivered')
                                            <x-icon name="check" class="w-3 h-3" />
                                        @else
                                            <x-icon name="x-mark" class="w-3 h-3" />
                                        @endif
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>

                                <!-- Date -->
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Order Date</p>
                                    <p class="text-lg font-bold text-gray-900 mt-1">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>

                                <!-- Action -->
                                <div class="lg:text-right">
                                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition-colors">
                                        View Details
                                        <x-icon name="chevron-right" class="w-4 h-4" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="card border-2 border-dashed border-gray-300 bg-gradient-to-br from-gray-50 to-blue-50">
                    <div class="text-center py-16">
                        <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                            <x-icon name="clipboard-document-list" class="w-8 h-8 text-gray-400" />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No Orders Yet</h3>
                        <p class="text-gray-600 mb-6">When you place an order, it will show up here. Start shopping to see your orders!</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                            <x-icon name="magnifying-glass" class="w-5 h-5" />
                            Browse Products
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
