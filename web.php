<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return redirect('/inventory');
});

Route::get('/inventory', [InventoryController::class, 'index'])
    ->name('inventory');
