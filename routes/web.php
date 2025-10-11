<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminAbsensiController;
use App\Http\Controllers\AdminDataController;
use App\Http\Controllers\AdminProgramController;

use App\Http\Controllers\MemberController;
use App\Http\Controllers\CalonMemberController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProgramController;

// =====================
// Halaman Publik
// =====================

Route::view('/', 'home')->name('home');
Route::view('/tentang', 'tentang')->name('tentang');
Route::get('/program', [ProgramController::class, 'index'])->name('program');
Route::view('/galeri', 'galeri')->name('galeri');

// Form Pendaftaran

Route::get('/daftar', [DaftarController::class, 'index'])->name('daftar');
Route::post('/daftar', [DaftarController::class, 'store'])->name('daftar.store');

// =====================
// Autentikasi Admin
// =====================

Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// =====================
// Dashboard Admin
// =====================

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/absensi', [AdminAbsensiController::class, 'index'])->name('admin.absensi');
Route::post('/admin/absensi/{memberId}', [AdminAbsensiController::class, 'store'])->name('admin.absensi.store');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('program', [AdminProgramController::class, 'index'])->name('program'); // keeps admin.program
    Route::get('program/create', [AdminProgramController::class, 'create'])->name('program.create');
    Route::post('program', [AdminProgramController::class, 'store'])->name('program.store');
    Route::get('program/{program}/edit', [AdminProgramController::class, 'edit'])->name('program.edit');
    Route::put('program/{program}', [AdminProgramController::class, 'update'])->name('program.update');
    Route::delete('program/{program}', [AdminProgramController::class, 'destroy'])->name('program.destroy');
});

Route::delete('/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');

Route::post('/calon-members/{id}/konfirmasi', [CalonMemberController::class, 'konfirmasi'])->name('calon-members.konfirmasi');
Route::delete('/calon-members/{id}', [CalonMemberController::class, 'destroy'])->name('calon-members.destroy');