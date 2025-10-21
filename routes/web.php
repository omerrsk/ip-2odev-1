<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BasvuruController;
use App\Http\Controllers\HomeController;

Route::get("/", [HomeController::class,"index"]);
Route::get('/basvuru', [BasvuruController::class, 'index']);
Route::post('/basvuru', [BasvuruController::class, 'store']);
