<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\OrganizationImportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/organizations/import', [OrganizationImportController::class, 'create'])->name('organizations.import');
    Route::post('/organizations/import', [OrganizationImportController::class, 'store'])->name('organizations.import.store');
    Route::patch('/organizations/{organization}/careers-check', [OrganizationController::class, 'markCareersChecked'])->name('organizations.careers-check');
    Route::resource('organizations', OrganizationController::class);
    Route::resource('applications', ApplicationController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
