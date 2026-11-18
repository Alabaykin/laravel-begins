<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/submissions/{submission}/restore', [SubmissionController::class, 'restore'])->name('submissions.restore');
Route::post('/posts/{post}/restore', [PostController::class, 'restore'])->name('posts.restore');
Route::resource('submissions', SubmissionController::class);
Route::resource('posts', PostController::class);
Route::post('/posts/{post}/comments', [CommentController::class, 'storeForPost'])->name('posts.comments.store');
Route::post('/submissions/{submission}/comments', [CommentController::class, 'storeForSubmission'])->name('submissions.comments.store');