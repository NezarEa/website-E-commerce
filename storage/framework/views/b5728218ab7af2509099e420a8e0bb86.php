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
                <div class="text-sm text-gray-600">
                    <a href="<?php echo e(route('orders.index')); ?>" class="hover:text-gray-900">Orders</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-900"><?php echo e($order->order_number); ?></span>
                </div>
                <h2 class="mt-1 font-bold text-3xl text-gray-900 leading-tight">Order Details</h2>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-gradient-to-b from-white to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-6 alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Items -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Info -->
                    <div class="card">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Order Information</h3>
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold
                                <?php if($order->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($order->status === 'processing'): ?> bg-blue-100 text-blue-800
                                <?php elseif($order->status === 'shipped'): ?> bg-purple-100 text-purple-800
                                <?php elseif($order->status === 'delivered'): ?> bg-green-100 text-green-800
                                <?php else: ?> bg-red-100 text-red-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst($order->status)); ?>

                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Order Number</p>
                                <p class="font-semibold text-gray-900 mt-1"><?php echo e($order->order_number); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Order Date</p>
                                <p class="font-semibold text-gray-900 mt-1"><?php echo e($order->created_at->format('M d, Y H:i')); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Order Items</h3>
                        
                        <div class="space-y-4">
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-start gap-4 pb-4 border-b border-gray-200 last:border-0 last:pb-0">
                                    <div class="flex-shrink-0 w-20 h-20 rounded-lg bg-gray-100 overflow-hidden">
                                        <?php if($item->product->image_url): ?>
                                            <img src="<?php echo e($item->product->image_url); ?>" alt="<?php echo e($item->product->name); ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No image</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1">
                                        <a href="<?php echo e(route('products.show', $item->product)); ?>" class="block">
                                            <h4 class="font-semibold text-gray-900 hover:text-blue-600 transition-colors"><?php echo e($item->product->name); ?></h4>
                                        </a>
                                        <p class="text-sm text-gray-600 mt-1">Quantity: <?php echo e($item->quantity); ?></p>
                                        <p class="text-sm font-semibold text-gray-900 mt-2">$<?php echo e(number_format($item->price, 2)); ?> each</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Subtotal</p>
                                        <p class="text-lg font-bold text-gray-900">$<?php echo e(number_format($item->subtotal, 2)); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                <span class="font-medium text-gray-900">$<?php echo e(number_format($order->total, 2)); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-medium text-gray-900">Free</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between">
                                <span class="font-bold text-gray-900">Total</span>
                                <span class="font-bold text-xl text-gray-900">$<?php echo e(number_format($order->total, 2)); ?></span>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-secondary w-full text-center">
                                Back to Orders
                            </a>
                        </div>
                    </div>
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
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/orders/show.blade.php ENDPATH**/ ?>