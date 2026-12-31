<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Cynaris Internship (Week 3, Day 4: Database Integration)
|--------------------------------------------------------------------------
|
| Demonstrates Eloquent relationships (Post hasMany Comment, Comment
| belongsTo Post), eager loading, filtering, and schema inspection while
| preserving all Week 3 Day 2 and Day 3 routes.
|
*/

// Week 3 Day 4 — Database Integration (Posts & Comments)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/schema', [PostController::class, 'schema'])->name('posts.schema');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Existing Week 3 Day 3 — Product Management CRUD resource routes
// GET    /products              -> products.index   (ProductController@index)
// GET    /products/create       -> products.create  (ProductController@create)
// POST   /products              -> products.store   (ProductController@store)
// GET    /products/{product}    -> products.show    (ProductController@show)
// GET    /products/{product}/edit -> products.edit  (ProductController@edit)
// PUT    /products/{product}    -> products.update  (ProductController@update)
// DELETE /products/{product}    -> products.destroy (ProductController@destroy)
Route::resource('products', ProductController::class);

// Existing Week 3 Day 2 routes preserved
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/contact/submissions', [ContactController::class, 'submissions'])->name('contact.submissions');
Route::post('/contact/submissions/clear', [ContactController::class, 'clear'])->name('contact.clear');
