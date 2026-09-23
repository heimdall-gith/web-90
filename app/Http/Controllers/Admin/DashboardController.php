<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Prediction;
use App\Models\PredictionCategory;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAcademicGroups = count(GradeController::FINAL_ACADEMIC_GROUPS);

        $allStudents = Student::with('grades')->get();
        $subjectNames = Subject::pluck('name', 'id');

        $completeStudents = 0;
        foreach ($allStudents as $student) {
            $complete = true;
            foreach (GradeController::FINAL_ACADEMIC_GROUPS as $group) {
                if ($group['type'] === 'direct') {
                    $sid = $subjectNames->search(fn($n) => $n === $group['subject_names'][0]);
                    $score = $sid !== false ? $student->grades->firstWhere('subject_id', $sid)?->score ?? null : null;
                    if ($score === null) { $complete = false; break; }
                } else {
                    $sids = $subjectNames->filter(fn($n) => in_array($n, $group['subject_names']))->keys();
                    $count = $student->grades->whereIn('subject_id', $sids)->pluck('score')->filter()->count();
                    if ($count !== count($group['subject_names'])) { $complete = false; break; }
                }
            }
            if ($complete) $completeStudents++;
        }

        $stats = [
            'students' => Student::count(),
            'complete_grades' => $completeStudents,
            'predictions' => Prediction::count(),
        ];

        $categories = PredictionCategory::orderBy('id')->get();
        $recentPredictions = Prediction::with(['student', 'predictionCategory'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'categories', 'recentPredictions'));
    }
}
