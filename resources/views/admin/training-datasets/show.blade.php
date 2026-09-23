@extends('layouts.admin')

@section('title', 'Detail Dataset Training')

@section('pageTitle', 'Detail Dataset Training')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Dataset #{{ $trainingDataset->id }}</h1>
            <p class="mt-1.5 text-sm text-gray-500">
                Status:
                @if($trainingDataset->status === 'ready')
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">Ready</span>
                @else
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 rounded-lg">Draft</span>
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.training-datasets.edit', $trainingDataset) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-primary-600 hover:bg-primary-50 bg-primary-50 rounded-lg">
                <i data-lucide="edit" class="w-3.5 h-3.5"></i> Edit
            </a>
            <a href="{{ route('admin.training-datasets.index') }}"
               class="px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100 bg-gray-50 rounded-lg">Kembali</a>
        </div>
    </div>

    {{-- Target --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Target / Label</h3>
        <p class="text-lg font-bold text-gray-900">{{ $trainingDataset->predictionCategory->name ?? '-' }}</p>
        <p class="text-xs text-gray-400 mt-1">Source: {{ $trainingDataset->source }}</p>
    </div>

    {{-- Nilai Akademik --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Nilai Akademik</h3>
        @php
            $grades = [
                'bahasa_indonesia' => 'Bahasa Indonesia', 'bahasa_inggris' => 'Bahasa Inggris',
                'biologi' => 'Biologi', 'ekonomi' => 'Ekonomi', 'fisika' => 'Fisika',
                'geografi' => 'Geografi', 'kimia' => 'Kimia', 'matematika' => 'Matematika',
                'pkn' => 'PKN', 'sejarah' => 'Sejarah', 'sosiologi' => 'Sosiologi',
            ];
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($grades as $field => $label)
            <div class="bg-gray-50 rounded-xl p-3 text-center">
                <p class="text-xs text-gray-500">{{ $label }}</p>
                <p class="text-lg font-bold {{ $trainingDataset->{$field} !== null ? 'text-gray-900' : 'text-gray-300' }}">
                    {{ $trainingDataset->{$field} !== null ? number_format($trainingDataset->{$field}, 1) : '-' }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Minat & Bakat --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Minat</h3>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Total</span>
                    <span class="font-medium">{{ $trainingDataset->interest_total !== null ? number_format($trainingDataset->interest_total, 1).'/75' : '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Average</span>
                    <span class="font-medium">{{ $trainingDataset->interest_average !== null ? number_format($trainingDataset->interest_average, 2).'/5' : '-' }}</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Bakat</h3>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Total</span>
                    <span class="font-medium">{{ $trainingDataset->talent_total !== null ? number_format($trainingDataset->talent_total, 1).'/75' : '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Average</span>
                    <span class="font-medium">{{ $trainingDataset->talent_average !== null ? number_format($trainingDataset->talent_average, 2).'/5' : '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($trainingDataset->notes)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-2">Catatan</h3>
        <p class="text-sm text-gray-600">{{ $trainingDataset->notes }}</p>
    </div>
    @endif
</div>
@endsection
