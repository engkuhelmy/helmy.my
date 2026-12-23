<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCmsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Public Profile & GEO Content Hub
Route::get('/', [ProfileController::class, 'index'])->name('home');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected CMS Dashboard & Inline Endpoints
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminCmsController::class, 'dashboard'])->name('dashboard');
    Route::post('/settings', [AdminCmsController::class, 'updateSettings'])->name('settings.update');
    Route::post('/inline', [AdminCmsController::class, 'updateInline'])->name('inline.update');
    Route::post('/inline-photo', [AdminCmsController::class, 'uploadInlinePhoto'])->name('inline.photo');

    Route::post('/slides', [AdminCmsController::class, 'storeSlide'])->name('slides.store');
    Route::put('/slides/{slide}', [AdminCmsController::class, 'updateSlide'])->name('slides.update');
    Route::delete('/slides/{slide}', [AdminCmsController::class, 'destroySlide'])->name('slides.destroy');

    Route::post('/stats', [AdminCmsController::class, 'storeStat'])->name('stats.store');
    Route::put('/stats/{stat}', [AdminCmsController::class, 'updateStat'])->name('stats.update');
    Route::delete('/stats/{stat}', [AdminCmsController::class, 'destroyStat'])->name('stats.destroy');

    Route::post('/services', [AdminCmsController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [AdminCmsController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [AdminCmsController::class, 'destroyService'])->name('services.destroy');

    Route::post('/projects', [AdminCmsController::class, 'storeProject'])->name('projects.store');
    Route::put('/projects/{project}', [AdminCmsController::class, 'updateProject'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminCmsController::class, 'destroyProject'])->name('projects.destroy');

    Route::post('/collaborations', [AdminCmsController::class, 'storeCollaboration'])->name('collaborations.store');
    Route::delete('/collaborations/{collaboration}', [AdminCmsController::class, 'destroyCollaboration'])->name('collaborations.destroy');

    Route::post('/password', [AdminCmsController::class, 'updatePassword'])->name('password.update');
});
