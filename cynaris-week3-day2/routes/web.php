<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Cynaris Internship (Week 3, Day 2: Laravel Basics)
|--------------------------------------------------------------------------
|
| Demonstrates named GET and POST routes mapped cleanly to controller
| actions across HomeController and ContactController.
|
*/

// HomeController routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

// ContactController routes
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/contact/submissions', [ContactController::class, 'submissions'])->name('contact.submissions');
Route::post('/contact/submissions/clear', [ContactController::class, 'clear'])->name('contact.clear');
