@php
    $isEdit = isset($trainingDataset);
    $ds = $trainingDataset ?? null;
    $gradeFields = [
        'bahasa_indonesia' => 'Bahasa Indonesia',
        'bahasa_inggris' => 'Bahasa Inggris',
        'biologi' => 'Biologi',
        'ekonomi' => 'Ekonomi',
        'fisika' => 'Fisika',
        'geografi' => 'Geografi',
        'kimia' => 'Kimia',
        'matematika' => 'Matematika',
        'pkn' => 'PKN',
        'sejarah' => 'Sejarah',
        'sosiologi' => 'Sosiologi',
    ];
@endphp

@if($errors->any())
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
    <div class="flex items-start gap-3">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
        <div class="text-sm text-red-700">
            <p class="font-medium mb-1">Terjadi kesalahan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endif

<div class="space-y-6">
    {{-- Target Jurusan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Target / Label Jurusan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Jurusan</label>
                <select name="prediction_category_id" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ ($ds && $ds->prediction_category_id == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="draft" {{ ($ds && $ds->status === 'draft') || !$ds ? 'selected' : '' }}>Draft</option>
                    <option value="ready" {{ ($ds && $ds->status === 'ready') ? 'selected' : '' }}>Ready</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Nilai Akademik --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Nilai Akademik (0-100)</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($gradeFields as $field => $label)
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">{{ $label }}</label>
                <input type="number" name="{{ $field }}" step="0.01" min="0" max="100"
                    value="{{ $ds ? $ds->{$field} : old($field) }}"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    placeholder="0-100">
            </div>
            @endforeach
        </div>
    </div>

    {{-- Fitur Minat --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Fitur Minat</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Interest Total (1-75)</label>
                <input type="number" name="interest_total" step="0.01" min="1" max="75"
                    value="{{ $ds ? $ds->interest_total : old('interest_total') }}"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    placeholder="1-75">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Interest Average (1-5)</label>
                <input type="number" name="interest_average" step="0.01" min="1" max="5"
                    value="{{ $ds ? $ds->interest_average : old('interest_average') }}"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    placeholder="1-5">
            </div>
        </div>
    </div>

    {{-- Fitur Bakat --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Fitur Bakat</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Talent Total (1-75)</label>
                <input type="number" name="talent_total" step="0.01" min="1" max="75"
                    value="{{ $ds ? $ds->talent_total : old('talent_total') }}"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    placeholder="1-75">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Talent Average (1-5)</label>
                <input type="number" name="talent_average" step="0.01" min="1" max="5"
                    value="{{ $ds ? $ds->talent_average : old('talent_average') }}"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    placeholder="1-5">
            </div>
        </div>
    </div>

    {{-- Metadata --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Metadata</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Source</label>
                <select name="source" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="manual_entry" {{ ($ds && $ds->source === 'manual_entry') ? 'selected' : '' }}>Manual Entry</option>
                    <option value="historical_school" {{ ($ds && $ds->source === 'historical_school') ? 'selected' : '' }}>Historical School</option>
                    <option value="external_dataset" {{ ($ds && $ds->source === 'external_dataset') ? 'selected' : '' }}>External Dataset</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Catatan</label>
                <input type="text" name="notes" value="{{ $ds ? $ds->notes : old('notes') }}"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    placeholder="Opsional">
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.training-datasets.index') }}"
           class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">Batal</a>
        <button type="submit"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-300">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ $isEdit ? 'Perbarui' : 'Simpan' }}
        </button>
    </div>
</div>
