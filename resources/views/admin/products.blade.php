<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Products</h2>
                <p class="mt-1 text-sm text-slate-500">Manage your catalog, pricing and stock.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('admin.fetch-products') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <x-icon name="arrow-path" class="h-4 w-4" />
                        Fetch products
                    </button>
                </form>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Add product
                </a>
            </div>
        </div>
    </x-slot>

    <div class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-xs">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="text" id="searchInput" placeholder="Search products…" class="input pl-9">
            </div>
            <select id="statusFilter" class="select w-full sm:w-auto">
                <option value="">All status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="table" id="productsTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="product-row" data-name="{{ $product->name }}" data-status="{{ $product->is_active ? 'active' : 'inactive' }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    @if($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                            <x-icon name="photo" class="h-5 w-5" />
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $product->name }}</p>
                                        <p class="truncate text-xs text-slate-500">#{{ $product->id }} · {{ Str::limit($product->description ?? '', 40) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="font-semibold text-slate-900">${{ number_format((float) $product->price, 2) }}</td>
                            <td>
                                <span class="font-semibold {{ $product->stock > 10 ? 'text-slate-900' : ($product->stock > 0 ? 'text-amber-600' : 'text-rose-600') }}">{{ $product->stock }}</span>
                            </td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-slate-500">{{ $product->created_at->format('M j, Y') }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="toggleProductStatus('{{ $product->slug }}', '{{ $product->is_active ? 'deactivate' : 'activate' }}')"
                                        class="btn {{ $product->is_active ? 'btn-secondary' : 'btn-outline' }} btn-sm">
                                        {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary btn-sm">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <p class="text-sm text-slate-500">No products found. Add one or fetch from the API.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="border-t border-slate-100 p-5">{{ $products->links() }}</div>
        @endif
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const productRows = document.querySelectorAll('.product-row');

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;

            productRows.forEach(row => {
                const name = row.dataset.name.toLowerCase();
                const status = row.dataset.status;
                const matchesSearch = name.includes(searchTerm);
                const matchesStatus = !statusValue || status === statusValue;
                row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterProducts);
        statusFilter.addEventListener('change', filterProducts);
    });

    function toggleProductStatus(productSlug, action) {
        showConfirmModal(
            action === 'activate' ? 'Activate product' : 'Deactivate product',
            `Are you sure you want to ${action} this product?`,
            () => performToggleStatus(productSlug)
        );
    }

    function performToggleStatus(productSlug) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/products/${productSlug}/toggle-status`;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrf);

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'PATCH';
        form.appendChild(method);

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
