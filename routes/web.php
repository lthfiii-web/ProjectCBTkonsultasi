<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentConsultationController;
use App\Http\Controllers\TeacherConsultationController;
use App\Http\Controllers\TeacherScheduleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login']);
Route::get('/login', [AuthController::class, 'login'])->name('login');
// ngasih nama route login

Route::middleware('auth')->group(function () {
    Route::get('/admin/konsultasi/export/pdf', [AdminController::class, 'exportPdf'])
        ->name('admin.consultations.export.pdf');
    // Siswa
    Route::get('/siswa/dashboard', [StudentConsultationController::class, 'index'])
        ->name('siswa.dashboard');
    Route::get('/siswa/konsultasi', [StudentConsultationController::class, 'riwayat'])
        ->name('siswa.consultations.index');
    Route::get('/siswa/konsultasi/create', [StudentConsultationController::class, 'create'])
        ->name('siswa.consultations.create');
    Route::post('/siswa/konsultasi', [StudentConsultationController::class, 'store'])
        ->name('siswa.consultations.store');
    Route::get('/siswa/konsultasi/{id}', [StudentConsultationController::class, 'show'])
        ->name('siswa.consultations.show');
    Route::post('/siswa/konsultasi/{id}/rating', [StudentConsultationController::class, 'rating'])
        ->name('siswa.consultations.rating');
    Route::post('/siswa/konsultasi/{id}/pesan', [StudentConsultationController::class, 'storeMessage'])
        ->name('siswa.consultations.messages.store');
    Route::delete('/siswa/konsultasi/{id}', [StudentConsultationController::class, 'destroy'])
        ->name('siswa.consultations.destroy');

    // Guru
    Route::get('/guru/dashboard', [TeacherConsultationController::class, 'index'])
        ->name('guru.dashboard');
    Route::get('/guru/konsultasi', [TeacherConsultationController::class, 'list'])
        ->name('guru.consultations.index');
    Route::get('/guru/konsultasi/{id}', [TeacherConsultationController::class, 'show'])
        ->name('guru.consultations.show');
    Route::post('/guru/konsultasi/{id}', [TeacherConsultationController::class, 'update'])
        ->name('guru.consultations.update');
    Route::post('/guru/konsultasi/{id}/materi', [TeacherConsultationController::class, 'storeMaterial'])
        ->name('guru.consultations.materials.store');
    Route::delete('/guru/konsultasi/{id}/materi/{materialId}', [TeacherConsultationController::class, 'destroyMaterial'])
        ->name('guru.consultations.materials.destroy');
    Route::post('/guru/konsultasi/{id}/pesan', [TeacherConsultationController::class, 'storeMessage'])
        ->name('guru.consultations.messages.store');

    // Jadwal aktif guru
    Route::get('/guru/jadwal', [TeacherScheduleController::class, 'index'])
        ->name('guru.schedules.index');
    Route::post('/guru/jadwal', [TeacherScheduleController::class, 'store'])
        ->name('guru.schedules.store');
    Route::patch('/guru/jadwal/{id}/toggle', [TeacherScheduleController::class, 'toggle'])
        ->name('guru.schedules.toggle');
    Route::delete('/guru/jadwal/{id}', [TeacherScheduleController::class, 'destroy'])
        ->name('guru.schedules.destroy');

    // Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/admin/pengguna', [AdminController::class, 'users'])
        ->name('admin.users.index');
    Route::delete('/admin/pengguna/{id}', [AdminController::class, 'destroyUser'])
        ->name('admin.users.destroy');
    Route::get('/admin/konsultasi', [AdminController::class, 'consultations'])
        ->name('admin.consultations.index');
    Route::delete('/admin/konsultasi/{id}', [AdminController::class, 'destroyConsultation'])
    // hpus
        ->name('admin.consultations.destroy');

    // Profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    // put buat nyimpen perubahan

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'prosesRegister'])->name('register.store');
Route::post('/login', [AuthController::class, 'proseslogin'])->name('login.store');
// manggil fungsi pemerikas login
