@props(['type' => 'info'])

@php
    $types = [
        'success' => ['bg' => 'bg-emerald-50 border-emerald-200', 'icon' => 'check-circle', 'iconColor' => 'text-emerald-500', 'textColor' => 'text-emerald-700'],
        'error'   => ['bg' => 'bg-red-50 border-red-200', 'icon' => 'alert-circle', 'iconColor' => 'text-red-500', 'textColor' => 'text-red-700'],
        'warning' => ['bg' => 'bg-amber-50 border-amber-200', 'icon' => 'alert-triangle', 'iconColor' => 'text-amber-500', 'textColor' => 'text-amber-700'],
        'info'    => ['bg' => 'bg-blue-50 border-blue-100', 'icon' => 'info', 'iconColor' => 'text-blue-500', 'textColor' => 'text-blue-700'],
    ];
    $t = $types[$type] ?? $types['info'];
@endphp

<div class="flex items-start gap-3 p-4 {{ $t['bg'] }} border rounded-xl">
    <i data-lucide="{{ $t['icon'] }}" class="w-5 h-5 {{ $t['iconColor'] }} shrink-0 mt-0.5"></i>
    <div class="{{ $t['textColor'] }}">
        {{ $slot }}
    </div>
</div>
