<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Order Details')); ?> #<?php echo e($order->id); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Order Header -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800">Order Information</h3>
                        <div class="flex items-center space-x-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo e($order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : 
                                ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                'bg-red-100 text-red-800'))); ?>">
                                <?php echo e(ucfirst($order->status)); ?>

                            </span>
                            <span class="text-sm text-gray-600">
                                Placed <?php echo e($order->created_at->diffForHumans()); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Customer Information -->
                    <div class="mb-8">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Customer Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-500">Name</p>
                                <p class="font-medium"><?php echo e($order->user->name); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($order->user->email); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Shipping Address</p>
                                <p class="font-medium">
                                    <?php echo e($order->shipping_address ?? 'Not provided'); ?>

                                </p>
                                <p class="text-sm text-gray-500">
                                    <?php echo e($order->shipping_city ?? ''); ?> <?php echo e($order->shipping_state ?? ''); ?> <?php echo e($order->shipping_zip ?? ''); ?>

                                </p>
                                <p class="text-sm text-gray-500">
                                    <?php echo e($order->shipping_country ?? ''); ?>

                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="mb-8">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Order Items</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <?php if($item->product->image_url): ?>
                                                    <img src="<?php echo e($item->product->image_url); ?>" alt="<?php echo e($item->product->name); ?>" class="w-10 h-10 object-cover rounded">
                                                <?php else: ?>
                                                    <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.708 0l-1.414 1.414a2 2 0 01-2.708 0L4 12.586l4.293 4.293a2 2 0 001.414 0l-4-4m0 0l-4 4m0 0l4 4"/>
                                                        </svg>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <p class="font-medium text-gray-900"><?php echo e($item->product->name); ?></p>
                                                    <p class="text-sm text-gray-500"><?php echo e($item->product->slug); ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-medium">$<?php echo e(number_format($item->price, 2)); ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php echo e($item->quantity); ?>

                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-medium">$<?php echo e(number_format($item->price * $item->quantity, 2)); ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Subtotal</h4>
                            <p class="text-2xl font-bold text-gray-900">$<?php echo e(number_format($order->total, 2)); ?></p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Shipping</h4>
                            <p class="text-2xl font-bold text-gray-900">$<?php echo e(number_format($order->shipping_cost ?? 0, 2)); ?></p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Tax</h4>
                            <p class="text-2xl font-bold text-gray-900">$<?php echo e(number_format($order->tax ?? 0, 2)); ?></p>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h4 class="text-sm font-semibold text-blue-700 mb-2">Total</h4>
                            <p class="text-2xl font-bold text-blue-900">$<?php echo e(number_format($order->total + ($order->shipping_cost ?? 0) + ($order->tax ?? 0), 2)); ?></p>
                        </div>
                    </div>

                    <!-- Order Actions -->
                    <div class="flex justify-between items-center mt-6">
                        <div class="flex space-x-4">
                            <button onclick="window.print()" class="px-4 py-2 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 transition-colors">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 012-2v-2a2 2 0 01-2-2H5a2 2 0 00-2 2v2a2 2 0 002 2h14a2 2 0 002 2v-2a2 2 0 002-2h-2a2 2 0 00-2-2v-2a2 2 0 00-2-2H7a2 2 0 00-2-2v2a2 2 0 002 2zm2 4h1V6a2 2 0 012-2h6a2 2 0 012 2v6a2 2 0 012 2h6z"/>
                                </svg>
                                Print Order
                            </button>
                            <a href="<?php echo e(route('admin.orders')); ?>" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                Back to Orders
                            </a>
                        </div>
                        <div class="text-sm text-gray-500">
                            Order ID: #<?php echo e($order->id); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>