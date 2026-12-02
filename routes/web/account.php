<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/account', 
    [UserController::class, 'show']
)->name('account.index');
