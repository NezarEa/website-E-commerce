@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg px-3 py-2 text-start text-sm font-semibold bg-gray-900 text-white'
            : 'block w-full rounded-lg px-3 py-2 text-start text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
