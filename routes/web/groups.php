<?php

use App\Http\Controllers\GroupController;
use Illuminate\Support\Facades\Route;

Route::get('/groups',
    [GroupController::class, 'index']
)->name('groups.index');
