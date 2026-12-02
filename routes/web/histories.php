<?php

use App\Http\Controllers\HistoryController;
use Illuminate\Support\Facades\Route;

Route::get('/histories',
    [HistoryController::class, 'index']
)->name('histories.index');
