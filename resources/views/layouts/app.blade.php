<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Prediksi Kelompok Jurusan berbasis Data Mining menggunakan algoritma Decision Tree C4.5">

    <title>@yield('title', 'Prediksi Jurusan — Sistem Prediksi Kelompok Jurusan')</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased text-gray-800 bg-white">

    @if(request()->routeIs('student.*'))
        @include('partials.student-navbar')
    @else
        @include('partials.navbar')
    @endif

    <main>
        @yield('content')
    </main>

    @if(!request()->routeIs('student.*'))
        @include('partials.footer')
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>

    @stack('scripts')
</body>
</html>
