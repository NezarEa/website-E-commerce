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
            <?php echo e(__('Admin - Activity Logs')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-gray-800">Activity Logs</h3>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                <?php echo e($activities->total()); ?> total
                            </span>
                        </div>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <div class="relative">
                                <input type="text" 
                                       id="searchInput" 
                                       placeholder="Search activities..." 
                                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-full sm:w-64">
                                <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <select id="actionFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">All Actions</option>
                                <option value="created">Created</option>
                                <option value="updated">Updated</option>
                                <option value="deleted">Deleted</option>
                                <option value="login">Login</option>
                                <option value="logout">Logout</option>
                            </select>
                            <input type="date" 
                                   id="dateFrom" 
                                   placeholder="From date" 
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <input type="date" 
                                   id="dateTo" 
                                   placeholder="To date" 
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <button onclick="exportLogs()" class="inline-flex items-center px-4 py-2 bg-green-500 text-white font-medium rounded-lg hover:bg-green-600 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Export CSV
                            </button>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full" id="activitiesTable">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Timestamp</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">User</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Action</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Subject</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Description</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors activity-row" 
                                    data-action="<?php echo e($activity->action); ?>" 
                                    data-user="<?php echo e($activity->user ? $activity->user->name : ''); ?>"
                                    data-description="<?php echo e($activity->description ?? ''); ?>"
                                    data-date="<?php echo e($activity->created_at->format('Y-m-d')); ?>">
                                    <td class="py-3 px-4">
                                        <div class="text-sm">
                                            <div class="text-gray-900"><?php echo e($activity->created_at->format('M j, Y')); ?></div>
                                            <div class="text-xs text-gray-500"><?php echo e($activity->created_at->format('H:i:s')); ?></div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <?php if($activity->user): ?>
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center mr-2">
                                                    <span class="text-xs font-medium text-white"><?php echo e(strtoupper(substr($activity->user->name, 0, 1))); ?></span>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900 text-sm"><?php echo e($activity->user->name); ?></div>
                                                    <div class="text-xs text-gray-500"><?php echo e($activity->user->email); ?></div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-500 text-sm">System</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo e($activity->action === 'created' ? 'bg-green-100 text-green-800' :
                                            ($activity->action === 'updated' ? 'bg-blue-100 text-blue-800' :
                                            ($activity->action === 'deleted' ? 'bg-red-100 text-red-800' :
                                            ($activity->action === 'login' ? 'bg-purple-100 text-purple-800' :
                                            ($activity->action === 'logout' ? 'bg-gray-100 text-gray-800' :
                                            'bg-yellow-100 text-yellow-800'))))); ?>">
                                            <?php echo e(ucfirst($activity->action)); ?>

                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <?php if($activity->subject): ?>
                                            <div class="text-sm">
                                                <div class="font-medium text-gray-900"><?php echo e(class_basename($activity->subject_type)); ?></div>
                                                <div class="text-xs text-gray-500">ID: <?php echo e($activity->subject_id); ?></div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-500 text-sm">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm text-gray-600 max-w-xs truncate" title="<?php echo e($activity->description); ?>">
                                            <?php echo e($activity->description ?: '-'); ?>

                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm text-gray-600 font-mono">
                                            <?php echo e($activity->ip_address ?: '-'); ?>

                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            Showing <?php echo e($activities->firstItem()); ?> to <?php echo e($activities->lastItem()); ?> of <?php echo e($activities->total()); ?> results
                        </div>
                        <?php echo e($activities->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const actionFilter = document.getElementById('actionFilter');
        const dateFrom = document.getElementById('dateFrom');
        const dateTo = document.getElementById('dateTo');
        const activityRows = document.querySelectorAll('.activity-row');

        function filterActivities() {
            const searchTerm = searchInput.value.toLowerCase();
            const actionValue = actionFilter.value;
            const fromDate = dateFrom.value;
            const toDate = dateTo.value;

            activityRows.forEach(row => {
                const action = row.dataset.action.toLowerCase();
                const user = row.dataset.user.toLowerCase();
                const description = row.dataset.description.toLowerCase();
                const date = row.dataset.date;

                const matchesSearch = action.includes(searchTerm) || user.includes(searchTerm) || description.includes(searchTerm);
                const matchesAction = !actionValue || action === actionValue.toLowerCase();
                const matchesDate = (!fromDate || date >= fromDate) && (!toDate || date <= toDate);

                if (matchesSearch && matchesAction && matchesDate) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterActivities);
        actionFilter.addEventListener('change', filterActivities);
        dateFrom.addEventListener('change', filterActivities);
        dateTo.addEventListener('change', filterActivities);
    });

    function exportLogs() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/activity-logs/export';
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrf);

        // Add filter values
        const actionFilter = document.getElementById('actionFilter').value;
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo = document.getElementById('dateTo').value;

        if (actionFilter) {
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = actionFilter;
            form.appendChild(actionInput);
        }

        if (dateFrom) {
            const dateFromInput = document.createElement('input');
            dateFromInput.type = 'hidden';
            dateFromInput.name = 'date_from';
            dateFromInput.value = dateFrom;
            form.appendChild(dateFromInput);
        }

        if (dateTo) {
            const dateToInput = document.createElement('input');
            dateToInput.type = 'hidden';
            dateToInput.name = 'date_to';
            dateToInput.value = dateTo;
            form.appendChild(dateToInput);
        }

        document.body.appendChild(form);
        form.submit();
    }
    </script>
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
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/admin/activity-logs.blade.php ENDPATH**/ ?>