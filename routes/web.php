<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\Admin\ScheduleGroupController;
use App\Http\Controllers\Admin\UserManagementController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/license', 'license')->name('license');
Route::view('/about', 'about')->name('about');
Route::view('/open-source-licenses', 'licenses')->name('licenses.opensource');

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

Route::get('/dashboard', function () {
    return redirect()->route('pointage');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Routes utilisateur connecté + licence
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'license'])->group(function () {
    Route::get('/pointage', function () {
        return view('pointage');
    })->name('pointage');

    Route::post('/pointer', [AttendanceController::class, 'pointer'])->name('pointer');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes admin SANS licence
|--------------------------------------------------------------------------
| La page admin/license doit rester accessible même si la licence
| n'est pas encore configurée.
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/license', [LicenseController::class, 'index'])->name('license.index');
    Route::post('/license', [LicenseController::class, 'update'])->name('license.update');
});

/*
|--------------------------------------------------------------------------
| Routes administrateur + licence
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin', 'license'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AttendanceController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/historique', [AttendanceController::class, 'historique'])->name('historique');

    Route::delete('/pointage/{id}', [AttendanceController::class, 'destroy'])->name('pointage.destroy');
    Route::delete('/pointages/delete-selected', [AttendanceController::class, 'deleteSelected'])->name('pointages.deleteSelected');

    Route::get('/export', [AttendanceController::class, 'exportExcel'])->name('pointages.export');

    Route::get('/pending-users', [UserApprovalController::class, 'index'])->name('pending-users');
    Route::post('/pending-users/{id}/approve', [UserApprovalController::class, 'approve'])->name('users.approve');
    Route::delete('/pending-users/{id}/reject', [UserApprovalController::class, 'reject'])->name('users.reject');

    Route::get('/schedule-groups', [ScheduleGroupController::class, 'index'])->name('schedule-groups');
    Route::post('/schedule-groups', [ScheduleGroupController::class, 'store'])->name('schedule-groups.store');
    Route::delete('/schedule-groups/{id}', [ScheduleGroupController::class, 'destroy'])->name('schedule-groups.delete');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::patch('/users/{id}/schedule-group', [UserManagementController::class, 'updateScheduleGroup'])->name('users.schedule-group');
    Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])->name('users.delete');
});

require __DIR__.'/auth.php';