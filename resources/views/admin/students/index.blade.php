@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('pageTitle', 'Data Siswa')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Data Siswa</h1>
        <p class="mt-1.5 text-sm text-gray-500">Kelola data siswa dan data akademik yang digunakan dalam sistem prediksi.</p>
    </div>

    @if(session('success_sync'))
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-semibold text-emerald-800">Sinkronisasi berhasil.</p>
                <p class="text-sm text-emerald-700 mt-1">
                    Siswa dibuat: {{ session('success_sync.student_created') }} &middot;
                    Siswa diperbarui: {{ session('success_sync.student_updated') }} &middot;
                    Nilai dibuat: {{ session('success_sync.grade_created') }} &middot;
                    Nilai diperbarui: {{ session('success_sync.grade_updated') }}
                </p>
            </div>
        </div>
    </div>
    @endif

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-emerald-700">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-red-700">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    @if(session('warning'))
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-amber-700">{{ session('warning') }}</p>
        </div>
    </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-5 h-5 text-primary-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Siswa</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Siap Dataset</p>
                    <p class="text-2xl font-extrabold text-emerald-600">{{ $stats['siap'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Belum Siap</p>
                    <p class="text-2xl font-extrabold text-red-500">{{ $stats['belum'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Import Data Siswa --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="text-sm font-semibold text-gray-900 mb-4">Import Data Siswa</h2>
        <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <input type="file" name="file" accept=".xlsx" required
                       class="block w-full text-sm text-gray-900 border border-gray-200 rounded-xl cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div class="text-xs text-gray-500 space-y-1">
                <p>Format Excel: ID Siswa, Nama, Kelas, Bahasa Indonesia, Bahasa Inggris, Matematika, IPA, IPS.</p>
                <p>Semua siswa menggunakan kelas XII.</p>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-colors duration-200">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    Import File
                </button>

                <a href="{{ route('admin.students.template') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors duration-200">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download Template
                </a>
            </div>
        </form>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('admin.students.index') }}" class="w-full sm:w-72">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama siswa..."
                            class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                        >
                    </div>
                </form>

                <div class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
                    <a href="{{ route('admin.students.index', array_merge(request()->only('search'), ['readiness' => ''])) }}"
                       class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ !request('readiness') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.students.index', array_merge(request()->only('search'), ['readiness' => 'siap'])) }}"
                       class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ request('readiness') === 'siap' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        Siap
                    </a>
                    <a href="{{ route('admin.students.index', array_merge(request()->only('search'), ['readiness' => 'belum'])) }}"
                       class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ request('readiness') === 'belum' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        Belum Siap
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($students->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Nilai</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Kuesioner</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $index => $student)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3.5 text-sm text-gray-500">
                            {{ $students->firstItem() + $index }}
                        </td>
                        <td class="px-5 py-3.5 text-sm font-mono font-medium text-gray-900">
                            {{ $student->student_code }}
                        </td>
                        <td class="px-5 py-3.5 text-sm font-medium text-gray-900">
                            {{ $student->name }}
                        </td>
                        <td class="px-5 py-3.5 text-sm text-gray-600">
                            XII
                        </td>
                        <td class="px-5 py-3.5 text-sm text-center">
                            @php
                                $gradeCount = (int) $student->student_groups;
                                $allGraded = $gradeCount >= $totalAcademicGroups;
                            @endphp
                            @if($allGraded)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">
                                    {{ $gradeCount }}/{{ $totalAcademicGroups }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 rounded-lg">
                                    {{ $gradeCount }}/{{ $totalAcademicGroups }}
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-sm text-center">
                            @php
                                $answerCount = (int) $student->student_answers;
                                $qComplete = $student->questionnaire_completed;
                            @endphp
                            @if($qComplete)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">
                                    {{ $answerCount }}/{{ $totalQuestions }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 rounded-lg">
                                    {{ $answerCount }}/{{ $totalQuestions }}
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($student->is_ready)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i>
                                    Siap
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-red-50 text-red-600 rounded-lg">
                                    <i data-lucide="x-circle" class="w-3 h-3"></i>
                                    Belum
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('admin.grades.show', $student) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 rounded-lg transition-colors">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                Lihat
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-gray-100">
            {{ $students->links('pagination::tailwind') }}
        </div>
        @else
        <div class="text-center py-12">
            <i data-lucide="users" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
            <p class="text-sm text-gray-500">Belum ada data siswa.</p>
            <p class="text-xs text-gray-400 mt-1">Gunakan form Import di atas untuk menambahkan data siswa.</p>
        </div>
        @endif
    </div>
</div>
@endsection
