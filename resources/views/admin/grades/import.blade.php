@extends('layouts.admin')

@section('title', 'Import Data Excel')

@section('pageTitle', 'Import Data Excel')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Import Data Excel</h1>
        <p class="mt-1.5 text-sm text-gray-500">Sinkronisasi data siswa dan nilai akademik dari satu file Excel.</p>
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

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="max-w-xl">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Upload File</h2>

            <form method="POST" action="{{ route('admin.grades.import.preview') }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="excelFile" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 border border-primary-200 rounded-xl cursor-pointer transition-colors duration-200 select-none">
                            <i data-lucide="folder-open" class="w-4 h-4"></i>
                            Pilih File Excel
                        </label>
                        <input type="file" id="excelFile" name="excel_file" accept=".xlsx,.xls" class="hidden" />
                        <span id="fileName" class="ml-3 text-sm text-gray-500">Belum ada file dipilih</span>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            id="submitBtn"
                            disabled
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors duration-200 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-primary-600"
                        >
                            <i data-lucide="upload" class="w-4 h-4"></i>
                            Upload &amp; Preview
                        </button>
                        <a href="{{ route('admin.grades.import.template') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-xl transition-colors duration-200">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            Download Template
                        </a>
                        <a href="{{ route('admin.grades.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-gray-500 hover:text-gray-700 text-sm font-medium rounded-xl transition-colors duration-200">
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-3">Format File</h2>
        <p class="text-sm text-gray-600 mb-4">File Excel harus memiliki beberapa sheet (satu sheet per kelas). Setiap sheet berformat long data:</p>
        <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-3 py-2 text-left font-semibold text-gray-700">ID_Siswa</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-700">Nama</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-700">Tanggal_Lahir</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-700">Mata_Pelajaran</th>
                        <th class="px-3 py-2 text-left font-semibold text-gray-700">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-gray-100">
                        <td class="px-3 py-2 text-gray-600">S001</td>
                        <td class="px-3 py-2 text-gray-600">Ahmad</td>
                        <td class="px-3 py-2 text-gray-400">(kosong)</td>
                        <td class="px-3 py-2 text-gray-600">Matematika</td>
                        <td class="px-3 py-2 text-gray-600">85</td>
                    </tr>
                    <tr class="border-t border-gray-100">
                        <td class="px-3 py-2 text-gray-600">S001</td>
                        <td class="px-3 py-2 text-gray-600">Ahmad</td>
                        <td class="px-3 py-2 text-gray-400">(kosong)</td>
                        <td class="px-3 py-2 text-gray-600">Bahasa_Indonesia</td>
                        <td class="px-3 py-2 text-gray-600">78</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4 space-y-1 text-xs text-gray-500">
            <p><strong>Sheet:</strong> Nama sheet menentukan kelas. Contoh: "Nilai XI-1" → kelas XI-1.</p>
            <p><strong>ID_Siswa:</strong> Identifier unik siswa. Akan dicocokkan dengan student_code di database.</p>
            <p><strong>Mata_Pelajaran:</strong> Menggunakan underscore. Contoh: Bahasa_Indonesia.</p>
            <p><strong>Nilai:</strong> Angka 0-100. Kosong = tidak diubah.</p>
        </div>
    </div>
</div>

<script>
document.getElementById('excelFile').addEventListener('change', function(e) {
    var file = e.target.files[0];
    var nameEl = document.getElementById('fileName');
    var btn = document.getElementById('submitBtn');
    if (file) {
        nameEl.textContent = file.name;
        nameEl.classList.remove('text-gray-500');
        nameEl.classList.add('text-gray-900', 'font-medium');
        btn.disabled = false;
    } else {
        nameEl.textContent = 'Belum ada file dipilih';
        nameEl.classList.remove('text-gray-900', 'font-medium');
        nameEl.classList.add('text-gray-500');
        btn.disabled = true;
    }
});
</script>
@endsection
