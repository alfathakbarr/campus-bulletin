<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Carbon; // optional untuk format waktu
Route::get('/health', function () {
 return response()->json([
 'status' => 'ok',
 'time' => now()->toISOString(),
 ]);
});
use App\Http\Controllers\ClubController;
Route::get('/clubs', [ClubController::class, 'index']);