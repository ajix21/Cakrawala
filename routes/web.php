<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    MapController, AdminController,
    AksiController, MasterController,
    AlertController, StatsController,
    SosmedController, UserController
};

Route::middleware('auth')->group(function () {

    Route::get('/',      [MapController::class,   'index'])->name('map');
    Route::get('/admin', [AdminController::class, 'index'])->middleware('admin')->name('admin');

    Route::prefix('api')->group(function () {
        Route::get('/aksi',                [AksiController::class,   'index']);
        Route::get('/wilayah',             [MasterController::class, 'indexWilayah']);
        Route::get('/leader',              [MasterController::class, 'indexLeader']);
        Route::get('/leader/profile/{id}', [MasterController::class, 'leaderProfile']);
        Route::get('/alert',               [AlertController::class,  'index']);
        Route::get('/stats',               [StatsController::class,  'index']);
        Route::get('/sosmed',              [SosmedController::class, 'fetch']);
    });

    Route::prefix('api')->middleware('admin')->group(function () {
        Route::post('/aksi',           [AksiController::class,   'store']);
        Route::post('/aksi/bulk',      [AksiController::class,   'bulk']);
        Route::put('/aksi/{id}',       [AksiController::class,   'update']);
        Route::delete('/aksi/{id}',    [AksiController::class,   'destroy']);

        Route::post('/wilayah',        [MasterController::class, 'storeWilayah']);
        Route::put('/wilayah/{id}',    [MasterController::class, 'updateWilayah']);
        Route::delete('/wilayah/{id}', [MasterController::class, 'destroyWilayah']);

        Route::post('/leader',         [MasterController::class, 'storeLeader']);
        Route::put('/leader/{id}',     [MasterController::class, 'updateLeader']);
        Route::delete('/leader/{id}',  [MasterController::class, 'destroyLeader']);

        Route::get('/users',           [UserController::class, 'index']);
        Route::post('/users',          [UserController::class, 'store']);
        Route::put('/users/{id}',      [UserController::class, 'update']);
        Route::delete('/users/{id}',   [UserController::class, 'destroy']);
    });
});

require __DIR__.'/auth.php';
