@props(['size' => 'default', 'href' => null])

@php
    $sizes = [
        'sm' => ['icon' => 'w-4 h-4', 'box' => 'w-7 h-7', 'text' => 'text-sm'],
        'default' => ['icon' => 'w-5 h-5', 'box' => 'w-9 h-9', 'text' => 'text-base'],
        'lg' => ['icon' => 'w-6 h-6', 'box' => 'w-10 h-10', 'text' => 'text-lg'],
    ];
    $s = $sizes[$size] ?? $sizes['default'];
@endphp

@if($href)
    <a href="{{ $href }}" class="flex items-center gap-2.5 group">
        <div class="{{ $s['box'] }} bg-primary-600 rounded-xl flex items-center justify-center">
            <i data-lucide="brain-circuit" class="{{ $s['icon'] }} text-white"></i>
        </div>
        <div class="leading-tight">
            <span class="{{ $s['text'] }} font-bold text-gray-900 tracking-tight block">Prediksi</span>
            <span class="{{ $s['text'] }} font-bold text-primary-600 tracking-tight block">Jurusan</span>
        </div>
    </a>
@else
    <div class="flex items-center gap-2.5">
        <div class="{{ $s['box'] }} bg-primary-600 rounded-xl flex items-center justify-center">
            <i data-lucide="brain-circuit" class="{{ $s['icon'] }} text-white"></i>
        </div>
        <div class="leading-tight">
            <span class="{{ $s['text'] }} font-bold text-gray-900 tracking-tight block">Prediksi</span>
            <span class="{{ $s['text'] }} font-bold text-primary-600 tracking-tight block">Jurusan</span>
        </div>
    </div>
@endif
