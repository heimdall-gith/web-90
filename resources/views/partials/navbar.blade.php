<nav x-data="{ open: false }" class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            @include('partials.components.logo', ['href' => route('home'), 'size' => 'default'])

            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors duration-200">Beranda</a>
                <a href="#tentang" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors duration-200">Tentang Sistem</a>
                <a href="#fitur" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors duration-200">Fitur</a>
            </div>
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                            <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-900 hidden sm:block">{{ Auth::user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-all duration-300">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Logout
                        </button>
                    </form>
                @elseif(!request()->routeIs('student.*'))
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-300">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Masuk
                    </a>
                @endif
            </div>
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-colors" aria-label="Toggle menu">
                <i x-show="!open" data-lucide="menu" class="w-5 h-5"></i>
                <i x-show="open" data-lucide="x" class="w-5 h-5" style="display:none"></i>
            </button>
        </div>
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="md:hidden pb-4 space-y-1" style="display:none">
            <a href="{{ route('home') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">Beranda</a>
            <a href="#tentang" class="block px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">Tentang Sistem</a>
            <a href="#fitur" class="block px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">Fitur</a>
            <div class="pt-2 px-4">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-all duration-300">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Logout
                        </button>
                    </form>
                @elseif(!request()->routeIs('student.*'))
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-300">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Masuk
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>
