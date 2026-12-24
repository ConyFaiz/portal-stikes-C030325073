<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\CampusProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PracticeSiteController as AdminPracticeSiteController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PracticeSiteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
Route::get('/prodi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/prodi/{slug}', [StudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/lahan-praktik', [PracticeSiteController::class, 'index'])->name('practice-sites.index');
Route::get('/lahan-praktik/{slug}', [PracticeSiteController::class, 'show'])->name('practice-sites.show');
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('posts', AdminPostController::class)->except('show');
        Route::resource('announcements', AdminAnnouncementController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('practice-sites', AdminPracticeSiteController::class)->except('show');
        Route::resource('study-programs', AdminStudyProgramController::class)->except('show');
        Route::resource('facilities', AdminFacilityController::class)->except('show');
        Route::get('campus-profile', [CampusProfileController::class, 'edit'])->name('campus-profile.edit');
        Route::put('campus-profile', [CampusProfileController::class, 'update'])->name('campus-profile.update');
        Route::resource('users', UserController::class)->except('show');
    });
});
