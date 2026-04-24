<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PpidController;
use App\Http\Controllers\Api\KelompokEdukasiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


// AUTH
// Route::post('/login', [AuthController::class, 'login']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/me', [AuthController::class, 'me']);
//     Route::post('/logout', [AuthController::class, 'logout']);
// });

// Route::prefix('ppid')->group(function () {
//     Route::get('/', [PpidController::class, 'index']);       // list + search
//     Route::get('/{id}', [PpidController::class, 'show']);    // detail
//     Route::post('/', [PpidController::class, 'store']);      // create
//     Route::put('/{id}', [PpidController::class, 'update']);  // update
//     Route::delete('/{id}', [PpidController::class, 'destroy']); // delete
// });

//     Route::prefix('kelompok-edukasi')->group(function () {
//         Route::get('/', [KelompokEdukasiController::class, 'index']);
//         Route::get('/{id}', [KelompokEdukasiController::class, 'show']);
//         Route::post('/', [KelompokEdukasiController::class, 'store']);
//         Route::put('/{id}', [KelompokEdukasiController::class, 'update']);
//         Route::delete('/{id}', [KelompokEdukasiController::class, 'destroy']);
//     });

Route::prefix('v1')->group(function () {

    // ======================
    // AUTH (PUBLIC)
    // ======================
    Route::post('/login', [AuthController::class, 'login']);

    // ======================
    // AUTH (PROTECTED)
    // ======================
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // ======================
        // PPID
        // ======================
        Route::prefix('ppid')->group(function () {
            Route::get('/', [PpidController::class, 'index']);       // list + search
            Route::get('/{id}', [PpidController::class, 'show']);    // detail
            Route::post('/', [PpidController::class, 'store']);      // create
            Route::put('/{id}', [PpidController::class, 'update']);  // update
            Route::delete('/{id}', [PpidController::class, 'destroy']); // delete
        });

        // ======================
        // KELOMPOK EDUKASI
        // ======================
        Route::apiResource('kelompok-edukasi', KelompokEdukasiController::class);
    });
});
