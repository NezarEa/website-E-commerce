<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-sm text-gray-600">
                <a href="{{ route('products.index') }}" class="hover:text-gray-900">Products</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">{{ $product->name }}</span>
            </div>
            <h2 class="mt-1 font-semibold text-xl text-gray-800 leading-tight">{{ $product->name }}</h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="relative bg-gray-100 aspect-[4/3] lg:aspect-auto lg:min-h-[520px]">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-sm text-gray-500">No image</div>
                            @endif

                            <div class="absolute top-4 left-4 flex items-center gap-2">
                                @if($product->category)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-white/90 text-gray-800 border border-white">{{ $product->category }}</span>
                                @endif
                                @if($product->stock > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">In stock</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Out of stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 lg:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h1 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h1>
                                @if($product->category)
                                    <div class="mt-1 text-sm text-gray-600">{{ $product->category }}</div>
                                @endif
                                @if($product->reviews_count > 0)
                                    @php
                                        $avgRating = round($product->reviews_avg_rating ?? 0, 1);
                                    @endphp
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= round($avgRating) ? '' : 'text-gray-300' }}" style="{{ $i <= round($avgRating) ? 'color: #FFD700;' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-sm text-gray-600">({{ $avgRating }}) - {{ $product->reviews_count }} {{ $product->reviews_count === 1 ? 'review' : 'reviews' }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="text-2xl font-semibold text-gray-900">${{ number_format($product->price, 2) }}</div>
                        </div>

                        <div class="mt-5 text-sm text-gray-700 whitespace-pre-line">
                            {{ $product->description ?: 'No description provided.' }}
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="text-xs text-gray-500">Availability</div>
                                <div class="mt-1 text-sm font-semibold text-gray-900">{{ $product->stock > 0 ? 'Available' : 'Not available' }}</div>
                            </div>
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="text-xs text-gray-500">Stock</div>
                                <div class="mt-1 text-sm font-semibold text-gray-900">{{ $product->stock }}</div>
                            </div>
                        </div>

                        @auth
                            @if($product->stock > 0)
                                <form action="{{ route('cart.store', $product) }}" method="POST" class="mt-6">
                                    @csrf
                                    <div class="flex items-center gap-3 mb-4">
                                        <label for="quantity" class="label mb-0">Quantity:</label>
                                        <input 
                                            type="number" 
                                            id="quantity"
                                            name="quantity" 
                                            value="1" 
                                            min="1" 
                                            max="{{ $product->stock }}"
                                            class="w-20 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            required
                                        >
                                    </div>
                                    <button type="submit" class="btn btn-primary w-full btn-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Add to Cart
                                    </button>
                                </form>
                            @else
                                <div class="mt-6">
                                    <button disabled class="btn btn-secondary w-full btn-lg opacity-50 cursor-not-allowed">
                                        Out of Stock
                                    </button>
                                </div>
                            @endif
                        @else
                            <div class="mt-6">
                                <a href="{{ route('login') }}" class="btn btn-primary w-full btn-lg">Login to Add to Cart</a>
                            </div>
                        @endauth
                        
                        <div class="mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary w-full text-center">Continue shopping</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-10">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 lg:p-7">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Customer Reviews</h3>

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

                    <!-- Add Review Form (for authenticated users who haven't reviewed) -->
                    @auth
                        @php
                            $userReview = $product->reviews()->where('user_id', auth()->id())->first();
                        @endphp
                        @if(!$userReview)
                            <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <h4 class="font-semibold text-gray-900 mb-4">Write a Review</h4>
                                <form action="{{ route('reviews.store', $product) }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="label">Rating <span class="text-red-500">*</span></label>
                                        <div class="flex items-center gap-2" x-data="{ selectedRating: 0, hoverRating: 0 }">
                                            @for($i = 1; $i <= 5; $i++)
                                                <label class="cursor-pointer">
                                                    <input 
                                                        type="radio" 
                                                        name="rating" 
                                                        value="{{ $i }}" 
                                                        class="sr-only" 
                                                        x-model="selectedRating"
                                                        required
                                                    >
                                                    <svg 
                                                        class="w-8 h-8 transition-colors"
                                                        :class="(selectedRating > 0 && selectedRating >= {{ $i }}) || (selectedRating === 0 && hoverRating >= {{ $i }}) ? '' : 'text-gray-300'"
                                                        :style="(selectedRating > 0 && selectedRating >= {{ $i }}) || (selectedRating === 0 && hoverRating >= {{ $i }}) ? 'color: #FFD700;' : ''"
                                                        fill="currentColor" 
                                                        viewBox="0 0 20 20"
                                                        @mouseenter="if (selectedRating === 0) hoverRating = {{ $i }}"
                                                        @mouseleave="if (selectedRating === 0) hoverRating = 0"
                                                    >
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                </label>
                                            @endfor
                                            <span class="ml-2 text-sm text-gray-600" x-show="selectedRating > 0">
                                                (<span x-text="selectedRating"></span> / 5)
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">Click on a star to rate (1-5 stars)</p>
                                    </div>
                                    <div class="mb-4">
                                        <label class="label">Comment (optional)</label>
                                        <textarea name="comment" rows="4" class="input" placeholder="Share your thoughts about this product..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit Review</button>
                                </form>
                            </div>
                        @else
                            <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-2">Your Review</h4>
                                        <div class="flex items-center gap-2 mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $userReview->rating ? '' : 'text-gray-300' }}" style="{{ $i <= $userReview->rating ? 'color: #FFD700;' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        @if($userReview->comment)
                                            <p class="text-sm text-gray-700">{{ $userReview->comment }}</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('reviews.destroy', $userReview) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200 text-center">
                            <p class="text-sm text-gray-600 mb-2">Want to share your thoughts?</p>
                            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Login to write a review</a>
                        </div>
                    @endauth

                    <!-- Reviews List -->
                    @php
                        $reviews = $product->reviews()->with('user')->latest()->get();
                    @endphp
                    @if($reviews->count() > 0)
                        <div class="space-y-6">
                            @foreach($reviews as $review)
                                <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $review->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $review->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? '' : 'text-gray-300' }}" style="{{ $i <= $review->rating ? 'color: #FFD700;' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($review->comment)
                                        <p class="text-sm text-gray-700 mt-2">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>No reviews yet. Be the first to review this product!</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Related Products -->
            <div class="mt-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Related products</h3>
                    <a href="{{ route('products.index', ['category' => $product->category]) }}" class="text-sm text-gray-600 hover:text-gray-900">View more</a>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @forelse($relatedProducts as $related)
                        <a href="{{ route('products.show', $related) }}" class="group rounded-xl border border-gray-200 bg-white overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition">
                            <div class="relative aspect-[4/3] bg-gray-100">
                                @if($related->image_url)
                                    <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover" />
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-sm text-gray-500">No image</div>
                                @endif
                            </div>

                            <div class="p-4">
                                <div class="font-semibold text-gray-900 group-hover:text-blue-700 line-clamp-2">{{ $related->name }}</div>
                                <div class="mt-1 flex items-center justify-between">
                                    <div class="text-sm font-semibold text-gray-900">${{ number_format($related->price, 2) }}</div>
                                    <div class="text-xs text-gray-500">Stock: {{ $related->stock }}</div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full">
                            <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-sm text-gray-600">
                                No related products found.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
