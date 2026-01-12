<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/services', [PageController::class, 'services']);

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', function () {
    return redirect('/');
})->name('dashboard');

// Profile and other auth routes (placeholders)
Route::get('/profile', function () {
    return redirect('/')->with('info', 'Profile management not implemented yet.');
})->name('profile.edit');
Route::patch('/profile', function () {
    return redirect('/')->with('info', 'Profile update not implemented yet.');
})->name('profile.update');
Route::delete('/profile', function () {
    return redirect('/')->with('info', 'Profile deletion not implemented yet.');
})->name('profile.destroy');
Route::put('/password', function () {
    return redirect('/')->with('info', 'Password update not implemented yet.');
})->name('password.update');

// Contact routes
Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact');
