<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BoxcutController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SucursalController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::resource('users', UserController::class)->middleware('auth:sanctum');
// Route::post('users', [RegisterController::class, 'register'])->middleware('auth:sanctum');
Route::resource('expenses', ExpenseController::class)->middleware('auth:sanctum');
Route::resource('sucursales', SucursalController::class)->middleware('auth:sanctum');
Route::resource('payments', PaymentController::class)->middleware('auth:sanctum');
Route::resource('budgets', BudgetController::class)->middleware('auth:sanctum');
Route::post('boxcuts/register', [BoxcutController::class, 'register'])->middleware('auth:sanctum');
Route::post('budgets/register', [BudgetController::class, 'register'])->middleware('auth:sanctum');
