@extends('layouts.admin')

@section('title', 'Kuesioner - Admin')

@section('pageTitle', 'Kuesioner')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Kuesioner</h1>
        <p class="mt-1.5 text-sm text-gray-500">Daftar pertanyaan minat dan bakat yang digunakan dalam prediksi.</p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                    <i data-lucide="clipboard-list" class="w-5 h-5 text-primary-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $totalQuestions }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Aktif</p>
                    <p class="text-2xl font-extrabold text-emerald-600">{{ $activeQuestions }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                    <i data-lucide="heart" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Minat</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $minatQuestions }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center shrink-0">
                    <i data-lucide="star" class="w-5 h-5 text-violet-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Bakat</p>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $bakatQuestions }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Questions Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Daftar Pertanyaan</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-16">Kode</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pertanyaan</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($questions->sortBy('order') as $question)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3.5 text-sm font-semibold text-primary-600 font-mono">
                            Q{{ $question->order }}
                        </td>
                        <td class="px-5 py-3.5 text-sm font-medium text-gray-900">
                            {{ $question->question }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if($question->category === 'Minat')
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 rounded-lg">Minat</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold bg-violet-50 text-violet-700 rounded-lg">Bakat</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
