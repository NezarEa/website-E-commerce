<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="transition hover:text-slate-600">Products</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('products.index', ['category' => $product->category]) }}" class="capitalize transition hover:text-slate-600">{{ str($product->category)->replace('-', ' ') }}</a>
            @endif
            <span>/</span>
            <span class="max-w-[16rem] truncate text-slate-600">{{ $product->name }}</span>
        </nav>
    </x-slot>

    @php
        $avgRating = round((float) ($product->reviews_avg_rating ?? 0), 1);
        $reviewsCount = $product->reviews_count ?? 0;
    @endphp

    <div class="container-page py-8 sm:py-10">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
            {{-- Gallery --}}
            <div data-reveal>
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white">
                    <div class="aspect-square overflow-hidden bg-slate-100">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center text-slate-300">
                                <x-icon name="photo" class="h-20 w-20" />
                            </div>
                        @endif
                    </div>

                    @if($product->category)
                        <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 backdrop-blur">
                            {{ str($product->category)->replace('-', ' ')->title() }}
                        </span>
                    @endif

                    @if($product->stock > 0)
                        <span class="absolute right-4 top-4 rounded-full bg-emerald-500/95 px-3 py-1 text-xs font-semibold text-white">In stock</span>
                    @else
                        <span class="absolute right-4 top-4 rounded-full bg-slate-900/80 px-3 py-1 text-xs font-semibold text-white">Sold out</span>
                    @endif
                </div>
            </div>

            {{-- Info --}}
            <div class="lg:py-2" data-reveal>
                <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl">{{ $product->name }}</h1>

                <div class="mt-3 flex flex-wrap items-center gap-4">
                    @if($reviewsCount > 0)
                        <div class="flex items-center gap-2">
                            <div class="flex text-amber-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="h-4 w-4 {{ $i <= round($avgRating) ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" /></svg>
                                @endfor
                            </div>
                            <span class="text-sm font-medium text-slate-600">{{ $avgRating }} · {{ $reviewsCount }} {{ Str::plural('review', $reviewsCount) }}</span>
                        </div>
                    @else
                        <a href="#reviews" class="text-sm font-medium text-slate-500 transition hover:text-brand-600">Be the first to review</a>
                    @endif
                </div>

                <div class="mt-6 flex items-end gap-3">
                    <span class="text-4xl font-extrabold tracking-tight text-slate-900">${{ number_format((float) $product->price, 2) }}</span>
                    <span class="pb-1.5 text-sm font-medium {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $product->stock > 0 ? 'In stock' : 'Out of stock' }}
                    </span>
                </div>

                <p class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $product->description ?: 'No description provided for this product.' }}</p>

                {{-- Purchase --}}
                @auth
                    @if($product->stock > 0)
                        <form action="{{ route('cart.store', $product) }}" method="POST" class="mt-8" x-data="{ qty: 1, max: {{ (int) $product->stock }} }">
                            @csrf
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <div class="inline-flex items-center rounded-xl border border-slate-300 bg-white">
                                    <button type="button" @click="qty = Math.max(1, qty - 1)" class="flex h-12 w-12 items-center justify-center text-slate-500 transition hover:text-slate-900" aria-label="Decrease quantity">
                                        <x-icon name="minus" class="h-4 w-4" />
                                    </button>
                                    <input type="number" name="quantity" x-model.number="qty" :max="max" min="1" class="h-12 w-14 border-0 bg-transparent text-center text-sm font-semibold text-slate-900 focus:ring-0" required>
                                    <button type="button" @click="qty = Math.min(max, qty + 1)" class="flex h-12 w-12 items-center justify-center text-slate-500 transition hover:text-slate-900" aria-label="Increase quantity">
                                        <x-icon name="plus" class="h-4 w-4" />
                                    </button>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg flex-1">
                                    <x-icon name="shopping-cart" class="h-5 w-5" />
                                    Add to cart
                                </button>
                            </div>
                        </form>
                    @else
                        <button disabled class="btn btn-secondary btn-lg mt-8 w-full cursor-not-allowed opacity-60">Out of stock</button>
                    @endif
                @else
                    <div class="mt-8">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-full">Sign in to add to cart</a>
                    </div>
                @endauth

                <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @php
                        $perks = [
                            ['Free shipping', 'On orders over $50', 'truck'],
                            ['30-day returns', 'Hassle-free refunds', 'arrow-path'],
                            ['Secure checkout', 'Encrypted payments', 'lock-closed'],
                        ];
                    @endphp
                    @foreach($perks as [$title, $desc, $icon])
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                                <x-icon :name="$icon" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-bold text-slate-900">{{ $title }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $desc }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">← Continue shopping</a>
                </div>
            </div>
        </div>

        {{-- Reviews --}}
        <section id="reviews" class="mt-16 scroll-mt-28" data-reveal>
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                {{-- Summary --}}
                <div class="lg:col-span-1">
                    <div class="card card-pad lg:sticky lg:top-24">
                        <h2 class="text-lg font-bold text-slate-900">Customer reviews</h2>
                        <div class="mt-4 flex items-center gap-4">
                            <div class="text-5xl font-extrabold tracking-tight text-slate-900">{{ $reviewsCount ? $avgRating : '—' }}</div>
                            <div>
                                <div class="flex text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="h-5 w-5 {{ $i <= round($avgRating) ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                                <p class="mt-1 text-sm text-slate-500">Based on {{ $reviewsCount }} {{ Str::plural('review', $reviewsCount) }}</p>
                            </div>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success mt-5">{{ session('success') }}</div>
                        @endif
                    </div>
                </div>

                {{-- List + form --}}
                <div class="space-y-6 lg:col-span-2">
                    @if($errors->any())
                        <div class="alert alert-error">
                            <ul class="list-inside list-disc space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @auth
                        @php $userReview = $product->reviews()->where('user_id', auth()->id())->first(); @endphp

                        @if(!$userReview)
                            <div class="card card-pad">
                                <h3 class="text-base font-bold text-slate-900">Write a review</h3>
                                <form action="{{ route('reviews.store', $product) }}" method="POST" class="mt-4">
                                    @csrf
                                    <div x-data="{ selectedRating: 0, hoverRating: 0 }">
                                        <span class="label">Your rating</span>
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="rating" value="{{ $i }}" class="sr-only" x-model="selectedRating" required>
                                                    <svg class="h-8 w-8 transition-colors"
                                                         :class="(selectedRating >= {{ $i }}) || (selectedRating === 0 && hoverRating >= {{ $i }}) ? 'text-amber-400' : 'text-slate-200'"
                                                         fill="currentColor" viewBox="0 0 20 20"
                                                         @mouseenter="if (selectedRating === 0) hoverRating = {{ $i }}"
                                                         @mouseleave="hoverRating = 0">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" />
                                                    </svg>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label for="comment" class="label">Comment <span class="font-normal text-slate-400">(optional)</span></label>
                                        <textarea id="comment" name="comment" rows="4" class="textarea" placeholder="Share your experience with this product…"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-4">Submit review</button>
                                </form>
                            </div>
                        @else
                            <div class="card border-brand-200 bg-brand-50/50 p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-base font-bold text-slate-900">Your review</h3>
                                        <div class="mt-2 flex text-amber-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="h-4 w-4 {{ $i <= $userReview->rating ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" /></svg>
                                            @endfor
                                        </div>
                                        @if($userReview->comment)
                                            <p class="mt-3 text-sm text-slate-700">{{ $userReview->comment }}</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('reviews.destroy', $userReview) }}" method="POST" onsubmit="return confirm('Delete your review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-semibold text-rose-600 transition hover:text-rose-700">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="card card-pad text-center">
                            <p class="text-sm text-slate-500">Want to share your thoughts?</p>
                            <a href="{{ route('login') }}" class="btn btn-primary mt-3">Sign in to review</a>
                        </div>
                    @endauth

                    @php $reviews = $product->reviews()->with('user')->latest()->get(); @endphp

                    @if($reviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($reviews as $review)
                                <div class="card card-pad">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white">{{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}</span>
                                            <div>
                                                <p class="text-sm font-bold text-slate-900">{{ $review->user->name ?? 'Anonymous' }}</p>
                                                <p class="text-xs text-slate-400">{{ $review->created_at->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex text-amber-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="h-4 w-4 {{ $i <= $review->rating ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" /></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($review->comment)
                                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card card-pad text-center text-sm text-slate-500">No reviews yet. Be the first to review this product.</div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Related --}}
        @if($relatedProducts->count() > 0)
            <section class="mt-16" data-reveal>
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">You may also like</p>
                        <h2 class="section-title mt-1">Related products</h2>
                    </div>
                    @if($product->category)
                        <a href="{{ route('products.index', ['category' => $product->category]) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">View more</a>
                    @endif
                </div>
                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
