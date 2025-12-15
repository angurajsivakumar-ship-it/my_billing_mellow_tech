<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::post('/register', array(AuthController::class, 'register'));

Route::middleware('auth:sanctum')->prefix('analytics')->name('analytics.')->group(function () {
    Route::get('/high-variety-customers', [AnalyticsController::class, 'highVarietyCustomers']);
    Route::get('/stock-forecast', [AnalyticsController::class, 'stockForecast']);
    Route::get('/repeat-customers', [AnalyticsController::class, 'repeatCustomers']);
    Route::get('/high-demand-orders', [AnalyticsController::class, 'highDemandOrders']);
});

