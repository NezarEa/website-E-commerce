@props(['status'])

@php
    $map = [
        'pending' => 'bg-amber-100 text-amber-700 ring-amber-200',
        'processing' => 'bg-sky-100 text-sky-700 ring-sky-200',
        'shipped' => 'bg-violet-100 text-violet-700 ring-violet-200',
        'delivered' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
        'completed' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
        'cancelled' => 'bg-rose-100 text-rose-700 ring-rose-200',
    ];
    $classes = $map[$status] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ str_replace('_', ' ', $status) }}
</span>
