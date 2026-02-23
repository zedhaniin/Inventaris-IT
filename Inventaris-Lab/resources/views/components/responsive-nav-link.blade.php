@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 text-start text-sm font-medium text-white bg-lany-blue/10 border-l-4 border-lany-blue rounded-r-lg transition-all duration-200'
            : 'block w-full ps-3 pe-4 py-2 text-start text-sm font-medium text-gray-400 border-l-4 border-transparent hover:text-white hover:bg-white/5 hover:border-gray-600 rounded-r-lg transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
