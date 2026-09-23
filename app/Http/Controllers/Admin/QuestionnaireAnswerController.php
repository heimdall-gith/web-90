<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class QuestionnaireAnswerController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('student_code', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status') && in_array($request->status, ['completed', 'pending'])) {
            if ($request->status === 'completed') {
                $query->where('questionnaire_completed', true);
            } else {
                $query->where('questionnaire_completed', false);
            }
        }

        $students = $query->orderBy('student_code')->paginate(15)->withQueryString();

        return view('admin.questionnaire-answers.index', compact('students'));
    }

    public function show(Student $student)
    {
        $questions = Question::where('is_active', true)
            ->orderBy('order')
            ->get();

        $answers = Answer::where('student_id', $student->id)
            ->get()
            ->keyBy('question_id');

        $totalQuestions = $questions->count();
        $answeredCount = $answers->count();

        $minatQuestions = $questions->where('category', 'Minat');
        $bakatQuestions = $questions->where('category', 'Bakat');

        $minatScore = 0;
        foreach ($minatQuestions as $q) {
            if (isset($answers[$q->id])) {
                $minatScore += $answers[$q->id]->score;
            }
        }

        $bakatScore = 0;
        foreach ($bakatQuestions as $q) {
            if (isset($answers[$q->id])) {
                $bakatScore += $answers[$q->id]->score;
            }
        }

        $minatMax = $minatQuestions->count() * 5;
        $bakatMax = $bakatQuestions->count() * 5;

        $minatAvg = $minatQuestions->count() > 0 ? round($minatScore / $minatQuestions->count(), 2) : 0;
        $bakatAvg = $bakatQuestions->count() > 0 ? round($bakatScore / $bakatQuestions->count(), 2) : 0;

        $missingQuestions = $questions->filter(function ($q) use ($answers) {
            return !isset($answers[$q->id]);
        });

        return view('admin.questionnaire-answers.show', compact(
            'student', 'questions', 'answers', 'totalQuestions', 'answeredCount',
            'minatQuestions', 'bakatQuestions',
            'minatScore', 'minatMax', 'minatAvg',
            'bakatScore', 'bakatMax', 'bakatAvg',
            'missingQuestions'
        ));
    }
}
