@extends('layouts.app')

@section('title', 'Data Akademik — Prediksi Jurusan')

@section('content')
<section class="min-h-screen bg-gray-50 pt-20 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-6">
        {{-- Step Indicator --}}
        @include('partials.components.step-indicator', ['current' => 'grades'])

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Data Akademik</h1>
            <p class="mt-1.5 text-sm text-gray-500">Periksa data nilai yang akan digunakan dalam proses prediksi.</p>
        </div>

        {{-- Identity --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                    <i data-lucide="user" class="w-6 h-6 text-primary-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $student->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $student->student_code }} &middot; {{ $student->class }}</p>
                </div>
            </div>
        </div>

        {{-- Status --}}
        @if($isComplete)
            <div class="flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5"></i>
                <p class="text-sm font-medium text-emerald-700">Data nilai lengkap. {{ $filledCount }} dari {{ $totalSubjects }} mata pelajaran memiliki nilai.</p>
            </div>
        @else
            <div class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
                <p class="text-sm font-medium text-amber-700">Data nilai belum lengkap. {{ $filledCount }} dari {{ $totalSubjects }} mata pelajaran memiliki nilai. Lengkapi data nilai terlebih dahulu.</p>
            </div>
        @endif

        {{-- Summary --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Total Mapel</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalSubjects }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Nilai Terisi</p>
                <p class="text-2xl font-bold text-emerald-600">{{ $filledCount }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Belum Diisi</p>
                <p class="text-2xl font-bold text-red-500">{{ $totalSubjects - $filledCount }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Rata-rata</p>
                <p class="text-2xl font-bold {{ $average !== null ? 'text-gray-900' : 'text-gray-300' }}">{{ $average !== null ? number_format($average, 1) : '-' }}</p>
            </div>
        </div>

        {{-- Grades Table --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-700">Daftar Nilai</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">Nilai</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($subjects as $subject)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $subject->name }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($subject->has_grade)
                                        <span class="text-sm font-bold text-gray-900">{{ number_format($subject->score, 1) }}</span>
                                    @else
                                        <span class="text-sm text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($subject->has_grade)
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">Terisi</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-500 rounded-lg">Belum tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('student.dashboard') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>

            @if($isComplete)
                <a href="{{ route('student.questionnaire') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-200">
                    Lanjut ke Kuesioner
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            @else
                <button disabled class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
                    Lanjut ke Kuesioner
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            @endif
        </div>
    </div>
</section>
@endsection
