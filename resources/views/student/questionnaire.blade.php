@extends('layouts.app')

@section('title', 'Kuesioner Minat & Bakat — Prediksi Jurusan')

@section('content')
<section class="min-h-screen bg-gray-50 pt-20 pb-12 px-4 sm:px-6 lg:px-8"
    x-data="questionnaire()" x-init="init()">

    <div class="max-w-2xl mx-auto space-y-6">
        {{-- Step Indicator --}}
        @include('partials.components.step-indicator', ['current' => 'questionnaire'])

        {{-- Page Header --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Kuesioner Minat & Bakat</h1>
            <p class="mt-1.5 text-sm text-gray-500">Jawab setiap pernyataan sesuai dengan kondisi dan minat kamu.</p>
            <p class="mt-1 text-xs text-gray-400">Jawablah dengan jujur agar hasil prediksi lebih sesuai dengan profil kamu.</p>
        </div>

        {{-- Server Error --}}
        @if ($errors->any())
            <div class="flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-xl">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                <div class="text-red-700">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Progress --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2.5">
                <span class="text-sm font-medium text-gray-700">
                    Pertanyaan <span x-text="current + 1" class="font-bold text-primary-600"></span> dari <span x-text="total" class="font-bold"></span>
                </span>
                <span class="text-xs font-medium px-2.5 py-1 rounded-lg"
                    :class="questions[current].category === 'Minat' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700'"
                    x-text="questions[current].category"></span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="bg-primary-600 h-2 rounded-full transition-all duration-300 ease-out"
                    :style="{ width: ((current + 1) / total * 100) + '%' }"></div>
            </div>
            <div class="flex justify-between mt-2">
                <span class="text-xs text-gray-400" x-text="Math.round((current + 1) / total * 100) + '%'"></span>
                <span class="text-xs text-gray-400" x-text="total - current - 1 + ' soal tersisa'"></span>
            </div>
        </div>

        {{-- Question Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            {{-- Category Header --}}
            <div class="px-6 py-3 border-b border-gray-100"
                :class="questions[current].category === 'Minat' ? 'bg-blue-50/50' : 'bg-purple-50/50'">
                <div class="flex items-center gap-2">
                    <i :data-lucide="questions[current].category === 'Minat' ? 'heart' : 'star'"
                       class="w-4 h-4 shrink-0"
                       :class="questions[current].category === 'Minat' ? 'text-blue-500' : 'text-purple-500'"></i>
                    <span class="text-xs font-semibold uppercase tracking-wider"
                        :class="questions[current].category === 'Minat' ? 'text-blue-700' : 'text-purple-700'"
                        x-text="questions[current].category"></span>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                {{-- Question Number --}}
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-primary-50 text-primary-700 text-sm font-bold flex items-center justify-center shrink-0"
                        x-text="current + 1"></span>
                    <span class="text-xs text-gray-400 font-medium">Pertanyaan</span>
                </div>

                {{-- Question Text --}}
                <h2 class="text-lg font-semibold text-gray-900 mb-6 leading-relaxed" x-text="questions[current].question"></h2>

                {{-- Options --}}
                <div class="space-y-2.5">
                    <template x-for="(option, index) in options" :key="index">
                        <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all duration-150"
                            :class="answers[questions[current].id] == option.value
                                ? 'border-primary-500 bg-primary-50'
                                : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'">
                            <input type="radio"
                                :name="'question_' + questions[current].id"
                                :value="option.value"
                                x-model="answers[questions[current].id]"
                                class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500 shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="text-sm font-medium"
                                    :class="answers[questions[current].id] == option.value ? 'text-primary-700' : 'text-gray-700'"
                                    x-text="option.label"></span>
                            </div>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-md shrink-0"
                                :class="answers[questions[current].id] == option.value ? 'bg-primary-100 text-primary-700' : 'bg-gray-100 text-gray-400'"
                                x-text="option.value"></span>
                        </label>
                    </template>
                </div>

                {{-- Validation Error --}}
                <div x-show="showError" x-transition class="mt-4 flex items-start gap-2 p-3 bg-red-50 border border-red-200 rounded-xl">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-500 shrink-0 mt-0.5"></i>
                    <p class="text-sm text-red-600" x-text="errorMsg"></p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="flex items-center justify-between">
            <button type="button" @click="prev()"
                :disabled="current === 0"
                class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition-all duration-150">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Sebelumnya
            </button>

            <template x-if="current < total - 1">
                <button type="button" @click="next()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all duration-150">
                    Selanjutnya
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </template>
            <template x-if="current === total - 1">
                <button type="button" @click="showReview = true"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md transition-all duration-150">
                    Review Jawaban
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                </button>
            </template>
        </div>

        {{-- Question Dots --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="flex flex-wrap gap-1.5 justify-center">
                <template x-for="(q, i) in questions" :key="i">
                    <button type="button" @click="current = i"
                        class="w-2.5 h-2.5 rounded-full transition-all duration-150"
                        :class="answers[q.id]
                            ? (i === current ? 'bg-primary-600 scale-150' : 'bg-primary-400')
                            : (i === current ? 'bg-gray-500 scale-150' : 'bg-gray-200')"
                        :title="'Pertanyaan ' + (i + 1)">
                    </button>
                </template>
            </div>
        </div>
    </div>

    {{-- Review Modal --}}
    <div x-show="showReview" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display:none">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" @click="showReview = false"></div>
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl max-h-[80vh] overflow-y-auto">
                {{-- Review Header --}}
                <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 rounded-t-2xl z-10">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Review Kuesioner</h2>
                        <button type="button" @click="showReview = false" class="p-1 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Minat --}}
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1.5 rounded-lg mb-3 inline-flex items-center gap-1.5">
                            <i data-lucide="heart" class="w-3.5 h-3.5"></i>
                            Minat
                        </h3>
                        <div class="space-y-3">
                            <template x-for="(q, i) in minatQuestions" :key="q.id">
                                <div class="flex items-start gap-3 text-sm p-3 rounded-xl hover:bg-gray-50 transition-colors">
                                    <span class="text-gray-400 shrink-0 w-5 text-right font-mono text-xs" x-text="i + 1"></span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-gray-700" x-text="q.question"></p>
                                        <p class="font-medium mt-1 text-xs"
                                            :class="answers[q.id] ? 'text-gray-900' : 'text-red-500'"
                                            x-text="answers[q.id] ? getLabel(answers[q.id]) + ' (' + answers[q.id] + ')' : 'Belum dijawab'"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Bakat --}}
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-purple-700 bg-purple-50 px-3 py-1.5 rounded-lg mb-3 inline-flex items-center gap-1.5">
                            <i data-lucide="star" class="w-3.5 h-3.5"></i>
                            Bakat
                        </h3>
                        <div class="space-y-3">
                            <template x-for="(q, i) in bakatQuestions" :key="q.id">
                                <div class="flex items-start gap-3 text-sm p-3 rounded-xl hover:bg-gray-50 transition-colors">
                                    <span class="text-gray-400 shrink-0 w-5 text-right font-mono text-xs" x-text="i + 1"></span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-gray-700" x-text="q.question"></p>
                                        <p class="font-medium mt-1 text-xs"
                                            :class="answers[q.id] ? 'text-gray-900' : 'text-red-500'"
                                            x-text="answers[q.id] ? getLabel(answers[q.id]) + ' (' + answers[q.id] + ')' : 'Belum dijawab'"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Review Footer --}}
                <div class="sticky bottom-0 bg-white border-t border-gray-100 px-6 py-4 rounded-b-2xl flex items-center justify-between">
                    <button type="button" @click="showReview = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">
                        Kembali Mengubah
                    </button>
                    <button type="button" @click="showConfirm = true; showReview = false" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        Kirim Kuesioner
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Confirm Modal --}}
    <div x-show="showConfirm" x-transition class="fixed inset-0 z-50 overflow-y-auto" style="display:none">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" @click="showConfirm = false"></div>
            <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-xl p-6 text-center">
                <div class="w-14 h-14 mx-auto bg-amber-50 rounded-2xl flex items-center justify-center mb-4">
                    <i data-lucide="alert-triangle" class="w-7 h-7 text-amber-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi Pengiriman</h3>
                <p class="text-sm text-gray-500 mb-6">Apakah Anda yakin? Setelah dikirim, jawaban tidak dapat diubah.</p>
                <div class="flex items-center gap-3 justify-center">
                    <button type="button" @click="showConfirm = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-colors">Batal</button>
                    <button type="button" @click="submitForm()" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-md transition-all">
                        Ya, Kirim
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Hidden Form --}}
    <form method="POST" action="{{ route('student.questionnaire.submit') }}" id="questionnaireForm" class="hidden">
        @csrf
        <template x-for="q in questions" :key="q.id">
            <input type="hidden" :name="'answers[' + q.id + ']'" :value="answers[q.id] || ''">
        </template>
    </form>
</section>

<script>
function questionnaire() {
    return {
        questions: @json($questions->values()),
        minatQuestions: @json($minatQuestions->values()),
        bakatQuestions: @json($bakatQuestions->values()),
        total: {{ $totalQuestions }},
        current: 0,
        answers: {},
        showError: false,
        errorMsg: '',
        showReview: false,
        showConfirm: false,
        options: [
            { value: 1, label: 'Sangat Tidak Sesuai' },
            { value: 2, label: 'Tidak Sesuai' },
            { value: 3, label: 'Cukup Sesuai' },
            { value: 4, label: 'Sesuai' },
            { value: 5, label: 'Sangat Sesuai' },
        ],
        init() {
            this.$watch('current', () => {
                this.$nextTick(() => {
                    if (window.lucide) lucide.createIcons();
                });
            });
        },
        get currentCategory() {
            return this.questions[this.current]?.category || '';
        },
        getLabel(value) {
            const opt = this.options.find(o => o.value === value);
            return opt ? opt.label : '';
        },
        next() {
            if (!this.answers[this.questions[this.current].id]) {
                this.showError = true;
                this.errorMsg = 'Silakan pilih salah satu jawaban.';
                return;
            }
            this.showError = false;
            this.current++;
        },
        prev() {
            if (this.current > 0) {
                this.showError = false;
                this.current--;
            }
        },
        submitForm() {
            this.showConfirm = false;
            document.getElementById('questionnaireForm').submit();
        }
    };
}
</script>
@endsection
