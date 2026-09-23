@extends('layouts.admin')

@section('title', 'Detail Nilai - ' . $student->name)

@section('pageTitle', 'Detail Nilai')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Detail Nilai Akademik</h1>
        <p class="mt-1.5 text-sm text-gray-500">Lihat nilai akademik siswa yang digunakan dalam sistem prediksi.</p>
    </div>

    {{-- Back --}}
    <a href="{{ route('admin.grades.index') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 px-4 py-2 rounded-xl transition-colors duration-200">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali ke Data Nilai
    </a>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-emerald-700">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    {{-- Student Info Card --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        @if($isComplete)
                            <span class="block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-medium text-emerald-600">Nilai lengkap</span>
                        @else
                            <span class="block w-2.5 h-2.5 rounded-full bg-red-500"></span>
                            <span class="text-xs font-medium text-red-500">{{ $missingCount }} mata pelajaran belum memiliki nilai</span>
                        @endif
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mt-1">{{ $student->name }}</h2>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-sm font-mono text-gray-500">{{ $student->student_code }}</span>
                        <span class="text-xs bg-primary-100 text-primary-700 px-2.5 py-0.5 rounded-full font-medium">XII</span>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-center">
                        <p class="text-xs text-gray-500">Nilai tersedia</p>
                        <p class="text-lg font-extrabold text-gray-900">{{ $availableCount }}<span class="text-sm font-normal text-gray-400">/{{ $totalSubjects }}</span></p>
                    </div>
                    <div class="text-center">
                        <p class="text-xs text-gray-500">Nilai belum tersedia</p>
                        <p class="text-lg font-extrabold text-red-500">{{ $missingCount }}<span class="text-sm font-normal text-gray-400">/{{ $totalSubjects }}</span></p>
                    </div>
                    <div class="text-center">
                        <p class="text-xs text-gray-500">Rata-rata</p>
                        <p class="text-lg font-extrabold text-primary-600">{{ $average !== null ? number_format($average, 1) : '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grades Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Rangkuman Nilai</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($subjects as $subject)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ $subject->name }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                            @if($subject->has_grade)
                                {{ number_format($subject->score, 0, ',', '.') }}
                            @else
                                <span class="text-gray-300">&mdash;</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($subject->has_grade)
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                                    <span class="block w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Ada
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-red-500">
                                    <span class="block w-2 h-2 rounded-full bg-red-500"></span>
                                    Belum ada nilai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
