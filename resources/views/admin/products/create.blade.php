<x-admin-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('admin.products') }}" class="transition hover:text-slate-600">Products</a>
            <span>/</span>
            <span class="text-slate-600">Create</span>
        </nav>
        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Create product</h2>
    </x-slot>

    @php
        $categoryOptions = ['beauty', 'fragrances', 'furniture', 'groceries', 'home-decoration', 'kitchen-accessories', 'laptops', 'mens-shirts', 'mens-shoes', 'mens-watches', 'mobile-accessories', 'skin-care', 'smartphones', 'sports-accessories', 'sunglasses', 'tablets', 'tops', 'womens-bags', 'womens-dresses', 'womens-jewellery', 'womens-shoes', 'womens-watches', 'electronics', 'clothing', 'books', 'toys'];
    @endphp

    <form method="POST" action="{{ route('admin.products.store') }}" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Basic information</h3>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="name" class="label">Product name <span class="text-rose-500">*</span></label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}" class="input" placeholder="e.g. Wireless Headphones">
                        @error('name')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="category" class="label">Category</label>
                        <input type="text" id="category" name="category" list="category-options" value="{{ old('category') }}" class="input" placeholder="Select or type a category">
                        <datalist id="category-options">
                            @foreach($categoryOptions as $option)
                                <option value="{{ $option }}">{{ str($option)->replace('-', ' ')->title() }}</option>
                            @endforeach
                        </datalist>
                        @error('category')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="label">Description</label>
                        <textarea id="description" name="description" rows="6" class="textarea" placeholder="Describe the product…">{{ old('description') }}</textarea>
                        @error('description')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Pricing &amp; inventory</h3>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="price" class="label">Price ($) <span class="text-rose-500">*</span></label>
                        <input type="number" id="price" name="price" required step="0.01" min="0" value="{{ old('price') }}" class="input" placeholder="0.00">
                        @error('price')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="stock" class="label">Stock quantity <span class="text-rose-500">*</span></label>
                        <input type="number" id="stock" name="stock" required min="0" value="{{ old('stock') }}" class="input" placeholder="0">
                        @error('stock')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Media</h3>
                <div class="mt-5">
                    <label for="image_url" class="label">Image URL</label>
                    <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}" class="input" placeholder="https://example.com/image.jpg">
                    @error('image_url')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror

                    <div class="mt-4 flex h-40 w-full items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50">
                        <img id="imagePreview" src="" alt="Preview" class="hidden h-full w-full object-cover">
                        <span id="imagePlaceholder" class="text-xs text-slate-400">Image preview</span>
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Status</h3>
                <label for="active" class="mt-4 flex cursor-pointer items-center gap-3">
                    <input type="checkbox" id="active" name="active" value="1" checked class="checkbox">
                    <span class="text-sm text-slate-700">Active — visible to customers</span>
                </label>
            </div>

            <div class="flex flex-col gap-3">
                <button type="submit" class="btn btn-primary w-full">Create product</button>
                <a href="{{ route('admin.products') }}" class="btn btn-secondary w-full">Cancel</a>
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
    </script>
</x-admin-layout>
