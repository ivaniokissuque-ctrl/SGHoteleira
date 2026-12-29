<?php

use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'admin.dashboard.index')
    ->name('dashboard');

Route::prefix('guests')
    ->name('guests.')
    ->controller(GuestController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/create', 'create')->name('create');
        Route::get('/report', 'report')->name('report');
        Route::get('/{guest}', 'show')->name('show');
        Route::get('/{guest}/edit', 'edit')->name('edit');
        Route::put('/{guest}', 'update')->name('update');
        Route::delete('/{guest}', 'destroy')->name('destroy');
    });
