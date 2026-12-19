<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuktiVideoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\JadwalTtdController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Halaman Utama: Dashboard Tamu (Landing Page Edukasi, Login & Panduan Register)
Route::get('/', [EdukasiController::class, 'landing'])
    ->name('landing');

Route::get('/edukasi', [EdukasiController::class, 'landing'])
    ->name('edukasi.public');

Route::get('/edukasi/{edukasi:slug}', [EdukasiController::class, 'publicShow'])
    ->name('edukasi.show');

// Login dan registrasi untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::get('/register/pengurus', [AuthController::class, 'showRegister'])
        ->name('register.pengurus');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// Semua halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Profil pengguna. Tetap bisa diakses walau email belum diverifikasi
    // agar pengguna dapat memperbaiki alamat email yang salah.
    Route::get('/profil', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');

    Route::post('/profil/sekolah', [ProfilController::class, 'joinSchool'])
        ->middleware('throttle:10,1')
        ->name('profil.school');

    // Verifikasi email
    Route::get('/email/verify', [VerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [VerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/pengurus/menunggu', [PengurusController::class, 'pending'])
        ->middleware('role:petugas,pengurus')
        ->name('pengurus.pending');

    // Fitur aplikasi hanya tersedia untuk email yang sudah terverifikasi.
    Route::middleware('verified')->group(function () {

        Route::middleware('role:petugas,pengurus')->group(function () {
            Route::get('/dashboard/pengurus', [DashboardController::class, 'admin'])
                ->middleware('school.approved')
                ->name('dashboard.pengurus');
        });

        // Dashboard & Fitur Remaja
        Route::middleware('role:remaja')->group(function () {

            Route::get('/dashboard/remaja', [DashboardController::class, 'remaja'])
                ->name('dashboard.remaja');

            // Fitur jadwal remaja
            Route::get('/jadwal-ttd', [JadwalTtdController::class, 'remajaIndex'])
                ->middleware('school.approved')
                ->name('remaja.jadwal.index');

            // Fitur edukasi remaja
            Route::get('/edukasi-anemia', [EdukasiController::class, 'remajaIndex'])
                ->name('remaja.edukasi.index');

            Route::get('/edukasi-anemia/{edukasi:slug}', [EdukasiController::class, 'remajaShow'])
                ->name('remaja.edukasi.show');

            // Fitur bukti video/link remaja
            Route::prefix('remaja')->name('remaja.')->middleware('school.approved')->group(function () {

                Route::get('/bukti-video', [BuktiVideoController::class, 'index'])
                    ->name('bukti-video.index');

                Route::get('/bukti-video/upload', [BuktiVideoController::class, 'create'])
                    ->name('bukti-video.create');

                Route::post('/bukti-video', [BuktiVideoController::class, 'store'])
                    ->name('bukti-video.store');

                Route::post('/bukti-video/cek-tautan', [BuktiVideoController::class, 'checkLink'])
                    ->middleware('throttle:30,1')
                    ->name('bukti-video.check-link');
            });
        });

        // Dashboard admin untuk manajemen aplikasi
        Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
            ->middleware(['role:admin,petugas,pengurus', 'school.approved'])
            ->name('dashboard.admin');

        Route::get('/dashboard/petugas', [DashboardController::class, 'petugas'])
            ->middleware('role:petugas')
            ->name('dashboard.petugas');

        Route::middleware(['role:admin,petugas,pengurus', 'school.approved'])->group(function () {
            // Fitur admin dan petugas sekolah.
            Route::prefix('admin')->name('admin.')->group(function () {
                // Edukasi publik dikelola admin Smart TTD.
                Route::middleware('role:admin,petugas')->group(function () {
                    Route::get('/edukasi', [EdukasiController::class, 'adminIndex'])
                        ->name('edukasi.index');

                    Route::get('/edukasi/tambah', [EdukasiController::class, 'create'])
                        ->name('edukasi.create');

                    Route::post('/edukasi', [EdukasiController::class, 'store'])
                        ->name('edukasi.store');

                    Route::get('/edukasi/{edukasi}/edit', [EdukasiController::class, 'edit'])
                        ->name('edukasi.edit');

                    Route::put('/edukasi/{edukasi}', [EdukasiController::class, 'update'])
                        ->name('edukasi.update');

                    Route::delete('/edukasi/{edukasi}', [EdukasiController::class, 'destroy'])
                        ->name('edukasi.destroy');
                });

                Route::get('/siswa', [StudentController::class, 'index'])
                    ->name('siswa.index');

                Route::get('/pengurus', [PengurusController::class, 'index'])
                    ->middleware('role:admin')
                    ->name('pengurus.index');

                Route::post('/pengurus/{user}/approve', [PengurusController::class, 'approve'])
                    ->middleware('role:admin')
                    ->name('pengurus.approve');

                Route::post('/pengurus/{user}/reject', [PengurusController::class, 'reject'])
                    ->middleware('role:admin')
                    ->name('pengurus.reject');
            });
        });

        Route::middleware(['role:petugas,pengurus', 'school.approved'])->prefix('admin')->name('admin.')->group(function () {
            Route::get('/jadwal', [JadwalTtdController::class, 'index'])->name('jadwal.index');
            Route::get('/jadwal/tambah', [JadwalTtdController::class, 'create'])->name('jadwal.create');
            Route::post('/jadwal', [JadwalTtdController::class, 'store'])->name('jadwal.store');
            Route::get('/jadwal/{jadwal}/edit', [JadwalTtdController::class, 'edit'])->name('jadwal.edit');
            Route::put('/jadwal/{jadwal}', [JadwalTtdController::class, 'update'])->name('jadwal.update');
            Route::delete('/jadwal/{jadwal}', [JadwalTtdController::class, 'destroy'])->name('jadwal.destroy');

            Route::get('/sekolah', [SchoolController::class, 'edit'])->name('sekolah.edit');
            Route::post('/sekolah', [SchoolController::class, 'store'])->name('sekolah.store');
            Route::put('/sekolah/{school}', [SchoolController::class, 'update'])->name('sekolah.update');
            Route::post('/sekolah/{school}/token', [SchoolController::class, 'regenerateToken'])->name('sekolah.token');
            Route::post('/sekolah/{school}/toggle', [SchoolController::class, 'toggleActive'])->name('sekolah.toggle');

            Route::post('/siswa/{student}/approve', [StudentController::class, 'approve'])->name('siswa.approve');
            Route::post('/siswa/{student}/reject', [StudentController::class, 'reject'])->name('siswa.reject');
        });

        Route::middleware('role:petugas,pengurus')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/bukti-video', [BuktiVideoController::class, 'adminIndex'])
                ->name('bukti-video.index');

            Route::get('/bukti-video/{buktiVideo}/stream', [BuktiVideoController::class, 'stream'])
                ->name('bukti-video.stream');

            Route::post('/bukti-video/{buktiVideo}/verifikasi', [BuktiVideoController::class, 'verify'])
                ->name('bukti-video.verify');
        });
    });
});
