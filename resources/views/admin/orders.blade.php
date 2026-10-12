<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Orders</h2>
            <p class="mt-1 text-sm text-slate-500">Track, filter and update customer orders.</p>
        </div>
    </x-slot>

    @php
        $statusMeta = [
            'pending' => ['Pending', 'bg-amber-50 text-amber-700 border-amber-200'],
            'processing' => ['Processing', 'bg-sky-50 text-sky-700 border-sky-200'],
            'completed' => ['Completed', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'cancelled' => ['Cancelled', 'bg-rose-50 text-rose-700 border-rose-200'],
        ];
    @endphp

    <div class="space-y-6">
        {{-- Stat strip --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach($statusMeta as $key => [$label, $classes])
                <div class="card card-pad">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $orders->where('status', $key)->count() }}</p>
                </div>
            @endforeach
        </div>

        <div class="card overflow-hidden">
            {{-- Toolbar --}}
            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 xl:flex-row xl:items-center xl:justify-between">
                <div class="relative w-full xl:max-w-xs">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input type="text" id="searchInput" placeholder="Search orders…" class="input pl-9">
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <select id="statusFilter" class="select w-full sm:w-auto">
                        <option value="">All status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <input type="date" id="dateFrom" class="input w-full sm:w-auto">
                    <input type="date" id="dateTo" class="input w-full sm:w-auto">
                    <button onclick="exportOrders()" class="btn btn-secondary">
                        <x-icon name="arrow-down-tray" class="h-4 w-4" />
                        Export CSV
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="table" id="ordersTable">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" id="bulkToggle" class="checkbox">
                            </th>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr class="order-row" data-id="{{ $order->id }}" data-customer="{{ $order->user->name ?? 'Guest' }}" data-status="{{ $order->status }}" data-date="{{ $order->created_at->format('Y-m-d') }}">
                                <td><input type="checkbox" class="order-checkbox checkbox" value="{{ $order->id }}"></td>
                                <td>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-semibold text-slate-900">#{{ $order->id }}</span>
                                        <button onclick="copyOrderId('{{ $order->id }}', event)" class="rounded-md p-1 text-slate-400 transition hover:text-slate-700" title="Copy ID">
                                            <x-icon name="document-duplicate" class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-700">{{ strtoupper(substr($order->user->name ?? 'G', 0, 1)) }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $order->user->name ?? 'Guest' }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $order->user->email ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-semibold text-slate-900">${{ number_format((float) $order->total, 2) }}</span>
                                    <span class="ml-1 text-xs text-slate-400">· {{ $order->items->count() }} items</span>
                                </td>
                                <td>
                                    <select onchange="updateOrderStatus('{{ $order->id }}', this.value)"
                                        class="rounded-full border px-3 py-1 text-xs font-semibold capitalize focus:ring-2 focus:ring-brand-500/30 {{ $statusMeta[$order->status][1] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                        <option value="processing" @selected($order->status === 'processing')>Processing</option>
                                        <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                        <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                    </select>
                                </td>
                                <td>
                                    <p class="text-sm font-medium text-slate-900">{{ $order->created_at->format('M j, Y') }}</p>
                                    <p class="text-xs text-slate-400">{{ $order->created_at->format('H:i') }}</p>
                                </td>
                                <td class="text-right">
                                    <button onclick="viewOrderDetails('{{ $order->id }}')" class="btn-icon" title="View details">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-16 text-center text-sm text-slate-500">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="flex flex-col items-center justify-between gap-4 border-t border-slate-100 p-5 sm:flex-row">
                    <p class="text-sm text-slate-500">Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }}</p>
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const dateFrom = document.getElementById('dateFrom');
            const dateTo = document.getElementById('dateTo');
            const orderRows = document.querySelectorAll('.order-row');
            const bulkToggle = document.getElementById('bulkToggle');
            const orderCheckboxes = document.querySelectorAll('.order-checkbox');

            function filterOrders() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                const fromDate = dateFrom.value;
                const toDate = dateTo.value;

                orderRows.forEach(row => {
                    const id = row.dataset.id.toLowerCase();
                    const customer = row.dataset.customer.toLowerCase();
                    const status = row.dataset.status;
                    const date = row.dataset.date;

                    const matchesSearch = id.includes(searchTerm) || customer.includes(searchTerm);
                    const matchesStatus = !statusValue || status === statusValue;
                    const matchesDate = (!fromDate || date >= fromDate) && (!toDate || date <= toDate);

                    row.style.display = (matchesSearch && matchesStatus && matchesDate) ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterOrders);
            statusFilter.addEventListener('change', filterOrders);
            dateFrom.addEventListener('change', filterOrders);
            dateTo.addEventListener('change', filterOrders);

            bulkToggle.addEventListener('change', function() {
                orderCheckboxes.forEach(checkbox => { checkbox.checked = this.checked; });
            });
        });

        function updateOrderStatus(orderId, newStatus) {
            showConfirmModal(
                'Update order status',
                `Are you sure you want to update order #${orderId} status to <strong>${newStatus}</strong>?`,
                () => performStatusUpdate(orderId, newStatus)
            );
        }

        function performStatusUpdate(orderId, newStatus) {
            const confirmBtn = document.querySelector('[data-action="confirm"]');
            const originalText = confirmBtn.textContent;
            confirmBtn.textContent = 'Updating…';
            confirmBtn.disabled = true;

            fetch(`/admin/orders/${orderId}/update-status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeModal();
                        showSuccessNotification('Order status updated successfully!');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        closeModal();
                        showErrorNotification(data.message || 'Error updating order status');
                        confirmBtn.textContent = originalText;
                        confirmBtn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    closeModal();
                    showErrorNotification('Error updating order status');
                    confirmBtn.textContent = originalText;
                    confirmBtn.disabled = false;
                });
        }

        function showConfirmModal(title, message, onConfirm) {
            const modal = document.getElementById('confirmModal');
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalMessage').innerHTML = message;
            document.querySelector('[data-action="confirm"]').onclick = onConfirm;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function showSuccessNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 z-50 flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg';
            notification.innerHTML = `<x-icon name="check" class="h-5 w-5" />${message}`;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }

        function showErrorNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 z-50 flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-3 text-sm font-semibold text-white shadow-lg';
            notification.innerHTML = `<x-icon name="x-mark" class="h-5 w-5" />${message}`;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }

        function viewOrderDetails(orderId) {
            window.location.href = `/admin/orders/${orderId}`;
        }

        function copyOrderId(orderId, evt) {
            const button = evt.currentTarget;
            navigator.clipboard.writeText(orderId).then(() => {
                const originalHTML = button.innerHTML;
                button.innerHTML = '<x-icon name="check" class="w-4 h-4 text-emerald-600" />';
                setTimeout(() => { button.innerHTML = originalHTML; }, 2000);
            });
        }

        function printOrder(orderId) {
            window.open(`/admin/orders/${orderId}/print`, '_blank');
        }

        function exportOrders() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/orders/export';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrf);

            const statusFilter = document.getElementById('statusFilter').value;
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;

            if (statusFilter) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'status'; input.value = statusFilter;
                form.appendChild(input);
            }
            if (dateFrom) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'date_from'; input.value = dateFrom;
                form.appendChild(input);
            }
            if (dateTo) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'date_to'; input.value = dateTo;
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</x-admin-layout>
