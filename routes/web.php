<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/dashboard');

Route::prefix('admin')
    ->name('admin.')
    ->group(base_path('routes/admin.php'));
