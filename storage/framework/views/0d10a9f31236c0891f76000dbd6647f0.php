<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Saneyo')); ?> - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

</head>

<body class="font-sans antialiased bg-slate-50 min-h-screen">
    <div class="flex flex-col h-screen overflow-hidden">
        <!-- Top Navbar -->
        <nav id="navbar" class="bg-slate-900 text-slate-900 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo/Brand -->
                    <div class="flex items-center gap-3">
                        <span class="text-xl font-bold hidden sm:inline text-white">Saneyo</span>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center gap-2 ml-auto">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-5 py-2 rounded-lg <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-slate-300' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 5h4" />
                            </svg>
                            Dashboard
                        </a>
                        <a href="<?php echo e(route('admin.users')); ?>" class="px-5 py-2 rounded-lg <?php echo e(request()->routeIs('admin.users*') ? 'bg-emerald-600 text-slate-300' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 12H9m6 0a4 4 0 01-4 4m4-4a4 4 0 00-4-4m12 0a8 8 0 11-16 0 8 8 0 0116 0z" />
                            </svg>
                            Users
                        </a>
                        <a href="<?php echo e(route('admin.products')); ?>" class="px-5 py-2 rounded-lg <?php echo e(request()->routeIs('admin.products*') ? 'bg-emerald-600 text-slate-300' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Products
                        </a>
                        <a href="<?php echo e(route('admin.orders')); ?>" class="px-5 py-2 rounded-lg <?php echo e(request()->routeIs('admin.orders*') ? 'bg-emerald-600 text-slate-300' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            Orders
                        </a>
                        <a href="<?php echo e(route('admin.activity-logs')); ?>" class="px-5 py-2 rounded-lg <?php echo e(request()->routeIs('admin.activity-logs') ? 'bg-emerald-600 text-slate-300' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Logs
                        </a>
                        <a href="<?php echo e(route('admin.settings')); ?>" class="px-5 py-2 rounded-lg <?php echo e(request()->routeIs('admin.settings') ? 'bg-emerald-600 text-slate-300' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Settings
                        </a>
                        <form method="POST" action="<?php echo e(route('admin.logout')); ?>" class="mt-2">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-sm text-white/80 hover:bg-white/10 hover:text-white rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-slate-300 hover:bg-slate-800 rounded-lg transition-colors ml-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Menu -->
                <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-slate-700 mt-2">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-4 py-2 rounded-lg <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors">Dashboard</a>
                    <a href="<?php echo e(route('admin.users')); ?>" class="block px-4 py-2 rounded-lg <?php echo e(request()->routeIs('admin.users*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors">Users</a>
                    <a href="<?php echo e(route('admin.products')); ?>" class="block px-4 py-2 rounded-lg <?php echo e(request()->routeIs('admin.products*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors">Products</a>
                    <a href="<?php echo e(route('admin.orders')); ?>" class="block px-4 py-2 rounded-lg <?php echo e(request()->routeIs('admin.orders*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors">Orders</a>
                    <a href="<?php echo e(route('admin.activity-logs')); ?>" class="block px-4 py-2 rounded-lg <?php echo e(request()->routeIs('admin.activity-logs') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors">Activity Logs</a>
                    <a href="<?php echo e(route('admin.settings')); ?>" class="block px-4 py-2 rounded-lg <?php echo e(request()->routeIs('admin.settings') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800'); ?> transition-colors">Settings</a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Page Header (Optional - for page titles) -->
            <header class="bg-white border-b border-slate-200 shadow-sm z-10 hidden md:block">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <?php
                    $pageTitle = match (true) {
                    request()->routeIs('admin.dashboard') => 'Dashboard',
                    request()->routeIs('admin.users*') => 'Users',
                    request()->routeIs('admin.products*') => 'Products',
                    request()->routeIs('admin.orders*') => 'Orders',
                    request()->routeIs('admin.activity-logs') => 'Activity Logs',
                    request()->routeIs('admin.settings') => 'Settings',
                    default => 'Admin',
                    };
                    ?>
                    <h2 class="text-2xl font-bold text-slate-900"><?php echo e($pageTitle); ?></h2>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="max-w-7xl mx-auto">
                    <?php if(isset($header)): ?>
                    <div class="bg-white border-b border-gray-200">
                        <div class="px-4 sm:px-6 lg:px-8 py-6">
                            <?php echo e($header); ?>

                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if(session('success')): ?>
                    <div class="px-4 sm:px-6 lg:px-8 py-4">
                        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <?php echo e(session('success')); ?>

                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="px-4 sm:px-6 lg:px-8 py-6">
                        <?php echo e($slot); ?>

                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

    <script>
        // Mobile menu toggle functionality
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Sidebar toggle functionality (kept for compatibility)
        function toggleSidebar() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>

</html><?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/layouts/admin.blade.php ENDPATH**/ ?>