@props(['product'])

@php
    $rating = isset($product->reviews_avg_rating) ? round((float) $product->reviews_avg_rating, 1) : null;
    $reviewsCount = $product->reviews_count ?? null;
@endphp

<a href="{{ route('products.show', $product) }}" {{ $attributes->merge(['class' => 'product-card group']) }} data-reveal>
    <div class="product-media">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="flex h-full w-full items-center justify-center text-slate-300">
                <x-icon name="photo" class="h-12 w-12" />
            </div>
        @endif

        @if($product->category)
            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-slate-700 backdrop-blur">
                {{ str($product->category)->replace('-', ' ')->title() }}
            </span>
        @endif

        @if($product->stock > 0)
            <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-emerald-500/95 px-2 py-0.5 text-[11px] font-semibold text-white">
                <span class="h-1.5 w-1.5 rounded-full bg-white"></span> In stock
            </span>
        @else
            <span class="absolute right-3 top-3 rounded-full bg-slate-900/80 px-2 py-0.5 text-[11px] font-semibold text-white">Sold out</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-4">
        @if($rating !== null && $reviewsCount)
            <div class="mb-1.5 flex items-center gap-1.5">
                <div class="flex items-center text-amber-400">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="h-3.5 w-3.5 {{ $i <= round($rating) ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" />
                        </svg>
                    @endfor
                </div>
                <span class="text-xs text-slate-400">({{ $reviewsCount }})</span>
            </div>
        @endif

        <h3 class="line-clamp-2 text-sm font-semibold text-slate-900 transition group-hover:text-brand-700">{{ $product->name }}</h3>

        <div class="mt-auto flex items-end justify-between pt-4">
            <div class="text-base font-bold text-slate-900">${{ number_format((float) $product->price, 2) }}</div>
            <span class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 opacity-0 transition group-hover:opacity-100">
                View
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
            </span>
        </div>
    </div>
</a>
