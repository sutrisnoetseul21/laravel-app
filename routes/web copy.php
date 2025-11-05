<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController; // Controller untuk artikel publik
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController; // Controller untuk admin
use App\Http\Controllers\Admin\QuestionCategoryController; // <-- Tambahkan ini di atas
use App\Http\Controllers\Admin\QuestionController; // <-- Pastikan ini ada
use App\Http\Controllers\Admin\PackageController; // <-- Tambahkan ini di atas
use App\Http\Controllers\Admin\PackageCategoryController; // <-- Tambahkan ini di atas
use App\Http\Controllers\Admin\ExamController; // <-- Tambahkan ini di atas

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTE HALAMAN DEPAN & PUBLIK ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// (BARU) Rute untuk halaman artikel publik
Route::get('/artikel', [PostController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [PostController::class, 'show'])->name('articles.show');


// --- RUTE OTENTIKASI PENGGUNA BIASA ---
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');


// --- RUTE OTENTIKASI ADMIN ---
Route::get('/loginadmin', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/loginadmin', [AdminLoginController::class, 'login']);
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// (BARU) Route untuk halaman detail paket
Route::get('/paket/{slug}', [PackageController::class, 'show'])->name('packages.show');

// =======================================================
// == GRUP RUTE UNTUK ADMIN PANEL (AREA TERPROTEKSI)
// =======================================================
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    
    // Route untuk Admin Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Route untuk Manajemen Artikel (CRUD Lengkap)
    Route::get('/articles', [AdminArticleController::class, 'index'])->name('admin.articles.index');
    Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('admin.articles.create');
    Route::post('/articles', [AdminArticleController::class, 'store'])->name('admin.articles.store');
    Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('admin.articles.edit');
    Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('admin.articles.update');
    Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])->name('admin.articles.destroy');
    
    // Route untuk Manajemen Paket Belajar
    Route::get('/packages', function () {
        return view('admin.packages.index');
    })->name('admin.packages.index');
    // ...
    Route::resource('question-categories', QuestionCategoryController::class)->names('admin.question-categories');

    // --- Route untuk Bank Soal ---
    // (BARU) Route untuk menangani proses import Excel
    Route::post('/questions/import', [QuestionController::class, 'import'])->name('admin.questions.import');

    // Route Resource untuk CRUD Soal (index, create, store, edit, dll.)
    Route::resource('questions', QuestionController::class)->names('admin.questions');
    // (BARU) Route untuk Manajemen Kategori Paket
    Route::resource('package-categories', PackageCategoryController::class)->names('admin.package-categories');

    // =======================================================
    // == (BARU) Rute Resource untuk Manajemen Ujian (Exams)
    // == Ini adalah 'nested resource' di bawah 'packages'
    // =======================================================
    Route::resource('packages.exams', ExamController::class)->shallow()->names('admin.packages.exams');
    // Rute untuk mengelola soal di dalam ujian
    Route::get('/exams/{exam}/manage-questions', [ExamController::class, 'manageQuestions'])->name('admin.exams.manageQuestions');
    Route::post('/exams/{exam}/sync-questions', [ExamController::class, 'syncQuestions'])->name('admin.exams.syncQuestions');

   // ... route admin lainnya ...

    // =======================================================
    // == (BARU) ROUTE UNTUK KATEGORI SOAL ==
    // =======================================================
    Route::resource('question-categories', QuestionCategoryController::class)->names('admin.question-categories');
    Route::resource('packages', PackageController::class)->names('admin.packages');
    
    // Rute Resource untuk Manajemen Ujian (Exams)
    Route::resource('packages.exams', ExamController::class)->shallow()->names('admin.packages.exams');
    
    // (BARU) Rute untuk halaman utama Manajemen Ujian (daftar semua ujian)
    Route::get('/exams', [ExamController::class, 'index'])->name('admin.exams.index');

    // Rute untuk mengelola soal di dalam ujian
    Route::get('/exams/{exam}/manage-questions', [ExamController::class, 'manageQuestions'])->name('admin.exams.manageQuestions');
    Route::post('/exams/{exam}/sync-questions', [ExamController::class, 'syncQuestions'])->name('admin.exams.syncQuestions');
    
    // ... rute lain ...
    Route::resource('packages.exams', ExamController::class)->shallow()->names('admin.packages.exams');
    Route::get('/exams', [ExamController::class, 'index'])->name('admin.exams.index');
    // ... rute lain ...
    // ... rute bank soal, kategori, dll ...
});



// Baris ini mungkin ada jika Anda menginstal Laravel Breeze, biarkan saja.
// require __DIR__.'/auth.php';