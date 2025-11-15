<?php

use Illuminate\Support\Facades\Route;

// --- KONTROLLER PUBLIK ---
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController; // Untuk artikel publik
use App\Http\Controllers\PackageController; // Untuk paket publik
use App\Http\Controllers\Auth\PasswordResetController;

// --- KONTROLLER OTENTIKASI USER ---
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerificationController;

// --- KONTROLLER AREA USER (LOGIN) ---
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TryoutController;
use App\Http\Controllers\ScheduledExamUserController; // <-- Tambahkan ini di atas


// --- KONTROLLER OTENTIKASI ADMIN ---
use App\Http\Controllers\Auth\AdminLoginController;

// --- KONTROLLER ADMIN PANEL (DENGAN ALIAS) ---
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\QuestionCategoryController as AdminQuestionCategoryController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\PackageCategoryController as AdminPackageCategoryController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\ScheduledExamController as AdminScheduledExamController;
use App\Http\Controllers\Admin\TestResultController as AdminTestResultController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ExamCategoryController as AdminExamCategoryController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\GroupController as AdminGroupController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| RUTE PUBLIK & OTENTIKASI
|--------------------------------------------------------------------------
*/

// --- RUTE PUBLIK ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/paket-belajar', [PackageController::class, 'index'])->name('packages.index.public');
Route::get('/artikel', [PostController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [PostController::class, 'show'])->name('articles.show');
Route::get('/paket/{slug}', [PackageController::class, 'show'])->name('packages.show'); //

// --- RUTE OTENTIKASI USER ---
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register'); //
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:3,1'); //
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login'); //
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1'); //
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); //

//RUTE RESET PASSWORD
Route::get('/lupa-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
Route::post('/lupa-password', [PasswordResetController::class, 'sendResetCode'])
     ->middleware('throttle:3,1') // <-- TAMBAHKAN INI
     ->name('password.email');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// --- RUTE VERIFIKASI EMAIL ---
// --- RUTE VERIFIKASI EMAIL ---
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify', [VerificationController::class, 'verify'])->name('verification.verify');
    
    // TAMBAHKAN THROTTLE DI SINI
    Route::post('/email/resend', [VerificationController::class, 'resend'])
         ->middleware('throttle:3,1') // <-- TAMBAHKAN INI
         ->name('verification.resend');
});

// --- RUTE OTENTIKASI ADMIN ---
Route::get('/loginadmin', [AdminLoginController::class, 'showLoginForm'])->name('admin.login'); //
Route::post('/loginadmin', [AdminLoginController::class, 'login'])->middleware('throttle:5,1'); //
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout'); //

/*
|--------------------------------------------------------------------------
| RUTE AREA USER (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/paket-saya', [UserDashboardController::class, 'index'])->name('user.dashboard'); //
    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index'); //
    Route::post('/keranjang/tambah', [CartController::class, 'store'])->name('cart.store'); //
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('cart.destroy'); //
    // Checkout & Pesanan
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index'); //
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store'); //
    Route::get('/pesanan/{order}', [CheckoutController::class, 'showOrder'])->name('order.show'); //
    Route::post('/pesanan/{order}/upload-proof', [CheckoutController::class, 'uploadProof'])->name('order.uploadProof'); //
    // !! TAMBAHKAN RUTE BARU INI !!
    Route::post('/pesanan/{order}/cancel', [CheckoutController::class, 'cancelOrder'])->name('order.cancel');
    // Tryout
    Route::get('/paket-saya/{package}', [TryoutController::class, 'showPackage'])->name('user.package.show'); //
    Route::get('/tryout/{exam}', [TryoutController::class, 'showExam'])->name('user.tryout.show'); //
    // ===================================
    // == (BARU) RUTE PROFIL SAYA ==
    // ===================================
    Route::get('/profil-saya', [UserProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profil-saya/update-profile', [UserProfileController::class, 'updateProfile'])->name('profile.update.profile');
    Route::patch('/profil-saya/update-password', [UserProfileController::class, 'updatePassword'])->name('profile.update.password');
    // ===================================
    // == (BARU) RUTE PENGERJAAN UJIAN ==
    // ===================================

    // 1. Tombol "Mulai Ujian" (Membuat TestResult & mengarahkan ke soal 1)
    Route::post('/tryout/{exam}/start', [TryoutController::class, 'startExam'])->name('tryout.start');

    // 2. Halaman Pengerjaan Soal (Menampilkan soal & navigasi)
    Route::get('/tryout/page/{testResult}', [TryoutController::class, 'showQuestionPage'])->name('tryout.page');
    
    // 3. Tombol "Selanjutnya/Sebelumnya/Nomor Soal" (Menyimpan jawaban)
    Route::post('/tryout/page/{testResult}/save', [TryoutController::class, 'saveAnswer'])->name('tryout.save');

    // 4. Tombol "Akhiri Ujian" (Menghitung skor)
    Route::post('/tryout/page/{testResult}/finish', [TryoutController::class, 'finishExam'])->name('tryout.finish');

    // ===================================
    // == (BARU) RUTE PEMBAHASAN ==
    // ===================================
    Route::get('/tryout/pembahasan/{testResult}', [TryoutController::class, 'showPembahasan'])->name('tryout.pembahasan');
    // Tampilkan halaman ranking untuk pengerjaan pertama
    Route::get('/tryout/ranking/{exam}', [TryoutController::class, 'showRanking'])->name('tryout.ranking');

    // ... (Route admin Anda yang lain)

    
    
    // ============================================
    // ============================================
    // == (BARU) RUTE UNTUK TES SERENTAK (TOKEN) ==
    // ============================================
    // Halaman untuk memasukkan token

    
    //Route::get('/tes-serentak', [ScheduledExamUserController::class, 'showTokenEntryForm'])->name('scheduled_exam.entry');
    // Proses verifikasi token & mulai ujian
    //Route::post('/tes-serentak/verify', [ScheduledExamUserController::class, 'verifyTokenAndStart'])->name('scheduled_exam.verify');
    // (OPSIONAL) Route untuk akses langsung ke section tes serentak
    // Redirect ke dashboard dengan parameter section
    Route::get('/tes-serentak', function() {
        return redirect()->route('user.dashboard', ['section' => 'tes-serentak']);
    })->name('scheduled_exam.entry');
    
    // Route untuk verifikasi token (tidak berubah)
    Route::post('/tes-serentak/verify', [ScheduledExamUserController::class, 'verifyTokenAndStart'])
         ->middleware('throttle:5,1') // <-- TAMBAHKAN INI
         ->name('scheduled_exam.verify');
    
    // Route untuk halaman konfirmasi (pertama kali masuk)
    Route::get('/tes-serentak/konfirmasi/{scheduledExam}', [ScheduledExamUserController::class, 'showConfirmation'])->name('scheduled_exam.confirmation');
    
    // Route untuk memulai ujian setelah konfirmasi
    Route::post('/tes-serentak/mulai/{scheduledExam}', [ScheduledExamUserController::class, 'startConfirmedExam'])->name('scheduled_exam.start_confirmed');
    
    // ... (Route Paket & Kategori Paket Anda)
    
    // ===================================
    // == (BARU) RUTE RIWAYAT UJIAN ==
    // ===================================
    Route::get('/riwayat-ujian', [UserDashboardController::class, 'showHistory'])->name('user.history');
    // Halaman yg menampilkan hasil lama & tombol ulangi
    Route::get('/tes-serentak/hasil/{scheduledExam}', [ScheduledExamUserController::class, 'showReattemptPage'])->name('scheduled_exam.show_reattempt');
    // Aksi untuk memulai pengerjaan BARU (setelah melihat hasil lama)
    Route::post('/tes-serentak/start-new/{scheduledExam}', [ScheduledExamUserController::class, 'startNewAttempt'])->name('scheduled_exam.start_new_attempt');
    // ... (rute tryout.page Anda yang sudah ada) ...
    Route::get('/tryout/page/{testResult}', [TryoutController::class, 'showQuestionPage'])->name('tryout.page');
    
    // (BARU) Rute ini untuk menyimpan jawaban via AJAX (JavaScript)
    Route::post('/tryout/page/{testResult}/save-ajax', [TryoutController::class, 'saveAnswerAjax'])
         ->middleware('throttle:60,1') // <-- TAMBAHKAN INI
         ->name('tryout.save.ajax');

    // (LAMA) Rute ini tetap untuk 'Simpan & Lanjut' yang lama (jika masih dipakai)
    Route::post('/tryout/page/{testResult}/save', [TryoutController::class, 'saveAnswer'])->name('tryout.save');
    // ... (rute tryout.finish Anda yang sudah ada) ...

});

/*
|--------------------------------------------------------------------------
| RUTE ADMIN PANEL (WAJIB LOGIN & ROLE ADMIN)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    // Artikel
    Route::get('/articles', [AdminArticleController::class, 'index'])->name('admin.articles.index'); //
    Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('admin.articles.create'); //
    Route::post('/articles', [AdminArticleController::class, 'store'])->name('admin.articles.store'); //
    Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('admin.articles.edit'); //
    Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('admin.articles.update'); //
    Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])->name('admin.articles.destroy'); //
    
    // (FIX) Bank Soal
    Route::resource('question-categories', AdminQuestionCategoryController::class)->names('admin.question-categories'); //
    Route::post('/questions/import', [AdminQuestionController::class, 'import'])->name('admin.questions.import'); //
    Route::post('/questions/export-pdf', [AdminQuestionController::class, 'exportPdf'])->name('admin.questions.export-pdf'); //
    Route::post('/questions/upload-image', [AdminQuestionController::class, 'uploadImage'])->name('admin.questions.upload-image'); //
    Route::delete('/questions/bulk-delete', [AdminQuestionController::class, 'bulkDelete'])->name('admin.questions.bulk-delete'); //
    Route::resource('questions', AdminQuestionController::class)->names('admin.questions'); //

    // (FIX) Paket & Kategori Paket
    Route::resource('package-categories', AdminPackageCategoryController::class)->names('admin.package-categories'); //
    Route::resource('packages', AdminPackageController::class)->names('admin.packages'); //
    Route::get('/packages/{package}/results', [AdminPackageController::class, 'showResults'])->name('admin.packages.results');
    Route::put('/test-results/{testResult}/prevent-retry', [AdminTestResultController::class, 'preventRetry'])->name('admin.test-results.prevent-retry');

    // (FIX) Ujian / Exams
    Route::resource('exams', AdminExamController::class)->names('admin.exams'); //
    Route::get('/exams/{exam}/manage-questions', [AdminExamController::class, 'manageQuestions'])->name('admin.exams.manageQuestions'); //
    Route::post('/exams/{exam}/sync-questions', [AdminExamController::class, 'syncQuestions'])->name('admin.exams.syncQuestions'); //

    // (Sudah Benar) Rute Lainnya
    Route::resource('scheduled-exams', AdminScheduledExamController::class)->names('admin.scheduled-exams'); //
    Route::get('/test-results', [AdminTestResultController::class, 'index'])->name('admin.test-results.index'); //
    Route::resource('users', AdminUserController::class)->names('admin.users'); //
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index'); //
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show'); //
    Route::post('/orders/{order}/verify', [AdminOrderController::class, 'verify'])->name('admin.orders.verify'); //
    
    // ===================================
    // == (BARU) RUTE KELOLA PESERTA TES SERENTAK ==
    // ===================================
    // Halaman kelola peserta
    Route::get('/scheduled-exams/{scheduledExam}/participants', [AdminScheduledExamController::class, 'manageParticipants'])->name('admin.scheduled-exams.participants');
    // Proses tambah peserta
    Route::post('/scheduled-exams/{scheduledExam}/participants', [AdminScheduledExamController::class, 'addParticipant'])->name('admin.scheduled-exams.addParticipant');
    // Proses hapus peserta
    Route::delete('/scheduled-exams/{scheduledExam}/participants/{user}', [AdminScheduledExamController::class, 'removeParticipant'])->name('admin.scheduled-exams.removeParticipant');

    // ... (Route admin Anda yang lain)

    // ===================================
    // == (BARU) RUTE MANAJEMEN GRUP ==
    // ===================================
    Route::resource('groups', AdminGroupController::class)->names('admin.groups');
    
    // Halaman kelola anggota
    Route::get('/groups/{group}/members', [AdminGroupController::class, 'manageMembers'])->name('admin.groups.members');
    
    // (PERBAIKAN) Proses tambah anggota ke grup
    Route::post('/groups/{group}/members/{user}', [AdminGroupController::class, 'addMember'])->name('admin.groups.addMember');
    
    // Proses hapus anggota dari grup (Ini sudah benar)
    Route::delete('/groups/{group}/members/{user}', [AdminGroupController::class, 'removeMember'])->name('admin.groups.removeMember');
    // ... (Route Manajemen Pengguna Anda)
    // Halaman kelola grup yang ditugaskan
    Route::get('/scheduled-exams/{scheduledExam}/groups', [AdminScheduledExamController::class, 'manageAssignedGroups'])->name('admin.scheduled-exams.groups'); // Ganti 'participants' -> 'groups'
    // Proses assign grup
    Route::post('/scheduled-exams/{scheduledExam}/groups', [AdminScheduledExamController::class, 'assignGroup'])->name('admin.scheduled-exams.assignGroup'); // Ganti 'addParticipant' -> 'assignGroup'
    // Proses remove grup
    Route::delete('/scheduled-exams/{scheduledExam}/groups/{group}', [AdminScheduledExamController::class, 'removeGroup'])->name('admin.scheduled-exams.removeGroup'); // Ganti 'removeParticipant' & {user} -> {group}
    // ============================================
    // == (BARU) RUTE SUBJEK (MATA PELAJARAN) ==
    // ============================================
    Route::resource('subjects', AdminSubjectController::class)->names('admin.subjects');
    
    // (FIX) Bank Soal (Relasi Lama Dihapus)
    // Route::resource('question-categories', AdminQuestionCategoryController::class)->names('admin.question-categories'); // Hapus/Komentari Baris Ini
    Route::post('/questions/import', [AdminQuestionController::class, 'import'])->name('admin.questions.import');
    Route::resource('questions', AdminQuestionController::class)->names('admin.questions');
    // ... rute admin lainnya ...
    Route::get('/test-results', [AdminTestResultController::class, 'index'])->name('admin.test-results.index');
       
    // (BARU) Tambahkan route ini untuk Ekspor
    Route::get('/test-results/export/excel', [AdminTestResultController::class, 'exportExcel'])->name('admin.test-results.export.excel');
    Route::get('/test-results/export/pdf', [AdminTestResultController::class, 'exportPdf'])->name('admin.test-results.export.pdf');
    
    // Force finish test result
    Route::put('/test-results/{testResult}/force-finish', [AdminTestResultController::class, 'forceFinish'])->name('admin.test-results.force-finish');
    
    // ============================================
    // == ROUTE EXAM CATEGORIES - DISABLED ==
    // ============================================
    // Route::resource('exam-categories', AdminExamCategoryController::class)->names('admin.exam-categories');
});

