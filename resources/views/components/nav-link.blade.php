@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center px-3 py-2 text-sm font-semibold text-pink-600 border-b-2 border-pink-500'
    : 'inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-pink-600 hover:border-pink-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>