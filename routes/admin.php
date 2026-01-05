<?php

use App\Http\Controllers\Backend\ConfigController;
use App\Http\Controllers\Backend\IndexController;
use App\Http\Controllers\Backend\NoticeController;
use App\Http\Controllers\Backend\PaymentController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\UserController;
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

Route::middleware('admin')->group(function () {
    Route::get('adminRemote/dashboard', [IndexController::class, 'progressAdmin'])->name('adminRemote.dashboard');
    Route::get('adminRemote/price/service', [IndexController::class, 'progressPrice'])->name('adminRemote.price.service');
    Route::match(['get', 'post'], 'adminRemote/user/{page}', [UserController::class, 'progressUser'])->name('adminRemote.user.page');
    Route::match(['get', 'post'], 'adminRemote/menu/{page}', [ServiceController::class, 'progressMenu'])->name('adminRemote.menu.page');
    Route::match(['get', 'post'], 'adminRemote/report/{page}', [ReportController::class, 'progressReport'])->name('adminRemote.report.page');
    Route::put('adminRemote/report/purchase/{id}', [ReportController::class, 'progressOrder']);
    Route::match(['get', 'post'], 'adminRemote/notify/{page}', [NoticeController::class, 'progressNotify'])->name('adminRemote.notify.page');
    Route::match(['get', 'post'], 'adminRemote/payment/{page}', [PaymentController::class, 'progressPayment'])->name('adminRemote.payment.page');
    Route::match(['get', 'post'], 'adminRemote/setting/{page}', [ConfigController::class, 'progressConfig'])->name('adminRemote.setting.page');
});