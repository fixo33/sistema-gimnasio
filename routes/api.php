<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BoxcutController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentRecordController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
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

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::resource('/users', UserController::class);
    Route::resource('/expenses', ExpenseController::class);
    Route::resource('/sucursales', SucursalController::class);
    Route::resource('/payment-list', PaymentController::class);
    Route::resource('/payment-record', PaymentRecordController::class);
    Route::resource('/budgets', BudgetController::class);
    Route::get('/boxcuts', [BoxcutController::class, 'index']);
    Route::delete('/boxcuts/{boxcut}', [BoxcutController::class, 'destroy']);
    Route::post('/boxcuts/register', [BoxcutController::class, 'register']);
    Route::post('/boxcuts/update/{boxcut}', [BoxcutController::class, 'update']);
    Route::post('/boxcuts/savefile', [BoxcutController::class, 'saveFiles']);
    // Route::resource('/transactions', TransactionController::class);
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions/files', [TransactionController::class, 'handleFiles']);
});

