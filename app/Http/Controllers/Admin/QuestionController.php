<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category') && in_array($request->category, ['Minat', 'Bakat'])) {
            $query->where('category', $request->category);
        }

        $questions = $query->orderBy('order')->orderBy('id')->paginate(15)->withQueryString();

        $totalQuestions = Question::count();
        $activeQuestions = Question::where('is_active', true)->count();
        $minatQuestions = Question::where('category', 'Minat')->count();
        $bakatQuestions = Question::where('category', 'Bakat')->count();

        return view('admin.questions.index', compact(
            'questions', 'totalQuestions', 'activeQuestions', 'minatQuestions', 'bakatQuestions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'category' => ['required', 'in:Minat,Bakat'],
            'order' => ['required', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori hanya boleh Minat atau Bakat.',
            'order.required' => 'Urutan wajib diisi.',
            'order.integer' => 'Urutan harus berupa angka.',
            'order.min' => 'Urutan minimal 1.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['indicator'] = $validated['category'];

        $lastCode = Question::orderByDesc('id')->value('code');
        $nextNum = 1;
        if ($lastCode && preg_match('/Q(\d+)/', $lastCode, $m)) {
            $nextNum = (int) $m[1] + 1;
        }
        $validated['code'] = 'Q' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        Question::create($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'category' => ['required', 'in:Minat,Bakat'],
            'order' => ['required', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori hanya boleh Minat atau Bakat.',
            'order.required' => 'Urutan wajib diisi.',
            'order.integer' => 'Urutan harus berupa angka.',
            'order.min' => 'Urutan minimal 1.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', $question->is_active);

        $question->update($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        if ($question->answers()->count() > 0) {
            return back()->withErrors([
                'question' => 'Pertanyaan ini sudah memiliki jawaban siswa dan tidak dapat dihapus. Nonaktifkan pertanyaan sebagai gantinya.'
            ]);
        }

        $question->delete();

        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
