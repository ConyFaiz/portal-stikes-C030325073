<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CampusProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\PracticeSiteController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('posts', PostController::class)->except('show');
        Route::resource('announcements', AnnouncementController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('practice-sites', PracticeSiteController::class)->except('show');
        Route::resource('study-programs', StudyProgramController::class)->except('show');
        Route::resource('facilities', FacilityController::class)->except('show');
        Route::get('campus-profile', [CampusProfileController::class, 'edit'])->name('campus-profile.edit');
        Route::put('campus-profile', [CampusProfileController::class, 'update'])->name('campus-profile.update');
        Route::resource('users', UserController::class)->except('show');
    });
});
