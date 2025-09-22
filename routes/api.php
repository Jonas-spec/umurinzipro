<?php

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

use App\Http\Controllers\HistoryClientController;

Route::middleware(['auth:api'])->group(function () {
    Route::get('/client/{id}/repairs', [HistoryClientController::class, 'repairsJson']);
    Route::get('/client/{id}/purchases', [HistoryClientController::class, 'purchasesJson']);
    Route::get('/client/{id}/bookings', [HistoryClientController::class, 'bookingsJson']);
    Route::get('/client/{id}/payments', [HistoryClientController::class, 'paymentsJson']);
    Route::post('/client/{id}/notifications/read', [HistoryClientController::class, 'notificationsMarkRead']);
});
