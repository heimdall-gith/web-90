@props(['current' => 'grades'])

@php
    $steps = [
        ['key' => 'grades', 'label' => 'Data Akademik', 'icon' => 'book-open'],
        ['key' => 'questionnaire', 'label' => 'Kuesioner', 'icon' => 'clipboard-list'],
        ['key' => 'review', 'label' => 'Review', 'icon' => 'check-circle'],
        ['key' => 'prediction', 'label' => 'Prediksi', 'icon' => 'target'],
    ];

    $currentIndex = collect($steps)->pluck('key')->search($current);
@endphp

{{-- Desktop --}}
<nav aria-label="Progress prediksi" class="hidden sm:block">
    <div class="flex items-center justify-between">
        @foreach($steps as $index => $step)
            @php
                $isCompleted = $index < $currentIndex;
                $isCurrent = $step['key'] === $current;
                $isUpcoming = $index > $currentIndex;
            @endphp

            <div class="flex items-center {{ $index < count($steps) - 1 ? 'flex-1' : '' }}">
                {{-- Step --}}
                <div class="flex items-center gap-2.5">
                    <div class="
                        w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-colors
                        {{ $isCompleted ? 'bg-primary-600 text-white' : '' }}
                        {{ $isCurrent ? 'bg-primary-600 text-white ring-4 ring-primary-100' : '' }}
                        {{ $isUpcoming ? 'bg-gray-100 text-gray-400' : '' }}
                    ">
                        @if($isCompleted)
                            <i data-lucide="check" class="w-4 h-4"></i>
                        @else
                            <i data-lucide="{{ $step['icon'] }}" class="w-4 h-4"></i>
                        @endif
                    </div>
                    <span class="text-sm font-medium {{ $isCurrent ? 'text-primary-600' : ($isCompleted ? 'text-gray-900' : 'text-gray-400') }}">
                        {{ $step['label'] }}
                    </span>
                </div>

                {{-- Connector --}}
                @if($index < count($steps) - 1)
                    <div class="flex-1 mx-3">
                        <div class="h-0.5 {{ $isCompleted ? 'bg-primary-600' : 'bg-gray-200' }}"></div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</nav>

{{-- Mobile --}}
<nav aria-label="Progress prediksi" class="sm:hidden">
    <div class="flex items-center justify-between mb-3">
        @php
            $currentStepData = $steps[$currentIndex] ?? $steps[0];
        @endphp
        <span class="text-sm font-semibold text-primary-600">{{ $currentStepData['label'] }}</span>
        <span class="text-xs text-gray-500">Langkah {{ $currentIndex + 1 }} dari {{ count($steps) }}</span>
    </div>
    <div class="flex gap-1.5">
        @foreach($steps as $index => $step)
            @php
                $isCompleted = $index < $currentIndex;
                $isCurrent = $step['key'] === $current;
            @endphp
            <div class="flex-1 h-1.5 rounded-full {{ $isCompleted || $isCurrent ? 'bg-primary-600' : 'bg-gray-200' }}"></div>
        @endforeach
    </div>
</nav>
