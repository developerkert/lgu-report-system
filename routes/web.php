<?php

use App\Http\Controllers\Admin\TriageController;
use App\Http\Controllers\Citizen\FeedbackController;
use App\Http\Controllers\Citizen\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Staff\WorkController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\LandingController;


Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:citizen,staff,supervisor,admin')->group(function () {
        Route::get('/my-reports', [ReportController::class, 'index'])->name('citizen.reports.index');
        Route::get('/my-reports/create', [ReportController::class, 'create'])->name('citizen.reports.create');
        Route::post('/my-reports', [ReportController::class, 'store'])->name('citizen.reports.store');
        Route::get('/my-reports/{report}', [ReportController::class, 'show'])->name('citizen.reports.show');
        Route::post('/my-reports/{report}/feedback', [FeedbackController::class, 'store'])->name('citizen.feedback.store');
    });

    Route::middleware('role:admin,supervisor')->group(function () {
        Route::get('/admin/triage', [TriageController::class, 'index'])->name('admin.triage.index');
        Route::post('/admin/triage/{report}/assign', [TriageController::class, 'assign'])->name('admin.triage.assign');
    });

    Route::middleware('role:staff,supervisor,admin')->group(function () {
        Route::get('/staff/work', [WorkController::class, 'index'])->name('staff.work.index');
        Route::post('/staff/work/{report}/start', [WorkController::class, 'start'])->name('staff.work.start');
        Route::post('/staff/work/{report}/resolve', [WorkController::class, 'resolve'])->name('staff.work.resolve');
    });

    Route::middleware('role:admin,supervisor')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/triage', [TriageController::class, 'index'])->name('admin.triage.index');
    Route::post('/admin/triage/{report}/assign', [TriageController::class, 'assign'])->name('admin.triage.assign');
    });

    
});

require __DIR__.'/auth.php';
