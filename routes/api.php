<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Routes (Slide 12 & Document 2 Page 9)
|--------------------------------------------------------------------------
*/

// Public Authentication
Route::post('/register', [ApiController::class, 'register']);
Route::post('/login', [ApiController::class, 'login']);

// Public Multi-API Intelligence Endpoints
Route::get('/countries', [ApiController::class, 'getCountries']);
Route::get('/risk', [ApiController::class, 'getRisk']);
Route::get('/ports', [ApiController::class, 'getPorts']);
Route::get('/news', [ApiController::class, 'getNews']);
Route::get('/currency', [ApiController::class, 'getCurrency']);

// Protected API Routes (Sanctum Token Auth)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [ApiController::class, 'logout']);
    Route::get('/user', [ApiController::class, 'user']);

    // Shipments Resource
    Route::get('/shipments', [ApiController::class, 'getShipments']);
    Route::post('/shipments', [ApiController::class, 'createShipment']);
    Route::get('/shipments/{id}', [ApiController::class, 'getShipment']);
    Route::put('/shipments/{id}', [ApiController::class, 'updateShipment']);
    Route::patch('/shipments/{id}', [ApiController::class, 'updateShipment']);
    Route::delete('/shipments/{id}', [ApiController::class, 'deleteShipment']);

    // Tracking Events Sub-resource
    Route::get('/shipments/{id}/tracking', [ApiController::class, 'getTracking']);
    Route::post('/shipments/{id}/tracking', [ApiController::class, 'addTracking']);

    // Exception Sub-resource
    Route::get('/shipments/{id}/exceptions', [ApiController::class, 'getExceptions']);
    Route::post('/shipments/{id}/exceptions', [ApiController::class, 'addException']);
    Route::patch('/exceptions/{id}', [ApiController::class, 'resolveException']);

    // Master Resources
    Route::get('/carriers', [ApiController::class, 'getCarriers']);
    Route::post('/carriers', [ApiController::class, 'createCarrier']);
    Route::get('/locations', [ApiController::class, 'getLocations']);
    Route::post('/locations', [ApiController::class, 'createLocation']);
});
