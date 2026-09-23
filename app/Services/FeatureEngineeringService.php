<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class FeatureEngineeringService
{
    private int $totalQuestions;
    private int $questionsPerCategory;
    private int $maxScorePerCategory;

    public function __construct()
    {
        $this->totalQuestions = Question::where('is_active', true)->count();
        $this->questionsPerCategory = Question::where('is_active', true)
            ->selectRaw('COUNT(DISTINCT category)')->value('count') ?: 2;
        $this->questionsPerCategory = $this->totalQuestions > 0 ? intval(ceil($this->totalQuestions / 2)) : 15;
        $this->maxScorePerCategory = $this->questionsPerCategory * 5;
    }

    public function getTotalQuestions(): int
    {
        return $this->totalQuestions;
    }

    public function getMaxScorePerCategory(): int
    {
        return $this->maxScorePerCategory;
    }

    public function getMinatQuestionCount(): int
    {
        return Question::where('is_active', true)->where('category', 'Minat')->count();
    }

    public function getBakatQuestionCount(): int
    {
        return Question::where('is_active', true)->where('category', 'Bakat')->count();
    }

    public function computeForStudent(Student $student): ?array
    {
        $activeQuestionIds = Question::where('is_active', true)->pluck('id');

        $answerCount = Answer::where('student_id', $student->id)
            ->whereIn('question_id', $activeQuestionIds)
            ->distinct('question_id')
            ->count('question_id');

        if ($answerCount < $this->totalQuestions) {
            return [
                'student_id' => $student->id,
                'student_code' => $student->student_code,
                'name' => $student->name,
                'ready' => false,
                'answer_count' => $answerCount,
                'required_count' => $this->totalQuestions,
            ];
        }

        $minatQuestions = Question::where('is_active', true)->where('category', 'Minat')->pluck('id');
        $bakatQuestions = Question::where('is_active', true)->where('category', 'Bakat')->pluck('id');

        $minatScores = Answer::where('student_id', $student->id)
            ->whereIn('question_id', $minatQuestions)
            ->pluck('score', 'question_id');

        $bakatScores = Answer::where('student_id', $student->id)
            ->whereIn('question_id', $bakatQuestions)
            ->pluck('score', 'question_id');

        $minatTotal = $minatScores->sum();
        $bakatTotal = $bakatScores->sum();

        $minatCount = $minatScores->count();
        $bakatCount = $bakatScores->count();

        $minatAvg = $minatCount > 0 ? round($minatTotal / $minatCount, 2) : 0;
        $bakatAvg = $bakatCount > 0 ? round($bakatTotal / $bakatCount, 2) : 0;

        return [
            'student_id' => $student->id,
            'student_code' => $student->student_code,
            'name' => $student->name,
            'ready' => true,
            'interest_total' => (int) $minatTotal,
            'interest_max' => $minatCount * 5,
            'interest_average' => $minatAvg,
            'interest_count' => $minatCount,
            'talent_total' => (int) $bakatTotal,
            'talent_max' => $bakatCount * 5,
            'talent_average' => $bakatAvg,
            'talent_count' => $bakatCount,
        ];
    }

    public function computeForAllStudents(): array
    {
        $students = Student::orderBy('student_code')->get();
        $results = [];

        foreach ($students as $student) {
            $results[] = $this->computeForStudent($student);
        }

        return $results;
    }

    public function validateAnswers(): array
    {
        $invalid = Answer::whereNotIn('score', [1, 2, 3, 4, 5])->count();
        $duplicates = Answer::selectRaw('student_id, question_id, COUNT(*) as cnt')
            ->groupBy('student_id', 'question_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        return [
            'total_answers' => Answer::count(),
            'invalid_scores' => $invalid,
            'duplicate_pairs' => $duplicates,
        ];
    }
}
