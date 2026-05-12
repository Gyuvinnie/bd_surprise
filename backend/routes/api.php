<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WishController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CountdownController;
use App\Http\Controllers\MusicController;

Route::get('/wishes', [WishController::class, 'index']);
Route::post('/wishes', [WishController::class, 'store']);
Route::delete('/wishes/{id}', [WishController::class, 'destroy']);

Route::get('/gallery', [GalleryController::class, 'index']);
Route::post('/gallery', [GalleryController::class, 'store']);
Route::delete('/gallery/{id}', [GalleryController::class, 'destroy']);

Route::get('/countdown', [CountdownController::class, 'index']);
Route::get('/music', [MusicController::class, 'index']);