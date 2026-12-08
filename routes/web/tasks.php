<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskNoteController;
use Illuminate\Support\Facades\Route;

Route::get('/tasks',
    [TaskController::class, 'index']
)->name('tasks.index');

Route::get('/tasks/create',
    [TaskController::class, 'create']
)->name('tasks.create');

Route::post('/tasks',
    [TaskController::class, 'store']
)->name('tasks.store');

Route::get('/tasks/{task}/edit',
    [TaskController::class, 'edit']
)->name('tasks.edit');

Route::put('/tasks/{task}',
    [TaskController::class, 'update']
)->name('tasks.update');

Route::put('/tasks/{task}/status',
    [TaskController::class, 'updateStatus']
)->name('tasks.status');

Route::delete('/tasks/{task}',
    [TaskController::class, 'destroy']
)->name('tasks.destroy');

Route::get('/tasks/{task}/notes',
    [TaskNoteController::class, 'notes']
)->name('tasks.notes');

Route::post('/tasks/{task}/notes',
    [TaskNoteController::class, 'storeNote']
)->name('tasks.storeNote');

Route::put('/tasks/{task}/notes',
    [TaskNoteController::class, 'update']
)->name('tasks.notes.update');

Route::delete('/tasks/{task}/notes/{note}',
    [TaskNoteController::class, 'destroyNote']
)->name('tasks.destroyNote');
