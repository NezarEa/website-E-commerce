<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 leading-tight">Checkout 💳</h2>
                <p class="mt-2 text-gray-600">Complete your order</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-white to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($errors->any())
                <div class="mb-6 alert alert-error">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Order Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Shipping Information -->
                        <div class="card">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Shipping Information</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="label">Full Name</label>
                                    <input type="text" name="shipping_name" value="{{ auth()->user()->name }}" required class="input" readonly>
                                </div>

                                <div>
                                    <label class="label">Email</label>
                                    <input type="email" name="shipping_email" value="{{ auth()->user()->email }}" required class="input" readonly>
                                </div>

                                <div>
                                    <label class="label">Address</label>
                                    <input type="text" name="shipping_address" placeholder="123 Main Street" required class="input">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="label">City</label>
                                        <input type="text" name="shipping_city" placeholder="New York" required class="input">
                                    </div>
                                    <div>
                                        <label class="label">Postal Code</label>
                                        <input type="text" name="shipping_postal_code" placeholder="10001" required class="input">
                                    </div>
                                </div>

                                <div>
                                    <label class="label">Country</label>
                                    <input type="text" name="shipping_country" placeholder="United States" required class="input">
                                </div>
                            </div>
                        </div>

                        <!-- Payment Information (Simulated) -->
                        <div class="card">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Information</h3>
                            
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-sm text-blue-800">
                                        <p class="font-semibold mb-1">Payment Simulation</p>
                                        <p>This is a demo checkout. No real payment will be processed. Your order will be created successfully.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="label">Card Number</label>
                                    <input type="text" name="card_number" placeholder="1234 5678 9012 3456" value="4242 4242 4242 4242" required class="input">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="label">Expiry Date</label>
                                        <input type="text" name="card_expiry" placeholder="MM/YY" value="12/25" required class="input">
                                    </div>
                                    <div>
                                        <label class="label">CVV</label>
                                        <input type="text" name="card_cvv" placeholder="123" value="123" required class="input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="card sticky top-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>
                            
                            <div class="space-y-3 mb-6">
                                @foreach($cartItems as $cartItem)
                                    <div class="flex items-start gap-3 pb-3 border-b border-gray-200">
                                        <div class="flex-shrink-0 w-16 h-16 rounded-lg bg-gray-100 overflow-hidden">
                                            @if($cartItem->product->image_url)
                                                <img src="{{ $cartItem->product->image_url }}" alt="{{ $cartItem->product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No image</div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $cartItem->product->name }}</p>
                                            <p class="text-xs text-gray-600">Qty: {{ $cartItem->quantity }}</p>
                                            <p class="text-sm font-semibold text-gray-900 mt-1">${{ number_format($cartItem->subtotal, 2) }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="pt-3 space-y-2">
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
                            </div>

                            <button type="submit" class="btn btn-primary w-full btn-lg">
                                Place Order
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>

                            <a href="{{ route('cart.index') }}" class="mt-3 btn btn-secondary w-full text-center">
                                Back to Cart
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
