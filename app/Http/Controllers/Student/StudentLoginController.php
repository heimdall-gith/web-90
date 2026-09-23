<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\GradeController;
use App\Models\Answer;
use App\Models\MlModel;
use App\Models\Prediction;
use App\Models\PredictionCategory;
use App\Models\PredictionResult;
use App\Models\Question;
use App\Models\Student;
use App\Models\Subject;
use App\Services\C45PredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class StudentLoginController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('student_id')) {
            return redirect()->route('student.dashboard');
        }
        return view('student.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
        ]);

        $name = trim($request->input('name'));

        $students = Student::where('name', $name)->get();

        if ($students->count() === 0) {
            return back()
                ->withInput($request->only('name'))
                ->withErrors(['name' => 'Data siswa tidak ditemukan. Pastikan nama yang dimasukkan sesuai dengan data yang terdaftar di sekolah.']);
        }

        if ($students->count() > 1) {
            return back()
                ->withInput($request->only('name'))
                ->withErrors(['name' => 'Nama tersebut digunakan oleh lebih dari satu siswa. Silakan hubungi administrator sekolah.']);
        }

        $student = $students->first();

        Session::put('student_id', $student->id);
        Session::put('student_name', $student->name);

        return redirect()->route('student.dashboard');
    }

    public function dashboard()
    {
        $student = Student::findOrFail(Session::get('student_id'));

        $hasPrediction = $student->prediction()->exists();

        return view('student.dashboard', compact('student', 'hasPrediction'));
    }

    public function grades()
    {
        $student = Student::findOrFail(Session::get('student_id'));

        $allStudentGrades = $student->grades()->get()->keyBy('subject_id');
        $subjectNames = Subject::pluck('name', 'id');

        $totalSubjects = 5;
        $subjects = collect();
        $filledCount = 0;
        $totalScore = 0;

        foreach (GradeController::FINAL_ACADEMIC_GROUPS as $group) {
            if ($group['type'] === 'direct') {
                $sid = $subjectNames->search(fn($n) => $n === $group['subject_names'][0]);
                $score = $sid !== false ? ($allStudentGrades->get($sid)?->score ?? null) : null;
            } else {
                $sids = $subjectNames->filter(fn($n) => in_array($n, $group['subject_names']))->keys();
                $scores = $allStudentGrades->whereIn('subject_id', $sids)->pluck('score')->filter()->values();
                $score = $scores->count() === count($group['subject_names']) ? round($scores->avg(), 1) : null;
            }

            $hasGrade = $score !== null;
            if ($hasGrade) {
                $filledCount++;
                $totalScore += $score;
            }

            $subjects->push((object) [
                'id' => 0,
                'name' => $group['name'],
                'score' => $score,
                'has_grade' => $hasGrade,
            ]);
        }

        $isComplete = $filledCount >= $totalSubjects;
        $average = $filledCount > 0 ? round($totalScore / $filledCount, 1) : null;

        return view('student.grades', compact('student', 'subjects', 'totalSubjects', 'filledCount', 'isComplete', 'average'));
    }

    public function questionnaire()
    {
        $student = Student::findOrFail(Session::get('student_id'));

        if (!$this->hasCompleteAcademicGroups($student)) {
            return redirect()->route('student.grades')->with('error', 'Data nilai Anda belum lengkap. Lengkapi data nilai terlebih dahulu sebelum mengisi kuesioner.');
        }

        if ($student->questionnaire_completed) {
            return view('student.questionnaire-completed', compact('student'));
        }

        $questions = Question::where('is_active', true)->orderBy('order')->get();
        $totalQuestions = $questions->count();

        $minatQuestions = $questions->where('category', 'Minat');
        $bakatQuestions = $questions->where('category', 'Bakat');

        return view('student.questionnaire', compact('student', 'questions', 'totalQuestions', 'minatQuestions', 'bakatQuestions'));
    }

    public function submitQuestionnaire(Request $request)
    {
        $student = Student::findOrFail(Session::get('student_id'));

        if (!$this->hasCompleteAcademicGroups($student)) {
            return redirect()->route('student.grades')->with('error', 'Data nilai Anda belum lengkap.');
        }

        if ($student->questionnaire_completed) {
            return redirect()->route('student.questionnaire')->with('error', 'Kuesioner sudah selesai.');
        }

        $questions = Question::where('is_active', true)->orderBy('order')->get();
        $answersData = $request->input('answers', []);

        if (count($answersData) < $questions->count()) {
            return back()->withErrors(['answers' => 'Silakan jawab semua pertanyaan.'])->withInput();
        }

        foreach ($answersData as $questionId => $score) {
            if (!in_array($score, [1, 2, 3, 4, 5])) {
                return back()->withErrors(['answers' => 'Ada jawaban yang tidak valid.'])->withInput();
            }
        }

        DB::transaction(function () use ($student, $answersData, $questions) {
            foreach ($questions as $question) {
                $score = $answersData[$question->id] ?? null;
                if ($score === null) continue;

                Answer::updateOrCreate(
                    ['student_id' => $student->id, 'question_id' => $question->id],
                    ['score' => $score]
                );
            }

            $student->update(['questionnaire_completed' => true]);
        });

        return redirect()->route('student.questionnaire.success');
    }

    public function questionnaireSuccess()
    {
        $student = Student::findOrFail(Session::get('student_id'));

        if (!$student->questionnaire_completed) {
            return redirect()->route('student.questionnaire');
        }

        return view('student.questionnaire-success', compact('student'));
    }

    public function review()
    {
        $student = Student::findOrFail(Session::get('student_id'));

        if (!$this->hasCompleteAcademicGroups($student)) {
            return redirect()->route('student.grades')->with('error', 'Data nilai Anda belum lengkap.');
        }

        if (!$student->questionnaire_completed) {
            return redirect()->route('student.questionnaire')->with('error', 'Anda belum menyelesaikan kuesioner.');
        }

        if ($student->data_confirmed) {
            return view('student.review-confirmed', compact('student'));
        }

        $allStudentGrades = $student->grades()->get()->keyBy('subject_id');
        $subjectNames = Subject::pluck('name', 'id');

        $totalSubjects = 5;
        $subjects = collect();
        $filled = 0;
        $totalScore = 0;

        foreach (GradeController::FINAL_ACADEMIC_GROUPS as $group) {
            if ($group['type'] === 'direct') {
                $sid = $subjectNames->search(fn($n) => $n === $group['subject_names'][0]);
                $score = $sid !== false ? ($allStudentGrades->get($sid)?->score ?? null) : null;
            } else {
                $sids = $subjectNames->filter(fn($n) => in_array($n, $group['subject_names']))->keys();
                $scores = $allStudentGrades->whereIn('subject_id', $sids)->pluck('score')->filter()->values();
                $score = $scores->count() === count($group['subject_names']) ? round($scores->avg(), 1) : null;
            }

            $hasGrade = $score !== null;
            if ($hasGrade) {
                $filled++;
                $totalScore += $score;
            }

            $subjects->push((object) [
                'id' => 0,
                'name' => $group['name'],
                'score' => $score,
                'has_grade' => $hasGrade,
            ]);
        }

        $gradeAverage = $filled > 0 ? round($totalScore / $filled, 1) : null;

        $questions = Question::where('is_active', true)->orderBy('order')->get();
        $answers = $student->answers()->get()->keyBy('question_id');

        $minatQuestions = $questions->where('category', 'Minat');
        $bakatQuestions = $questions->where('category', 'Bakat');

        $minatTotal = 0;
        $minatCount = 0;
        foreach ($minatQuestions as $q) {
            if (isset($answers[$q->id])) {
                $minatTotal += $answers[$q->id]->score;
                $minatCount++;
            }
        }

        $bakatTotal = 0;
        $bakatCount = 0;
        foreach ($bakatQuestions as $q) {
            if (isset($answers[$q->id])) {
                $bakatTotal += $answers[$q->id]->score;
                $bakatCount++;
            }
        }

        $minatAvg = $minatCount > 0 ? round($minatTotal / $minatCount, 2) : null;
        $bakatAvg = $bakatCount > 0 ? round($bakatTotal / $bakatCount, 2) : null;

        $totalAnswered = $answers->count();
        $totalQuestions = $questions->count();

        return view('student.review', compact(
            'student', 'subjects', 'totalSubjects', 'filled', 'gradeAverage',
            'questions', 'answers', 'minatQuestions', 'bakatQuestions',
            'minatTotal', 'minatAvg', 'bakatTotal', 'bakatAvg',
            'totalAnswered', 'totalQuestions'
        ));
    }

    public function confirmReview(Request $request)
    {
        $student = Student::findOrFail(Session::get('student_id'));

        if ($student->data_confirmed) {
            return redirect()->route('student.review');
        }

        if (!$this->hasCompleteAcademicGroups($student)) {
            return redirect()->route('student.grades')->with('error', 'Data nilai belum lengkap.');
        }

        if (!$student->questionnaire_completed) {
            return redirect()->route('student.questionnaire')->with('error', 'Kuesioner belum selesai.');
        }

        $totalQuestions = Question::where('is_active', true)->count();
        $answerCount = $student->answers()->count();
        if ($answerCount < $totalQuestions) {
            return redirect()->route('student.review')->with('error', 'Jawaban kuesioner belum lengkap.');
        }

        $invalid = $student->answers()->whereNotIn('score', [1,2,3,4,5])->count();
        if ($invalid > 0) {
            return redirect()->route('student.review')->with('error', 'Terdapat jawaban yang tidak valid.');
        }

        $student->update(['data_confirmed' => true]);

        return redirect()->route('student.prediction');
    }

    public function predictionPlaceholder()
    {
        $student = Student::findOrFail(Session::get('student_id'));

        if (!$student->data_confirmed) {
            return redirect()->route('student.review');
        }

        $existingPrediction = Prediction::where('student_id', $student->id)
            ->with('predictionCategory', 'predictionResults.predictionCategory', 'model')
            ->first();

        if ($existingPrediction) {
            $prediction = $existingPrediction;
            return view('student.prediction-result', compact('student', 'prediction'));
        }

        $questions = Question::where('is_active', true)->orderBy('order')->get();
        $answers = $student->answers()->get()->keyBy('question_id');

        if ($answers->count() < $questions->count()) {
            return redirect()->route('student.review')->with('error', 'Jawaban kuesioner belum lengkap.');
        }

        $answersFormatted = [];
        foreach ($questions as $question) {
            $num = ltrim(substr($question->code, 1), '0');
            $key = 'Q' . $num;

            if (!isset($answers[$question->id])) {
                return redirect()->route('student.review')->with('error', 'Jawaban untuk ' . $question->code . ' belum tersedia.');
            }

            $answersFormatted[$key] = $answers[$question->id]->score;
        }

        $mlModel = MlModel::where('algorithm', 'C4.5')->where('is_active', true)->first();
        if (!$mlModel) {
            return back()->with('error', 'Model prediksi C4.5 belum tersedia. Silakan hubungi administrator.');
        }

        try {
            $service = new C45PredictionService();
            $result = $service->predict($answersFormatted);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menjalankan prediksi: ' . $e->getMessage());
        }

        $predictedCategory = PredictionCategory::where('name', $result['predicted_category'])->first();
        if (!$predictedCategory) {
            return back()->with('error', 'Kategori prediksi "' . $result['predicted_category'] . '" tidak ditemukan.');
        }

        $prediction = DB::transaction(function () use (
            $student, $predictedCategory, $mlModel, $result, $answersFormatted
        ) {
            $existing = Prediction::where('student_id', $student->id)->first();
            if ($existing) {
                return $existing;
            }

            $inputData = $answersFormatted;
            $inputData['leaf_id'] = $result['leaf_id'];

            $prediction = Prediction::create([
                'student_id' => $student->id,
                'predicted_category_id' => $predictedCategory->id,
                'model_id' => $mlModel->id,
                'confidence' => $result['predicted_percentage'],
                'input_indicators' => $inputData,
            ]);

            $rank = 1;
            foreach ($result['all_percentages'] as $categoryName => $percentage) {
                $category = PredictionCategory::where('name', $categoryName)->first();
                if ($category) {
                    PredictionResult::create([
                        'prediction_id' => $prediction->id,
                        'category_id' => $category->id,
                        'confidence' => $percentage,
                        'rank' => $rank,
                    ]);
                    $rank++;
                }
            }

            return $prediction;
        });

        $prediction->load('predictionCategory', 'predictionResults.predictionCategory', 'model');

        return view('student.prediction-result', compact('student', 'prediction'));
    }

    public function logout(Request $request)
    {
        Session::forget('student_id');
        Session::forget('student_name');
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }

    private function hasCompleteAcademicGroups(Student $student): bool
    {
        $grades = $student->grades()->get();
        $subjectNames = Subject::pluck('name', 'id');

        foreach (GradeController::FINAL_ACADEMIC_GROUPS as $group) {
            if ($group['type'] === 'direct') {
                $sid = $subjectNames->search(fn($n) => $n === $group['subject_names'][0]);
                $score = $sid !== false ? $grades->firstWhere('subject_id', $sid)?->score ?? null : null;
                if ($score === null) return false;
            } else {
                $sids = $subjectNames->filter(fn($n) => in_array($n, $group['subject_names']))->keys();
                $count = $grades->whereIn('subject_id', $sids)->pluck('score')->filter()->count();
                if ($count !== count($group['subject_names'])) return false;
            }
        }

        return true;
    }
}
