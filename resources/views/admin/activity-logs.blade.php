<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Activity logs</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $activities->total() }} recorded events</p>
            </div>
            <button onclick="exportLogs()" class="btn btn-secondary self-start sm:self-auto">
                <x-icon name="arrow-down-tray" class="h-4 w-4" />
                Export CSV
            </button>
        </div>
    </x-slot>

    <div class="card overflow-hidden">
        <div class="grid grid-cols-1 gap-3 border-b border-slate-100 p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="relative sm:col-span-2">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="text" id="searchInput" placeholder="Search activities…" class="input pl-9">
            </div>
            <select id="actionFilter" class="select">
                <option value="">All actions</option>
                <option value="created">Created</option>
                <option value="updated">Updated</option>
                <option value="deleted">Deleted</option>
                <option value="login">Login</option>
                <option value="logout">Logout</option>
            </select>
            <div class="flex gap-3">
                <input type="date" id="dateFrom" class="input" title="From date">
                <input type="date" id="dateTo" class="input" title="To date">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table" id="activitiesTable">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr class="activity-row"
                            data-action="{{ $activity->action }}"
                            data-user="{{ $activity->user ? $activity->user->name : '' }}"
                            data-description="{{ $activity->description ?? '' }}"
                            data-date="{{ $activity->created_at->format('Y-m-d') }}">
                            <td>
                                <p class="font-medium text-slate-800">{{ $activity->created_at->format('M j, Y') }}</p>
                                <p class="text-xs text-slate-400">{{ $activity->created_at->format('H:i:s') }}</p>
                            </td>
                            <td>
                                @if($activity->user)
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-xs font-bold text-white">{{ strtoupper(substr($activity->user->name, 0, 1)) }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-slate-800">{{ $activity->user->name }}</p>
                                            <p class="truncate text-xs text-slate-400">{{ $activity->user->email }}</p>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-sm text-slate-400">System</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{
                                    $activity->action === 'created' ? 'badge-success' :
                                    ($activity->action === 'updated' ? 'badge-brand' :
                                    ($activity->action === 'deleted' ? 'badge-danger' :
                                    'badge-neutral'))
                                }}">{{ ucfirst($activity->action) }}</span>
                            </td>
                            <td>
                                @if($activity->subject)
                                    <p class="text-sm font-medium text-slate-800">{{ class_basename($activity->subject_type) }}</p>
                                    <p class="text-xs text-slate-400">ID: {{ $activity->subject_id }}</p>
                                @else
                                    <span class="text-sm text-slate-400">—</span>
                                @endif
                            </td>
                            <td>
                                <p class="max-w-xs truncate text-sm text-slate-500" title="{{ $activity->description }}">{{ $activity->description ?: '—' }}</p>
                            </td>
                            <td>
                                <span class="font-mono text-xs text-slate-500">{{ $activity->ip_address ?: '—' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center text-sm text-slate-500">No activity recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
            <div class="flex flex-col items-center justify-between gap-4 border-t border-slate-100 p-5 sm:flex-row">
                <p class="text-sm text-slate-500">Showing {{ $activities->firstItem() }}–{{ $activities->lastItem() }} of {{ $activities->total() }}</p>
                {{ $activities->links() }}
            </div>
        @endif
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

                row.style.display = (matchesSearch && matchesAction && matchesDate) ? '' : 'none';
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
</x-admin-layout>
