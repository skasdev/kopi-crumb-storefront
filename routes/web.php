<?php

use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index']);
Route::get('/admin', [StorefrontController::class, 'admin']);
Route::post('/admin/login', [StorefrontController::class, 'login']);
Route::post('/admin/logout', [StorefrontController::class, 'logout']);
Route::post('/admin/settings', [StorefrontController::class, 'updateSettings']);
Route::post('/admin/items', [StorefrontController::class, 'storeItem']);
Route::post('/admin/items/{item}', [StorefrontController::class, 'updateItem']);
Route::delete('/admin/items/{item}', [StorefrontController::class, 'destroyItem']);