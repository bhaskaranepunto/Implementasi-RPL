<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\InventoryController;

/*
|--------------------------------------------------------------------------
| SmartCafe API Routes
|--------------------------------------------------------------------------
*/

// ===== AUTH (publik, tidak perlu token) =====
Route::post('/login',  [AuthController::class, 'login']);

// ===== ROUTES YANG BUTUH AUTENTIKASI =====
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Menu (owner: CRUD penuh | kasir: read only)
    Route::get('/menus',           [MenuController::class, 'index']);
    Route::post('/menus',          [MenuController::class, 'store']);
    Route::get('/menus/{id}',      [MenuController::class, 'show']);
    Route::put('/menus/{id}',      [MenuController::class, 'update']);
    Route::delete('/menus/{id}',   [MenuController::class, 'destroy']);

    // Employees
    Route::get('/employees',           [EmployeeController::class, 'index']);
    Route::post('/employees',          [EmployeeController::class, 'store']);
    Route::put('/employees/{id}',      [EmployeeController::class, 'update']);
    Route::delete('/employees/{id}',   [EmployeeController::class, 'destroy']);

    // Inventories (gudang & owner)
    Route::get('/inventories',         [InventoryController::class, 'index']);
    Route::post('/inventories',        [InventoryController::class, 'store']);
    Route::put('/inventories/{id}',    [InventoryController::class, 'update']);
    Route::delete('/inventories/{id}', [InventoryController::class, 'destroy']);

    // Transactions (kasir)
    Route::get('/transactions',    [TransactionController::class, 'index']);
    Route::post('/transactions',   [TransactionController::class, 'store']);

    // Dashboard stats (owner)
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Attendance (karyawan)
    Route::get('/attendance/today',        [AttendanceController::class, 'today']);
    Route::post('/attendance/check-in',    [AttendanceController::class, 'checkIn']);
    Route::post('/attendance/check-out',   [AttendanceController::class, 'checkOut']);
    Route::get('/attendance/history',      [AttendanceController::class, 'history']);
    Route::post('/attendance/rating',      [AttendanceController::class, 'submitRating']);
});
