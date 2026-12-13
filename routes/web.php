<?php

use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - CV BIMA TECHNOLOGIES
|--------------------------------------------------------------------------
*/

// ================= PUBLIC ROUTES =================
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/project', [PageController::class, 'project'])->name('project');
Route::get('/kerjasama', [PageController::class, 'kerjasama'])->name('kerjasama');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// ================= AUTH ROUTES =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.authenticate');
});

// ================= DASHBOARD ROUTES =================
Route::middleware(['auth', 'admin'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dokumen', [DashboardController::class, 'dokumen'])->name('dashboard.dokumen');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/content/{page}', [ContentController::class, 'edit'])->name('dashboard.content.edit');
    Route::put('/content/{page}', [ContentController::class, 'update'])->name('dashboard.content.update');

    Route::get('/projects', [AdminProjectController::class, 'index'])->name('dashboard.projects.index');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('dashboard.projects.store');
    Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('dashboard.projects.update');
    Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('dashboard.projects.destroy');

    Route::get('/partners', [PartnerController::class, 'index'])->name('dashboard.partners.index');
    Route::post('/partners', [PartnerController::class, 'store'])->name('dashboard.partners.store');
    Route::put('/partners/{partner}', [PartnerController::class, 'update'])->name('dashboard.partners.update');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('dashboard.partners.destroy');

    Route::get('/theme', [ThemeController::class, 'edit'])->name('dashboard.theme.edit');
    Route::put('/theme', [ThemeController::class, 'update'])->name('dashboard.theme.update');
});
