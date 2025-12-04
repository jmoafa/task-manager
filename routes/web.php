<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('tasks', TaskController::class);
    Route::get('trash', [TaskController::class, 'trash'])->name('tasks.trash');
    Route::post('trash/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    Route::delete('trash/{id}/force', [TaskController::class, 'forceDelete'])->name('tasks.force');
});

require __DIR__.'/auth.php';
