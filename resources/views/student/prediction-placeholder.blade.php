@extends('layouts.app')

@section('title', 'Prediksi — Prediksi Jurusan')

@section('content')
<section class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Proses Prediksi</h1>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
            <div class="w-16 h-16 mx-auto bg-blue-50 rounded-2xl flex items-center justify-center mb-4">
                <i data-lucide="clock" class="w-8 h-8 text-blue-500"></i>
            </div>
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Data berhasil dikonfirmasi.</h2>
            <p class="text-sm text-gray-500 mb-6">Proses prediksi akan dilakukan pada tahap berikutnya. Saat ini sistem belum menjalankan algoritma prediksi.</p>

            <div class="flex items-center justify-center gap-3">
                <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
