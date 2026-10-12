@php
    $hero = $featuredProducts->first();

    $features = [
        ['Quality guaranteed', 'Every product is verified before it ships.', 'shield-check'],
        ['Fast, tracked delivery', 'Free shipping on orders over $50.', 'truck'],
        ['Secure payments', 'Bank-grade encryption at checkout.', 'lock-closed'],
        ['24/7 support', 'Real humans, always here to help.', 'phone'],
    ];
@endphp

<x-app-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-brand-50/70 via-white to-white">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 top-40 h-72 w-72 rounded-full bg-indigo-100/60 blur-3xl"></div>

        <div class="container-page relative grid items-center gap-12 py-14 lg:grid-cols-2 lg:py-20">
            <div data-reveal>
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white/80 px-3 py-1 text-xs font-semibold text-brand-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    New season · up to 40% off
                </span>

                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Everything you need,<br class="hidden sm:block"> delivered <span class="text-brand-600">fast</span>.
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    Discover thousands of quality products with transparent pricing, secure checkout and delivery you can rely on.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        Start shopping
                        <x-icon name="arrow-right" class="h-5 w-5" />
                    </a>
                    <a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="btn btn-secondary btn-lg">Browse deals</a>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">
                    <div class="flex items-center gap-2">
                        <div class="flex text-amber-400">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" /></svg>
                            @endfor
                        </div>
                        <span class="text-sm font-medium text-slate-600"><span class="font-bold text-slate-900">4.9</span> from 2,400+ reviews</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
                        <x-icon name="check" class="h-5 w-5 text-brand-600" />
                        Free 30-day returns
                    </div>
                </div>
            </div>

            {{-- Hero showcase --}}
            <div class="relative" data-reveal>
                <div class="absolute inset-x-6 bottom-0 top-10 rounded-[2rem] bg-gradient-to-br from-brand-600 to-brand-800 opacity-10 blur-2xl"></div>

                @if($hero)
                    <div class="relative mx-auto flex max-w-md flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                            @if($hero->image_url)
                                <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center text-slate-300">
                                    <x-icon name="photo" class="h-16 w-16" />
                                </div>
                            @endif
                            <span class="absolute left-4 top-4 rounded-full bg-slate-900/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur">Editor's pick</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ str($hero->category ?? 'Featured')->replace('-', ' ') }}</p>
                                    <h3 class="mt-1.5 line-clamp-2 text-lg font-bold text-slate-900">{{ $hero->name }}</h3>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-extrabold text-slate-900">${{ number_format((float) $hero->price, 2) }}</p>
                                </div>
                            </div>
                            <div class="mt-5 flex items-center gap-3">
                                <a href="{{ route('products.show', $hero) }}" class="btn btn-primary flex-1">View product</a>
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">More</a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="relative mx-auto flex max-w-md flex-col items-center justify-center rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center shadow-xl">
                        <p class="text-sm text-slate-500">Products will appear here soon.</p>
                    </div>
                @endif

                <div class="absolute -bottom-4 -left-4 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-xl sm:flex">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="check" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">In stock</p>
                        <p class="text-xs text-slate-500">Ships within 24h</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    @if($categories->count() > 0)
        <section id="categories" class="section">
            <div class="container-page">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Browse</p>
                        <h2 class="section-title mt-1">Shop by category</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="hidden text-sm font-semibold text-brand-600 hover:text-brand-700 sm:inline-flex sm:items-center sm:gap-1">
                        See all
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach($categories->take(12) as $category)
                        <a href="{{ route('products.index', ['category' => $category]) }}"
                           class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-white p-5 text-center transition hover:-translate-y-1 hover:border-brand-200 hover:shadow-lg hover:shadow-brand-600/5"
                           data-reveal>
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                                <x-icon name="tag" class="h-6 w-6" />
                            </span>
                            <span class="text-sm font-semibold capitalize text-slate-700">{{ str($category)->replace('-', ' ') }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Featured products --}}
    <section class="section bg-white">
        <div class="container-page">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Trending now</p>
                    <h2 class="section-title mt-1">Featured products</h2>
                </div>
                <a href="{{ route('products.index') }}" class="hidden text-sm font-semibold text-brand-600 hover:text-brand-700 sm:inline-flex sm:items-center sm:gap-1">
                    Shop all
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            </div>

            @if($featuredProducts->count() > 0)
                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="empty-state mt-8">
                    <p class="text-sm text-slate-500">No products yet. Check back soon.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Value props --}}
    <section class="section">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($features as [$title, $desc, $icon])
                    <div class="card card-pad" data-reveal>
                        <span class="icon-tile">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-4 text-base font-bold text-slate-900">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA + Newsletter --}}
    <section class="pb-16">
        <div class="container-page">
            <div class="overflow-hidden rounded-3xl bg-slate-900" data-reveal>
                <div class="grid items-center gap-8 p-8 sm:p-12 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-extrabold text-white sm:text-3xl">Get exclusive deals in your inbox</h2>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-400">
                            Join 20,000+ shoppers and be first to know about new arrivals and limited-time offers. No spam, ever.
                        </p>
                    </div>
                    <form class="flex w-full flex-col gap-3 sm:flex-row" onsubmit="event.preventDefault(); this.reset();">
                        <input type="email" placeholder="Enter your email" required
                               class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40">
                        <button type="submit" class="btn btn-primary shrink-0">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
