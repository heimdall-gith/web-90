@extends('layouts.app')

@section('title', 'Dashboard Siswa — Prediksi Jurusan')

@section('content')
<section class="min-h-screen bg-gray-50 pt-20 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-6">
        {{-- Step Indicator --}}
        @php
            $currentStep = 'grades';
            if($hasPrediction) $currentStep = 'prediction';
            elseif($student->data_confirmed) $currentStep = 'prediction';
            elseif($student->questionnaire_completed) $currentStep = 'review';
        @endphp
        @include('partials.components.step-indicator', ['current' => $currentStep])

        {{-- Greeting --}}
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Selamat datang, {{ $student->name }}</h1>
            <p class="mt-1.5 text-sm text-gray-500">Berikut adalah informasi akun Anda.</p>
        </div>

        {{-- Info Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Informasi Siswa</h3>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Nama</span>
                    <span class="font-medium text-gray-900">{{ $student->name }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Kode Siswa</span>
                    <span class="font-mono font-medium text-gray-900">{{ $student->student_code }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Kelas</span>
                    <span class="font-medium text-gray-900">{{ $student->class }}</span>
                </div>
            </div>
        </div>

        {{-- Prediction Status --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Status Prediksi</h3>
            @if($hasPrediction)
                <div class="flex items-center gap-3 p-4 bg-emerald-50 rounded-xl">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0"></i>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-emerald-700">Anda sudah menyelesaikan proses prediksi.</p>
                        <a href="{{ route('student.prediction') }}" class="text-sm text-emerald-600 hover:text-emerald-700 underline mt-1 inline-block">Lihat Hasil Prediksi</a>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                        Selesai
                    </span>
                </div>
            @else
                <div class="flex items-center gap-3 p-4 bg-blue-50 rounded-xl">
                    <i data-lucide="info" class="w-5 h-5 text-blue-500 shrink-0"></i>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-blue-700">Anda belum memiliki prediksi.</p>
                        <p class="text-sm text-blue-600 mt-1">Mulai proses prediksi dengan memeriksa data akademik Anda.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-blue-50 text-blue-700 rounded-lg">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        Belum Selesai
                    </span>
                </div>
            @endif
        </div>

        {{-- Action --}}
        @if(!$hasPrediction)
            <a href="{{ route('student.grades') }}"
               class="block bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md hover:border-primary-200 transition-all duration-200">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                        <i data-lucide="book-open" class="w-6 h-6 text-primary-600"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-900">Data Akademik</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Periksa nilai Anda sebelum melanjutkan ke kuesioner.</p>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-400"></i>
                </div>
            </a>
        @endif
    </div>
</section>
@endsection
