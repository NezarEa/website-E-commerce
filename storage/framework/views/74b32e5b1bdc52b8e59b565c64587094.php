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
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 leading-tight">Products 🛍️</h2>
                <p class="mt-2 text-gray-600">Browse and discover amazing products</p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-gradient-to-b from-white to-gray-50 min-h-screen">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Sidebar Filters -->
                <div class="lg:col-span-3">
                    <div class="sticky top-20 card">
                        <div class="mb-6 pb-6 border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900">Filters 🔍</h3>
                            <p class="text-sm text-gray-600 mt-2">Narrow down your search</p>
                        </div>

                        <form method="GET" action="<?php echo e(route('products.index')); ?>" class="space-y-6">
                            <!-- Search -->
                            <div>
                                <label class="label">Search Products</label>
                                <input type="text" id="q" name="q" class="input" value="<?php echo e(request('q')); ?>" placeholder="Search by name..." />
                            </div>

                            <!-- Category -->
                            <div>
                                <label class="label">Category</label>
                                <select id="category" name="category" class="select">
                                    <option value="">All Categories</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category); ?>" <?php if(request('category') === $category): echo 'selected'; endif; ?>><?php echo e($category); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Price Range -->
                            <div>
                                <label class="label">Price Range</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <input type="number" id="min_price" name="min_price" type="number" step="0.01" class="input text-sm" value="<?php echo e(request('min_price')); ?>" placeholder="Min" />
                                    </div>
                                    <div>
                                        <input type="number" id="max_price" name="max_price" type="number" step="0.01" class="input text-sm" value="<?php echo e(request('max_price')); ?>" placeholder="Max" />
                                    </div>
                                </div>
                            </div>

                            <!-- Sort -->
                            <div>
                                <label class="label">Sort By</label>
                                <select id="sort" name="sort" class="select">
                                    <option value="">Newest</option>
                                    <option value="price_asc" <?php if(request('sort') === 'price_asc'): echo 'selected'; endif; ?>>Price: Low to High</option>
                                    <option value="price_desc" <?php if(request('sort') === 'price_desc'): echo 'selected'; endif; ?>>Price: High to Low</option>
                                    <option value="name_asc" <?php if(request('sort') === 'name_asc'): echo 'selected'; endif; ?>>Name: A to Z</option>
                                    <option value="name_desc" <?php if(request('sort') === 'name_desc'): echo 'selected'; endif; ?>>Name: Z to A</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3">
                                <button type="submit" class="btn btn-primary flex-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Apply
                                </button>
                                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary flex-1">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="lg:col-span-9">
                    <!-- Results Info -->
                    <div class="mb-6 flex items-center justify-between flex-col sm:flex-row gap-4">
                        <div class="text-sm text-gray-600">
                            <?php if($products->total() > 0): ?>
                                Showing <span class="font-bold text-gray-900"><?php echo e($products->firstItem()); ?>-<?php echo e($products->lastItem()); ?></span> of <span class="font-bold text-gray-900"><?php echo e($products->total()); ?></span> products
                            <?php else: ?>
                                No results found
                            <?php endif; ?>
                        </div>

                        <!-- Active Filters -->
                        <?php if(request('q') || request('category') || request('min_price') || request('max_price')): ?>
                            <div class="flex flex-wrap items-center gap-2">
                                <?php if(request('q')): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        <?php echo e(request('q')); ?>

                                        <a href="<?php echo e(route('products.index')); ?>" class="hover:text-blue-900">×</a>
                                    </span>
                                <?php endif; ?>
                                <?php if(request('category')): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                        <?php echo e(request('category')); ?>

                                        <a href="<?php echo e(route('products.index')); ?>" class="hover:text-purple-900">×</a>
                                    </span>
                                <?php endif; ?>
                                <?php if(request('min_price')): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        Min: $<?php echo e(request('min_price')); ?>

                                        <a href="<?php echo e(route('products.index')); ?>" class="hover:text-green-900">×</a>
                                    </span>
                                <?php endif; ?>
                                <?php if(request('max_price')): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium bg-orange-100 text-orange-800">
                                        Max: $<?php echo e(request('max_price')); ?>

                                        <a href="<?php echo e(route('products.index')); ?>" class="hover:text-orange-900">×</a>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Products -->
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php if($loop->first): ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                        <?php endif; ?>

                        <a href="<?php echo e(route('products.show', $product)); ?>" class="group">
                            <div class="card overflow-hidden h-full flex flex-col hover:shadow-xl hover:scale-105 transition-all duration-300">
                                <!-- Product Image -->
                                <div class="relative aspect-square bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                                    <?php if($product->image_url): ?>
                                        <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" />
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Category Badge -->
                                    <?php if($product->category): ?>
                                        <div class="absolute top-3 left-3">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-white/95 text-gray-900 shadow-md"><?php echo e($product->category); ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Stock Badge -->
                                    <div class="absolute bottom-3 right-3">
                                        <?php if($product->stock > 0): ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500/90 text-white">In Stock</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-500/90 text-white">Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1 p-4 flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2"><?php echo e($product->name); ?></h3>
                                        <p class="text-sm text-gray-600 mt-2 line-clamp-2"><?php echo e(substr($product->description ?? 'Quality product', 0, 60)); ?>...</p>
                                    </div>

                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="text-2xl font-bold text-gray-900">$<?php echo e(number_format($product->price, 2)); ?></div>
                                            <div class="text-xs font-semibold text-gray-500">Stock: <?php echo e($product->stock); ?></div>
                                        </div>
                                        <button class="btn btn-primary w-full text-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                            View Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <?php if($loop->last): ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full">
                            <div class="card border-2 border-dashed border-gray-300 bg-gradient-to-br from-gray-50 to-blue-50">
                                <div class="text-center py-16">
                                    <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">No Products Found</h3>
                                    <p class="text-gray-600 mb-6">Try adjusting your filters or search terms</p>
                                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Reset Filters
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Pagination -->
                    <?php if($products->total() > 0): ?>
                        <div class="mt-8">
                            <?php echo e($products->links()); ?>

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
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/products/index.blade.php ENDPATH**/ ?>