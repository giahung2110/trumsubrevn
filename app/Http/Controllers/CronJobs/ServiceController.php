<?php

namespace App\Http\Controllers\CronJobs;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function cronServiceSubMeta(Request $request) {
        if (settings('maintenance') === 'on') {
            return response()->json([
                'status' => 'TSN_MAINTENANCE',
                'code' => 401,
                'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
            ]);
        }
    
        $client = new Client();
        $response = $client->request("GET", "https://submeta.vn/api/services.php", [
            'timeout' => 5,
            "headers" => [
                'Cookie' => 'Authorization=' . env('APP_TOKEN_API_SUBMETA')
            ]
        ]);
    
        $result = json_decode($response->getBody(), true);
    
        if (isset($result) && $result['code'] === 200) {
            $data = $result['data'];
    
            $objectType = array_column($data, 'objectType');
            $package = array_column($data, 'package');

            $orders = Order::where('orderSource', '=', 'SubMeta')->where('status', '!=', 'Completed')->where('status', '!=', 'Refund')->where('status', '!=', 'Waiting')->where('status', '!=', 'Canceled')->limit(100)->get();

            foreach($orders as $order) {
                if (in_array($order['orderType'], $objectType) && in_array($order['orderPackage'], $package)) {
                    $guzzle = new Client();
                    $listOrder = $guzzle->request("POST", "https://submeta.vn/ajax.php", [
                        "timeout" => 15,
                        "headers" => [
                            'Cookie' => 'Authorization=' . env('APP_TOKEN_API_SUBMETA')
                        ],
                        "form_params" => [
                            "action" => "listOrders",
                            "objectType" => $order['orderType'],
                            "package" => $order['orderPackage'],
                        ]
                    ]);
                    $listTran = json_decode($listOrder->getBody(), true);
                    $orderId = $order['orderId'];
                    $dataFound = null;
    
                    foreach ($listTran['data'] as $orderCode) {
                        if ($orderCode['orderCode'] == $orderId) {
                            $dataFound = $orderCode;
                            break;
                        }
                    }

                    if ($dataFound !== null) {
                        $start = $dataFound['totalStart'] ?? 0;
                        $buff = $dataFound['totalRun'] ?? 0;
                        $status = $dataFound['status'];

                        switch ($status) {
                            case 'active':
                                $order->start = 0;
                                $order->buff = $buff ?? 0;
                                $order->status = "Running";
                                break;
                            case 'success':
                                $order->start = $start ?? 0;
                                $order->buff = $buff ?? 0;
                                $order->status = "Completed";
                                break;
                            case 'pause':
                                $order->start = $start ?? 0;
                                $order->buff = $buff ?? 0;
                                $order->status = "Paused";
                                break;
                            case 'cancel':
                                $order->start = $start ?? 0;
                                $order->buff = $buff ?? 0;
                                $order->status = "Canceled";
                                break;
                            case 'expired':
                                $order->start = $start ?? 0;
                                $order->buff = $buff ?? 0;
                                $order->status = "Pending";
                                break;
                            case 'refund':
                                $quantityDraKe = json_decode($order->extraOrder, true)['quantity'];
                                $objectService = json_decode($order->extraOrder, true)['objectService'];
                                $objectToken = json_decode($order->extraOrder, true)['package'];
                                $objectName = json_decode($order->extraOrder, true)['objectName'];
                                $priceDraKe = $order->price;
                                $buffDraKe = $order->buff;
        
                                if($quantityDraKe > $buffDraKe) {
                                    $refundSoftware = $quantityDraKe - $buffDraKe;
                                } else {
                                    $refundSoftware = $quantityDraKe;
                                }
                                $user = User::where('username', '=', $order->username)->first();
        
                                if($user) {
                                    $totalRefund = ceil($refundSoftware * $priceDraKe);
        
                                    $user->balanced = $user->balanced + $totalRefund;
                                    $user->save();
        
                                    $order->start = $start;
                                    $order->buff = $buff;
                                    $order->status = "Refund";
                                    $order->save();
        
                                    $tranCode = "TSN_RG".rand(100000000, 999999999);
        
                                    $transaction = new Transaction;
                                    $transaction->username = $user->username;
                                    $transaction->tranCode = $tranCode;
                                    $transaction->typeTran = "Refund";
                                    $transaction->remark = "add";
                                    $transaction->firstAmount = $user->balanced;
                                    $transaction->beforeAmount = $totalRefund;
                                    $transaction->afterAmount = $user->balanced + $totalRefund;
                                    $transaction->detail = "Hoàn tiền đơn hàng " . $order->tranCode . " | " . ucwords($objectToken) . " | " . ucwords($objectService) . "[ Máy Chủ " . $objectName . "] | Số Lượng " . number_format($refundSoftware) . ' | Hoàn lại cho bạn số tiền: ' . number_format($totalRefund) . "đ, đã được cộng vào tài khoản của bạn.";
                                    $transaction->ipAddress = $request->ip();
                                    $transaction->created_at = Carbon::now();
                                    $transaction->updated_at = Carbon::now();
                                    $transaction->save();
        
                                    $messageText = '
┏━━━━━━━━━━━━━┓
┣➤ Tài Khoản: ' . $user->username . '
┣➤ Hành Động: Hoàn Tiền
┣➤ Đơn Hàng: ' . ucwords($objectService) . '
┣➤ Dịch Vụ: ' . ucwords($objectToken) . '
┣➤ Mã Đơn: ' . $order->tranCode . '
┣➤ Máy Chủ: ' . $objectName . '
┣➤ Số Lượng: ' . number_format($refundSoftware) . '
┣➤ Thanh Toán: ' . number_format($totalRefund) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
┗━━━━━━━━━━━━━┛
                                                                                        ';
                                    
                                sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                            }
                            break;
                        }
                        $order->save();
                    }
                }      
            }
            return response()->json([
                'code' => 200,
                'message' => 'Cập nhật trạng thái đơn hàng thành công.',
                'status' => 'TSN_SUCCESS',
            ]);   
        }
    }

    public function cronService2MXH(Request $request) {
        if (settings('maintenance') === 'on') {
            return response()->json([
                'status' => 'TSN_MAINTENANCE',
                'code' => 401,
                'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
            ]);
        }

        $orders = Order::where('orderSource', '=', '2MXH')->where('status', '!=', 'Completed')->where('status', '!=', 'Refund')->where('status', '!=', 'Waiting')->where('status', '!=', 'Canceled')->limit(100)->get();

        foreach($orders as $order) {
            $client = new Client();
            $response = $client->request("GET", "https://api.2mxh.com/orders/get-by-id?ids=".$order['orderId']."", [
                'timeout' => 5,
                "headers" => [
                    'Authorization' => 'Bearer ' . env('APP_TOKEN_API_2MXH')
                ]
            ]);
        
            $result = json_decode($response->getBody(), true);

            if(isset($result) && $result['status'] == 200) {
                $start = $result['data'][0]['start_number'];
                $buff = $result['data'][0]['success_count'];
                $status = $result['data'][0]['status'];
                
                switch ($status) {
                    case 'Running':
                        $order->start = 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Running";
                        break;
                    case 'Completed':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Completed";
                        break;
                    case 'Paused':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Paused";
                        break;
                    case 'Canceled':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Canceled";
                        break;
                    case 'Error':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Canceled";
                        break;
                    case 'Refund':
                        $quantityDraKe = json_decode($order->extraOrder, true)['quantity'];
                        $objectService = json_decode($order->extraOrder, true)['objectService'];
                        $objectToken = json_decode($order->extraOrder, true)['package'];
                        $objectName = json_decode($order->extraOrder, true)['objectName'];
                        $priceDraKe = $order->price;
                        $buffDraKe = $order->buff;

                        if($quantityDraKe > $buffDraKe) {
                            $refundSoftware = $quantityDraKe - $buffDraKe;
                        } else {
                            $refundSoftware = $quantityDraKe;
                        }
                        $user = User::where('username', '=', $order->username)->first();

                        if($user) {
                            $totalRefund = ceil($refundSoftware * $priceDraKe);

                            $user->balanced = $user->balanced + $totalRefund;
                            $user->save();

                            $order->start = $start;
                            $order->buff = $buff;
                            $order->status = "Refund";
                            $order->save();

                            $tranCode = "TSN_RG".rand(100000000, 999999999);

                            $transaction = new Transaction;
                            $transaction->username = $user->username;
                            $transaction->tranCode = $tranCode;
                            $transaction->typeTran = "Refund";
                            $transaction->remark = "add";
                            $transaction->firstAmount = $user->balanced;
                            $transaction->beforeAmount = $totalRefund;
                            $transaction->afterAmount = $user->balanced + $totalRefund;
                            $transaction->detail = "Hoàn tiền đơn hàng " . $order->tranCode . " | " . ucwords($objectToken) . " | " . ucwords($objectService) . "[ Máy Chủ " . $objectName . "] | Số Lượng " . number_format($refundSoftware) . ' | Hoàn lại cho bạn số tiền: ' . number_format($totalRefund) . "đ, đã được cộng vào tài khoản của bạn.";
                            $transaction->ipAddress = $request->ip();
                            $transaction->created_at = Carbon::now();
                            $transaction->updated_at = Carbon::now();
                            $transaction->save();

                            $messageText = '
┏━━━━━━━━━━━━━┓
┣➤ Tài Khoản: ' . $user->username . '
┣➤ Hành Động: Hoàn Tiền
┣➤ Đơn Hàng: ' . ucwords($objectService) . '
┣➤ Dịch Vụ: ' . ucwords($objectToken) . '
┣➤ Mã Đơn: ' . $order->tranCode . '
┣➤ Máy Chủ: ' . $objectName . '
┣➤ Số Lượng: ' . number_format($refundSoftware) . '
┣➤ Thanh Toán: ' . number_format($totalRefund) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
┗━━━━━━━━━━━━━┛
                                                                                ';
                            
                        sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                    }
                    break;
                }
                $order->save();
            }
        }
    }

    public function cronServiceSubGiaRe(Request $request) {
        if (settings('maintenance') === 'on') {
            return response()->json([
                'status' => 'TSN_MAINTENANCE',
                'code' => 401,
                'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
            ]);
        }

        $orders = Order::where('orderSource', '=', 'SubGiaRe')->where('status', '!=', 'Completed')->where('status', '!=', 'Refund')->where('status', '!=', 'Waiting')->where('status', '!=', 'Canceled')->limit(100)->get();

        foreach($orders as $order) {
            $client = new Client();
            $response = $client->request("POST", "https://thuycute.hoangvanlinh.vn/api/service/". $order['orderType'] ."/". $order['orderPackage'] ."/list", [
                'timeout' => 5,
                "headers" => [
                    'Api-Token' => env('APP_TOKEN_API_SUBGIARE')
                ],
                "form_params" => [
                    'code_orders' => $order['orderId']
                ]
            ]);
        
            $result = json_decode($response->getBody(), true);
            
            if(isset($result) && $result['status'] === true) {
                $start = $result['data'][0]['start'];
                $buff = $result['data'][0]['buff'];
                $status = $result['data'][0]['status'];
                
                switch ($status) {
                    case 'Active':
                        $order->start = 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Running";
                        break;
                    case 'Success':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Completed";
                        break;
                    case 'Report':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Paused";
                        break;
                    case 'Pause':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Canceled";
                        break;
                    case 'Error':
                        $order->start = $start ?? 0;
                        $order->buff = $buff ?? 0;
                        $order->status = "Canceled";
                        break;
                    case 'Refund':
                        $quantityDraKe = json_decode($order->extraOrder, true)['quantity'];
                        $objectService = json_decode($order->extraOrder, true)['objectService'];
                        $objectToken = json_decode($order->extraOrder, true)['package'];
                        $objectName = json_decode($order->extraOrder, true)['objectName'];
                        $priceDraKe = $order->price;
                        $buffDraKe = $order->buff;

                        if($quantityDraKe > $buffDraKe) {
                            $refundSoftware = $quantityDraKe - $buffDraKe;
                        } else {
                            $refundSoftware = $quantityDraKe;
                        }
                        $user = User::where('username', '=', $order->username)->first();

                        if($user) {
                            $totalRefund = ceil($refundSoftware * $priceDraKe);

                            $user->balanced = $user->balanced + $totalRefund;
                            $user->save();

                            $order->start = $start;
                            $order->buff = $buff;
                            $order->status = "Refund";
                            $order->save();

                            $tranCode = "TSN_RG".rand(100000000, 999999999);

                            $transaction = new Transaction;
                            $transaction->username = $user->username;
                            $transaction->tranCode = $tranCode;
                            $transaction->typeTran = "Refund";
                            $transaction->remark = "add";
                            $transaction->firstAmount = $user->balanced;
                            $transaction->beforeAmount = $totalRefund;
                            $transaction->afterAmount = $user->balanced + $totalRefund;
                            $transaction->detail = "Hoàn tiền đơn hàng " . $order->tranCode . " | " . ucwords($objectToken) . " | " . ucwords($objectService) . "[ Máy Chủ " . $objectName . "] | Số Lượng " . number_format($refundSoftware) . ' | Hoàn lại cho bạn số tiền: ' . number_format($totalRefund) . "đ, đã được cộng vào tài khoản của bạn.";
                            $transaction->ipAddress = $request->ip();
                            $transaction->created_at = Carbon::now();
                            $transaction->updated_at = Carbon::now();
                            $transaction->save();

                            $messageText = '
┏━━━━━━━━━━━━━┓
┣➤ Tài Khoản: ' . $user->username . '
┣➤ Hành Động: Hoàn Tiền
┣➤ Đơn Hàng: ' . ucwords($objectService) . '
┣➤ Dịch Vụ: ' . ucwords($objectToken) . '
┣➤ Mã Đơn: ' . $order->tranCode . '
┣➤ Máy Chủ: ' . $objectName . '
┣➤ Số Lượng: ' . number_format($refundSoftware) . '
┣➤ Thanh Toán: ' . number_format($totalRefund) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
┗━━━━━━━━━━━━━┛
                                                                                ';
                            
                        sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                    }
                    break;
                }
                $order->save();
            }
        }
    }
}