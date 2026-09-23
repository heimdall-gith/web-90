@extends('layouts.app')

@section('title', 'Review Data — Prediksi Jurusan')

@section('content')
<section class="min-h-screen bg-gray-50 pt-20 pb-12 px-4 sm:px-6 lg:px-8" x-data="{ showDetail: false, showConfirm: false }">
    <div class="max-w-2xl mx-auto space-y-6">
        {{-- Step Indicator --}}
        @include('partials.components.step-indicator', ['current' => 'review'])

        {{-- Page Header --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Review Data</h1>
            <p class="mt-1.5 text-sm text-gray-500">Periksa kembali data dan jawaban kamu sebelum memulai prediksi.</p>
        </div>

        {{-- Identity --}}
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

        {{-- Grades --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                            <i data-lucide="book-open" class="w-5 h-5 text-emerald-600"></i>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900">Data Akademik</h3>
                    </div>
                    @if($filled == $totalSubjects)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Lengkap
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-lg">
                            {{ $filled }}/{{ $totalSubjects }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($subjects as $subject)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $subject->name }}</td>
                                <td class="px-6 py-3 text-center">
                                    @if($subject->has_grade)
                                        <span class="text-sm font-bold text-gray-900">{{ number_format($subject->score, 1) }}</span>
                                    @else
                                        <span class="text-sm text-gray-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 border-t border-gray-100 bg-gray-50/50">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Rata-rata</span>
                    <span class="font-bold {{ $gradeAverage !== null ? 'text-gray-900' : 'text-gray-400' }}">{{ $gradeAverage !== null ? number_format($gradeAverage, 1) : '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Questionnaire Summary --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center shrink-0">
                        <i data-lucide="clipboard-list" class="w-5 h-5 text-violet-600"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Kuesioner Minat & Bakat</h3>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">
                    <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Selesai
                </span>
            </div>

            <div class="flex justify-between text-sm mb-4">
                <span class="text-gray-500">Total jawaban</span>
                <span class="font-medium">{{ $totalAnswered }}/{{ $totalQuestions }}</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="bg-blue-50 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="heart" class="w-4 h-4 text-blue-500"></i>
                        <span class="text-xs font-semibold text-blue-700 uppercase tracking-wider">Minat</span>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex justify-between text-sm">
                            <span class="text-blue-600">Total</span>
                            <span class="font-bold text-blue-900">{{ $minatTotal }} / 75</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-blue-600">Rata-rata</span>
                            <span class="font-medium text-blue-900">{{ $minatAvg !== null ? number_format($minatAvg, 2) : '-' }} / 5</span>
                        </div>
                    </div>
                </div>
                <div class="bg-purple-50 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="star" class="w-4 h-4 text-purple-500"></i>
                        <span class="text-xs font-semibold text-purple-700 uppercase tracking-wider">Bakat</span>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex justify-between text-sm">
                            <span class="text-purple-600">Total</span>
                            <span class="font-bold text-purple-900">{{ $bakatTotal }} / 75</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-purple-600">Rata-rata</span>
                            <span class="font-medium text-purple-900">{{ $bakatAvg !== null ? number_format($bakatAvg, 2) : '-' }} / 5</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Toggle --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <button @click="showDetail = !showDetail" class="w-full px-6 py-4 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4 text-gray-400"></i>
                    <span>Lihat Detail Jawaban</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="showDetail ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="showDetail" x-transition class="px-6 pb-6 space-y-6" style="display:none">
                {{-- Minat --}}
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1.5 rounded-lg mb-3 inline-flex items-center gap-1.5">
                        <i data-lucide="heart" class="w-3.5 h-3.5"></i> Minat
                    </h4>
                    <div class="space-y-2">
                        @foreach($minatQuestions as $i => $q)
                            @php $ans = $answers->get($q->id); @endphp
                            <div class="flex items-start gap-3 text-sm p-3 rounded-xl hover:bg-gray-50 transition-colors">
                                <span class="text-gray-400 shrink-0 w-5 text-right font-mono text-xs">{{ $i + 1 }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-700">{{ $q->question }}</p>
                                    <p class="font-medium mt-1 text-xs {{ $ans ? 'text-gray-900' : 'text-red-500' }}">
                                        @if($ans)
                                            @php
                                                $labels = [1=>'Sangat Tidak Sesuai','Tidak Sesuai','Cukup Sesuai','Sesuai','Sangat Sesuai'];
                                            @endphp
                                            {{ $labels[$ans->score] }} ({{ $ans->score }})
                                        @else
                                            Belum dijawab
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {{-- Bakat --}}
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-purple-700 bg-purple-50 px-3 py-1.5 rounded-lg mb-3 inline-flex items-center gap-1.5">
                        <i data-lucide="star" class="w-3.5 h-3.5"></i> Bakat
                    </h4>
                    <div class="space-y-2">
                        @foreach($bakatQuestions as $i => $q)
                            @php $ans = $answers->get($q->id); @endphp
                            <div class="flex items-start gap-3 text-sm p-3 rounded-xl hover:bg-gray-50 transition-colors">
                                <span class="text-gray-400 shrink-0 w-5 text-right font-mono text-xs">{{ $i + 1 }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-700">{{ $q->question }}</p>
                                    <p class="font-medium mt-1 text-xs {{ $ans ? 'text-gray-900' : 'text-red-500' }}">
                                        @if($ans)
                                            {{ $labels[$ans->score] }} ({{ $ans->score }})
                                        @else
                                            Belum dijawab
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Readiness --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Kesiapan Prediksi</h3>
            </div>
            <div class="space-y-2.5">
                <div class="flex items-center gap-3 text-sm">
                    <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                    </div>
                    <span class="text-gray-700">Data siswa lengkap</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                    </div>
                    <span class="text-gray-700">{{ $filled }}/{{ $totalSubjects }} nilai tersedia</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                    </div>
                    <span class="text-gray-700">{{ $totalAnswered }}/{{ $totalQuestions }} pertanyaan dijawab</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                    </div>
                    <span class="text-gray-700 font-medium">Siap melakukan prediksi</span>
                </div>
            </div>
        </div>

        {{-- Warning --}}
        <div class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-amber-700">Pastikan seluruh data sudah benar. Setelah dikonfirmasi, jawaban kuesioner tidak dapat diubah.</p>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('student.questionnaire') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Periksa Kembali
            </a>
            <button type="button" @click="showConfirm = true" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-200">
                Konfirmasi & Lanjut
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    {{-- Confirm Modal --}}
    <div x-show="showConfirm" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display:none">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" @click="showConfirm = false"></div>
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-14 h-14 mx-auto bg-primary-50 rounded-2xl flex items-center justify-center mb-4">
                        <i data-lucide="check-circle" class="w-7 h-7 text-primary-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi Data</h3>
                    <p class="text-sm text-gray-500">Apakah Anda yakin semua data sudah benar? Data yang telah dikonfirmasi akan digunakan untuk proses prediksi.</p>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3 rounded-b-2xl">
                    <button type="button" @click="showConfirm = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">Batal</button>
                    <form method="POST" action="{{ route('student.review.confirm') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all">
                            Ya, Konfirmasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
