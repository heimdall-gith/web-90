<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Dashboard - Prediksi Jurusan">
    <title>@yield('title', 'Dashboard Admin') — Prediksi Jurusan</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">
    <div x-data="adminLayout()" x-init="init()" class="min-h-screen">
        {{-- Sidebar --}}
        <aside 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
            class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0"
            aria-label="Sidebar navigasi">
            
            <div class="flex flex-col h-full">
                {{-- Logo --}}
                <div class="px-6 py-5 border-b border-gray-100">
                    @include('partials.components.logo', ['size' => 'default'])
                </div>

                {{-- Navigation Menu --}}
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto" aria-label="Menu utama" x-data="sidebarMenu()">
                    <template x-for="item in menuItems" :key="item.name">
                        <a :href="item.url"
                           :class="item.active
                               ? 'flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-primary-600 bg-primary-50 rounded-xl'
                               : 'flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl transition-colors duration-200'"
                           :aria-current="item.active ? 'page' : null">
                            <i data-lucide="layout-dashboard" :data-lucide="item.icon" class="w-5 h-5 shrink-0"></i>
                            <span x-text="item.name"></span>
                        </a>
                    </template>
                </nav>

                {{-- Logout --}}
                <div class="p-4 border-t border-gray-100">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-xl transition-colors duration-200">
                            <i data-lucide="log-out" class="w-5 h-5 shrink-0"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile sidebar overlay --}}
        <div 
            x-show="sidebarOpen" 
            x-transition:enter="transition-opacity ease-linear duration-200" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            x-transition:leave="transition-opacity ease-linear duration-200" 
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-30 bg-black/30 lg:hidden"
            @click="sidebarOpen = false"
            aria-hidden="true"></div>

        {{-- Main Content --}}
        <div class="lg:pl-64 min-h-screen">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-lg border-b border-gray-100">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-4">
                        {{-- Mobile menu button --}}
                        <button 
                            @click="sidebarOpen = true" 
                            class="lg:hidden p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-colors"
                            aria-label="Buka menu navigasi"
                            aria-expanded="false">
                            <i data-lucide="menu" class="w-5 h-5"></i>
                        </button>
                        
                        {{-- Page title --}}
                        <h1 class="text-lg font-semibold text-gray-900 hidden sm:block">@yield('pageTitle', 'Dashboard')</h1>
                    </div>

                    {{-- User menu --}}
                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</span>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function adminLayout() {
            return {
                sidebarOpen: false,
                init() {
                    // Close sidebar on mobile when clicking a link
                    if (window.innerWidth < 1024) {
                        document.querySelectorAll('aside nav a').forEach(link => {
                            link.addEventListener('click', () => {
                                this.sidebarOpen = false;
                            });
                        });
                    }
                    
                    // Initialize Lucide icons
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                }
            }
        }

        function sidebarMenu() {
            return {
                menuItems: [
                    { name: 'Dashboard', icon: 'layout-dashboard', url: '{{ route("admin.dashboard") }}', active: false },
                    { name: 'Data Siswa', icon: 'users', url: '{{ route("admin.students.index") }}', active: false },
                    { name: 'Data Nilai', icon: 'book-open', url: '{{ route("admin.grades.index") }}', active: false },
                    { name: 'Kuesioner', icon: 'clipboard-list', url: '{{ route("admin.questions.index") }}', active: false },
                ],
                init() {
                    const currentRoute = '{{ request()->route()->getName() }}';
                    this.menuItems.forEach(item => {
                        if (currentRoute === 'admin.dashboard' && item.url === '{{ route("admin.dashboard") }}') {
                            item.active = true;
                        } else if (currentRoute.startsWith('admin.students') && item.url === '{{ route("admin.students.index") }}') {
                            item.active = true;
                        } else if (currentRoute.startsWith('admin.grades') && item.url === '{{ route("admin.grades.index") }}') {
                            item.active = true;
                        } else if (currentRoute.startsWith('admin.questions') && item.url === '{{ route("admin.questions.index") }}') {
                            item.active = true;
                        }
                    });
                    
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                }
            }
        }
    </script>

    @stack('scripts')
</body>
</html>