<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DrawController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\Api\FrontendIntegrationController;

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

// Public routes

Route::prefix('auth/')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::get('/draws/public', [DrawController::class, 'index']);
Route::get('/results/public', [ResultController::class, 'publicResults']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Draw routes
    Route::get('/draws', [DrawController::class, 'index']);
    Route::get('/draws/{draw}', [DrawController::class, 'show']);

    // Ticket routes
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);

    // Result routes
    Route::get('/results', [ResultController::class, 'index']);
    Route::get('/results/draw/{draw}', [ResultController::class, 'drawResult']);
    Route::get('/results/ticket/{ticket}', [ResultController::class, 'ticketResult']);

    // Wallet routes
    Route::get('/wallet', [WalletController::class, 'show']);
    Route::post('/wallet/deposit', [WalletController::class, 'deposit']);
    Route::get('/transactions', [WalletController::class, 'transactions']);
    Route::get('/wallet/statistics', [WalletController::class, 'statistics']);
});

// Admin routes (would normally have additional middleware for admin role)
Route::middleware('auth:sanctum')
    ->prefix('admin')
    ->group(function () {
        Route::post('/draws', [DrawController::class, 'store']);
        Route::put('/draws/{draw}', [DrawController::class, 'update']);
        Route::post('/draws/{draw}/complete', [DrawController::class, 'complete']);
    });

// Frontend integration routes
Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/register', [FrontendIntegrationController::class, 'register']);
    Route::post('/login', [FrontendIntegrationController::class, 'login']);
    Route::get('/draws', [FrontendIntegrationController::class, 'getActiveDraws']);
    Route::get('/draws/{draw}', [FrontendIntegrationController::class, 'getDrawDetails']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/tickets', [FrontendIntegrationController::class, 'getTickets']);
        Route::post('/tickets', [FrontendIntegrationController::class, 'buyTicket']);
        Route::get('/results', [FrontendIntegrationController::class, 'getUserResults']);
        Route::get('/wallet', [FrontendIntegrationController::class, 'getWalletInfo']);
        Route::post('/wallet/deposit', [FrontendIntegrationController::class, 'depositFunds']);
    });
});
