<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('cart.index') }}" class="transition hover:text-slate-600">Cart</a>
            <span>/</span>
            <span class="text-slate-600">Checkout</span>
        </nav>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Checkout</h1>
        <p class="mt-1.5 text-sm text-slate-500">Complete your order in two quick steps</p>
    </x-slot>

    <div class="container-page py-8 sm:py-10">
        @if($errors->any())
            <div class="alert alert-error mb-6">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    {{-- Shipping --}}
                    <div class="card card-pad" data-reveal>
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">1</span>
                            <h2 class="text-lg font-bold text-slate-900">Shipping information</h2>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="shipping_name" class="label">Full name</label>
                                    <input type="text" id="shipping_name" name="shipping_name" value="{{ auth()->user()->name }}" required readonly class="input bg-slate-50 text-slate-500">
                                </div>
                                <div>
                                    <label for="shipping_email" class="label">Email</label>
                                    <input type="email" id="shipping_email" name="shipping_email" value="{{ auth()->user()->email }}" required readonly class="input bg-slate-50 text-slate-500">
                                </div>
                            </div>

                            <div>
                                <label for="shipping_address" class="label">Street address</label>
                                <input type="text" id="shipping_address" name="shipping_address" value="{{ old('shipping_address') }}" placeholder="123 Main Street" required class="input">
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="shipping_city" class="label">City</label>
                                    <input type="text" id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" placeholder="New York" required class="input">
                                </div>
                                <div>
                                    <label for="shipping_zip" class="label">Postal code</label>
                                    <input type="text" id="shipping_zip" name="shipping_zip" value="{{ old('shipping_zip') }}" placeholder="10001" required class="input">
                                </div>
                            </div>

                            <div>
                                <label for="shipping_country" class="label">Country</label>
                                <input type="text" id="shipping_country" name="shipping_country" value="{{ old('shipping_country') }}" placeholder="United States" required class="input">
                            </div>
                        </div>
                    </div>

                    {{-- Payment --}}
                    <div class="card card-pad" data-reveal>
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">2</span>
                            <h2 class="text-lg font-bold text-slate-900">Payment information</h2>
                        </div>

                        <div class="mt-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <x-icon name="information-circle" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
                            <div class="text-sm text-amber-800">
                                <p class="font-semibold">Demo checkout</p>
                                <p class="mt-0.5">No real payment is processed. Submit to create your order.</p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div>
                                <label for="card_number" class="label">Card number</label>
                                <input type="text" id="card_number" name="card_number" value="4242 4242 4242 4242" placeholder="1234 5678 9012 3456" required class="input">
                            </div>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="card_expiry" class="label">Expiry date</label>
                                    <input type="text" id="card_expiry" name="card_expiry" value="12/25" placeholder="MM/YY" required class="input">
                                </div>
                                <div>
                                    <label for="card_cvv" class="label">CVV</label>
                                    <input type="text" id="card_cvv" name="card_cvv" value="123" placeholder="123" required class="input">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="lg:col-span-1">
                    <div class="card card-pad lg:sticky lg:top-24" data-reveal>
                        <h2 class="text-lg font-bold text-slate-900">Order summary</h2>

                        <div class="mt-5 space-y-4">
                            @foreach($cartItems as $cartItem)
                                <div class="flex items-center gap-3">
                                    <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                                        @if($cartItem->product->image_url)
                                            <img src="{{ $cartItem->product->image_url }}" alt="{{ $cartItem->product->name }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-[10px] text-slate-400">N/A</div>
                                        @endif
                                        <span class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-slate-900 text-[10px] font-bold text-white">{{ $cartItem->quantity }}</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $cartItem->product->name }}</p>
                                        <p class="text-xs text-slate-400">Qty {{ $cartItem->quantity }}</p>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-900">${{ number_format($cartItem->subtotal, 2) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 space-y-3 border-t border-slate-200 pt-5">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Subtotal</span>
                                <span class="font-semibold text-slate-900">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Shipping</span>
                                <span class="font-semibold text-emerald-600">Free</span>
                            </div>
                            <div class="flex justify-between border-t border-slate-200 pt-3">
                                <span class="font-bold text-slate-900">Total</span>
                                <span class="text-xl font-extrabold text-slate-900">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg mt-6 w-full">
                            Place order
                            <x-icon name="check" class="h-5 w-5" />
                        </button>

                        <a href="{{ route('cart.index') }}" class="btn btn-secondary mt-3 w-full">Back to cart</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
