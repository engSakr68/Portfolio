<?php

use App\Http\Controllers\Admin\CvController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\CvDownloadController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/cv', CvDownloadController::class)->name('cv.download');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
        Route::get('/login/verify', [LoginController::class, 'verifyForm'])->name('login.verify');
        Route::post('/login/verify', [LoginController::class, 'verify'])->middleware('throttle:10,1')->name('login.verify.store');
    });

    Route::middleware(['auth', EnsureAdmin::class])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::post('/cv', [CvController::class, 'store'])->name('cv.store');
        Route::post('/photo', [PhotoController::class, 'store'])->name('photo.store');
        Route::get('/projects/{project}', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::get('/experience/{experience}', [ExperienceController::class, 'edit'])->name('experience.edit');
        Route::put('/experience/{experience}', [ExperienceController::class, 'update'])->name('experience.update');
    });
});
