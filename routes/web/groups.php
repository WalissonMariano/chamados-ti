<?php

use App\Http\Controllers\GroupController;
use Illuminate\Support\Facades\Route;

Route::get('/groups',
    [GroupController::class, 'index']
)->name('groups.index');

Route::get('/groups/create',
    [GroupController::class, 'create']
)->name('groups.create');

Route::post('/groups',
    [GroupController::class, 'store']
)->name('groups.store');

Route::get('/groups/{group}/edit',
    [GroupController::class, 'edit']
)->name('groups.edit');

Route::put('/groups/{group}',
    [GroupController::class, 'update']
)->name('groups.update');
