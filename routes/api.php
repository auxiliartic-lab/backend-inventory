<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\CredentialController;
use App\Http\Controllers\UserController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    Route::get('/companies/{company}/equipment', [EquipmentController::class, 'index']);
    Route::get('/companies/{company}/collaborators', [CollaboratorController::class, 'index']);
    Route::get('/companies/{company}/licenses', [LicenseController::class, 'index']);

    Route::apiResource('equipment', EquipmentController::class);
    Route::patch('collaborators/{collaborator}/toggle-status', [CollaboratorController::class, 'toggleStatus'])->name('collaborators.toggle-status');
    Route::post('collaborators/bulk', [CollaboratorController::class, 'bulk'])->name('collaborators.bulk');
    Route::apiResource('collaborators', CollaboratorController::class);
    Route::apiResource('licenses', LicenseController::class);
    Route::apiResource('maintenance', MaintenanceController::class);
    Route::apiResource('credentials', CredentialController::class);
    Route::apiResource('users', UserController::class);
});
