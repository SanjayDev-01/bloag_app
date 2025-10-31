<?php

use App\Http\Controllers\frontend\blogcontroller;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
})->name('index');

   



Route::get('/blog',[blogcontroller::class, 'index'])->name('blog');
Route::get('/contact', function () {
    return view('frontend.contact');
})->name('contact');


Route::post('/contact/send', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
     Route::get('/posts',[PostController::class, 'index'])->name('posts.index');
 Route::get('/posts/create',[PostController::class, 'create'
])->name('posts.create');
 Route::post('/posts/store',[PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{post}/edit',[PostController::class, 'edit'])->name('posts.edit');
 Route::put('/posts/{post}',[PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}',[PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
