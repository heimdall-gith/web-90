<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionnaireController extends Controller
{
    public function show(Student $student)
    {
        if ($student->questionnaire_completed) {
            return view('questionnaire.completed', compact('student'));
        }

        $questions = Question::where('is_active', true)
            ->orderBy('order')
            ->get();

        $existingAnswers = Answer::where('student_id', $student->id)
            ->pluck('score', 'question_id')
            ->toArray();

        return view('questionnaire.show', compact('student', 'questions', 'existingAnswers'));
    }

    public function submit(Request $request, Student $student)
    {
        if ($student->questionnaire_completed) {
            return back()->withErrors(['questionnaire' => 'Kuesioner sudah diselesaikan sebelumnya.']);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array', 'size:' . Question::where('is_active', true)->count()],
            'answers.*' => ['required', 'integer', 'in:1,2,3,4,5'],
        ], [
            'answers.required' => 'Semua pertanyaan harus dijawab.',
            'answers.size' => 'Semua pertanyaan harus dijawab.',
            'answers.*.required' => 'Setiap pertanyaan harus dijawab.',
            'answers.*.in' => 'Jawaban harus bernilai 1-5.',
        ]);

        $questions = Question::where('is_active', true)
            ->orderBy('order')
            ->get();

        DB::transaction(function () use ($student, $validated, $questions) {
            foreach ($questions as $index => $question) {
                $score = $validated['answers'][$index] ?? null;
                if ($score === null) {
                    throw new \Exception("Jawaban untuk pertanyaan {$question->order} kosong.");
                }
                Answer::updateOrCreate(
                    ['student_id' => $student->id, 'question_id' => $question->id],
                    ['score' => $score]
                );
            }

            $student->update(['questionnaire_completed' => true]);
        });

        return redirect()->route('questionnaire.completed', $student)
            ->with('success', 'Kuesioner berhasil diselesaikan.');
    }

    public function completed(Student $student)
    {
        if (!$student->questionnaire_completed) {
            return redirect()->route('questionnaire.show', $student);
        }

        return view('questionnaire.completed', compact('student'));
    }
}
