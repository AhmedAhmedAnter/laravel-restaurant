<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MealController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/category/{id}', [HomeController::class, 'category'])->name('category.filter');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes for categories and meals management
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('meals', MealController::class);
});


require __DIR__.'/auth.php';


