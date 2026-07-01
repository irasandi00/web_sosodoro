<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SubmissionController;
use App\Models\SuratResmi;

// Halaman Publik (Tampilan yang sudah kamu buat)
Route::get('/', function () { return view('home'); });
Route::get('/about', function () { return view('about'); });

// Guest Middleware (Hanya bisa diakses jika belum login)
Route::middleware('guest')->group(function () {
    // Jalur khusus Mahasiswa/Peneliti (User)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Jalur khusus Admin
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin']);
});

// Auth Middleware (Harus login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // RUTE KHUSUS USER (PENELITI)
    // ==========================================
    Route::get('/dashboard', function () {
        // Ambil data pengajuan milik user yang sedang login, urutkan dari yang terbaru
        $submissions = \App\Models\ResearchSubmission::where('user_id', \Illuminate\Support\Facades\Auth::id())->latest()->get();
        $surats = \App\Models\SuratResmi::all()->groupBy('kategori'); // AMBIL DATA SURAT ADMIN

        // Kirim data $submissions ke halaman view
        return view('user.dashboard', compact('submissions', 'surats'));
    })->name('user.dashboard');

    // Rute untuk memproses form pengajuan dan upload file
    Route::post('/user/submission', [SubmissionController::class, 'store'])->name('user.submit');

    // ==========================================
    // RUTE KHUSUS ADMIN
    // ==========================================
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');

        // Rute untuk melihat daftar dokumen yang masuk
        Route::get('/dokumen', [AdminController::class, 'dokumen'])->name('admin.dokumen');

        // TAMBAHKAN RUTE INI UNTUK UPDATE STATUS DOKUMEN:
        Route::post('/dokumen/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.dokumen.status');

        Route::get('/surat-resmi', [AdminController::class, 'surat'])->name('admin.surat');
        Route::post('/surat-resmi', [AdminController::class, 'uploadSurat'])->name('admin.surat.upload');

        Route::delete('/surat-resmi/{id}', [AdminController::class, 'hapusSurat'])->name('admin.surat.hapus');
    });
});
