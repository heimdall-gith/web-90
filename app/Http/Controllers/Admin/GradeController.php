<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public const FINAL_ACADEMIC_GROUPS = [
        ['name' => 'Bahasa Indonesia', 'type' => 'direct', 'subject_names' => ['Bahasa Indonesia']],
        ['name' => 'Bahasa Inggris', 'type' => 'direct', 'subject_names' => ['Bahasa Inggris']],
        ['name' => 'Matematika', 'type' => 'direct', 'subject_names' => ['Matematika']],
        ['name' => 'IPA', 'type' => 'composite', 'subject_names' => ['Biologi', 'Fisika', 'Kimia']],
        ['name' => 'IPS', 'type' => 'composite', 'subject_names' => ['Ekonomi', 'Geografi', 'Sosiologi']],
    ];

    public function index(Request $request)
    {
        $totalAcademicGroups = count(self::FINAL_ACADEMIC_GROUPS);

        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('student_code', 'like', '%' . $search . '%');
            });
        }

        $students = $query->with('grades')->orderBy('student_code')->paginate(15)->withQueryString();

        $subjectNames = Subject::pluck('name', 'id');
        $academicGroupCounts = [];
        $completeStudents = 0;

        foreach ($students as $student) {
            $groupGrades = $this->computeAcademicGroupGrades($student->grades, $subjectNames);
            $available = $groupGrades->where('has_grade', true)->count();
            $academicGroupCounts[$student->id] = $available;

            if ($available >= $totalAcademicGroups) {
                $completeStudents++;
            }
        }

        $totalStudents = Student::count();

        return view('admin.grades.index', compact(
            'students', 'totalStudents', 'totalAcademicGroups',
            'academicGroupCounts', 'completeStudents'
        ));
    }

    public function show(Student $student)
    {
        $totalSubjects = 5;

        $studentGrades = Grade::where('student_id', $student->id)
            ->get()
            ->keyBy('subject_id');

        $allSubjects = Subject::whereIn('name', [
            'Bahasa Indonesia', 'Bahasa Inggris', 'Matematika',
            'Biologi', 'Fisika', 'Kimia', 'Geografi', 'Ekonomi', 'Sosiologi'
        ])->get();

        $grouped = collect();

        $grouped->push((object) [
            'id' => 0, 'name' => 'Bahasa Indonesia', 'score' => null, 'has_grade' => false,
        ]);
        $grouped->push((object) [
            'id' => 0, 'name' => 'Bahasa Inggris', 'score' => null, 'has_grade' => false,
        ]);
        $grouped->push((object) [
            'id' => 0, 'name' => 'Matematika', 'score' => null, 'has_grade' => false,
        ]);

        $ipaSubjects = $allSubjects->whereIn('name', ['Biologi', 'Fisika', 'Kimia']);
        $ipaScores = $ipaSubjects->map(fn($s) => $studentGrades->get($s->id)?->score)->filter()->values();
        $grouped->push((object) [
            'id' => 0, 'name' => 'IPA',
            'score' => $ipaScores->isNotEmpty() ? round($ipaScores->avg(), 1) : null,
            'has_grade' => $ipaScores->isNotEmpty(),
        ]);

        $ipsSubjects = $allSubjects->whereIn('name', ['Geografi', 'Ekonomi', 'Sosiologi']);
        $ipsScores = $ipsSubjects->map(fn($s) => $studentGrades->get($s->id)?->score)->filter()->values();
        $grouped->push((object) [
            'id' => 0, 'name' => 'IPS',
            'score' => $ipsScores->isNotEmpty() ? round($ipsScores->avg(), 1) : null,
            'has_grade' => $ipsScores->isNotEmpty(),
        ]);

        $directNames = ['Bahasa Indonesia', 'Bahasa Inggris', 'Matematika'];
        foreach ($directNames as $name) {
            $subject = $allSubjects->firstWhere('name', $name);
            if ($subject) {
                $grade = $studentGrades->get($subject->id);
                $item = $grouped->first(fn($g) => $g->name === $name);
                if ($item && $grade) {
                    $item->score = $grade->score;
                    $item->has_grade = true;
                }
            }
        }

        $subjects = $grouped;
        $availableCount = $subjects->where('has_grade', true)->count();
        $missingCount = $totalSubjects - $availableCount;
        $isComplete = $missingCount === 0;

        $allScores = $subjects->where('has_grade', true)->pluck('score');
        $average = $allScores->isNotEmpty() ? round($allScores->avg(), 1) : null;

        return view('admin.grades.show', compact(
            'student', 'subjects', 'totalSubjects',
            'availableCount', 'missingCount', 'isComplete', 'average'
        ));
    }

    public function store(Request $request, Student $student)
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'subject_id.exists' => 'Mata pelajaran tidak valid.',
            'score.required' => 'Nilai wajib diisi.',
            'score.numeric' => 'Nilai harus berupa angka.',
            'score.min' => 'Nilai minimal 0.',
            'score.max' => 'Nilai maksimal 100.',
        ]);

        $exists = Grade::where('student_id', $student->id)
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['subject_id' => 'Nilai untuk mata pelajaran ini sudah tersedia. Silakan edit nilai yang sudah ada.'])->withInput();
        }

        Grade::create([
            'student_id' => $student->id,
            'subject_id' => $validated['subject_id'],
            'score' => $validated['score'],
        ]);

        return redirect()->route('admin.grades.show', $student)->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function update(Request $request, Student $student, Grade $grade)
    {
        if ($grade->student_id !== $student->id) {
            abort(404);
        }

        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'score.required' => 'Nilai wajib diisi.',
            'score.numeric' => 'Nilai harus berupa angka.',
            'score.min' => 'Nilai minimal 0.',
            'score.max' => 'Nilai maksimal 100.',
        ]);

        $grade->update(['score' => $validated['score']]);

        return redirect()->route('admin.grades.show', $student)->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Student $student, Grade $grade)
    {
        if ($grade->student_id !== $student->id) {
            abort(404);
        }

        $grade->delete();

        return redirect()->route('admin.grades.show', $student)->with('success', 'Nilai berhasil dihapus.');
    }

    private function computeAcademicGroupGrades($grades, $subjectNames = null)
    {
        if ($subjectNames === null) {
            $subjectNames = Subject::pluck('name', 'id');
        }
        $grouped = collect();

        foreach (self::FINAL_ACADEMIC_GROUPS as $group) {
            if ($group['type'] === 'direct') {
                $subjectId = $subjectNames->search(fn($name) => $name === $group['subject_names'][0]);
                $score = $subjectId ? $grades->firstWhere('subject_id', $subjectId)?->score : null;
                $grouped->push([
                    'name' => $group['name'],
                    'score' => $score,
                    'has_grade' => $score !== null,
                ]);
            } else {
                $subjectIds = $subjectNames->filter(fn($name) => in_array($name, $group['subject_names']))->keys();
                $scores = $grades->whereIn('subject_id', $subjectIds)->pluck('score')->filter()->values();
                $grouped->push([
                    'name' => $group['name'],
                    'score' => $scores->isNotEmpty() ? round($scores->avg(), 1) : null,
                    'has_grade' => $scores->count() === count($group['subject_names']),
                ]);
            }
        }

        return $grouped;
    }
}
