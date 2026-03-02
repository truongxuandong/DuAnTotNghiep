@props([
    'label' => '',
    'color' => 'bg-gray-100 text-gray-800',
    'size' => 'sm' // sm, md, lg
])

@php
    $sizeClasses = match($size) {
        'lg' => 'px-4 py-1.5 text-sm font-bold',
        'md' => 'px-3 py-1 text-xs font-bold',
        default => 'px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider'
    };
@endphp

<span class="inline-flex items-center rounded-full {{ $sizeClasses }} {{ $color }}">
    {{ $label }}
</span>
