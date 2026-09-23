@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('pageTitle', 'Edit Siswa')

@section('content')
<div class="max-w-2xl">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Edit Siswa</h1>
        <p class="mt-1.5 text-sm text-gray-500">Perbarui data siswa di bawah ini.</p>
    </div>

    {{-- Student Code Info --}}
    <div class="mb-6 bg-gray-50 border border-gray-100 rounded-xl p-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                <i data-lucide="id-card" class="w-5 h-5 text-primary-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900">Kode Siswa</p>
                <p class="text-sm font-mono font-bold text-primary-600">{{ $student->student_code }}</p>
            </div>
            <span class="ml-auto inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Tidak dapat diubah</span>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('admin.students.update', $student) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $student->name) }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 focus:ring-red-500 @enderror"
                        placeholder="Masukkan nama lengkap siswa"
                        autocomplete="name"
                    >
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Lahir --}}
            <div>
                <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input
                        type="date"
                        name="birth_date"
                        id="birth_date"
                        value="{{ old('birth_date', $student->birth_date) }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 @error('birth_date') border-red-300 focus:ring-red-500 @enderror"
                    >
                </div>
                @error('birth_date')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kelas --}}
            <div>
                <label for="class" class="block text-sm font-medium text-gray-700 mb-1.5">Kelas <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i data-lucide="graduation-cap" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input
                        type="text"
                        name="class"
                        id="class"
                        value="{{ old('class', $student->class) }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 @error('class') border-red-300 focus:ring-red-500 @enderror"
                        placeholder="Contoh: XI IPA 1"
                        autocomplete="off"
                    >
                </div>
                @error('class')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.students.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors duration-200">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md shadow-primary-200 hover:shadow-lg hover:shadow-primary-300 transition-all duration-300">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection