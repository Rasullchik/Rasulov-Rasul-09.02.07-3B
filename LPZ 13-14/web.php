<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', fn () => redirect()->route('items.index'));

// Дополнительные действия со складом
Route::post('/items/clear', [ItemController::class, 'clear'])->name('items.clear');
Route::post('/items/{id}/quantity/{direction}', [ItemController::class, 'changeQuantity'])
    ->where(['id' => '[0-9]+', 'direction' => 'increase|decrease'])->name('items.quantity');
Route::post('/items/{id}/sell', [ItemController::class, 'sell'])->whereNumber('id')->name('items.sell');
Route::post('/items/{id}/duplicate', [ItemController::class, 'duplicate'])->whereNumber('id')->name('items.duplicate');

Route::resource('items', ItemController::class);
