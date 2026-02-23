@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium text-white border border-transparent transition-all duration-200'
            : 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-gray-200 border border-transparent transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
