<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\EditorController;
use App\Http\Middleware\BlogAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/posts/{post}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/posts/{post}/comments', [BlogController::class, 'comment'])->name('blog.comment');

Route::prefix('editor')->name('editor.')->middleware(BlogAdmin::class)->scopeBindings()->group(function () {
    Route::resource('posts', EditorController::class)->except('show');
    Route::post('/posts/{post}/publish', [EditorController::class, 'publish'])->name('posts.publish');
    Route::post('/posts/{post}/unpublish', [EditorController::class, 'unpublish'])->name('posts.unpublish');
    Route::patch('/posts/{post}/comments/{comment}', [EditorController::class, 'moderate'])->name('comments.moderate');
});
