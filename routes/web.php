<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController; // Pastikan baris ini ada!

// Arahkan rute '/' langsung ke fungsi index di MovieController
Route::get('/', [MovieController::class, 'index']);
Route::get('/movie/{id}', [MovieController::class, 'show']);