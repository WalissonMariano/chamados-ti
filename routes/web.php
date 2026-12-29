<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/',
    fn () => redirect()->route('login')
)->name('index');

Route::middleware('guest')->group(function () {
    Route::get('/login',
        [LoginController::class, 'showLoginForm']
    )->name('login');

    Route::post('/login',
        [LoginController::class, 'login']
    )->middleware('throttle:login');
});

Route::post('/logout',
    [LoginController::class, 'logout']
)->middleware('auth')
->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/menu',
        fn () => view('layouts.menu')
    )->name('menu');

    Route::get('/home',
        [HomeController::class, 'index']
    )->name('home');

    Route::get('/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get('/board',
        [BoardController::class, 'index']
    )->name('board');

    require __DIR__.'/web/tasks.php';
    require __DIR__.'/web/account.php';
    require __DIR__.'/web/settings.php';

    Route::prefix('register')->name('register.')->group(function () {
        require __DIR__.'/web/groups.php';
        require __DIR__.'/web/users.php';
        require __DIR__.'/web/projects.php';
        require __DIR__.'/web/categories.php';
        require __DIR__.'/web/histories.php';
    });
});

Route::fallback(function () {
    return redirect()->route('index');
});
