@extends('layouts.admin')

@section('title', 'Data Nilai')

@section('pageTitle', 'Data Nilai')

@section('content')
<div class="space-y-6">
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

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Data Nilai</h1>
            <p class="mt-1.5 text-sm text-gray-500">Periksa dan kelola nilai akademik siswa.</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-5 h-5 text-primary-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Siswa</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $totalStudents }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                    <i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Lengkap</p>
                    <p class="text-2xl font-extrabold text-blue-600">{{ $completeStudents }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <i data-lucide="book" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $totalAcademicGroups }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.grades.index') }}">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1">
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

                @if(request('search'))
                    <a href="{{ route('admin.grades.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Student List --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($students->isNotEmpty())
        <div class="divide-y divide-gray-100">
            @foreach($students as $student)
            @php
                $gradeCount = $academicGroupCounts[$student->id] ?? 0;
                $isComplete = $gradeCount >= $totalAcademicGroups;
                $missing = $totalAcademicGroups - $gradeCount;
            @endphp
            <div class="px-5 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl {{ $isComplete ? 'bg-emerald-50' : 'bg-red-50' }} flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $isComplete ? 'check-circle' : 'alert-circle' }}" class="w-5 h-5 {{ $isComplete ? 'text-emerald-600' : 'text-red-500' }}"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $student->name }}</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs font-mono text-gray-500">{{ $student->student_code }}</span>
                            <span class="text-xs text-gray-300">&middot;</span>
                            <span class="text-xs text-gray-500">{{ $student->class }}</span>
                        </div>
                        @if(!$isComplete)
                            <p class="text-xs text-red-500 mt-1">{{ $missing }} nilai belum lengkap ({{ $gradeCount }}/{{ $totalAcademicGroups }})</p>
                        @else
                            <p class="text-xs text-emerald-600 mt-1">Nilai lengkap ({{ $totalAcademicGroups }}/{{ $totalAcademicGroups }})</p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.grades.show', $student) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 rounded-lg transition-colors">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    Detail
                </a>
            </div>
            @endforeach
        </div>

        @if($students->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $students->appends(request()->query())->links('pagination::tailwind') }}
        </div>
        @endif
        @else
        <div class="text-center py-12">
            <i data-lucide="book-open" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
            <p class="text-sm text-gray-500">
                @if(request('search'))
                    Tidak ada data siswa yang sesuai.
                @else
                    Belum ada data siswa.
                @endif
            </p>
        </div>
        @endif
    </div>
</div>
@endsection
