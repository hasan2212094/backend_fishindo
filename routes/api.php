<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IkanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FishindoController;
use App\Http\Controllers\JenisikanController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:admin')->get('/admin', function () {
        return response()->json(['message' => 'Welcome, Admin']);
    });

    Route::middleware('role:user')->get('/user', function () {
        return response()->json(['message' => 'Welcome, User']);
    });
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::get('/roles', [UserController::class, 'role_list']);

    Route::get('/fishindo/export', [FishindoController::class, 'exportReport']);
    Route::post('/fishindo', [FishindoController::class, 'store']);
    Route::get('/fishindo', [FishindoController::class, 'index']);
    Route::put('/fishindo/{id}', [FishindoController::class, 'update']);
    Route::get('/fishindo/{id}', [FishindoController::class, 'show']);
    Route::get('/fishindodelete', [FishindoController::class, 'indexdelete']); // ambil semua
    Route::delete('/fishindo/{fishindo}', [FishindoController::class, 'destroy']); // hapus sementara
    Route::put('/fishindo/restore/{id}', [FishindoController::class, 'restore']); //kembalikan data yang hilang
    Route::delete('/fishindo/force-delete/{id}', [FishindoController::class, 'forceDelete']); //hapus permanet
    Route::get('/jenisikan', [FishindoController::class, 'jenisikan_list']);

    Route::get('/jenisikan', [JenisikanController::class, 'index']);
    Route::post('/jenisikan', [JenisikanController::class, 'store']);
    Route::get('/jenisikan/{id}', [JenisikanController::class, 'show']);
    Route::put('/jenisikan/{id}', [JenisikanController::class, 'update']);
    Route::delete('/jenisikan/{id}',[JenisikanController::class, 'destroy']);
    Route::get('/ikan', [JenisikanController::class, 'ikan_list']);

    Route::get('/ikan', [IkanController::class, 'index']);
    Route::post('/ikan', [IkanController::class, 'store']);
    Route::get('/ikan/{id}', [IkanController::class, 'show']);
    Route::put('/ikan/{id}', [IkanController::class, 'update']);
    Route::delete('/ikan/{id}',[IkanController::class, 'destroy']);

});
