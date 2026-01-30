<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonthlyIncomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AiPlanController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});




Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/income/create', [MonthlyIncomeController::class, 'create']);
   Route::post('/income/store', [MonthlyIncomeController::class, 'store'])
    ->name('monthly-income.store');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create']);
    Route::post('/categories/store', [CategoryController::class, 'store']);

    Route::get('/expenses/create', [ExpenseController::class, 'create']);
    Route::post('/expenses/store', [ExpenseController::class, 'store']);
    Route::post('/ai/plan', [AiPlanController::class, 'generate'])
    ->name('ai.plan');

});

require __DIR__.'/auth.php';
