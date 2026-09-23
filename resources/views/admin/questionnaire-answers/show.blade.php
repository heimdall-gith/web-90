@extends('layouts.admin')

@section('title', 'Detail Kuesioner - ' . $student->name)

@section('pageTitle', 'Detail Kuesioner')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Detail Kuesioner</h1>
        <p class="mt-1.5 text-sm text-gray-500">Lihat jawaban kuesioner minat dan bakat siswa.</p>
    </div>

    {{-- Back --}}
    <a href="{{ route('admin.questionnaire-answers.index') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 px-4 py-2 rounded-xl transition-colors duration-200">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali ke Daftar Jawaban
    </a>

    {{-- Student Info --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        @if($student->questionnaire_completed)
                            <span class="block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-medium text-emerald-600">Kuesioner selesai</span>
                        @else
                            <span class="block w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                            <span class="text-xs font-medium text-gray-400">Belum mengisi kuesioner</span>
                        @endif
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mt-1">{{ $student->name }}</h2>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-sm font-mono text-gray-500">{{ $student->student_code }}</span>
                        <span class="text-xs bg-primary-100 text-primary-700 px-2.5 py-0.5 rounded-full font-medium">{{ $student->class }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-center">
                        <p class="text-xs text-gray-500">Terjawab</p>
                        <p class="text-lg font-extrabold text-gray-900">{{ $answeredCount }}<span class="text-sm font-normal text-gray-400">/{{ $totalQuestions }}</span></p>
                    </div>
                    <div class="text-center">
                        <p class="text-xs text-gray-500">Status</p>
                        @if($answeredCount >= $totalQuestions)
                            <p class="text-sm font-semibold text-emerald-600">Lengkap</p>
                        @else
                            <p class="text-sm font-semibold text-amber-600">Belum Lengkap</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$student->questionnaire_completed)
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-amber-700">Belum mengisi kuesioner.</p>
        </div>
    </div>
    @else

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        {{-- Minat Summary --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="heart" class="w-5 h-5 text-blue-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Minat</h3>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Total Skor</span>
                    <span class="text-lg font-extrabold text-gray-900">{{ $minatScore }}<span class="text-sm font-normal text-gray-400">/{{ $minatMax }}</span></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Rata-rata</span>
                    <span class="text-lg font-extrabold text-primary-600">{{ $minatAvg }}<span class="text-sm font-normal text-gray-400">/5</span></span>
                </div>
            </div>
        </div>

        {{-- Bakat Summary --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="star" class="w-5 h-5 text-amber-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Bakat</h3>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Total Skor</span>
                    <span class="text-lg font-extrabold text-gray-900">{{ $bakatScore }}<span class="text-sm font-normal text-gray-400">/{{ $bakatMax }}</span></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Rata-rata</span>
                    <span class="text-lg font-extrabold text-primary-600">{{ $bakatAvg }}<span class="text-sm font-normal text-gray-400">/5</span></span>
                </div>
            </div>
        </div>
    </div>

    @if($missingQuestions->isNotEmpty())
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
            <div class="text-sm text-amber-700">
                <p class="font-medium">Kuesioner belum lengkap</p>
                <p class="mt-1">Pertanyaan yang belum dijawab:</p>
                <ul class="mt-1 list-disc list-inside">
                    @foreach($missingQuestions as $q)
                        <li>Pertanyaan {{ $q->order }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    {{-- Minat Answers --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="heart" class="w-4 h-4 text-blue-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Minat ({{ $minatQuestions->count() }} Pertanyaan)</h3>
            </div>
        </div>
        <div class="divide-y divide-gray-100">
            @foreach($minatQuestions as $question)
            @php $answer = $answers->get($question->id); @endphp
            <div class="px-6 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 text-xs font-bold text-gray-600 shrink-0">{{ $question->order }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $question->question }}</p>
                        @if($answer)
                        <div class="flex items-center gap-3 mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($answer->score >= 4) bg-emerald-100 text-emerald-700
                                @elseif($answer->score == 3) bg-blue-100 text-blue-700
                                @else bg-gray-100 text-gray-600
                                @endif">
                                @if($answer->score == 5) Sangat Sesuai
                                @elseif($answer->score == 4) Sesuai
                                @elseif($answer->score == 3) Cukup Sesuai
                                @elseif($answer->score == 2) Tidak Sesuai
                                @else Sangat Tidak Sesuai
                                @endif
                            </span>
                            <span class="text-xs font-semibold text-gray-500">Skor: {{ $answer->score }}</span>
                        </div>
                        @else
                        <p class="text-xs text-gray-400 mt-1">Belum dijawab</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Bakat Answers --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="star" class="w-4 h-4 text-amber-600"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Bakat ({{ $bakatQuestions->count() }} Pertanyaan)</h3>
            </div>
        </div>
        <div class="divide-y divide-gray-100">
            @foreach($bakatQuestions as $question)
            @php $answer = $answers->get($question->id); @endphp
            <div class="px-6 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 text-xs font-bold text-gray-600 shrink-0">{{ $question->order }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $question->question }}</p>
                        @if($answer)
                        <div class="flex items-center gap-3 mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($answer->score >= 4) bg-emerald-100 text-emerald-700
                                @elseif($answer->score == 3) bg-blue-100 text-blue-700
                                @else bg-gray-100 text-gray-600
                                @endif">
                                @if($answer->score == 5) Sangat Sesuai
                                @elseif($answer->score == 4) Sesuai
                                @elseif($answer->score == 3) Cukup Sesuai
                                @elseif($answer->score == 2) Tidak Sesuai
                                @else Sangat Tidak Sesuai
                                @endif
                            </span>
                            <span class="text-xs font-semibold text-gray-500">Skor: {{ $answer->score }}</span>
                        </div>
                        @else
                        <p class="text-xs text-gray-400 mt-1">Belum dijawab</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @endif
</div>
@endsection
