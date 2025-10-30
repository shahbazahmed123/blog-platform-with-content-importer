<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $posts = \App\Models\BlogPost::published()->orderBy('created_at', 'desc')->take(10)->get();
    return view('welcome', compact('posts'));
})->name('home');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/create', [AdminController::class, 'create'])->name('create');
    Route::post('/', [AdminController::class, 'store'])->name('store');
    Route::get('/{post}', [AdminController::class, 'show'])->name('show');
    Route::get('/{post}/edit', [AdminController::class, 'edit'])->name('edit');
    Route::put('/{post}', [AdminController::class, 'update'])->name('update');
    Route::delete('/{post}', [AdminController::class, 'destroy'])->name('destroy');
    Route::post('/import', [AdminController::class, 'import'])->name('import');
});
