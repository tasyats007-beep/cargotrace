<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ResourceApiController;
use App\Http\Controllers\Api\ShipmentApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/shipments', [ShipmentApiController::class, 'index']);
    Route::post('/shipments', [ShipmentApiController::class, 'store']);
    Route::get('/shipments/{shipment}', [ShipmentApiController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentApiController::class, 'update']);
    Route::delete('/shipments/{shipment}', [ShipmentApiController::class, 'destroy']);

    Route::get('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'tracking']);
    Route::post('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'storeTracking']);

    Route::get('/carriers', [ResourceApiController::class, 'carriers']);
    Route::post('/carriers', [ResourceApiController::class, 'storeCarrier']);

    Route::get('/locations', [ResourceApiController::class, 'locations']);
    Route::post('/locations', [ResourceApiController::class, 'storeLocation']);

    Route::get('/shipments/{shipment}/exceptions', [ResourceApiController::class, 'exceptions']);
    Route::post('/shipments/{shipment}/exceptions', [ResourceApiController::class, 'storeException']);
    Route::patch('/exceptions/{exception}', [ResourceApiController::class, 'updateException']);
});
