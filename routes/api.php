<?php

use App\Http\Controllers\Application\LibraryController;
use App\Http\Controllers\Application\ApiOrderController;
use App\Http\Controllers\CronJobs\PaymentController;
use App\Http\Controllers\CronJobs\PriceController;
use App\Http\Controllers\CronJobs\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('v2/service/orders', [ApiOrderController::class, 'createOrder'])->name("v2.service.orders");
Route::post('v2/service/refunds', [ApiOrderController::class, 'createRefunds'])->name("v2.service.refunds");
Route::post('v2/service/cancels', [ApiOrderController::class, 'createCancels'])->name("v2.service.cancels");
Route::post('v2/service/warranty', [ApiOrderController::class, 'createWarranty'])->name("v2.service.warranty");

Route::get('find-id-from-path', [LibraryController::class, 'findIDfromPath'])->name('api.find-id-from-path');

Route::get('v2/auto/service/submeta/status', [ServiceController::class, 'cronServiceSubMeta']);
Route::get('v2/auto/service/2mxh/status', [ServiceController::class, 'cronService2MXH']);
Route::get('v2/auto/service/subgiare/status', [ServiceController::class, 'cronServiceSubGiaRe']);

Route::get('v2/auto/service/submeta/price', [PriceController::class, 'cronPrice']);
Route::get('v2/auto/recharge/banking/update', [PaymentController::class, 'cronRecharge']);
Route::get('v2/auto/recharge/card/update', [PaymentController::class, 'cronCard']);