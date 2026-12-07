<?php

use App\Http\Controllers\Admin\ArticleAdminController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\GalleryAdminController;
use App\Http\Controllers\Admin\ProjectAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.public');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Autentikasi Manual (Session + Hash)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Dilindungi Middleware admin.auth)
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD & Export PDF Projects, Articles, Galleries
    Route::get('/projects/export-pdf', [ProjectAdminController::class, 'exportPdf'])->name('projects.pdf');
    Route::resource('projects', ProjectAdminController::class)->except(['show']);
    Route::resource('articles', ArticleAdminController::class)->except(['show']);
    Route::resource('galleries', GalleryAdminController::class)->except(['show']);

    // Edit Profil Perusahaan
    Route::get('/company-profile', [CompanyProfileController::class, 'edit'])->name('company.edit');
    Route::put('/company-profile', [CompanyProfileController::class, 'update'])->name('company.update');
});