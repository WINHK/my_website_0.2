<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\CourseworkController as AdminCourseworkController;
use App\Http\Controllers\Admin\CvController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\FileController;
use App\Http\Controllers\CvDownloadController;
use App\Http\Controllers\CourseworkPdfController;

Route::get('/coursework/{coursework}/pdf', [CourseworkPdfController::class, 'show'])
    ->name('coursework.pdf');

// 前台頁面
Route::get('/', [ProjectController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/skills', [PageController::class, 'skills'])->name('skills');
Route::get('/coursework', [PageController::class, 'coursework'])->name('coursework');
Route::get('/resume', [PageController::class, 'resume'])->name('resume');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/deep', [PageController::class, 'deep'])->name('deep');
Route::get('/cv/download', [CvDownloadController::class, 'download'])->name('cv.download');

// 項目
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// 聯絡表單提交
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// 管理員認證
Route::get('/admin/login', [DashboardController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [DashboardController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [DashboardController::class, 'logout'])->name('admin.logout');

// 管理後台 (需要認證)
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('projects', AdminProjectController::class);
    Route::patch('/projects/{project}/toggle-featured', [AdminProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
    Route::resource('skills', AdminSkillController::class);
    Route::resource('coursework', AdminCourseworkController::class);
    Route::get('/cv', [CvController::class, 'index'])->name('cv.index');
    Route::post('/cv/upload', [CvController::class, 'upload'])->name('cv.upload');
    Route::get('/cv/download', [CvController::class, 'download'])->name('cv.download');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/files', [FileController::class, 'index'])->name('files.index');
    Route::post('/files', [FileController::class, 'upload'])->name('files.upload');
    Route::delete('/files/{file}', [FileController::class, 'destroy'])->name('files.destroy');
});