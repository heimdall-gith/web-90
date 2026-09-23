@extends('questionnaire.layout')

@section('title', 'Kuesioner Selesai - ' . $student->name)

@section('content')
<div class="text-center py-12">
    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
        <i data-lucide="check-circle" class="w-8 h-8 text-emerald-600"></i>
    </div>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Kuesioner Berhasil Diselesaikan</h1>
    <p class="mt-3 text-gray-500">Terima kasih, jawaban Anda telah tersimpan.</p>
    <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 max-w-md mx-auto">
        <div class="flex items-center justify-center gap-3">
            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                <i data-lucide="user" class="w-5 h-5 text-primary-600"></i>
            </div>
            <div class="text-left">
                <p class="text-sm font-semibold text-gray-900">{{ $student->name }}</p>
                <p class="text-xs text-gray-500">{{ $student->student_code }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
