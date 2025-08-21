<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimeController;

//Route::get('/user', function (Request $request) {
    //return $request->user();
//})->middleware('auth:sanctum');

Route::get('/animes', [AnimeController::class, 'index']);
Route::post('/animes', [AnimeController::class, 'store']);
Route::patch('/animes/{id}', [AnimeController::class, 'update']);
Route::delete('/animes/{id}', [AnimeController::class, 'destroy']); 

Route::get('/animes/{id}', [AnimeController::class, 'show']);
