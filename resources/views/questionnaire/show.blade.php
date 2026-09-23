@extends('questionnaire.layout')

@section('title', 'Kuesioner Minat & Bakat - ' . $student->name)

@section('content')
<div x-data="questionnaire()" x-init="init()">
    {{-- Header --}}
    <div class="text-center mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Kuesioner Minat & Bakat</h1>
        <p class="mt-2 text-sm text-gray-500">Jawablah setiap pertanyaan sesuai dengan kondisi dan diri Anda.</p>
        <p class="mt-1 text-sm font-medium text-gray-700">{{ $student->name }} ({{ $student->student_code }})</p>
    </div>

    {{-- Progress --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-600">Pertanyaan <span x-text="currentStep"></span> dari <span x-text="totalQuestions"></span></span>
            <span class="text-sm font-medium text-primary-600" x-text="Math.round((currentStep / totalQuestions) * 100) + '%'"></span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-primary-600 h-2 rounded-full transition-all duration-300" :style="'width: ' + (currentStep / totalQuestions * 100) + '%'"></div>
        </div>
    </div>

    {{-- Error --}}
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
            <div class="text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Validation Error (client-side) --}}
    <div x-show="validationError" x-transition class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
            <p class="text-sm text-red-700" x-text="validationError"></p>
        </div>
    </div>

    {{-- Questions --}}
    <form action="{{ route('questionnaire.submit', $student) }}" method="POST" @submit="validateAndSubmit($event)">
        @csrf

        {{-- Render all questions as hidden + visible --}}
        <template x-for="(question, index) in questions" :key="question.id">
            <div x-show="currentStep === index + 1" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                    {{-- Question Number --}}
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-primary-100 text-primary-700 text-sm font-bold" x-text="question.order"></span>
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider" x-text="question.category"></span>
                    </div>

                    {{-- Question Text --}}
                    <h2 class="text-lg font-semibold text-gray-900 mb-6" x-text="question.question"></h2>

                    {{-- Answer Options --}}
                    <div class="space-y-3">
                        <template x-for="value in [1, 2, 3, 4, 5]" :key="value">
                            <label class="flex items-center gap-4 p-4 border-2 rounded-xl cursor-pointer transition-all duration-200"
                                   :class="answers[question.id] == value ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                                   @click="answers[question.id] = value; validationError = ''">
                                <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors duration-200"
                                     :class="answers[question.id] == value ? 'border-primary-500 bg-primary-500' : 'border-gray-300'">
                                    <div x-show="answers[question.id] == value" class="w-2 h-2 bg-white rounded-full"></div>
                                </div>
                                <span class="text-sm font-medium" :class="answers[question.id] == value ? 'text-primary-700' : 'text-gray-700'" x-text="valueLabels[value]"></span>
                            </label>
                        </template>
                    </div>

                    {{-- Hidden input for form submission --}}
                    <input type="hidden" :name="'answers[' + index + ']'" :value="answers[question.id] || ''">
                </div>
            </div>
        </template>

        {{-- Navigation --}}
        <div class="flex items-center justify-between mt-6">
            <button type="button" x-show="currentStep > 1" @click="prevStep()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors duration-200">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                Sebelumnya
            </button>
            <div x-show="currentStep <= 1"></div>

            <button type="button" x-show="currentStep < totalQuestions" @click="nextStep()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md shadow-primary-200 transition-all duration-300">
                Berikutnya
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>

            <button type="button" x-show="currentStep === totalQuestions" @click="showConfirmModal = true"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md shadow-emerald-200 transition-all duration-300">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                Selesaikan Kuesioner
            </button>
        </div>
    </form>

    {{-- Confirm Modal --}}
    <div x-show="showConfirmModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display:none" aria-modal="true">
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="showConfirmModal" x-transition class="fixed inset-0 bg-black/30 backdrop-blur-sm" @click="showConfirmModal = false" aria-hidden="true"></div>
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Selesaikan Kuesioner?</h2>
                    <button @click="showConfirmModal = false" class="p-1 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="help-circle" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Apakah Anda yakin ingin menyelesaikan kuesioner?</p>
                            <p class="text-xs text-gray-500 mt-1">Setelah dikirim, jawaban tidak dapat diubah.</p>
                            <p class="text-xs text-gray-500 mt-1">Pastikan semua <span x-text="totalQuestions"></span> pertanyaan sudah terjawab.</p>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="showConfirmModal = false"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">
                        Kembali
                    </button>
                    <button type="button" @click="submitForm()"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all duration-300">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        Ya, Selesaikan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function questionnaire() {
    return {
        questions: @json($questions),
        answers: @json($existingAnswers),
        currentStep: 1,
        totalQuestions: {{ $questions->count() }},
        showConfirmModal: false,
        validationError: '',
        valueLabels: {
            1: 'Sangat Tidak Sesuai',
            2: 'Tidak Sesuai',
            3: 'Cukup Sesuai',
            4: 'Sesuai',
            5: 'Sangat Sesuai'
        },
        init() {
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },
        nextStep() {
            if (!this.answers[this.questions[this.currentStep - 1].id]) {
                this.validationError = 'Silakan pilih salah satu jawaban.';
                return;
            }
            this.validationError = '';
            if (this.currentStep < this.totalQuestions) {
                this.currentStep++;
                this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        validateAndSubmit(event) {
            event.preventDefault();
            if (!this.answers[this.questions[this.currentStep - 1].id]) {
                this.validationError = 'Silakan pilih salah satu jawaban.';
                return;
            }
            for (let i = 0; i < this.questions.length; i++) {
                if (!this.answers[this.questions[i].id]) {
                    this.validationError = 'Ada pertanyaan yang belum dijawab. Silakan periksa kembali.';
                    this.currentStep = i + 1;
                    return;
                }
            }
            this.showConfirmModal = true;
        },
        submitForm() {
            this.showConfirmModal = false;
            const form = document.querySelector('form');
            form.submit();
        }
    }
}
</script>
@endpush
@endsection
