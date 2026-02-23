@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-lany-dark-grey border-gray-700 text-gray-200 focus:border-lany-blue focus:ring-lany-blue rounded-lg shadow-sm placeholder-gray-500']) }}>
