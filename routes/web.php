<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormativeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke halaman login
Route::get('/', fn() => redirect()->route('login'));

// Routing autentikasi untuk user yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Routing fitur aplikasi untuk user yang sudah login
Route::middleware('auth')->group(function () {
    // Routing logout dan ubah password akun sendiri
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Routing khusus role pembina (kelola siswa, kelas, kategori, materi, quiz, dan rekap)
    Route::middleware('role:pembina')->group(function () {
        Route::get('/dashboard/pembina', [DashboardController::class, 'pembina'])->name('dashboard.pembina');
        Route::resource('students', StudentController::class)->except(['show']);
        Route::get('/students/{student}/reset-password/confirm', [StudentController::class, 'showResetPassword'])->name('students.reset-password.confirm');
        Route::post('/students/{student}/reset-password', [StudentController::class, 'resetPassword'])->name('students.reset-password');
        Route::resource('classes', ClassController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::get('/materials/create', [MaterialController::class, 'create'])->name('materials.create');
        Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
        Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
        Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
        Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
        Route::get('/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
        Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
        Route::get('/quizzes/{quiz}/results', [QuizController::class, 'results'])->name('quizzes.results');
        Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
        Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
        Route::get('/progress/students/{student}', [ProgressController::class, 'showStudent'])->name('progress.student');
    });

    // Routing khusus role siswa (dashboard siswa dan pengerjaan quiz)
    Route::middleware('role:siswa')->group(function () {
        Route::get('/dashboard/siswa', [DashboardController::class, 'siswa'])->name('dashboard.siswa');
        Route::post('/quiz-attempts/{quiz}/start', [QuizAttemptController::class, 'start'])->name('quiz-attempts.start');
        Route::get('/quiz-attempts/{attempt}', [QuizAttemptController::class, 'show'])->name('quiz-attempts.show');
        Route::post('/quiz-attempts/{attempt}/submit', [QuizAttemptController::class, 'submit'])->name('quiz-attempts.submit');
        Route::get('/quiz-attempts/{attempt}/result', [QuizAttemptController::class, 'result'])->name('quiz-attempts.result');
    });

    // Routing bersama (pembina & siswa) untuk formative, materi, daftar quiz, dan progress
    Route::get('/formative', [FormativeController::class, 'index'])->name('formative.index');
    Route::get('/formative/challenges/{challenge}', [FormativeController::class, 'showChallenge'])->name('formative.challenges.show');
    Route::post('/formative/challenges/{challenge}/submit', [FormativeController::class, 'submit'])->name('formative.challenges.submit');
    Route::get('/formative/submissions/{submission}', [FormativeController::class, 'show'])->name('formative.submissions.show');
    Route::post('/formative/submissions/{submission}/ai-feedback', [FormativeController::class, 'regenerateAiFeedback'])->name('formative.submissions.ai-feedback');
    Route::post('/formative/submissions/{submission}/grade', [FormativeController::class, 'grade'])->name('formative.submissions.grade');
    Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
});
