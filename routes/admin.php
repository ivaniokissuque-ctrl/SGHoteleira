<?php

use App\Http\Controllers\GuestController;
use App\Http\Controllers\RoomTypeController;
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

Route::get('room-types/report', [RoomTypeController::class, 'report'])
    ->name('room-types.report');

Route::patch('room-types/{roomType}/toggle-status', [RoomTypeController::class, 'toggleStatus'])
    ->name('room-types.toggle-status');

Route::resource('room-types', RoomTypeController::class);
