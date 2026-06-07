<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Dosen\AssignmentController as DosenAssignmentController;
use App\Http\Controllers\Dosen\SubmissionController as DosenSubmissionController;
use App\Http\Controllers\Mahasiswa\AssignmentController as MahasiswaAssignmentController;
use App\Http\Controllers\Mahasiswa\SubmissionController as MahasiswaSubmissionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// HALAMAN UTAMA
// ==========================================
Route::get('/', function () {
    return redirect()->route('login');
    // Kalau belum login → ke halaman login
    // Kalau sudah login → middleware auth akan redirect ke dashboard
});

// ==========================================
// AUTH ROUTES (LOGIN, REGISTER, LOGOUT)
// ==========================================
Auth::routes([
    'register' => true,  // Boleh daftar
    'login' => true,     // Boleh login
]);

// ==========================================
// ROUTE UMUM (SEMUA ROLE BISA AKSES)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard utama (redirect sesuai role)
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    Route::post('/assignments/{assignment}/komentar', [App\Http\Controllers\KomentarController::class, 'store'])
        ->name('komentar.store');
    Route::delete('/komentar/{komentar}', [App\Http\Controllers\KomentarController::class, 'destroy'])
        ->name('komentar.destroy');
});

// ==========================================
// ROUTE KHUSUS ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');
    
    // Announcements
    Route::resource('announcements', AnnouncementController::class);
    
    // TAMBAHKAN INI - Users Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/bulk-delete', [\App\Http\Controllers\Admin\UserController::class, 'bulkDelete'])
        ->name('users.bulk-delete');
    
});


// ==========================================
// ROUTE KHUSUS DOSEN
// ==========================================
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    
    // Dashboard Dosen
    Route::get('/dashboard', [App\Http\Controllers\Dosen\DashboardController::class, 'index'])
        ->name('dashboard');
    
    Route::resource('assignments', DosenAssignmentController::class);

    Route::put('/assignments/{assignment}/toggle-status', [DosenAssignmentController::class, 'toggleStatus'])
        ->name('assignments.toggle-status');

    
    // Submissions Management (Penilaian)
    Route::get('/assignments/{assignment}/submissions', [DosenSubmissionController::class, 'index'])
        ->name('submissions.index');
    Route::get('/submissions/{submission}/edit', [DosenSubmissionController::class, 'edit'])
        ->name('submissions.edit');
    Route::put('/submissions/{submission}', [DosenSubmissionController::class, 'update'])
        ->name('submissions.update');
    Route::get('/submissions/{submission}/download', [DosenSubmissionController::class, 'download'])
        ->name('submissions.download');
    
    Route::resource('kelas', \App\Http\Controllers\Dosen\KelasController::class)->parameters([
        'kelas' => 'kela'  // Karena 'kelas' adalah kata khusus di PHP, kita rename jadi 'kela'
    ]);

    // TAMBAHKAN INI
    Route::resource('materis', \App\Http\Controllers\Dosen\MateriController::class);
    Route::get('materis/{materi}/download', [\App\Http\Controllers\Dosen\MateriController::class, 'download'])
        ->name('materis.download');
    
});

// ==========================================
// ROUTE KHUSUS MAHASISWA
// ==========================================
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    
    // Dashboard Mahasiswa
    Route::get('/dashboard', [App\Http\Controllers\Mahasiswa\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/kelas', [\App\Http\Controllers\Mahasiswa\KelasController::class, 'index'])
        ->name('kelas.index');
    Route::get('/kelas/{kela}', [\App\Http\Controllers\Mahasiswa\KelasController::class, 'show'])
        ->name('kelas.show');
    Route::post('/kelas/{kela}/enroll', [\App\Http\Controllers\Mahasiswa\KelasController::class, 'enroll'])
        ->name('kelas.enroll');
    Route::post('/kelas/{kela}/unenroll', [\App\Http\Controllers\Mahasiswa\KelasController::class, 'unenroll'])
        ->name('kelas.unenroll');
    
    // MATERI & ASSIGNMENTS (dari kelas yang di-enroll)
    Route::get('/materis', [\App\Http\Controllers\Mahasiswa\MateriController::class, 'index'])
        ->name('materis.index');
    Route::get('/materis/{materi}', [\App\Http\Controllers\Mahasiswa\MateriController::class, 'show'])
        ->name('materis.show');
    Route::get('/materis/{materi}/download', [\App\Http\Controllers\Mahasiswa\MateriController::class, 'download'])
        ->name('materis.download');

    
    // Melihat daftar tugas
    Route::get('/assignments', [MahasiswaAssignmentController::class, 'index'])
        ->name('assignments.index');
    Route::get('/assignments/{assignment}', [MahasiswaAssignmentController::class, 'show'])
        ->name('assignments.show');
    Route::get('/assignments/{assignment}/download', [MahasiswaAssignmentController::class, 'download'])
        ->name('assignments.download');
    
    // Mengumpulkan tugas
    Route::get('/assignments/{assignment}/submit', [MahasiswaSubmissionController::class, 'create'])
        ->name('submissions.create');
    Route::post('/assignments/{assignment}/submit', [MahasiswaSubmissionController::class, 'store'])
        ->name('submissions.store');
    Route::get('/submissions/{submission}/edit', [MahasiswaSubmissionController::class, 'edit'])
        ->name('submissions.edit');
    Route::put('/submissions/{submission}', [MahasiswaSubmissionController::class, 'update'])
        ->name('submissions.update');

    Route::get('/submissions/{submission}', [MahasiswaSubmissionController::class, 'show'])
        ->name('submissions.show');

    Route::get('/materis', [\App\Http\Controllers\Mahasiswa\MateriController::class, 'index'])
        ->name('materis.index');
    Route::get('/materis/{materi}', [\App\Http\Controllers\Mahasiswa\MateriController::class, 'show'])
        ->name('materis.show');
    Route::get('/materis/{materi}/download', [\App\Http\Controllers\Mahasiswa\MateriController::class, 'download'])
        ->name('materis.download');
    
});