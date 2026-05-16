<?php

use App\Http\Controllers\SeriesController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// 1. Маршрути авторизації
Auth::routes();

// 2. Головна (Публічна)
Route::get('/', [SeriesController::class, 'index'])->name('series.index');

// 3. Маршрути для ВСІХ залогінених (Клієнт + Адмін)
Route::middleware(['auth'])->group(function () {
    Route::post('/series/{series}/rate', [RatingController::class, 'store'])->name('series.rate');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

// 4. МАРШРУТИ ТІЛЬКИ ДЛЯ АДМІНІВ
Route::middleware(['auth', 'admin'])->group(function () {
    // Створення має бути ВИЩЕ за перегляд {series}
    Route::get('/series/create', [SeriesController::class, 'create'])->name('series.create');
    Route::post('/series', [SeriesController::class, 'store'])->name('series.store');
    
    Route::get('/series/{series}/edit', [SeriesController::class, 'edit'])->name('series.edit');
    Route::put('/series/{series}', [SeriesController::class, 'update'])->name('series.update');
    Route::delete('/series/{series}', [SeriesController::class, 'destroy'])->name('series.destroy');

    Route::post('/series/{series}/announcements', [AnnouncementController::class, 'store'])->name('series.announcements.store');
});

// 5. ПЕРЕГЛЯД (Завжди в самому кінці, бо він "з'їдає" всі схожі посилання)
Route::get('/series/{series}', [SeriesController::class, 'show'])->name('series.show');