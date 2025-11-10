<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rute Publik (Register & Login) [cite: 21, 23]
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute Terproteksi (Butuh Token)
// Ini memenuhi syarat: Create, Read, Update, Delete (dengan token/ harus login) [cite: 25, 27, 29, 30]
Route::middleware('auth:sanctum')->group(function () {

    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rute CRUD Produk 
    // Ini akan otomatis membuat:
    // GET /products -> index()
    // POST /products -> store()
    // GET /products/{id} -> show()
    // PATCH /products/{id} -> update() (Soal minta PATCH, tapi PUT juga sering dipakai)
    // DELETE /products/{id} -> destroy()
    Route::apiResource('/products', ProductController::class);
});