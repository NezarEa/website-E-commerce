<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-white">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200/50">
                    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main>
                <?php echo e($slot); ?>

            </main>

            <!-- Footer -->
            <footer class="bg-gradient-to-b from-gray-50 to-gray-100 border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                        <div>
                            <h3 class="font-bold text-lg text-gray-900 mb-4"><?php echo e(config('app.name', 'Saneyo')); ?></h3>
                            <p class="text-sm text-gray-600">Your modern shopping destination with quality products and fast delivery.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-4">Quick Links</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="<?php echo e(route('home')); ?>" class="text-gray-600 hover:text-gray-900">Home</a></li>
                                <li><a href="<?php echo e(route('products.index')); ?>" class="text-gray-600 hover:text-gray-900">Products</a></li>
                                <?php if(auth()->guard()->check()): ?>
                                    <li><a href="<?php echo e(route('orders.index')); ?>" class="text-gray-600 hover:text-gray-900">Orders</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-4">Account</h4>
                            <ul class="space-y-2 text-sm">
                                <?php if(auth()->guard()->check()): ?>
                                    <li><a href="<?php echo e(route('dashboard')); ?>" class="text-gray-600 hover:text-gray-900">Dashboard</a></li>
                                    <li><a href="<?php echo e(route('profile.edit')); ?>" class="text-gray-600 hover:text-gray-900">Profile</a></li>
                                <?php else: ?>
                                    <li><a href="<?php echo e(route('login')); ?>" class="text-gray-600 hover:text-gray-900">Sign In</a></li>
                                    <li><a href="<?php echo e(route('register')); ?>" class="text-gray-600 hover:text-gray-900">Register</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-4">Support</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="#" class="text-gray-600 hover:text-gray-900">Help Center</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-900">Contact Us</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-900">Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="border-t border-gray-300 pt-8">
                        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                            <p class="text-sm text-gray-600">&copy; 2026 <?php echo e(config('app.name', 'Saneyo')); ?>. All rights reserved.</p>
                            <div class="flex gap-4">
                                <a href="#" class="text-gray-600 hover:text-gray-900 transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                                <a href="#" class="text-gray-600 hover:text-gray-900 transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7-2.25 1-5.25 1.75-7.5 1.5 2.25-2.25 5.5-5 5.5-5"/></svg>
                                </a>
                                <a href="#" class="text-gray-600 hover:text-gray-900 transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.303 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/layouts/app.blade.php ENDPATH**/ ?>