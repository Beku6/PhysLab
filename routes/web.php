<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UploadController;

Route::get('/', [TopicController::class, 'index'])->name('home');

Route::get('/topic/{slug}', [TopicController::class, 'show'])->name('topic.show');

Route::get('/topic/{topic}/{page}', [PageController::class, 'show'])->name('page.show');

// upload JSON (simple auth: middleware 'auth' can be added later)
Route::get('/upload', [UploadController::class, 'create'])->name('upload.create');
Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
