<?php

use App\Http\Controllers\Api\ArticleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ImportExcelController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SpecializationController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api;" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);

    Route::get('/users', [UserController::class, 'index']);//->middleware(['login']);
    Route::get('/users/{id}', [UserController::class, 'show']);//->middleware(['login']);
    Route::post('/users', [UserController::class, 'store']);//->middleware(['login']);
    Route::put('/users/{id}', [UserController::class, 'update']);//->middleware(['login']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);//->middleware(['login']);

    Route::get('/roles', [RoleController::class, 'index']);//->middleware(['login']);
    Route::get('/roles/{id}', [RoleController::class, 'show']);//->middleware(['login']);
    Route::post('/roles', [RoleController::class, 'store']);//->middleware(['login']);
    Route::put('/roles/{id}', [RoleController::class, 'update']);//->middleware(['login']);
    Route::delete('/roles/{id}', [RoleController::class, 'destroy']);//->middleware(['login']);
});


Route::get('/', function () {
    return response()->failed(['Endpoint yang anda minta tidak tersedia']);
});

/**
 * Jika Frontend meminta request endpoint API yang tidak terdaftar
 * maka akan menampilkan HTTP 404
 */
Route::fallback(function () {
    return response()->failed(['Endpoint yang anda minta tidak tersedia']);
});
