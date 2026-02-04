<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RoleLoginController;

Route::get('/', function () {
    return view('welcome');
});

// role-specific login (frontend) — supports: admin, guru, siswa
Route::get('/login/{role}', [RoleLoginController::class, 'showLoginForm'])
    ->name('login.role')
    ->where('role', 'admin|guru|siswa');

Route::post('/login/{role}', [RoleLoginController::class, 'login'])
    ->name('login.role.attempt')
    ->where('role', 'admin|guru|siswa');

Route::post('/logout', [RoleLoginController::class, 'logout'])->name('logout');

// student tugas endpoints
Route::middleware(['auth'])->group(function () {
    Route::get('/siswa/tugas', [\App\Http\Controllers\Student\TugasController::class, 'index'])->name('siswa.tugas.index');
    Route::get('/siswa/tugas/{tugas}', [\App\Http\Controllers\Student\TugasController::class, 'show'])->name('siswa.tugas.show');
    Route::post('/siswa/tugas/{tugas}/submit', [\App\Http\Controllers\Student\TugasController::class, 'submit'])->name('siswa.tugas.submit');

    // ujian (CBT) - student
    Route::get('/siswa/ujian', [\App\Http\Controllers\Student\UjianController::class, 'index'])->name('siswa.ujian.index');
    Route::get('/siswa/ujian/{ujian}/take', [\App\Http\Controllers\Student\UjianController::class, 'take'])->name('siswa.ujian.take');
    Route::post('/siswa/ujian/{ujian}/submit', [\App\Http\Controllers\Student\UjianController::class, 'submit'])->name('siswa.ujian.submit');

    // guru grading endpoint (simple API for tests / quick grading)
    Route::post('/guru/tugas/submission/{submission}/grade', [\App\Http\Controllers\Guru\TugasGradingController::class, 'grade'])->name('guru.tugas.grade');

    // admin role/permission utilities
    Route::post('/admin/roles/seed-defaults', [\App\Http\Controllers\Admin\RolePermissionController::class, 'seedDefaults'])
        ->name('admin.roles.seed-defaults')
        ->middleware('can:manage roles');
});

// demo dashboards (replace with real controllers/views later)
Route::get('/guru/dashboard', fn() => view('dashboards.guru'))->middleware(['auth'])->name('guru.dashboard');
Route::get('/siswa/dashboard', fn() => view('dashboards.siswa'))->middleware(['auth'])->name('siswa.dashboard');
Route::get('/admin/dashboard', fn() => redirect()->route('filament.pages.dashboard'))->middleware(['auth'])->name('admin.dashboard');
