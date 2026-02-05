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
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            <?php echo e(__('Admin - Users')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-4 border-b border-slate-200">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-slate-900">Users Management</h3>
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-medium rounded-full">
                                <?php echo e($users->total()); ?> total
                            </span>
                        </div>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <div class="relative">
                                <input type="text"
                                    id="searchInput"
                                    placeholder="Search users..."
                                    class="pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent w-full sm:w-64">
                                <svg class="absolute left-3 top-2.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <select id="roleFilter" class="px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                <option value="">All Roles</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                            </select>
                            <button onclick="exportUsers()" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Export CSV
                            </button>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div id="bulkActions" class="hidden mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" id="selectAll" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <label for="selectAll" class="text-sm font-medium text-slate-700">Select all (<?php echo e($users->total()); ?>)</label>
                                <span id="selectedCount" class="text-sm text-slate-600">0 selected</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <select id="bulkAction" class="px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="">Bulk Actions</option>
                                    <option value="make_admin">Make Admin</option>
                                    <option value="remove_admin">Remove Admin</option>
                                    <option value="delete">Delete Users</option>
                                </select>
                                <button onclick="applyBulkAction()" class="px-3 py-1.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" id="applyBulkBtn" disabled>
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full" id="usersTable">
                            <thead>
                                <tr class="border-b border-slate-200">
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">
                                        <input type="checkbox" id="bulkToggle" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    </th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">ID</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Name</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Email</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Role</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Orders</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Joined</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Last Active</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors user-row"
                                    data-id="<?php echo e($user->id); ?>"
                                    data-name="<?php echo e($user->name); ?>"
                                    data-email="<?php echo e($user->email); ?>"
                                    data-role="<?php echo e($user->role); ?>">
                                    <td class="py-3 px-4">
                                        <input type="checkbox" class="user-checkbox rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" value="<?php echo e($user->id); ?>">
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="font-medium text-slate-900">#<?php echo e($user->id); ?></span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-sm font-medium text-white"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-slate-900"><?php echo e($user->name); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <?php echo e($user->email); ?>

                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo e($user->role === 'admin' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800'); ?>">
                                            <?php echo e(ucfirst($user->role)); ?>

                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            <?php echo e($user->orders->count()); ?>

                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600"><?php echo e($user->created_at->format('M j, Y')); ?></td>
                                    <td class="py-3 px-4 text-slate-600">
                                        <?php echo e($user->updated_at->diffForHumans()); ?>

                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-1">
                                            <?php if($user->role !== 'admin'): ?>
                                            <form method="POST" action="<?php echo e(route('admin.users.make-admin', $user)); ?>" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <button type="submit" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="Make Admin">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                            </form>
                                            <?php else: ?>
                                            <form method="POST" action="<?php echo e(route('admin.users.remove-admin', $user)); ?>" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Remove Admin">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                    </svg>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                            <button class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors user-delete-btn" data-user-id='<?php echo e($user->id); ?>' title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-slate-600">
                            Showing <?php echo e($users->firstItem()); ?> to <?php echo e($users->lastItem()); ?> of <?php echo e($users->total()); ?> results
                        </div>
                        <?php echo e($users->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const roleFilter = document.getElementById('roleFilter');
            const userRows = document.querySelectorAll('.user-row');
            const bulkToggle = document.getElementById('bulkToggle');
            const selectAll = document.getElementById('selectAll');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            const bulkAction = document.getElementById('bulkAction');
            const applyBulkBtn = document.getElementById('applyBulkBtn');

            function filterUsers() {
                const searchTerm = searchInput.value.toLowerCase();
                const roleValue = roleFilter.value;

                userRows.forEach(row => {
                    const name = row.dataset.name.toLowerCase();
                    const email = row.dataset.email.toLowerCase();
                    const role = row.dataset.role;

                    const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
                    const matchesRole = !roleValue || role === roleValue;

                    if (matchesSearch && matchesRole) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            function updateSelectedCount() {
                const checked = document.querySelectorAll('.user-checkbox:checked');
                selectedCount.textContent = `${checked.length} selected`;

                if (checked.length > 0) {
                    bulkActions.classList.remove('hidden');
                    applyBulkBtn.disabled = false;
                } else {
                    bulkActions.classList.add('hidden');
                    applyBulkBtn.disabled = true;
                }
            }

            searchInput.addEventListener('input', filterUsers);
            roleFilter.addEventListener('change', filterUsers);

            bulkToggle.addEventListener('change', function() {
                userCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateSelectedCount();
            });

            selectAll.addEventListener('change', function() {
                userCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateSelectedCount();
            });

            userCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });

            bulkAction.addEventListener('change', function() {
                applyBulkBtn.disabled = !this.value;
            });

            // Event listener for delete button
            document.querySelectorAll('.user-delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    deleteUser(userId);
                });
            });
        });

        function applyBulkAction() {
            const checked = document.querySelectorAll('.user-checkbox:checked');
            const action = document.getElementById('bulkAction').value;
            const userIds = Array.from(checked).map(cb => cb.value);

            if (!action || userIds.length === 0) return;

            const actionTexts = {
                'make_admin': 'Make selected users admin?',
                'remove_admin': 'Remove admin privileges from selected users?',
                'delete': 'Delete selected users? This action cannot be undone.'
            };

            const titles = {
                'make_admin': 'Make Admin',
                'remove_admin': 'Remove Admin',
                'delete': 'Delete Users'
            };

            showConfirmModal(
                titles[action],
                actionTexts[action],
                () => performBulkAction(action, userIds)
            );
        }

        function performBulkAction(action, userIds) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/users/bulk-${action}`;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrf);

            userIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        function deleteUser(userId) {
            showConfirmModal(
                'Delete User',
                'Are you sure you want to delete this user? This action cannot be undone.',
                () => performDeleteUser(userId)
            );
        }

        function performDeleteUser(userId) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/users/${userId}`;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrf);

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            form.appendChild(method);

            document.body.appendChild(form);
            form.submit();
        }

        function exportUsers() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/users/export';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();
        }

        function showConfirmModal(title, message, onConfirm) {
            const modal = document.getElementById('confirmModal');
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalMessage').textContent = message;
            
            const confirmBtn = document.querySelector('[data-action="confirm"]');
            confirmBtn.onclick = onConfirm;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-40 animate-fade-in">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 animate-scale-in">
            <div class="p-6">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 mb-2"></h3>
                <p id="modalMessage" class="text-gray-600 mb-6"></p>
                <div class="flex gap-3 justify-end">
                    <button onclick="closeModal()" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors font-medium">
                        Cancel
                    </button>
                    <button data-action="confirm" class="px-4 py-2 text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors font-medium">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?><?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/admin/users.blade.php ENDPATH**/ ?>