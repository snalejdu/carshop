<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarEmailController;
use App\Http\Controllers\AnnouncementController;



Route::get('/', function () {
    return view('welcome');
})->name('home');

// Car routes
Route::resource('cars', CarController::class);

// Customer routes
Route::resource('customers', CustomerController::class);
Route::post('/cars/{car}/email', [CarEmailController::class, 'send'])
    ->name('cars.email');

// Announcement routes
Route::get('/announcements', [AnnouncementController::class, 'create'])->name('announcements.create');
Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
