<?php

use App\Http\Controllers\API\VehicleController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\RentOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Vehicle API Routes
Route::apiResource('vehicles', VehicleController::class);

// Customer API Routes
Route::apiResource('customers', CustomerController::class);

// Rent Order API Routes
Route::apiResource('rent-orders', RentOrderController::class);
Route::post('/rent-orders/{rentOrder}/confirm', [RentOrderController::class, 'confirm']);
Route::post('/rent-orders/{rentOrder}/complete', [RentOrderController::class, 'complete']);
