<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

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
Route::get('/login', [DashboardController::class, 'login'])->name('login');
Route::get('/forget',[DashboardController::class, 'forget'])->name('forget');
Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
Route::get('/new-income', [DashboardController::class, 'income'])->name('new-income.index');
Route::get('/log-expense', [DashboardController::class, 'expense'])->name('log-expenses.index');
Route::get('/reports', [DashboardController::class, 'reports'])->name('reports.index');
Route::get('/settings', [DashboardController::class, 'settings'])->name('settings.index');
Route::get('register-page',[DashboardController::class, 'register'])->name('register-page');
Route::POST('register',[UserController::class, 'register'])->name('register');
Route::get('*', [DashboardController::class, 'notFound'])->name('not-found');