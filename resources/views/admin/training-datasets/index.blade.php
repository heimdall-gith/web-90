@extends('layouts.admin')

@section('title', 'Dataset Training')

@section('pageTitle', 'Dataset Training')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Dataset Training</h1>
        <p class="mt-1.5 text-sm text-gray-500">Data historis untuk training model C4.5.</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl p-4">
        <div class="flex items-start gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-green-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center">
                    <i data-lucide="database" class="w-5 h-5 text-primary-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Dataset</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Ready</p>
                    <p class="text-2xl font-bold text-emerald-600">{{ $stats['ready'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                    <i data-lucide="file-edit" class="w-5 h-5 text-amber-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Draft</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['draft'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Category Distribution --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Distribusi per Kategori</h3>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach($categories as $cat)
            <div class="text-center p-3 bg-gray-50 rounded-xl">
                <p class="text-lg font-bold text-gray-900">{{ $categoryCounts->get($cat->id, 0) }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $cat->name }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3 flex-wrap">
            <form method="GET" action="{{ route('admin.training-datasets.index') }}" class="w-full sm:w-64">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID / kategori..."
                        class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </form>

            <div class="flex items-center gap-1 bg-white border border-gray-200 rounded-xl p-1">
                <a href="{{ route('admin.training-datasets.index', array_merge(request()->only('search','category'), ['status' => ''])) }}"
                   class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ !request('status') ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Semua</a>
                <a href="{{ route('admin.training-datasets.index', array_merge(request()->only('search','category'), ['status' => 'ready'])) }}"
                   class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ request('status') === 'ready' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Ready</a>
                <a href="{{ route('admin.training-datasets.index', array_merge(request()->only('search','category'), ['status' => 'draft'])) }}"
                   class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ request('status') === 'draft' ? 'bg-amber-500 text-white' : 'text-gray-600 hover:bg-gray-50' }}">Draft</a>
            </div>

            <select onchange="window.location.href=this.value" class="px-3 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <option value="{{ route('admin.training-datasets.index', array_merge(request()->only('search','status'), ['category' => ''])) }}" {{ !request('category') ? 'selected' : '' }}>Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ route('admin.training-datasets.index', array_merge(request()->only('search','status'), ['category' => $cat->id])) }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <a href="{{ route('admin.training-datasets.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-300">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Dataset
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($datasets->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Minat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Bakat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Source</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($datasets as $ds)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-mono font-medium text-gray-900">#{{ $ds->id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $ds->predictionCategory->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($ds->interest_total !== null)
                                <span class="font-medium">{{ number_format($ds->interest_total, 1) }}</span>/75
                                <span class="text-gray-400">({{ number_format($ds->interest_average, 2) }}/5)</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($ds->talent_total !== null)
                                <span class="font-medium">{{ number_format($ds->talent_total, 1) }}</span>/75
                                <span class="text-gray-400">({{ number_format($ds->talent_average, 2) }}/5)</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $ds->source }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($ds->status === 'ready')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-lg">Ready</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-lg">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm flex items-center gap-1">
                            <a href="{{ route('admin.training-datasets.show', $ds) }}" class="px-2 py-1 text-xs font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Detail</a>
                            <a href="{{ route('admin.training-datasets.edit', $ds) }}" class="px-2 py-1 text-xs font-medium text-primary-600 hover:bg-primary-50 rounded-lg">Edit</a>
                            <form action="{{ route('admin.training-datasets.destroy', $ds) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dataset #{{ $ds->id }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $datasets->links('pagination::tailwind') }}
        </div>
        @else
        <div class="text-center py-12">
            <i data-lucide="database" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
            <p class="text-gray-500">Belum ada data training.</p>
            <a href="{{ route('admin.training-datasets.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Dataset Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
