<?php

use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\DepositController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\ServiceController;
use Illuminate\Support\Facades\Route;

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

Route::middleware('guest')->group(function () {
    Route::match(['get', 'post'], 'auth/register', [AuthController::class, 'progressRegister'])->name('auth.register');
    Route::match(['get', 'post'], 'auth/login', [AuthController::class, 'progressLogin'])->name('auth.login');
});
Route::get('/', function() {
    return view('Frontend.Landing');  
});

Route::middleware('auth')->group(function () {
    Route::get('logout', [AuthController::class, 'progressLogout'])->name('logout');
    Route::get('/home', [IndexController::class, 'progressIndex'])->name('index');
    Route::get('account', [AccountController::class, 'progressAccount'])->name('account');
    Route::post('change-password', [AccountController::class, 'progressChangePassword'])->name('change-password');
    Route::post('update-telegram', [AccountController::class, 'progressUpdateTelegram'])->name('update-telegram');
    Route::post('generator-token', [AccountController::class, 'progressGeneratorToken'])->name('generator-token');
    Route::get('services', [ServiceController::class, 'progressServices'])->name('services');
    Route::get('payment', [DepositController::class, 'progressPayment'])->name('payment');
    Route::get('statistic', [AccountController::class, 'progressStatistic'])->name('statistic');
    Route::get('progress', [AccountController::class, 'progressProgress'])->name('progress');
    Route::get('service/{service}/{package}', [ServiceController::class, 'progressOrder'])->name('service.media.package');
    Route::post('send-card', [DepositController::class, 'progressSendCard'])->name('send-card');
});