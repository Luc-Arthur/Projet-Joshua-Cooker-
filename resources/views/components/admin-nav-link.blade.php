@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-4 py-2.5 text-sm font-semibold text-black bg-persil-green rounded-lg shadow-lg'
            : 'flex items-center px-4 py-2.5 text-sm text-cream-white hover:bg-white/5 rounded-lg transition-colors duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
