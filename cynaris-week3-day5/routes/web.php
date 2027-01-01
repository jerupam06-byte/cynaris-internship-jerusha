<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Cynaris Internship (Week 3, Day 5: Blog CRUD Application)
|--------------------------------------------------------------------------
|
| All state-changing routes (POST, PUT, PATCH, DELETE) are automatically
| protected by Laravel's web middleware CSRF verification.
|
*/

// Home page displays the paginated blog feed
Route::get('/', [PostController::class, 'index'])->name('home');

// Full RESTful CRUD resource routes for blog posts:
// GET       /posts              -> posts.index   (PostController@index)
// GET       /posts/create       -> posts.create  (PostController@create)
// POST      /posts              -> posts.store   (PostController@store)
// GET       /posts/{post}       -> posts.show    (PostController@show)
// GET       /posts/{post}/edit  -> posts.edit    (PostController@edit)
// PUT/PATCH /posts/{post}       -> posts.update  (PostController@update)
// DELETE    /posts/{post}       -> posts.destroy (PostController@destroy)
Route::resource('posts', PostController::class);
