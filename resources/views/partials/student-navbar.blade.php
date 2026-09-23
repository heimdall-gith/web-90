<nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            @include('partials.components.logo', ['href' => route('student.dashboard'), 'size' => 'default'])

            <div class="flex items-center gap-3">
                @if(session('student_id'))
                    @php
                        $student = \App\Models\Student::find(session('student_id'));
                    @endphp
                    @if($student)
                        <div class="hidden sm:flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $student->name }}</span>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('student.logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</nav>
