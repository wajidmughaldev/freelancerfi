<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExpensesController;
use App\Http\Middleware\Authenticate;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', [DashboardController::class, 'home'])->name('/');
Route::middleware('guest')->group(function () {
Route::get('forget',[DashboardController::class, 'forget'])->name('forget');
Route::get('login', [DashboardController::class, 'login'])->name('login');
Route::get('register',[DashboardController::class, 'register'])->name('register');
Route::post('login', [UserController::class, 'login'])->name('login.attempt');
Route::post('register',[UserController::class, 'register'])->name('register.attempt');
});
Route::middleware('auth')->group(function () {
    Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('new-income', [DashboardController::class, 'income'])->name('new-income.index');
    Route::post('new-income', [IncomeController::class, 'store'])->name('new-income.store');
    Route::get('log-expense', [DashboardController::class, 'expense'])->name('log-expenses.index');
    Route::post('log-expense', [ExpensesController::class, 'store'])->name('log-expenses.store');
    Route::get('reports', [DashboardController::class, 'reports'])->name('reports.index');
    Route::get('settings', [DashboardController::class, 'settings'])->name('settings.index');
    Route::post('logout', [UserController::class, 'logout'])->name('logout');
});
Route::get('*', [DashboardController::class, 'notFound'])->name('not-found');
