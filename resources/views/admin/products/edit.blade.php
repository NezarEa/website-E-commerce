<x-admin-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('admin.products') }}" class="transition hover:text-slate-600">Products</a>
            <span>/</span>
            <span class="max-w-[16rem] truncate text-slate-600">{{ $product->name }}</span>
        </nav>
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Edit product</h2>
            @if($product->is_active)
                <span class="badge badge-success self-start sm:self-auto">Active</span>
            @else
                <span class="badge badge-danger self-start sm:self-auto">Inactive</span>
            @endif
        </div>
    </x-slot>

    @php
        $categoryOptions = ['beauty', 'fragrances', 'furniture', 'groceries', 'home-decoration', 'kitchen-accessories', 'laptops', 'mens-shirts', 'mens-shoes', 'mens-watches', 'mobile-accessories', 'skin-care', 'smartphones', 'sports-accessories', 'sunglasses', 'tablets', 'tops', 'womens-bags', 'womens-dresses', 'womens-jewellery', 'womens-shoes', 'womens-watches', 'electronics', 'clothing', 'books', 'toys'];
    @endphp

    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @csrf
        @method('PATCH')

        <div class="space-y-6 lg:col-span-2">
            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Basic information</h3>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="name" class="label">Product name <span class="text-rose-500">*</span></label>
                        <input type="text" id="name" name="name" required value="{{ old('name', $product->name) }}" class="input">
                        @error('name')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="category" class="label">Category</label>
                        <input type="text" id="category" name="category" list="category-options" value="{{ old('category', $product->category) }}" class="input" placeholder="Select or type a category">
                        <datalist id="category-options">
                            @foreach($categoryOptions as $option)
                                <option value="{{ $option }}">{{ str($option)->replace('-', ' ')->title() }}</option>
                            @endforeach
                        </datalist>
                        @error('category')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="label">Description</label>
                        <textarea id="description" name="description" rows="6" class="textarea">{{ old('description', $product->description) }}</textarea>
                        @error('description')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Pricing &amp; inventory</h3>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="price" class="label">Price ($) <span class="text-rose-500">*</span></label>
                        <input type="number" id="price" name="price" required step="0.01" min="0" value="{{ old('price', $product->price) }}" class="input">
                        @error('price')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="stock" class="label">Stock quantity <span class="text-rose-500">*</span></label>
                        <input type="number" id="stock" name="stock" required min="0" value="{{ old('stock', $product->stock) }}" class="input">
                        @error('stock')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Statistics</h3>
                <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div>
                        <p class="text-xs text-slate-400">Created</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $product->created_at->format('M j, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Updated</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $product->updated_at->format('M j, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Total sold</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $product->orderItems->sum('quantity') ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Revenue</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">${{ number_format($product->orderItems->sum(fn($item) => $item->quantity * $item->price) ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Media</h3>
                <div class="mt-5">
                    <label for="image_url" class="label">Image URL</label>
                    <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $product->image_url) }}" class="input" placeholder="https://example.com/image.jpg">
                    @error('image_url')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror

                    <div class="mt-4 flex h-48 w-full items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50">
                        <img id="imagePreview" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="{{ $product->image_url ? '' : 'hidden' }} h-full w-full object-cover">
                        <span id="imagePlaceholder" class="{{ $product->image_url ? 'hidden' : '' }} text-xs text-slate-400">Image preview</span>
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Status</h3>
                <label for="active" class="mt-4 flex cursor-pointer items-center gap-3">
                    <input type="checkbox" id="active" name="active" value="1" {{ old('active', $product->is_active) ? 'checked' : '' }} class="checkbox">
                    <span class="text-sm text-slate-700">Active — visible to customers</span>
                </label>
            </div>

            <div class="flex flex-col gap-3">
                <button type="submit" class="btn btn-primary w-full">Save changes</button>
                <a href="{{ route('admin.products') }}" class="btn btn-secondary w-full">Cancel</a>
                <button type="button" onclick="deleteProduct('{{ $product->slug }}')" class="btn btn-danger w-full">
                    <x-icon name="trash" class="h-4 w-4" />
                    Delete product
                </button>
            </div>
        </div>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageUrlInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');

        imageUrlInput.addEventListener('input', function() {
            const url = this.value.trim();
            if (url) {
                imagePreview.src = url;
                imagePreview.classList.remove('hidden');
                imagePlaceholder.classList.add('hidden');
            } else {
                imagePreview.classList.add('hidden');
                imagePlaceholder.classList.remove('hidden');
            }
        });
    });

    function deleteProduct(productSlug) {
        showConfirmModal(
            'Delete product',
            'Are you sure you want to delete this product? This action cannot be undone.',
            () => performDeleteProduct(productSlug)
        );
    }

    function performDeleteProduct(productSlug) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/products/${productSlug}`;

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
                <button data-action="confirm" class="btn btn-danger">Confirm</button>
            </div>
        </div>
    </div>
</x-admin-layout>
