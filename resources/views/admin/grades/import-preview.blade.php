@extends('layouts.admin')

@section('title', 'Preview Sinkronisasi Data')

@section('pageTitle', 'Preview Sinkronisasi Data')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Preview Sinkronisasi Data</h1>
        <p class="mt-1.5 text-sm text-gray-500">Periksa data sebelum disinkronkan ke database.</p>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
            <div>
                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-700">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- File Info --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Informasi File</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-500">File</p>
                <p class="text-sm font-semibold text-gray-900">{{ $parsed['file_name'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Sheet</p>
                <p class="text-sm font-semibold text-gray-900">{{ $parsed['total_sheets'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Sheet Valid</p>
                <p class="text-sm font-semibold text-emerald-600">{{ $parsed['valid_sheets'] }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Kelas Ditemukan</p>
                <p class="text-sm font-semibold text-gray-900">{{ count($parsed['sheet_classes']) }}</p>
            </div>
        </div>
    </div>

    {{-- Class Distribution --}}
    @if(!empty($parsed['class_distribution']))
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Distribusi Kelas</h2>
        <div class="grid grid-cols-3 sm:grid-cols-5 gap-3">
            @foreach($parsed['class_distribution'] as $class => $count)
            <div class="bg-gray-50 rounded-xl p-3 text-center">
                <p class="text-lg font-bold text-gray-900">{{ $count }}</p>
                <p class="text-xs text-gray-500">{{ $class }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Siswa Unik</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $parsed['total_students'] }}</p>
            <div class="mt-1 flex items-center gap-2 text-xs">
                <span class="text-emerald-600 font-medium">{{ $parsed['new_students'] }} baru</span>
                <span class="text-gray-400">&middot;</span>
                <span class="text-blue-600 font-medium">{{ $parsed['existing_students'] }} update</span>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Record Nilai</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $parsed['total_grades'] }}</p>
            <div class="mt-1 flex items-center gap-2 text-xs">
                <span class="text-emerald-600 font-medium">{{ $parsed['new_grades'] }} baru</span>
                <span class="text-gray-400">&middot;</span>
                <span class="text-blue-600 font-medium">{{ $parsed['existing_grades'] }} update</span>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Error</p>
            <p class="mt-2 text-3xl font-extrabold {{ $parsed['total_errors'] > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $parsed['total_errors'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Warning</p>
            <p class="mt-2 text-3xl font-extrabold {{ $parsed['total_warnings'] > 0 ? 'text-amber-600' : 'text-gray-900' }}">{{ $parsed['total_warnings'] }}</p>
        </div>
    </div>

    {{-- Subject Check --}}
    @php
        $dbSubjects = $parsed['existing_subjects'] ?? [];
        $fileSubjects = collect($parsed['grades'])->pluck('subject_name')->unique()->sort()->values()->toArray();
        $missingInFile = array_diff($dbSubjects, $fileSubjects);
    @endphp
    @if(!empty($missingInFile))
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-semibold text-amber-800">{{ count($missingInFile) }} mata pelajaran belum tersedia dalam file:</p>
                <p class="text-sm text-amber-700 mt-1">{{ implode(', ', $missingInFile) }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Warnings --}}
    @if(!empty($parsed['warnings']))
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-semibold text-amber-800">Warning:</p>
                @foreach($parsed['warnings'] as $warning)
                    <p class="text-sm text-amber-700 mt-1">{{ $warning }}</p>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Error Summary --}}
    @if(!empty($parsed['error_summary']))
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Ringkasan Error ({{ $parsed['total_errors'] }})</h2>
        <div class="space-y-2">
            @foreach($parsed['error_summary'] as $item)
            <div class="flex items-center justify-between py-2 px-3 bg-red-50 rounded-xl">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-red-500 rounded-full">{{ $item['count'] }}</span>
                    <span class="text-sm text-red-800">{{ $item['label'] }}</span>
                </div>
                <span class="text-xs font-mono text-red-500">{{ $item['type'] }}</span>
            </div>
            @endforeach
        </div>
        @php
            $topError = $parsed['error_summary'][0] ?? null;
        @endphp
        @if($topError)
        <div class="mt-4 p-3 bg-gray-50 rounded-xl">
            <p class="text-sm text-gray-700">
                <strong>Error paling banyak:</strong> {{ $topError['label'] }}
                ({{ $topError['count'] }} dari {{ $parsed['total_errors'] }} = {{ round($topError['count'] / $parsed['total_errors'] * 100, 1) }}%)
            </p>
        </div>
        @endif
    </div>
    @endif

    {{-- Full Error Table --}}
    @if(!empty($parsed['errors']))
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="errorSection">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Semua Error ({{ $parsed['total_errors'] }})</h2>
            <div class="flex items-center gap-2">
                <label for="errorFilter" class="text-xs text-gray-500">Filter:</label>
                <select id="errorFilter" onchange="filterErrors()" class="text-xs border border-gray-200 rounded-lg px-2 py-1">
                    <option value="">Semua</option>
                    @foreach($parsed['error_summary'] as $item)
                    <option value="{{ $item['type'] }}">{{ $item['label'] }} ({{ $item['count'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-xs" id="errorTable">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-3 py-2 text-left font-semibold text-gray-600 w-12">#</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">Sheet</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600 w-16">Baris</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">ID</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">Kolom</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">Tipe</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-600">Masalah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="errorBody">
                    @foreach($parsed['errors'] as $idx => $err)
                    <tr class="hover:bg-gray-50 error-row" data-type="{{ $err['type'] ?? '' }}">
                        <td class="px-3 py-2 text-gray-400">{{ $idx + 1 }}</td>
                        <td class="px-3 py-2 text-gray-700">{{ $err['sheet'] }}</td>
                        <td class="px-3 py-2 text-gray-700 font-mono">{{ $err['row'] }}</td>
                        <td class="px-3 py-2 text-gray-700 font-mono">{{ $err['student_code'] }}</td>
                        <td class="px-3 py-2 text-gray-700">{{ $err['column'] }}</td>
                        <td class="px-3 py-2"><span class="inline-flex px-1.5 py-0.5 text-[10px] font-medium bg-red-100 text-red-700 rounded">{{ $err['type'] ?? '-' }}</span></td>
                        <td class="px-3 py-2 text-red-700">{{ $err['message'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Actions --}}
    <div class="flex items-center gap-3">
        @if($parsed['total_errors'] === 0 && $parsed['total_students'] > 0)
        <button
            type="button"
            onclick="document.getElementById('confirmModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors duration-200"
        >
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            Konfirmasi &amp; Sinkronkan
        </button>
        @endif
        <a href="{{ route('admin.grades.import.form') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-xl transition-colors duration-200">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali
        </a>
    </div>

    {{-- Confirm Modal --}}
    <div id="confirmModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="document.getElementById('confirmModal').classList.add('hidden')"></div>
            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-auto transform transition-all">
                <div class="p-6">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-primary-100 mb-4">
                        <i data-lucide="refresh-cw" class="w-6 h-6 text-primary-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Konfirmasi Sinkronisasi</h3>
                    <div class="mt-3 text-sm text-gray-500 space-y-1">
                        <p>Data siswa dan nilai dari file akan disinkronkan ke database.</p>
                        <p class="font-medium text-gray-700">
                            {{ $parsed['new_students'] }} siswa baru &middot; {{ $parsed['existing_students'] }} siswa diperbarui
                        </p>
                        <p class="font-medium text-gray-700">
                            {{ $parsed['new_grades'] }} nilai baru &middot; {{ $parsed['existing_grades'] }} nilai diperbarui
                        </p>
                        <p class="text-xs text-gray-400 mt-2">Data yang tidak ada di file TIDAK akan dihapus.</p>
                    </div>
                </div>
                <div class="px-6 pb-6 flex items-center gap-3 justify-end">
                    <button
                        type="button"
                        onclick="document.getElementById('confirmModal').classList.add('hidden')"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors"
                    >
                        Batal
                    </button>
                    <form method="POST" action="{{ route('admin.grades.import.execute') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-sm transition-colors"
                        >
                            Ya, Sinkronkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterErrors() {
    var filter = document.getElementById('errorFilter').value;
    var rows = document.querySelectorAll('.error-row');
    rows.forEach(function(row) {
        if (!filter || row.getAttribute('data-type') === filter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endsection
