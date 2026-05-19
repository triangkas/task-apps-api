<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::middleware('bearer.token')->group(function () {
    Route::prefix('task')->name('task.')->group(function () {
        Route::post('{id}/status', [TaskController::class, 'status'])->name('status');
        Route::resource('/', TaskController::class)->parameters(['' => 'id'])->except(['create', 'edit']);
    });
});