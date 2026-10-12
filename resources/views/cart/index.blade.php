<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
            <span>/</span>
            <span class="text-slate-600">Cart</span>
        </nav>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Shopping cart</h1>
        <p class="mt-1.5 text-sm text-slate-500">
            {{ $cartItems->count() }} {{ Str::plural('item', $cartItems->count()) }} in your cart
        </p>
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

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                {{-- Items --}}
                <div class="lg:col-span-2">
                    <div class="space-y-4">
                        @foreach($cartItems as $cartItem)
                            <div class="card card-pad" data-reveal>
                                <div class="flex gap-4 sm:gap-5">
                                    <a href="{{ route('products.show', $cartItem->product) }}" class="block h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:h-28 sm:w-28">
                                        @if($cartItem->product->image_url)
                                            <img src="{{ $cartItem->product->image_url }}" alt="{{ $cartItem->product->name }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-slate-300">
                                                <x-icon name="photo" class="h-8 w-8" />
                                            </div>
                                        @endif
                                    </a>

                                    <div class="flex flex-1 flex-col">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="min-w-0">
                                                <a href="{{ route('products.show', $cartItem->product) }}" class="block text-sm font-bold text-slate-900 transition hover:text-brand-700 sm:text-base">{{ $cartItem->product->name }}</a>
                                                @if($cartItem->product->category)
                                                    <p class="mt-0.5 text-xs capitalize text-slate-500">{{ str($cartItem->product->category)->replace('-', ' ') }}</p>
                                                @endif
                                                <p class="mt-1 text-sm font-semibold text-slate-700">${{ number_format((float) $cartItem->product->price, 2) }}</p>
                                            </div>

                                            <form action="{{ route('cart.destroy', $cartItem) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Remove item" aria-label="Remove item">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        </div>

                                        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-4">
                                            <form action="{{ route('cart.update', $cartItem) }}" method="POST" x-data="{ qty: {{ (int) $cartItem->quantity }}, max: {{ (int) $cartItem->product->stock }} }">
                                                @csrf
                                                @method('PATCH')
                                                <div class="inline-flex items-center rounded-lg border border-slate-300 bg-white">
                                                    <button type="button" @click="qty = Math.max(1, qty - 1); $refs.q.form.submit()" class="flex h-9 w-9 items-center justify-center text-slate-500 transition hover:text-slate-900" aria-label="Decrease quantity">
                                                        <x-icon name="minus" class="h-3.5 w-3.5" />
                                                    </button>
                                                    <input x-ref="q" type="number" name="quantity" x-model.number="qty" min="1" :max="max" @change="$refs.q.form.submit()" class="h-9 w-12 border-0 bg-transparent text-center text-sm font-semibold text-slate-900 focus:ring-0">
                                                    <button type="button" @click="qty = Math.min(max, qty + 1); $refs.q.form.submit()" class="flex h-9 w-9 items-center justify-center text-slate-500 transition hover:text-slate-900" aria-label="Increase quantity">
                                                        <x-icon name="plus" class="h-3.5 w-3.5" />
                                                    </button>
                                                </div>
                                            </form>

                                            <div class="text-right">
                                                <p class="text-xs text-slate-400">Subtotal</p>
                                                <p class="text-base font-bold text-slate-900">${{ number_format($cartItem->subtotal, 2) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">← Continue shopping</a>
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear your cart?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-700">Clear cart</button>
                        </form>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="lg:col-span-1">
                    <div class="card card-pad lg:sticky lg:top-24" data-reveal>
                        <h2 class="text-lg font-bold text-slate-900">Order summary</h2>

                        <div class="mt-5 space-y-3">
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

                        <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg mt-6 w-full">
                            Proceed to checkout
                            <x-icon name="chevron-right" class="h-5 w-5" />
                        </a>

                        <div class="mt-4 flex items-center justify-center gap-2 text-xs text-slate-400">
                            <x-icon name="lock-closed" class="h-4 w-4" />
                            Secure encrypted checkout
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-state">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <x-icon name="shopping-cart" class="h-9 w-9" />
                </span>
                <h2 class="mt-5 text-xl font-bold text-slate-900">Your cart is empty</h2>
                <p class="mt-2 text-sm text-slate-500">Looks like you haven't added anything yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-6">
                    <x-icon name="magnifying-glass" class="h-5 w-5" />
                    Browse products
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
