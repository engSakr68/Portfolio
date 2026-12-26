<?php

use App\Http\Controllers\Admin\CvController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\CvDownloadController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioFeedController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WebManifestController;
use App\Http\Middleware\AdminResponseHeaders;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/cv', CvDownloadController::class)->name('cv.download');
Route::get('/portfolio.json', PortfolioFeedController::class)->name('portfolio.feed');
Route::get('/site.webmanifest', WebManifestController::class)->name('manifest');

Route::prefix('admin')->name('admin.')->middleware(AdminResponseHeaders::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1,admin-login')->name('login.store');
        Route::get('/login/verify', [LoginController::class, 'verifyForm'])->name('login.verify');
        Route::post('/login/verify', [LoginController::class, 'verify'])->middleware('throttle:10,1,admin-verify')->name('login.verify.store');
    });

    Route::middleware(['auth', EnsureAdmin::class])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/cv', [CvController::class, 'edit'])->name('cv.edit');
        Route::post('/cv', [CvController::class, 'store'])->name('cv.store');
        Route::get('/cv/preview', [CvController::class, 'preview'])->name('cv.preview');
        Route::delete('/cv', [CvController::class, 'destroy'])->name('cv.destroy');

        Route::get('/profile', [PhotoController::class, 'edit'])->name('profile.edit');
        Route::post('/photo', [PhotoController::class, 'store'])->name('photo.store');
        Route::post('/photo/restore', [PhotoController::class, 'restore'])->name('photo.restore');

        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::patch('/projects/{project}/move', [ProjectController::class, 'move'])->name('projects.move');
        Route::patch('/projects/{project}/publish', [ProjectController::class, 'publish'])->name('projects.publish');

        Route::get('/experience', [ExperienceController::class, 'index'])->name('experience.index');
        Route::get('/experience/create', [ExperienceController::class, 'create'])->name('experience.create');
        Route::post('/experience', [ExperienceController::class, 'store'])->name('experience.store');
        Route::get('/experience/{experience}', [ExperienceController::class, 'edit'])->name('experience.edit');
        Route::put('/experience/{experience}', [ExperienceController::class, 'update'])->name('experience.update');
        Route::delete('/experience/{experience}', [ExperienceController::class, 'destroy'])->name('experience.destroy');
        Route::patch('/experience/{experience}/move', [ExperienceController::class, 'move'])->name('experience.move');
        Route::patch('/experience/{experience}/publish', [ExperienceController::class, 'publish'])->name('experience.publish');
    });
});
