<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::controller(ProjectController::class)->group(function () {

    Route::prefix('admin')->middleware('auth:admin')->group(function () {
        Route::get('/catalog/create', 'create')->name('game.create');
        Route::post('/catalog/add', 'store')->name('game.add');
        Route::post('/catalog/{project}/update', 'update')->name('game.update');
        Route::post('/catalog/{project}destroy/', 'destroy')->name('game.destroy');
        Route::get('/catalog/{project}/edit', 'edit')->name('game.edit');
    });

    Route::get('/catalog', 'index')->name('games.index');
    Route::get('/catalog/{project}', 'show')->name('game.show');
    Route::get('/admin/catalog', 'index')->name('admin.index');
});
require __DIR__.'/auth.php';
