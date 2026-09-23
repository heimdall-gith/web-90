@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('pageTitle', 'Dashboard')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard</h1>
        <p class="mt-1.5 text-sm text-gray-500">Ringkasan data dan aktivitas sistem prediksi.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-5 h-5 text-primary-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Siswa</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $stats['students'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                    <i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Lengkap</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $stats['complete_grades'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <i data-lucide="target" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Prediksi</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $stats['predictions'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Ringkasan Sistem</h2>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <a href="{{ route('admin.students.index') }}" class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                        <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-primary-100 transition-colors">
                            <i data-lucide="users" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-medium text-gray-900">Data Siswa</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Kelola data siswa dan informasi kelas.</p>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 shrink-0 group-hover:text-gray-500 transition-colors"></i>
                    </a>
                    <a href="{{ route('admin.grades.index') }}" class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-emerald-100 transition-colors">
                            <i data-lucide="file-text" class="w-5 h-5 text-emerald-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-medium text-gray-900">Data Nilai</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Lihat dan koreksi nilai akademik siswa.</p>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 shrink-0 group-hover:text-gray-500 transition-colors"></i>
                    </a>
                    <a href="{{ route('admin.questions.index') }}" class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                        <div class="w-10 h-10 bg-violet-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-violet-100 transition-colors">
                            <i data-lucide="sparkles" class="w-5 h-5 text-violet-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-medium text-gray-900">Kuesioner</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Kelola 30 pertanyaan minat dan bakat.</p>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 shrink-0 group-hover:text-gray-500 transition-colors"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Kelompok Jurusan</h2>
            </div>
            <div class="p-6">
                <div class="space-y-2">
                    @foreach($categories as $category)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        @switch($category->name)
                            @case('Teknik & Teknologi')
                                <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="cpu" class="w-4.5 h-4.5 text-blue-600"></i>
                                </div>
                                @break
                            @case('Kesehatan')
                                <div class="w-9 h-9 bg-rose-50 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="heart-pulse" class="w-4.5 h-4.5 text-rose-600"></i>
                                </div>
                                @break
                            @case('Ekonomi & Bisnis')
                                <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="trending-up" class="w-4.5 h-4.5 text-emerald-600"></i>
                                </div>
                                @break
                            @case('Komunikasi & Sosial')
                                <div class="w-9 h-9 bg-amber-50 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="users" class="w-4.5 h-4.5 text-amber-600"></i>
                                </div>
                                @break
                            @case('Seni & Desain')
                                <div class="w-9 h-9 bg-violet-50 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="palette" class="w-4.5 h-4.5 text-violet-600"></i>
                                </div>
                                @break
                            @default
                                <div class="w-9 h-9 bg-gray-50 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="folder" class="w-4.5 h-4.5 text-gray-600"></i>
                                </div>
                        @endswitch
                        <span class="text-sm font-medium text-gray-900">{{ $category->name }}</span>
                    </div>
                    @endforeach

                    @if($categories->isEmpty())
                    <div class="text-center py-8">
                        <i data-lucide="folder-open" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                        <p class="text-sm text-gray-500">Belum ada kategori jurusan</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Aktivitas Terbaru</h2>
        </div>

        @if($recentPredictions->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Hasil Prediksi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Keyakinan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($recentPredictions as $prediction)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $prediction->student->name }}</div>
                            <div class="text-xs text-gray-500 font-mono">{{ $prediction->student->student_code }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($prediction->predictionCategory)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-primary-50 text-primary-700 rounded-lg">
                                    <i data-lucide="graduation-cap" class="w-3 h-3"></i>
                                    {{ $prediction->predictionCategory->name }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($prediction->confidence !== null)
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-900">{{ number_format($prediction->confidence, 1) }}%</span>
                                    <div class="w-20 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary-500 rounded-full" style="width: {{ $prediction->confidence }}%"></div>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $prediction->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <i data-lucide="history" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
            <p class="text-sm text-gray-500">Tidak ada prediksi terbaru.</p>
        </div>
        @endif
    </div>
</div>
@endsection
