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
            <?php echo e(__('Admin - Settings')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- General Settings -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                            <h3 class="text-lg font-semibold text-gray-800">General Settings</h3>
                        </div>
                        <div class="p-6">
                            <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" class="space-y-6">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                
                                <!-- Site Information -->
                                <div class="border-b border-gray-200 pb-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-4">Site Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="site_name" class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                                            <input type="text" 
                                                   id="site_name" 
                                                   name="site_name" 
                                                   value="<?php echo e(config('app.name')); ?>"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                        <div>
                                            <label for="site_email" class="block text-sm font-medium text-gray-700 mb-2">Site Email</label>
                                            <input type="email" 
                                                   id="site_email" 
                                                   name="site_email" 
                                                   value="<?php echo e(config('mail.from.address')); ?>"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                    </div>
                                </div>

                                <!-- Email Settings -->
                                <div class="border-b border-gray-200 pb-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-4">Email Settings</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="mail_driver" class="block text-sm font-medium text-gray-700 mb-2">Mail Driver</label>
                                            <select id="mail_driver" 
                                                    name="mail_driver" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="smtp" <?php echo e(config('mail.default') === 'smtp' ? 'selected' : ''); ?>>SMTP</option>
                                                <option value="mail" <?php echo e(config('mail.default') === 'mail' ? 'selected' : ''); ?>>Mail</option>
                                                <option value="sendmail" <?php echo e(config('mail.default') === 'sendmail' ? 'selected' : ''); ?>>Sendmail</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="mail_host" class="block text-sm font-medium text-gray-700 mb-2">Mail Host</label>
                                            <input type="text" 
                                                   id="mail_host" 
                                                   name="mail_host" 
                                                   value="<?php echo e(config('mail.mailers.smtp.host')); ?>"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                    </div>
                                </div>

                                <!-- System Settings -->
                                <div class="pb-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-4">System Settings</h4>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <label for="user_registration" class="text-sm font-medium text-gray-700">User Registration</label>
                                                <p class="text-xs text-gray-500">Allow new users to register</p>
                                            </div>
                                            <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                                <input type="checkbox" 
                                                       id="user_registration" 
                                                       name="user_registration" 
                                                       value="1"
                                                       <?php echo e(config('app.user_registration', true) ? 'checked' : ''); ?>

                                                       class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-2 appearance-none cursor-pointer"/>
                                                <label for="user_registration" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <label for="email_verification" class="text-sm font-medium text-gray-700">Email Verification</label>
                                                <p class="text-xs text-gray-500">Require email verification for new users</p>
                                            </div>
                                            <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                                <input type="checkbox" 
                                                       id="email_verification" 
                                                       name="email_verification" 
                                                       value="1"
                                                       <?php echo e(config('auth.email_verification', false) ? 'checked' : ''); ?>

                                                       class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-2 appearance-none cursor-pointer"/>
                                                <label for="email_verification" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="px-6 py-2 bg-blue-500 text-white font-medium rounded-lg hover:bg-blue-600 transition-colors">
                                        Save Settings
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- System Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                            <h3 class="text-lg font-semibold text-gray-800">System Information</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm font-medium text-gray-700">Laravel Version</span>
                                <span class="text-sm text-gray-600"><?php echo e(app()->version()); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm font-medium text-gray-700">PHP Version</span>
                                <span class="text-sm text-gray-600"><?php echo e(PHP_VERSION); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm font-medium text-gray-700">Environment</span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo e(config('app.env') === 'production' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'); ?>">
                                    <?php echo e(config('app.env')); ?>

                                </span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm font-medium text-gray-700">Database</span>
                                <span class="text-sm text-gray-600"><?php echo e(config('database.default')); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm font-medium text-gray-700">Cache Driver</span>
                                <span class="text-sm text-gray-600"><?php echo e(config('cache.default')); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-sm font-medium text-gray-700">Server Time</span>
                                <span class="text-sm text-gray-600"><?php echo e(now()->format('Y-m-d H:i:s')); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden mt-6">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                            <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <button onclick="clearCache()" class="w-full flex items-center justify-center px-4 py-2 bg-yellow-500 text-white font-medium rounded-lg hover:bg-yellow-600 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Clear Cache
                            </button>
                            <button onclick="optimizeDatabase()" class="w-full flex items-center justify-center px-4 py-2 bg-purple-500 text-white font-medium rounded-lg hover:bg-purple-600 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                </svg>
                                Optimize Database
                            </button>
                            <button onclick="backupDatabase()" class="w-full flex items-center justify-center px-4 py-2 bg-green-500 text-white font-medium rounded-lg hover:bg-green-600 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Backup Database
                            </button>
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

<!-- Confirmation Modal -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-[9999] animate-fade-in" style="display: none !important;">
    <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 animate-scale-in relative">
        <div class="p-6">
            <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 mb-2"></h3>
            <p id="modalMessage" class="text-gray-600 mb-6"></p>
            <div class="flex gap-3 justify-end">
                <button onclick="closeModal()" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors font-medium">
                    Cancel
                </button>
                <button data-action="confirm" class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors font-medium">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>

    <style>
    .toggle-checkbox:checked {
        border-color: #3b82f6;
        background-color: #3b82f6;
    }
    .toggle-checkbox:checked + .toggle-label {
        background-color: #3b82f6;
    }
    .toggle-checkbox:checked + .toggle-label:before {
        transform: translateX(100%);
        background-color: white;
    }
    .toggle-label:before {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: white;
        transition: transform 0.3s;
    }

    /* Ensure modal is always on top and centered */
    #confirmModal {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        align-items: center !important;
        justify-content: center !important;
        z-index: 9999 !important;
    }

    #confirmModal.hidden {
        display: none !important;
    }

    #confirmModal.flex {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    </style>

    <style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes scaleIn {
        from { 
            opacity: 0; 
            transform: scale(0.95); 
        }
        to { 
            opacity: 1; 
            transform: scale(1); 
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.2s ease-in-out;
    }

    .animate-scale-in {
        animation: scaleIn 0.2s ease-in-out;
    }
    </style>

    <script>
    function clearCache() {
        showConfirmModal(
            'Clear Application Cache',
            'Are you sure you want to clear the application cache? This will remove all cached data and may temporarily slow down the application.',
            () => performClearCache()
        );
    }

    function performClearCache() {
        const confirmBtn = document.querySelector('[data-action="confirm"]');
        const originalText = confirmBtn.textContent;
        confirmBtn.textContent = 'Clearing...';
        confirmBtn.disabled = true;

        fetch('/admin/settings/clear-cache', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeModal();
                showSuccessNotification('Cache cleared successfully!');
            } else {
                closeModal();
                showErrorNotification('Error clearing cache');
            }
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            closeModal();
            showErrorNotification('Error clearing cache');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        });
    }

    function optimizeDatabase() {
        showConfirmModal(
            'Optimize Database',
            'Are you sure you want to optimize the database? This may take a few moments and will temporarily lock some tables.',
            () => performDatabaseOptimization()
        );
    }

    function performDatabaseOptimization() {
        const confirmBtn = document.querySelector('[data-action="confirm"]');
        const originalText = confirmBtn.textContent;
        confirmBtn.textContent = 'Optimizing...';
        confirmBtn.disabled = true;

        fetch('/admin/settings/optimize-database', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeModal();
                showSuccessNotification('Database optimized successfully!');
            } else {
                closeModal();
                showErrorNotification('Error optimizing database');
            }
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            closeModal();
            showErrorNotification('Error optimizing database');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        });
    }

    function backupDatabase() {
        showConfirmModal(
            'Backup Database',
            'Are you sure you want to backup the database? The backup file will be downloaded to your computer.',
            () => {
                window.location.href = '/admin/settings/backup-database';
                closeModal();
            }
        );
    }

    function showConfirmModal(title, message, onConfirm) {
        const modal = document.getElementById('confirmModal');
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalMessage').textContent = message;
        
        const confirmBtn = document.querySelector('[data-action="confirm"]');
        confirmBtn.onclick = onConfirm;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.style.display = 'flex';
    }

    function closeModal() {
        const modal = document.getElementById('confirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.style.display = 'none';
    }

    function showSuccessNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 animate-fade-in';
        notification.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            ${message}
        `;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }

    function showErrorNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 animate-fade-in';
        notification.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            ${message}
        `;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }
    </script>
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/admin/settings.blade.php ENDPATH**/ ?>