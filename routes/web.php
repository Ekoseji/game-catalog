<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::controller(ProjectController::class)->group(function () {

    Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
        Route::get('/catalog/create', [ProjectController::class, 'create'])->name('game.create');
        Route::post('/catalog/add', [ProjectController::class, 'store'])->name('game.add');
        Route::post('/catalog/{project}/update', [ProjectController::class, 'update'])->name('game.update');
        Route::post('/catalog/{project}/destroy', [ProjectController::class, 'destroy'])->name('game.destroy');
        Route::get('/catalog/{project}/edit', [ProjectController::class, 'edit'])->name('game.edit');
    });

    Route::get('/catalog', 'index')->name('games.index');
    Route::get('/catalog/{project}', 'show')->name('game.show');
});
require __DIR__.'/auth.php';
