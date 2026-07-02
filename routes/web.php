<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::post('/comments', [CommentController::class, 'store']);
    Route::get('/posts/create', [PostController::class, 'create']);

    Route::post('/posts', [PostController::class, 'store']);
});

Route::get('/', [PostController::class, 'home']);
Route::get('/category/{id}', [PostController::class, 'category']);
Route::get('/post/{id}', [PostController::class, 'show']);

Route::get('/dashboard', [PostController::class, 'dashboard'])->name('dashboard');

require __DIR__ . '/auth.php';
