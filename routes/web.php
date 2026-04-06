<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\TeacherController;
use App\Models\Exam;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- DASHBOARD SISWA ---
Route::get('/dashboard', function () {
    $exams = Exam::all(); // Mengambil semua data ujian
    return view('dashboard', compact('exams'));
})->middleware(['auth', 'verified'])->name('dashboard');

// --- SISTEM UJIAN (AUTH REQUIRED) ---
Route::middleware(['auth'])->group(function () {
    // 1. Menampilkan Soal Ujian
    Route::get('/exam/{id}', [ExamController::class, 'show'])->name('exam.show');

    // 2. Memproses Jawaban (Hanya satu route POST saja yang dipakai)
    Route::post('/exam/{id}/submit', [ExamController::class, 'submit'])->name('exam.submit');

    // 3. Menampilkan Hasil Ujian
    Route::get('/exam/{id}/result', [ExamController::class, 'result'])->name('exam.result');

    // 4. Jadwal Ujian Mendatang
    Route::get('/jadwal-ujian', function () {
        $exams = Exam::all();
        return view('jadwal', compact('exams'));
    })->name('jadwal.index');
});

// --- PROFILE USER ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- DASHBOARD GURU ---
Route::middleware(['auth'])->group(function () {
    Route::get('/teacher/dashboard', [TeacherController::class, 'index'])->name('teacher.dashboard');
    Route::get('/teacher/exam/create', [TeacherController::class, 'create'])->name('teacher.create');
    Route::post('/teacher/exam/store', [TeacherController::class, 'store'])->name('teacher.store');
    Route::post('/teacher/exam/store-bulk', [TeacherController::class, 'storeBulk'])->name('teacher.storeBulk');
    Route::get('/teacher/results', [TeacherController::class, 'results'])->name('teacher.results');
});

require __DIR__.'/auth.php';