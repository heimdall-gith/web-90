@extends('layouts.app')

@section('title', 'Prediksi Jurusan — Sistem Prediksi Kelompok Jurusan')

@section('content')

{{-- ============================================================ --}}
{{-- HERO SECTION --}}
{{-- ============================================================ --}}
<section class="relative pt-28 pb-20 lg:pt-36 lg:pb-28 overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary-100/40 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-accent-400/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4"></div>
        {{-- Dot grid pattern --}}
        <div class="absolute inset-0" style="background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 32px 32px; opacity: 0.4;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            {{-- Left: Text --}}
            <div class="max-w-xl">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-50 border border-primary-200 rounded-full mb-6">
                    <span class="w-1.5 h-1.5 bg-primary-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-semibold text-primary-700 tracking-wide">Data Mining • Decision Tree C4.5</span>
                </div>

                {{-- Heading --}}
                <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold text-gray-900 leading-tight tracking-tight mb-6">
                    Prediksi Kelompok Jurusan<br>
                    dengan <span class="relative text-primary-600">
                        Data
                        <svg class="absolute -bottom-1 left-0 w-full" viewBox="0 0 200 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 8C40 2 100 2 198 8" stroke="currentColor" stroke-width="3" stroke-linecap="round" class="text-primary-300"/>
                        </svg>
                    </span>
                </h1>

                {{-- Description --}}
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-8">
                    Sistem berbasis data yang membantu memberikan rekomendasi kelompok jurusan berdasarkan nilai akademik, minat, dan bakat siswa menggunakan algoritma Decision Tree C4.5.
                </p>

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('student.login') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-2xl shadow-lg shadow-primary-200 hover:shadow-xl hover:shadow-primary-300 hover:-translate-y-0.5 transition-all duration-300">
                        Mulai Prediksi
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="#tentang" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 border border-gray-200 rounded-2xl hover:-translate-y-0.5 transition-all duration-300">
                        Pelajari Sistem
                    </a>
                </div>
            </div>

            {{-- Right: Flow Illustration --}}
            <div class="hidden lg:flex justify-center">
                <div class="relative w-full max-w-md">
                    {{-- Glow behind card --}}
                    <div class="absolute inset-4 bg-gradient-to-br from-primary-200 to-accent-400/30 rounded-3xl blur-2xl opacity-50"></div>

                    <div class="relative bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-3xl p-8 shadow-xl">
                        {{-- Input nodes --}}
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center gap-3 bg-primary-50 border border-primary-100 rounded-2xl px-5 py-3.5">
                                <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                                    <i data-lucide="user" class="w-5 h-5 text-primary-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Data Siswa</p>
                                    <p class="text-xs text-gray-500">Nama & identitas</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 rounded-2xl px-5 py-3.5">
                                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0">
                                    <i data-lucide="book-open" class="w-5 h-5 text-emerald-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Nilai Akademik</p>
                                    <p class="text-xs text-gray-500">Rapor kelas XI</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 bg-violet-50 border border-violet-100 rounded-2xl px-5 py-3.5">
                                <div class="w-10 h-10 bg-violet-100 rounded-xl flex items-center justify-center shrink-0">
                                    <i data-lucide="sparkles" class="w-5 h-5 text-violet-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Minat & Bakat</p>
                                    <p class="text-xs text-gray-500">30 pertanyaan kuesioner</p>
                                </div>
                            </div>
                        </div>

                        {{-- Arrow --}}
                        <div class="flex justify-center my-4">
                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400"></i>
                            </div>
                        </div>

                        {{-- Process --}}
                        <div class="flex items-center gap-3 bg-amber-50 border border-amber-100 rounded-2xl px-5 py-3.5 mb-4">
                            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center shrink-0">
                                <i data-lucide="brain" class="w-5 h-5 text-amber-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Model C4.5</p>
                                <p class="text-xs text-gray-500">Decision Tree Algorithm</p>
                            </div>
                        </div>

                        {{-- Arrow --}}
                        <div class="flex justify-center my-4">
                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400"></i>
                            </div>
                        </div>

                        {{-- Output --}}
                        <div class="flex items-center gap-3 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl px-5 py-4 shadow-lg shadow-primary-200">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                <i data-lucide="graduation-cap" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">Rekomendasi Jurusan</p>
                                <p class="text-xs text-primary-100">Kelompok jurusan yang sesuai</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================ --}}
{{-- ALUR PROSES --}}
{{-- ============================================================ --}}
<section id="tentang" class="py-20 lg:py-28 bg-gray-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        <div class="text-center mb-16">
            <span class="inline-block text-xs font-bold text-primary-600 uppercase tracking-widest mb-3">Alur Proses</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Bagaimana Sistem Bekerja?</h2>
        </div>

        {{-- Steps --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">

            {{-- Step 01 --}}
            <div class="group relative bg-white rounded-2xl border border-gray-100 p-6 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-100/50 hover:-translate-y-1 transition-all duration-300">
                <span class="text-5xl font-extrabold text-gray-100 group-hover:text-primary-100 absolute top-4 right-5 transition-colors duration-300">01</span>
                <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center mb-5">
                    <i data-lucide="scan-face" class="w-6 h-6 text-primary-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Identifikasi</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Siswa memasukkan nama dan tanggal lahir.</p>
                <div class="hidden lg:block absolute top-1/2 -right-4 lg:-right-5 w-8 lg:w-10">
                    <div class="border-t-2 border-dashed border-gray-200 w-full"></div>
                </div>
            </div>

            {{-- Step 02 --}}
            <div class="group relative bg-white rounded-2xl border border-gray-100 p-6 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-100/50 hover:-translate-y-1 transition-all duration-300">
                <span class="text-5xl font-extrabold text-gray-100 group-hover:text-emerald-100 absolute top-4 right-5 transition-colors duration-300">02</span>
                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center mb-5">
                    <i data-lucide="file-text" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Nilai Akademik</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Sistem menggunakan data nilai rapor kelas XI.</p>
                <div class="hidden lg:block absolute top-1/2 -right-4 lg:-right-5 w-8 lg:w-10">
                    <div class="border-t-2 border-dashed border-gray-200 w-full"></div>
                </div>
            </div>

            {{-- Step 03 --}}
            <div class="group relative bg-white rounded-2xl border border-gray-100 p-6 hover:border-violet-200 hover:shadow-lg hover:shadow-violet-100/50 hover:-translate-y-1 transition-all duration-300">
                <span class="text-5xl font-extrabold text-gray-100 group-hover:text-violet-100 absolute top-4 right-5 transition-colors duration-300">03</span>
                <div class="w-12 h-12 bg-violet-50 rounded-2xl flex items-center justify-center mb-5">
                    <i data-lucide="clipboard-list" class="w-6 h-6 text-violet-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Minat & Bakat</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Siswa menjawab 30 pertanyaan dengan skala Likert.</p>
                <div class="hidden lg:block absolute top-1/2 -right-4 lg:-right-5 w-8 lg:w-10">
                    <div class="border-t-2 border-dashed border-gray-200 w-full"></div>
                </div>
            </div>

            {{-- Step 04 --}}
            <div class="group relative bg-white rounded-2xl border border-gray-100 p-6 hover:border-amber-200 hover:shadow-lg hover:shadow-amber-100/50 hover:-translate-y-1 transition-all duration-300">
                <span class="text-5xl font-extrabold text-gray-100 group-hover:text-amber-100 absolute top-4 right-5 transition-colors duration-300">04</span>
                <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center mb-5">
                    <i data-lucide="award" class="w-6 h-6 text-amber-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Hasil Prediksi</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Sistem memberikan rekomendasi kelompok jurusan.</p>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================ --}}
{{-- KATEGORI JURUSAN --}}
{{-- ============================================================ --}}
<section id="kategori" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        <div class="text-center mb-16">
            <span class="inline-block text-xs font-bold text-primary-600 uppercase tracking-widest mb-3">Kategori</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Kelompok Jurusan</h2>
            <p class="mt-4 text-gray-500 max-w-lg mx-auto">
                Sistem akan memberikan rekomendasi salah satu dari lima kelompok jurusan berikut.
            </p>
        </div>

        {{-- Category cards --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-5">
            @foreach($categories as $cat)
            <div class="group bg-white rounded-2xl border border-gray-100 p-6 text-center hover:border-transparent hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                @switch($cat->name)
                    @case('Teknik & Teknologi')
                        <div class="w-14 h-14 mx-auto bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-gradient-to-br group-hover:from-blue-500 group-hover:to-blue-600 transition-all duration-300">
                            <i data-lucide="cpu" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                        @break
                    @case('Kesehatan')
                        <div class="w-14 h-14 mx-auto bg-rose-50 border border-rose-100 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-gradient-to-br group-hover:from-rose-500 group-hover:to-rose-600 transition-all duration-300">
                            <i data-lucide="heart-pulse" class="w-7 h-7 text-rose-600 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                        @break
                    @case('Ekonomi & Bisnis')
                        <div class="w-14 h-14 mx-auto bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-emerald-600 transition-all duration-300">
                            <i data-lucide="trending-up" class="w-7 h-7 text-emerald-600 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                        @break
                    @case('Komunikasi & Sosial')
                        <div class="w-14 h-14 mx-auto bg-amber-50 border border-amber-100 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-gradient-to-br group-hover:from-amber-500 group-hover:to-amber-600 transition-all duration-300">
                            <i data-lucide="users" class="w-7 h-7 text-amber-600 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                        @break
                    @case('Seni & Desain')
                        <div class="w-14 h-14 mx-auto bg-violet-50 border border-violet-100 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-gradient-to-br group-hover:from-violet-500 group-hover:to-violet-600 transition-all duration-300">
                            <i data-lucide="palette" class="w-7 h-7 text-violet-600 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                        @break
                    @default
                        <div class="w-14 h-14 mx-auto bg-gray-50 border border-gray-100 rounded-2xl flex items-center justify-center mb-4">
                            <i data-lucide="folder" class="w-7 h-7 text-gray-600"></i>
                        </div>
                @endswitch
                <h3 class="text-sm font-bold text-gray-900">{{ $cat->name }}</h3>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ============================================================ --}}
{{-- INFORMASI SISTEM --}}
{{-- ============================================================ --}}
<section id="fitur" class="py-20 lg:py-28 bg-gray-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- Left --}}
            <div>
                <span class="inline-block text-xs font-bold text-primary-600 uppercase tracking-widest mb-3">Tentang</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-6">
                    Informasi Sistem
                </h2>
                <p class="text-gray-500 leading-relaxed mb-8">
                    Sistem ini dirancang untuk membantu siswa mendapatkan <strong class="text-gray-700">rekomendasi</strong> kelompok jurusan yang sesuai dengan profil akademik dan karakteristik personal mereka. Hasil yang diberikan bersifat rekomendasi dan bukan penentuan jurusan secara mutlak.
                </p>

                <div class="space-y-5">
                    @php
                        $features = [
                            ['icon' => 'book-open', 'title' => 'Data Akademik', 'desc' => 'Menggunakan data nilai rapor kelas XI sebagai salah satu faktor analisis.'],
                            ['icon' => 'sparkles', 'title' => 'Minat & Bakat', 'desc' => 'Mengukur kecenderungan siswa melalui 30 pertanyaan kuesioner.'],
                            ['icon' => 'brain', 'title' => 'Decision Tree C4.5', 'desc' => 'Algoritma klasifikasi berbasis information gain untuk menghasilkan prediksi.'],
                            ['icon' => 'target', 'title' => 'Rekomendasi Jurusan', 'desc' => 'Menghasilkan rekomendasi kelompok jurusan beserta tingkat keyakinan.'],
                        ];
                    @endphp

                    @foreach($features as $feat)
                    <div class="flex gap-4">
                        <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="{{ $feat['icon'] }}" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900 mb-1">{{ $feat['title'] }}</h4>
                            <p class="text-sm text-gray-500 leading-relaxed">{{ $feat['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Decorative stats --}}
            <div class="hidden lg:block">
                <div class="relative">
                    <div class="absolute inset-4 bg-gradient-to-br from-primary-100 to-accent-400/20 rounded-3xl blur-2xl opacity-40"></div>
                    <div class="relative bg-white border border-gray-200/60 rounded-3xl p-8 shadow-xl space-y-5">
                        <div class="flex items-center justify-between bg-primary-50 rounded-2xl px-6 py-4">
                            <div class="flex items-center gap-3">
                                <i data-lucide="database" class="w-5 h-5 text-primary-600"></i>
                                <span class="text-sm font-semibold text-gray-800">Data Input</span>
                            </div>
                            <span class="text-xs font-medium text-primary-600 bg-primary-100 px-3 py-1 rounded-full">Nilai + Kuesioner</span>
                        </div>
                        <div class="flex items-center justify-between bg-amber-50 rounded-2xl px-6 py-4">
                            <div class="flex items-center gap-3">
                                <i data-lucide="git-branch" class="w-5 h-5 text-amber-600"></i>
                                <span class="text-sm font-semibold text-gray-800">Algoritma</span>
                            </div>
                            <span class="text-xs font-medium text-amber-600 bg-amber-100 px-3 py-1 rounded-full">Decision Tree C4.5</span>
                        </div>
                        <div class="flex items-center justify-between bg-emerald-50 rounded-2xl px-6 py-4">
                            <div class="flex items-center gap-3">
                                <i data-lucide="layers" class="w-5 h-5 text-emerald-600"></i>
                                <span class="text-sm font-semibold text-gray-800">Kategori Output</span>
                            </div>
                            <span class="text-xs font-medium text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full">5 Kelompok</span>
                        </div>
                        <div class="flex items-center justify-between bg-violet-50 rounded-2xl px-6 py-4">
                            <div class="flex items-center gap-3">
                                <i data-lucide="shield-check" class="w-5 h-5 text-violet-600"></i>
                                <span class="text-sm font-semibold text-gray-800">Sifat Hasil</span>
                            </div>
                            <span class="text-xs font-medium text-violet-600 bg-violet-100 px-3 py-1 rounded-full">Rekomendasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================ --}}
{{-- CTA --}}
{{-- ============================================================ --}}
<section id="cta" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-3xl px-8 py-16 sm:px-16 sm:py-20 text-center overflow-hidden">
            {{-- Background decoration --}}
            <div class="absolute top-0 right-0 w-80 h-80 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-60 h-60 bg-white/5 rounded-full blur-2xl translate-y-1/3 -translate-x-1/4"></div>

            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-4">
                    Siap mengetahui rekomendasi<br class="hidden sm:inline"> kelompok jurusanmu?
                </h2>
                <p class="text-primary-100 max-w-md mx-auto mb-8">
                    Mulai proses prediksi dan temukan kelompok jurusan yang paling sesuai dengan profil akademik serta minat dan bakatmu.
                </p>
                <a href="{{ route('student.login') }}" class="inline-flex items-center gap-2 px-8 py-4 text-sm font-bold text-primary-700 bg-white hover:bg-primary-50 rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <i data-lucide="rocket" class="w-5 h-5"></i>
                    Mulai Prediksi
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
