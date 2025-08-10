<?php

use App\Http\Controllers\Api\BankStatementController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/import-lead', [DashboardController::class, 'importLead']);
Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
Route::post('/merchant/{id}/upload-bank-statement', [BankStatementController::class, 'store']);
