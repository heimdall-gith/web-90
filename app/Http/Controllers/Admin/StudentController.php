<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use App\Services\StudentImportService;
use App\Http\Controllers\Admin\GradeController;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $totalAcademicGroups = count(GradeController::FINAL_ACADEMIC_GROUPS);
        $totalQuestions = Question::where('is_active', true)->count();

        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('students.name', 'ilike', '%' . $request->search . '%')
                  ->orWhere('students.student_code', 'ilike', '%' . $request->search . '%');
            });
        }

        $students = $query->with('grades', 'answers')
            ->orderBy('students.student_code')
            ->paginate(15)
            ->withQueryString();

        $subjectNames = Subject::pluck('name', 'id');

        foreach ($students as $s) {
            $groupGrades = $this->computeAcademicGroupGrades($s->grades, $subjectNames);
            $s->student_groups = $groupGrades->where('has_grade', true)->count();
            $s->student_answers = $s->answers->pluck('question_id')->unique()->count();
            $s->is_ready = $s->student_groups >= $totalAcademicGroups;
        }

        if ($request->filled('readiness') && in_array($request->readiness, ['siap', 'belum'])) {
            $filtered = $students->getCollection()->filter(function ($s) use ($request) {
                return $request->readiness === 'siap' ? $s->is_ready : !$s->is_ready;
            });
            $students->setCollection($filtered);
        }

        $allStudents = Student::with('grades', 'answers')->get();

        $stats = ['total' => $allStudents->count(), 'siap' => 0, 'belum' => 0];
        foreach ($allStudents as $s) {
            $groupGrades = $this->computeAcademicGroupGrades($s->grades, $subjectNames);
            $groupCount = $groupGrades->where('has_grade', true)->count();
            $ready = $groupCount >= $totalAcademicGroups;
            $ready ? $stats['siap']++ : $stats['belum']++;
        }

        return view('admin.students.index', compact('students', 'stats', 'totalAcademicGroups', 'totalQuestions'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date'],
            'class' => ['required', 'string', 'max:100'],
        ]);

        if (Student::where('name', $validated['name'])
            ->where('birth_date', $validated['birth_date'])
            ->exists()) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'Data siswa dengan nama dan tanggal lahir tersebut sudah tersedia.']);
        }

        $studentCode = Student::generateStudentCode();

        Student::create([
            'student_code' => $studentCode,
            'name' => $validated['name'],
            'birth_date' => $validated['birth_date'],
            'class' => $validated['class'],
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date'],
            'class' => ['required', 'string', 'max:100'],
        ]);

        if (Student::where('name', $validated['name'])
            ->where('birth_date', $validated['birth_date'])
            ->where('id', '!=', $student->id)
            ->exists()) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'Data siswa dengan nama dan tanggal lahir tersebut sudah tersedia.']);
        }

        $student->update([
            'name' => $validated['name'],
            'birth_date' => $validated['birth_date'],
            'class' => $validated['class'],
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:2048'],
        ]);

        try {
            $importService = new StudentImportService();
            $results = $importService->import($request->file('file'));

            if ($results['success'] > 0) {
                $message = "Import selesai. Berhasil: {$results['success']} siswa";
                if ($results['skipped'] > 0) {
                    $message .= ", Dilewati (duplicate): {$results['skipped']} siswa";
                }
                if ($results['errors'] > 0) {
                    $message .= ", Error: {$results['errors']} baris";
                }
                return back()->with('success', $message . '.');
            } elseif ($results['skipped'] > 0) {
                return back()->with('warning', "Import selesai. Semua data dilewati karena duplicate. Dilewati: {$results['skipped']} siswa.");
            } else {
                return back()->with('error', "Import gagal. Tidak ada data valid yang diimport. Error: {$results['errors']} baris.");
            }
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            \Log::error('Student import error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Terjadi kesalahan saat memproses file: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = ['ID Siswa', 'Nama', 'Kelas', 'Bahasa Indonesia', 'Bahasa Inggris', 'Matematika', 'IPA', 'IPS'];
        $data = [
            ['STD-0001', 'Ahmad', 'XII', 85, 88, 90, 87, 82],
            ['STD-0002', 'Budi', 'XII', 80, 84, 78, 81, 86],
        ];

        $fileName = 'template_import_siswa.xlsx';

        return Excel::download(new class($headers, $data) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
            private $headers;
            private $data;

            public function __construct($headers, $data)
            {
                $this->headers = $headers;
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data;
            }

            public function headings(): array
            {
                return $this->headers;
            }
        }, $fileName);
    }

    private function computeAcademicGroupGrades($grades, $subjectNames)
    {
        $grouped = collect();

        foreach (GradeController::FINAL_ACADEMIC_GROUPS as $group) {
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