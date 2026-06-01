<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Admin\ReleveController;
use App\Http\Controllers\Api\Admin\MouvementController;
use App\Http\Controllers\Api\Admin\MaterielController;
use App\Http\Controllers\Api\Admin\CommandeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->prefix('admin')->name('api.admin.')->group(function () {
    Route::apiResource('releves', ReleveController::class)->parameters(['releves' => 'releve']);
    Route::apiResource('mouvements', MouvementController::class);
    Route::apiResource('materiels', MaterielController::class);
    Route::apiResource('commandes', CommandeController::class);
});
