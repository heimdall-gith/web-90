<?php

use Illuminate\Support\Facades\Route;
use App\Models\PredictionCategory;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\GradeImportController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionnaireAnswerController;
use App\Http\Controllers\Admin\TrainingDatasetController;
use App\Http\Controllers\Student\StudentLoginController;
use App\Http\Controllers\QuestionnaireController;

// Landing Page
Route::get('/', function () {
    $categories = PredictionCategory::orderBy('id')->get();
    return view('landing', compact('categories'));
})->name('home');

// Authentication Routes
Route::get('/masuk', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/masuk', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
        Route::get('students/template', [StudentController::class, 'downloadTemplate'])->name('students.template');
        Route::resource('students', StudentController::class)->except(['destroy', 'show']);

        Route::get('grades/import', [GradeImportController::class, 'showForm'])->name('grades.import.form');
        Route::post('grades/import/preview', [GradeImportController::class, 'preview'])->name('grades.import.preview');
        Route::post('grades/import/execute', [GradeImportController::class, 'confirmImport'])->name('grades.import.execute');
        Route::get('grades/import/template', [GradeImportController::class, 'downloadTemplate'])->name('grades.import.template');
        Route::resource('grades', GradeController::class)->only(['index', 'show'])->parameters([
            'grades' => 'student',
        ]);
        Route::post('grades/{student}/nilai', [GradeController::class, 'store'])->name('grades.store');
        Route::put('grades/{student}/nilai/{grade}', [GradeController::class, 'update'])->name('grades.update');
        Route::delete('grades/{student}/nilai/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');
        Route::resource('questions', QuestionController::class)->except(['show', 'create', 'edit']);
        Route::get('questionnaire-answers', [QuestionnaireAnswerController::class, 'index'])->name('questionnaire-answers.index');
        Route::get('questionnaire-answers/{student}', [QuestionnaireAnswerController::class, 'show'])->name('questionnaire-answers.show');
        Route::resource('training-datasets', TrainingDatasetController::class);
    });
});

// Student Routes
Route::get('/siswa/login', [StudentLoginController::class, 'showLoginForm'])->name('student.login');
Route::post('/siswa/login', [StudentLoginController::class, 'login'])->name('student.login.submit');
Route::middleware('student.auth')->group(function () {
    Route::get('/siswa', [StudentLoginController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/siswa/nilai', [StudentLoginController::class, 'grades'])->name('student.grades');
    Route::get('/siswa/kuesioner', [StudentLoginController::class, 'questionnaire'])->name('student.questionnaire');
    Route::post('/siswa/kuesioner/submit', [StudentLoginController::class, 'submitQuestionnaire'])->name('student.questionnaire.submit');
    Route::get('/siswa/kuesioner/selesai', [StudentLoginController::class, 'questionnaireSuccess'])->name('student.questionnaire.success');
    Route::get('/siswa/review', [StudentLoginController::class, 'review'])->name('student.review');
    Route::post('/siswa/review/confirm', [StudentLoginController::class, 'confirmReview'])->name('student.review.confirm');
    Route::get('/siswa/prediksi', [StudentLoginController::class, 'predictionPlaceholder'])->name('student.prediction');
    Route::post('/siswa/logout', [StudentLoginController::class, 'logout'])->name('student.logout');
});

// Questionnaire Routes (Student - protected with session auth)
Route::middleware('student.auth')->group(function () {
    Route::get('/questionnaire/{student}', [QuestionnaireController::class, 'show'])->name('questionnaire.show');
    Route::post('/questionnaire/{student}/submit', [QuestionnaireController::class, 'submit'])->name('questionnaire.submit');
    Route::get('/questionnaire/{student}/completed', [QuestionnaireController::class, 'completed'])->name('questionnaire.completed');
});