{{-- Footer --}}
<footer class="bg-gray-950 text-gray-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

            {{-- Brand --}}
            <div class="md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-4">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="brain-circuit" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-lg font-bold text-white tracking-tight leading-tight">Prediksi<br><span class="text-primary-400">Jurusan</span></span>
                </a>
                <p class="text-sm leading-relaxed text-gray-500">
                    Sistem Prediksi Kelompok Jurusan berbasis Data Mining menggunakan algoritma Decision Tree C4.5.
                </p>
            </div>

            {{-- Links --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">Tentang Sistem</h4>
                <ul class="space-y-3">
                    <li><a href="#tentang" class="text-sm hover:text-primary-400 transition-colors duration-200">Cara Kerja</a></li>
                    <li><a href="#fitur" class="text-sm hover:text-primary-400 transition-colors duration-200">Fitur</a></li>
                    <li><a href="#kategori" class="text-sm hover:text-primary-400 transition-colors duration-200">Kelompok Jurusan</a></li>
                </ul>
            </div>

            {{-- Info --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">Informasi</h4>
                <ul class="space-y-3">
                    <li class="text-sm">Dikembangkan untuk keperluan akademik sekolah.</li>
                    <li class="text-sm">Hasil prediksi bersifat rekomendasi, bukan keputusan mutlak.</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-gray-600">&copy; {{ date('Y') }} Prediksi Jurusan. Seluruh hak dilindungi.</p>
            <p class="text-xs text-gray-600">Sistem Prediksi Kelompok Jurusan</p>
        </div>
    </div>
</footer>
