@extends('layouts.admin')

@section('title', 'Jawaban Kuesioner - Admin')

@section('pageTitle', 'Jawaban Kuesioner')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Jawaban Kuesioner Siswa</h1>
        <p class="mt-1.5 text-sm text-gray-500">Lihat jawaban kuesioner minat dan bakat siswa kelas XI.</p>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.questionnaire-answers.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute inset-y-0 left-3 flex items-center pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..."
                       class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200">
            </div>
            <select name="status" onchange="this.form.submit()"
                    class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 cursor-pointer">
                <option value="">Semua Status</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Sudah Mengisi</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Belum Mengisi</option>
            </select>
            @if(request('search') || request('status'))
            <a href="{{ route('admin.questionnaire-answers.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors duration-200">
                <i data-lucide="x" class="w-4 h-4"></i>
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Students Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($students->isEmpty())
        <div class="text-center py-12">
            <i data-lucide="users" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
            <p class="text-gray-500">Tidak ada siswa ditemukan.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-12">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-28">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-36">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $index => $student)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $students->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-gray-500">
                            {{ $student->student_code }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ $student->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $student->class }}
                        </td>
                        <td class="px-6 py-4">
                            @if($student->questionnaire_completed)
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                                    <span class="block w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-400">
                                    <span class="block w-2 h-2 rounded-full bg-gray-300"></span>
                                    Belum Mengisi
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.questionnaire-answers.show', $student) }}"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium {{ $student->questionnaire_completed ? 'text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100' : 'text-gray-400 bg-gray-50 cursor-not-allowed' }} rounded-lg transition-colors duration-200">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                {{ $student->questionnaire_completed ? 'Lihat Jawaban' : 'Lihat' }}
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            <nav class="flex items-center justify-center gap-1">
                @if($students->onFirstPage())
                    <span class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-300 cursor-not-allowed">
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $students->previousPageUrl() }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors duration-200">
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        Sebelumnya
                    </a>
                @endif

                @foreach($students->getUrlRange(max(1, $students->currentPage() - 2), min($students->lastPage(), $students->currentPage() + 2)) as $page => $url)
                    @if($page == $students->currentPage())
                        <span class="inline-flex items-center justify-center w-9 h-9 text-sm font-semibold text-white bg-primary-600 rounded-lg">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors duration-200">{{ $page }}</a>
                    @endif
                @endforeach

                @if($students->hasMorePages())
                    <a href="{{ $students->nextPageUrl() }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors duration-200">
                        Berikutnya
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-300 cursor-not-allowed">
                        Berikutnya
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </span>
                @endif
            </nav>
        </div>
        @endif
        @endif
    </div>
</div>
@endsection
