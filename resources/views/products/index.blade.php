<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
                    <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
                    <span>/</span>
                    <span class="text-slate-600">Products</span>
                </nav>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">All products</h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    {{ $products->total() }} {{ Str::plural('product', $products->total()) }} available
                </p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="btn btn-secondary btn-sm self-start sm:self-auto">
                <x-icon name="bolt" class="h-4 w-4" />
                Best deals
            </a>
        </div>
    </x-slot>

    <div class="container-page py-8 sm:py-10">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-[280px_1fr]" x-data="{ filters: false }">
            {{-- Filters --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <button @click="filters = !filters" class="btn btn-secondary w-full lg:hidden" type="button">
                    <x-icon name="funnel" class="h-4 w-4" />
                    Filters
                </button>

                <div :class="filters ? 'block' : 'hidden lg:block'" class="mt-4 lg:mt-0">
                    <form id="filter-form" action="{{ route('products.index') }}" method="GET" class="card card-pad space-y-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-bold text-slate-900">Filters</h2>
                            @if(request()->hasAny(['q', 'category', 'min_price', 'max_price']))
                                <a href="{{ route('products.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Reset</a>
                            @endif
                        </div>

                        <div>
                            <label for="q" class="label">Search</label>
                            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Search products…" class="input">
                        </div>

                        <div>
                            <label for="category" class="label">Category</label>
                            <select id="category" name="category" class="select">
                                <option value="">All categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ str($category)->replace('-', ' ')->title() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <span class="label">Price range</span>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" name="min_price" step="0.01" min="0" value="{{ request('min_price') }}" placeholder="Min" class="input">
                                <input type="number" name="max_price" step="0.01" min="0" value="{{ request('max_price') }}" placeholder="Max" class="input">
                            </div>
                        </div>

                        <input type="hidden" name="sort" value="{{ request('sort') }}">

                        <button type="submit" class="btn btn-primary w-full">Apply filters</button>
                    </form>
                </div>
            </aside>

            {{-- Results --}}
            <div>
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap items-center gap-2">
                        @if(request('q'))
                            <span class="chip">Search: <span class="font-semibold text-slate-800">{{ request('q') }}</span></span>
                        @endif
                        @if(request('category'))
                            <span class="chip">Category: <span class="font-semibold capitalize text-slate-800">{{ str(request('category'))->replace('-', ' ') }}</span></span>
                        @endif
                        @if(request('min_price') || request('max_price'))
                            <span class="chip">${{ request('min_price') ?: '0' }} – ${{ request('max_price') ?: '∞' }}</span>
                        @endif
                        @if(!request()->hasAny(['q', 'category', 'min_price', 'max_price']))
                            <span class="text-sm text-slate-500">Showing all products</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 sm:shrink-0">
                        <label for="sort" class="text-sm font-medium text-slate-500">Sort</label>
                        <select id="sort" name="sort" form="filter-form" onchange="this.form.submit()" class="select w-auto py-2">
                            <option value="" @selected(!request('sort'))>Newest</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                            <option value="name_asc" @selected(request('sort') === 'name_asc')>Name: A–Z</option>
                            <option value="name_desc" @selected(request('sort') === 'name_desc')>Name: Z–A</option>
                        </select>
                    </div>
                </div>

                @if($products->count() > 0)
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <x-icon name="magnifying-glass" class="h-8 w-8" />
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">No products found</h3>
                        <p class="mt-1.5 text-sm text-slate-500">Try adjusting your filters or search for something else.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary mt-6">Clear filters</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
