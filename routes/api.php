<?php

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\EmployeeDashboardController;
use App\Http\Controllers\Api\ReferralPointRuleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;





/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/employee/summary', [EmployeeController::class, 'summary']);
});

Route::prefix('admin/point-rules')->middleware(['auth:sanctum', 'is_admin'])->group(function () {
        Route::get('/', [ReferralPointRuleController::class, 'index']);
        Route::post('/', [ReferralPointRuleController::class, 'store']);
        Route::get('{id}', [ReferralPointRuleController::class, 'show']);
        Route::put('{id}', [ReferralPointRuleController::class, 'update']);
        Route::delete('{id}', [ReferralPointRuleController::class, 'destroy']);
});

Route::prefix('admin/dashboard')->middleware(['auth:sanctum', 'is_admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index']);
        Route::get('referral-tree/{customerId}', [AdminDashboardController::class, 'referralTree']);
    });

Route::prefix('employee/dashboard')->middleware(['auth:sanctum'])->group(function () {
        Route::get('/', [EmployeeDashboardController::class, 'index']);
    });
