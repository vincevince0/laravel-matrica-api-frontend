<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VignetteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/vignettes', [VignetteController::class, 'index']);
//Route::post('/vignettes', [VignetteController::class, 'store'])->middleware('auth:sanctum');
//Route::patch('/vignettes/{id}', [VignetteController::class, 'update'])->middleware('auth:sanctum');
//Route::delete('/vignettes/{id}', [VignetteController::class, 'destroy'])->middleware('auth:sanctum');

Route::post('/vignettes', [VignetteController::class, 'store']);
Route::patch('/vignettes/{id}', [VignetteController::class, 'update']);
Route::delete('/vignettes/{id}', [VignetteController::class, 'destroy']);