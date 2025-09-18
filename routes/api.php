<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodoController;

Route::prefix("/todo")
    ->name('todo.')
    ->controller(TodoController::class)
    ->group(function () {
        Route::post('', 'store')->name('store');
        Route::get('report', 'report')->name('report');
        Route::get('chart', 'chart')->name('chart');
    });
