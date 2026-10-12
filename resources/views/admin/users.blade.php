<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Users</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $users->total() }} registered users</p>
            </div>
            <button onclick="exportUsers()" class="btn btn-secondary self-start sm:self-auto">
                <x-icon name="arrow-down-tray" class="h-4 w-4" />
                Export CSV
            </button>
        </div>
    </x-slot>

    <div class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-xs">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="text" id="searchInput" placeholder="Search users…" class="input pl-9">
            </div>
            <select id="roleFilter" class="select w-full lg:w-auto">
                <option value="">All roles</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
        </div>

        {{-- Bulk actions --}}
        <div id="bulkActions" class="hidden border-b border-brand-100 bg-brand-50/60 px-5 py-3">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="selectAll" class="checkbox">
                    <label for="selectAll" class="text-sm font-medium text-slate-700">Select all</label>
                    <span id="selectedCount" class="text-sm text-slate-500">0 selected</span>
                </div>
                <div class="flex items-center gap-2">
                    <select id="bulkAction" class="select w-auto py-1.5 text-sm">
                        <option value="">Bulk actions</option>
                        <option value="make_admin">Make admin</option>
                        <option value="remove_admin">Remove admin</option>
                        <option value="delete">Delete users</option>
                    </select>
                    <button onclick="applyBulkAction()" id="applyBulkBtn" disabled class="btn btn-primary btn-sm disabled:cursor-not-allowed disabled:opacity-50">Apply</button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table" id="usersTable">
                <thead>
                    <tr>
                        <th class="w-10"><input type="checkbox" id="bulkToggle" class="checkbox"></th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Orders</th>
                        <th>Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="user-row" data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-role="{{ $user->role }}">
                            <td><input type="checkbox" class="user-checkbox checkbox" value="{{ $user->id }}"></td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $user->name }} <span class="text-xs font-normal text-slate-400">#{{ $user->id }}</span></p>
                                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge badge-success">Admin</span>
                                @else
                                    <span class="badge badge-neutral">User</span>
                                @endif
                            </td>
                            <td class="text-slate-600">{{ $user->orders->count() }}</td>
                            <td class="text-slate-500">{{ $user->created_at->format('M j, Y') }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    @if($user->role !== 'admin')
                                        <form method="POST" action="{{ route('admin.users.make-admin', $user) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-600" title="Make admin">
                                                <x-icon name="check" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.remove-admin', $user) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-amber-50 hover:text-amber-600" title="Remove admin">
                                                <x-icon name="user-minus" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                    <button class="user-delete-btn flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" data-user-id="{{ $user->id }}" title="Delete">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center text-sm text-slate-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="flex flex-col items-center justify-between gap-4 border-t border-slate-100 p-5 sm:flex-row">
                <p class="text-sm text-slate-500">Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</p>
                {{ $users->links() }}
            </div>
        @endif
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
                    row.style.display = (matchesSearch && matchesRole) ? '' : 'none';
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
                userCheckboxes.forEach(checkbox => { checkbox.checked = this.checked; });
                updateSelectedCount();
            });

            selectAll.addEventListener('change', function() {
                userCheckboxes.forEach(checkbox => { checkbox.checked = this.checked; });
                updateSelectedCount();
            });

            userCheckboxes.forEach(checkbox => checkbox.addEventListener('change', updateSelectedCount));

            bulkAction.addEventListener('change', function() {
                applyBulkBtn.disabled = !this.value;
            });

            document.querySelectorAll('.user-delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    deleteUser(this.getAttribute('data-user-id'));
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
                'make_admin': 'Make admin',
                'remove_admin': 'Remove admin',
                'delete': 'Delete users'
            };

            showConfirmModal(titles[action], actionTexts[action], () => performBulkAction(action, userIds));
        }

        function performBulkAction(action, userIds) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/users/bulk-action';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrf);

            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = action;
            form.appendChild(actionInput);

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
                'Delete user',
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
            document.querySelector('[data-action="confirm"]').onclick = onConfirm;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

    <div id="confirmModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-900"></h3>
            <p id="modalMessage" class="mt-2 text-sm text-slate-500"></p>
            <div class="mt-6 flex justify-end gap-3">
                <button onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                <button data-action="confirm" class="btn btn-primary">Confirm</button>
            </div>
        </div>
    </div>
</x-admin-layout>
