<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div>
            <div class="text-sm text-gray-600">
                <a href="<?php echo e(route('products.index')); ?>" class="hover:text-gray-900">Products</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900"><?php echo e($product->name); ?></span>
            </div>
            <h2 class="mt-1 font-semibold text-xl text-gray-800 leading-tight"><?php echo e($product->name); ?></h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="relative bg-gray-100 aspect-[4/3] lg:aspect-auto lg:min-h-[520px]">
                            <?php if($product->image_url): ?>
                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover" />
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-sm text-gray-500">No image</div>
                            <?php endif; ?>

                            <div class="absolute top-4 left-4 flex items-center gap-2">
                                <?php if($product->category): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-white/90 text-gray-800 border border-white"><?php echo e($product->category); ?></span>
                                <?php endif; ?>
                                <?php if($product->stock > 0): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">In stock</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Out of stock</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 lg:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h1 class="text-2xl font-semibold text-gray-900"><?php echo e($product->name); ?></h1>
                                <?php if($product->category): ?>
                                    <div class="mt-1 text-sm text-gray-600"><?php echo e($product->category); ?></div>
                                <?php endif; ?>
                                <?php if($product->reviews_count > 0): ?>
                                    <?php
                                        $avgRating = round($product->reviews_avg_rating ?? 0, 1);
                                    ?>
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="flex items-center">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <svg class="w-4 h-4 <?php echo e($i <= round($avgRating) ? '' : 'text-gray-300'); ?>" style="<?php echo e($i <= round($avgRating) ? 'color: #FFD700;' : ''); ?>" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-sm text-gray-600">(<?php echo e($avgRating); ?>) - <?php echo e($product->reviews_count); ?> <?php echo e($product->reviews_count === 1 ? 'review' : 'reviews'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="text-2xl font-semibold text-gray-900">$<?php echo e(number_format($product->price, 2)); ?></div>
                        </div>

                        <div class="mt-5 text-sm text-gray-700 whitespace-pre-line">
                            <?php echo e($product->description ?: 'No description provided.'); ?>

                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="text-xs text-gray-500">Availability</div>
                                <div class="mt-1 text-sm font-semibold text-gray-900"><?php echo e($product->stock > 0 ? 'Available' : 'Not available'); ?></div>
                            </div>
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="text-xs text-gray-500">Stock</div>
                                <div class="mt-1 text-sm font-semibold text-gray-900"><?php echo e($product->stock); ?></div>
                            </div>
                        </div>

                        <?php if(auth()->guard()->check()): ?>
                            <?php if($product->stock > 0): ?>
                                <form action="<?php echo e(route('cart.store', $product)); ?>" method="POST" class="mt-6">
                                    <?php echo csrf_field(); ?>
                                    <div class="flex items-center gap-3 mb-4">
                                        <label for="quantity" class="label mb-0">Quantity:</label>
                                        <input 
                                            type="number" 
                                            id="quantity"
                                            name="quantity" 
                                            value="1" 
                                            min="1" 
                                            max="<?php echo e($product->stock); ?>"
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
                            <?php else: ?>
                                <div class="mt-6">
                                    <button disabled class="btn btn-secondary w-full btn-lg opacity-50 cursor-not-allowed">
                                        Out of Stock
                                    </button>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="mt-6">
                                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-full btn-lg">Login to Add to Cart</a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary w-full text-center">Continue shopping</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-10">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 lg:p-7">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Customer Reviews</h3>

                    <?php if(session('success')): ?>
                        <div class="mb-6 alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="mb-6 alert alert-error">
                            <ul class="list-disc list-inside">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Add Review Form (for authenticated users who haven't reviewed) -->
                    <?php if(auth()->guard()->check()): ?>
                        <?php
                            $userReview = $product->reviews()->where('user_id', auth()->id())->first();
                        ?>
                        <?php if(!$userReview): ?>
                            <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <h4 class="font-semibold text-gray-900 mb-4">Write a Review</h4>
                                <form action="<?php echo e(route('reviews.store', $product)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <div class="mb-4">
                                        <label class="label">Rating <span class="text-red-500">*</span></label>
                                        <div class="flex items-center gap-2" x-data="{ selectedRating: 0, hoverRating: 0 }">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <label class="cursor-pointer">
                                                    <input 
                                                        type="radio" 
                                                        name="rating" 
                                                        value="<?php echo e($i); ?>" 
                                                        class="sr-only" 
                                                        x-model="selectedRating"
                                                        required
                                                    >
                                                    <svg 
                                                        class="w-8 h-8 transition-colors"
                                                        :class="(selectedRating > 0 && selectedRating >= <?php echo e($i); ?>) || (selectedRating === 0 && hoverRating >= <?php echo e($i); ?>) ? '' : 'text-gray-300'"
                                                        :style="(selectedRating > 0 && selectedRating >= <?php echo e($i); ?>) || (selectedRating === 0 && hoverRating >= <?php echo e($i); ?>) ? 'color: #FFD700;' : ''"
                                                        fill="currentColor" 
                                                        viewBox="0 0 20 20"
                                                        @mouseenter="if (selectedRating === 0) hoverRating = <?php echo e($i); ?>"
                                                        @mouseleave="if (selectedRating === 0) hoverRating = 0"
                                                    >
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                </label>
                                            <?php endfor; ?>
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
                        <?php else: ?>
                            <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-2">Your Review</h4>
                                        <div class="flex items-center gap-2 mb-2">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <svg class="w-4 h-4 <?php echo e($i <= $userReview->rating ? '' : 'text-gray-300'); ?>" style="<?php echo e($i <= $userReview->rating ? 'color: #FFD700;' : ''); ?>" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            <?php endfor; ?>
                                        </div>
                                        <?php if($userReview->comment): ?>
                                            <p class="text-sm text-gray-700"><?php echo e($userReview->comment); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <form action="<?php echo e(route('reviews.destroy', $userReview)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete your review?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200 text-center">
                            <p class="text-sm text-gray-600 mb-2">Want to share your thoughts?</p>
                            <a href="<?php echo e(route('login')); ?>" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Login to write a review</a>
                        </div>
                    <?php endif; ?>

                    <!-- Reviews List -->
                    <?php
                        $reviews = $product->reviews()->with('user')->latest()->get();
                    ?>
                    <?php if($reviews->count() > 0): ?>
                        <div class="space-y-6">
                            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <p class="font-semibold text-gray-900"><?php echo e($review->user->name); ?></p>
                                            <p class="text-xs text-gray-500"><?php echo e($review->created_at->format('M d, Y')); ?></p>
                                        </div>
                                        <div class="flex items-center">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <svg class="w-4 h-4 <?php echo e($i <= $review->rating ? '' : 'text-gray-300'); ?>" style="<?php echo e($i <= $review->rating ? 'color: #FFD700;' : ''); ?>" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <?php if($review->comment): ?>
                                        <p class="text-sm text-gray-700 mt-2"><?php echo e($review->comment); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-500">
                            <p>No reviews yet. Be the first to review this product!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Related Products -->
            <div class="mt-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Related products</h3>
                    <a href="<?php echo e(route('products.index', ['category' => $product->category])); ?>" class="text-sm text-gray-600 hover:text-gray-900">View more</a>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <?php $__empty_1 = true; $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('products.show', $related)); ?>" class="group rounded-xl border border-gray-200 bg-white overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition">
                            <div class="relative aspect-[4/3] bg-gray-100">
                                <?php if($related->image_url): ?>
                                    <img src="<?php echo e($related->image_url); ?>" alt="<?php echo e($related->name); ?>" class="w-full h-full object-cover" />
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-sm text-gray-500">No image</div>
                                <?php endif; ?>
                            </div>

                            <div class="p-4">
                                <div class="font-semibold text-gray-900 group-hover:text-blue-700 line-clamp-2"><?php echo e($related->name); ?></div>
                                <div class="mt-1 flex items-center justify-between">
                                    <div class="text-sm font-semibold text-gray-900">$<?php echo e(number_format($related->price, 2)); ?></div>
                                    <div class="text-xs text-gray-500">Stock: <?php echo e($related->stock); ?></div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full">
                            <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-sm text-gray-600">
                                No related products found.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/products/show.blade.php ENDPATH**/ ?>