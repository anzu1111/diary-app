<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\PostController;

Route::middleware('guest')->group(function () {
    Route::get('/auth/login', function () {
        return view('pages.auth.login');
    })->name('login');

    Route::post('/auth/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/auth/registration', function () {
        return view('pages.auth.registration');
    })->name('registration');

    Route::post('/auth/registration', [RegisteredUserController::class, 'store'])
        ->name('registeration');
});

Route::get('/home', [PostController::class, 'index']) 
    ->middleware('auth')
    ->name('home');

Route::get('/calendar', [CalendarController::class, 'index'])
    ->name('calendar');


Route::get('/create', function () {
    return view('pages.post.create');
})->name('post.create');

Route::get('/emotion', function () {
    return view('pages.post.emotion');
})->name('post.emotion');

Route::get('/tags', function () {
    return view('pages.post.tags');
})->name('post.tags');

Route::get('/mypage', function () {
    return view('pages.profile');
})->name('mypage');



Route::get('/detail/{id}', function ($id) {
    return view('pages.detail');
})->name('detail');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
