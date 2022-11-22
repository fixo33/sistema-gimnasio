<?php

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\TransactionController;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();


Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/', function () {
        return redirect('home');
    });
    Route::middleware('admin')->group(function () {
        Route::view('/users', 'admin.index', ['page' => 'Usuarios'])->name('users');
        Route::view('/sucursales', 'admin.index', ['page' => 'Sucursales'])->name('sucursales');
    });
    Route::view('/expenses', 'admin.index', ['page' => 'Servicio de Egresos'])->name('expenses');
    Route::view('/corte', 'admin.index', ['page' => 'Corte de Caja'])->name('corte');
    Route::view('/reportes', 'admin.index', ['page' => 'Reportes'])->name('reporte');
    Route::view('/payment-list', 'admin.index', ['page' => 'Lista de Pagos'])->name('payments.list');
    Route::view('/payment-record', 'admin.index', ['page' => 'Registro de Pagos'])->name('payments.record');
    Route::view('/presupuesto', 'admin.index', ['page' => 'Presupuesto'])->name('presupuesto');
    Route::get('/report/download', [TransactionController::class, 'export']);
    Route::get('/budget/download/{budget}', [BudgetController::class, 'export']);
});
