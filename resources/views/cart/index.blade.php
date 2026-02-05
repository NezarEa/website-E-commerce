<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 leading-tight">Shopping Cart 🛒</h2>
                <p class="mt-2 text-gray-600">Review your items before checkout</p>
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

            @if($errors->any())
                <div class="mb-6 alert alert-error">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        @foreach($cartItems as $cartItem)
                            <div class="card">
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('products.show', $cartItem->product) }}" class="block">
                                            <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-lg bg-gray-100 overflow-hidden">
                                                @if($cartItem->product->image_url)
                                                    <img src="{{ $cartItem->product->image_url }}" alt="{{ $cartItem->product->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                        <div class="flex-1">
                                            <a href="{{ route('products.show', $cartItem->product) }}" class="block">
                                                <h3 class="font-semibold text-gray-900 hover:text-blue-600 transition-colors">{{ $cartItem->product->name }}</h3>
                                            </a>
                                            <p class="mt-1 text-sm text-gray-600">{{ $cartItem->product->category }}</p>
                                            <p class="mt-2 text-lg font-bold text-gray-900">${{ number_format($cartItem->product->price, 2) }}</p>
                                        </div>

                                        <!-- Quantity and Actions -->
                                        <div class="flex items-center gap-4">
                                            <form action="{{ route('cart.update', $cartItem) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="quantity-{{ $cartItem->id }}" class="text-sm text-gray-600">Qty:</label>
                                                <input 
                                                    type="number" 
                                                    id="quantity-{{ $cartItem->id }}"
                                                    name="quantity" 
                                                    value="{{ $cartItem->quantity }}" 
                                                    min="1" 
                                                    max="{{ $cartItem->product->stock }}"
                                                    class="w-20 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    onchange="this.form.submit()"
                                                >
                                            </form>

                                            <div class="text-right">
                                                <p class="text-sm text-gray-500">Subtotal</p>
                                                <p class="text-lg font-bold text-gray-900">${{ number_format($cartItem->subtotal, 2) }}</p>
                                            </div>

                                            <form action="{{ route('cart.destroy', $cartItem) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Remove item">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Clear Cart -->
                        <div class="flex justify-end">
                            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear your cart?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                                    Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="card sticky top-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-medium text-gray-900">${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-medium text-gray-900">Free</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3 flex justify-between">
                                    <span class="font-bold text-gray-900">Total</span>
                                    <span class="font-bold text-xl text-gray-900">${{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout') }}" class="btn btn-primary w-full btn-lg">
                                Proceed to Checkout
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>

                            <a href="{{ route('products.index') }}" class="mt-3 btn btn-secondary w-full text-center">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-2 border-dashed border-gray-300 bg-gradient-to-br from-gray-50 to-blue-50">
                    <div class="text-center py-16">
                        <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Your Cart is Empty</h3>
                        <p class="text-gray-600 mb-6">Add some products to your cart to get started!</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Browse Products
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
