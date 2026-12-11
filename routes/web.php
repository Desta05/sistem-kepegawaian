<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EvaluationCriterionController;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\PerformanceEvaluationController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Breeze account settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul HR: Master Departemen, Master Jabatan, dan Data Pegawai
    Route::middleware('role:hr')->group(function () {
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::resource('positions', PositionController::class)->except(['show']);
        Route::resource('employees', EmployeeController::class);
    });

    // Modul Pegawai & Manajer: Profil Saya (dilindungi EmployeePolicy)
    Route::middleware('role:employee,manager')->prefix('my-profile')->name('my-profile.')->group(function () {
        Route::get('/', [MyProfileController::class, 'index'])->name('index');
        Route::get('/{employee}', [MyProfileController::class, 'show'])->name('show');
        Route::get('/{employee}/edit', [MyProfileController::class, 'edit'])->name('edit');
        Route::put('/{employee}', [MyProfileController::class, 'update'])->name('update');
    });

    // Modul Evaluasi Kinerja & Pelaporan (Vinia)
    Route::middleware('role:hr')->group(function () {
        Route::resource('evaluation-criteria', EvaluationCriterionController::class)->except(['show']);
        Route::patch('/evaluations/{evaluation}/verify', [PerformanceEvaluationController::class, 'verify'])->name('evaluations.verify');
        Route::post('/evaluations/{id}/restore', [PerformanceEvaluationController::class, 'restore'])->name('evaluations.restore');
    });

    Route::middleware('role:hr,manager')->group(function () {
        Route::get('/evaluations/report', [PerformanceEvaluationController::class, 'report'])->name('evaluations.report');
        Route::get('/evaluations/report/pdf', [PerformanceEvaluationController::class, 'exportPdf'])->name('evaluations.report.pdf');
    });

    Route::middleware('role:manager')->group(function () {
        Route::patch('/evaluations/{evaluation}/review', [PerformanceEvaluationController::class, 'review'])->name('evaluations.review');
    });

    Route::resource('evaluations', PerformanceEvaluationController::class);
});

require __DIR__.'/auth.php';
