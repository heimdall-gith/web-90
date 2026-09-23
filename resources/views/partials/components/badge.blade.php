@props(['variant' => 'neutral', 'icon' => null, 'dot' => false])

@php
    $variants = [
        'success' => 'bg-emerald-50 text-emerald-700',
        'warning' => 'bg-amber-50 text-amber-700',
        'info'    => 'bg-blue-50 text-blue-700',
        'danger'  => 'bg-red-50 text-red-600',
        'neutral' => 'bg-gray-100 text-gray-600',
    ];
    $variantClass = $variants[$variant] ?? $variants['neutral'];
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold {{ $variantClass }} rounded-lg">
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ str_replace('text-', 'bg-', $variantClass) }}"></span>
    @endif
    @if($icon)
        <i data-lucide="{{ $icon }}" class="w-3.5 h-3.5"></i>
    @endif
    {{ $slot }}
</span>
