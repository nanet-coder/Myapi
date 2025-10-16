<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;

Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/{id}/items', [MenuController::class, 'items']);

use App\Models\Item;

Route::get('/items', function () {
    return Item::all();
});


use App\Http\Controllers\ItemController;

Route::get('/items', [ItemController::class, 'index']);
Route::post('/items', [ItemController::class, 'store']);
Route::put('/items/{id}', [ItemController::class, 'update']);
Route::delete('/items/{id}', [ItemController::class, 'destroy']);
