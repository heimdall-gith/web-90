@extends('layouts.app')

@section('title', 'Hasil Prediksi — Prediksi Jurusan')

@section('content')
<section class="min-h-screen bg-gray-50 pt-20 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-6">
        {{-- Step Indicator --}}
        @include('partials.components.step-indicator', ['current' => 'prediction'])

        {{-- Page Header --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Hasil Prediksi Jurusan</h1>
            <p class="mt-1.5 text-sm text-gray-500">Berikut hasil prediksi berdasarkan data akademik dan jawaban kuesioner kamu.</p>
        </div>

        {{-- Student Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                    <i data-lucide="user" class="w-5 h-5 text-primary-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Data Siswa</h3>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Nama</span>
                    <span class="font-medium text-gray-900">{{ $student->name }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Kode</span>
                    <span class="font-mono font-medium text-gray-900">{{ $student->student_code }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Kelas</span>
                    <span class="font-medium text-gray-900">{{ $student->class }}</span>
                </div>
            </div>
        </div>

        {{-- Main Prediction Result --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-3 bg-primary-50/50 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="target" class="w-4 h-4 text-primary-600"></i>
                    <span class="text-xs font-semibold uppercase tracking-wider text-primary-700">Rekomendasi Utama</span>
                </div>
            </div>
            <div class="p-6 text-center">
                <div class="w-16 h-16 mx-auto bg-primary-50 rounded-2xl flex items-center justify-center mb-4">
                    <i data-lucide="graduation-cap" class="w-8 h-8 text-primary-600"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $prediction->predictionCategory->name }}</h2>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary-50 rounded-xl">
                    <span class="text-3xl font-extrabold text-primary-600">{{ number_format($prediction->confidence, 2) }}%</span>
                </div>
                <p class="text-xs text-gray-400 mt-2">Tingkat kecocokan</p>
            </div>
        </div>

        {{-- Alternative Result --}}
        @php
            $alternative = $prediction->predictionResults->sortBy('rank')->firstWhere('rank', 2);
        @endphp
        @if($alternative)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-3 bg-blue-50/50 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="lightbulb" class="w-4 h-4 text-blue-600"></i>
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-700">Alternatif</span>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $alternative->predictionCategory->name }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Pilihan alternatif berdasarkan analisis data</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-extrabold text-blue-600">{{ number_format($alternative->confidence, 2) }}%</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Distribution --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-gray-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Distribusi Hasil</h3>
            </div>
            <div class="space-y-4">
                @foreach($prediction->predictionResults->sortBy('rank') as $result)
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-gray-700 font-medium">
                            @if($loop->first)
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="trophy" class="w-3.5 h-3.5 text-amber-500"></i>
                                    {{ $result->predictionCategory->name }}
                                </span>
                            @else
                                {{ $result->predictionCategory->name }}
                            @endif
                        </span>
                        <span class="font-bold text-gray-900">{{ number_format($result->confidence, 2) }}%</span>
                    </div>
                    <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $loop->first ? 'bg-primary-500' : 'bg-gray-300' }}" style="width: {{ max($result->confidence, 1.5) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Model Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center shrink-0">
                    <i data-lucide="cpu" class="w-5 h-5 text-violet-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Informasi Model</h3>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Algoritma</span>
                    <span class="font-medium text-gray-900">{{ $prediction->model->algorithm ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Nama Model</span>
                    <span class="font-medium text-gray-900">{{ $prediction->model->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Tanggal Prediksi</span>
                    <span class="font-medium text-gray-900">{{ $prediction->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Disclaimer --}}
        <div class="flex items-start gap-3 p-4 bg-gray-50 border border-gray-200 rounded-xl">
            <i data-lucide="info" class="w-4 h-4 text-gray-400 shrink-0 mt-0.5"></i>
            <p class="text-xs text-gray-500 leading-relaxed">Catatan: Hasil prediksi ini bersifat rekomendasi berdasarkan data yang dianalisis, bukan keputusan mutlak mengenai pilihan jurusan.</p>
        </div>

        {{-- Action --}}
        <div class="flex items-center justify-center">
            <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-200">
                <i data-lucide="home" class="w-4 h-4"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</section>
@endsection
