@extends('layouts.app')

@section('title', 'Mulai Prediksi Jurusan — Prediksi Jurusan')

@section('content')
<section class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            @include('partials.components.logo', ['href' => route('home'), 'size' => 'lg'])
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <div class="text-center mb-6">
                <div class="w-12 h-12 mx-auto bg-primary-50 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="graduation-cap" class="w-6 h-6 text-primary-600"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-900">Mulai Prediksi Jurusan</h1>
                <p class="text-sm text-gray-500 mt-1.5">Masukkan nama lengkap Anda untuk memulai proses prediksi.</p>
            </div>

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-5 flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                    <div class="text-red-700">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('student.login.submit') }}">
                @csrf

                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 focus:ring-red-500 @enderror"
                            placeholder="Masukkan nama lengkap..."
                            autocomplete="name"
                            autofocus
                        >
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-200"
                >
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    Mulai Prediksi
                </button>
            </form>
        </div>

        {{-- Back --}}
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-primary-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection
