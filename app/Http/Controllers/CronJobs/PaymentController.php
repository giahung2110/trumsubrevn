<?php

namespace App\Http\Controllers\CronJobs;

use App\Http\Controllers\Controller;
use App\Models\Banking;
use App\Models\Card;
use App\Models\Gateway;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function cronRecharge(Request $request) {
        if(settings('maintenance') === 'on') {
            return response()->json([
                'status' => 'TSN_MAINTENANCE',
                'code' => 401,
                'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
            ]); 
        }
        if(empty($request->bankCode)) {
            return response()->json([
                'code' => 400,
                'message' => 'Vui lòng điền mã ngân hàng cần lấy lịch sử.',
                'status' => 'TSN_REQUEST_ERROR',
            ]);
        }
        $payment = Gateway::where('bankCode', '=', $request->bankCode)->first();
        if(!$payment) {
            return response()->json([
                'code' => 400,
                'message' => 'Mã ngân hàng không được hỗ trợ.',
                'status' => 'TSN_BANK_RETRY',
            ]);
        }
        if($request->bankCode === 'momo') {
            if($payment->status === 'off') {
                return response()->json([
                    'code' => 400,
                    'message' => 'Cổng thanh toán đang được bảo trì.',
                    'status' => 'TSN_PAYMENT_MAINTENANCE',
                ]);
            }
            $curlMomo = json_decode(Http::get("https://api.sieuthicode.net/historyapimomo/" . $payment->token . ""), true);
            $codeId = str_replace('{id}', '', settings('commentRecharge'));

            foreach($curlMomo['momoMsg']['tranList'] as $transaction) {
                $partnerId      = $transaction['partnerId'];               // SỐ ĐIỆN THOẠI CHUYỂN
                $partnerName    = $transaction['partnerName'];             // TÊN CHỦ VÍ
                $comment        = $transaction['comment'];                 // NỘI DUNG CHUYỂN TIỀN
                $tranId         = $transaction['tranId'];                  // MÃ GIAO DỊCH
                $amount         = $transaction['amount'];                  // SỐ TIỀN CHUYỂN
                $comment        = strtolower($comment);
                $biller         = strpos($comment, $codeId);

                if($amount >= $payment->minCharge - 1) {
                    if ($biller !== false) {
                        $ch1 = explode($codeId, $comment);
                        $ch1 = strtolower($ch1[1]);
                        $ch1 = str_replace("\n", "", $ch1);
                        $ch2 = explode('.', $ch1);
                        $ch1 = $ch2[0];
                        $ch2 = explode(' ', $ch1);
                        $id = $ch2[0];

                        $user = User::find($id);

                        if($user) {
                            $checkTran = Banking::where('tranId', $tranId)->first();
                            $startReward    = Carbon::createFromFormat('Y-m-d', settings('startPromotion'));
                            $stopsReward    = Carbon::createFromFormat('Y-m-d', settings('endPromotion'));
                            $timeDate       = Carbon::now();

                            if($timeDate->between($startReward, $stopsReward)) {
                                $reward = $amount * settings('percentPromotion') / 100;
                            } else {
                                $reward = 0;
                            }

                            if(!$checkTran) {
                                $banking = new Banking;
                                $banking->username = $user->username;
                                $banking->remark = "Momo";
                                $banking->tranId = $tranId;
                                $banking->sender = $partnerId . "/" . $partnerName;
                                $banking->amount = $amount;
                                 $banking->received = $amount + $reward;
                                $banking->comment = $comment;
                                $banking->extras = json_encode($transaction);
                                $banking->created_at = Carbon::now();
                                $banking->updated_at = Carbon::now();
                                $banking->save();

                                $tranCode = "TSN_DF".rand(100000000, 999999999);

                                $transaction = new Transaction;
                                $transaction->username = $user->username;
                                $transaction->tranCode = $tranCode;
                                $transaction->typeTran = "Deposit";
                                $transaction->remark = "add";
                                $transaction->firstAmount = $user->balanced;
                                $transaction->beforeAmount = $amount + $reward;
                                $transaction->afterAmount = $user->balanced + $amount + $reward;
                                $transaction->detail = "Nạp tiền thành công từ cổng nạp Momo, được cộng vào tài khoản " . number_format($amount + $reward) . "đ.";
                                $transaction->ipAddress = $request->ip();
                                $transaction->created_at = Carbon::now();
                                $transaction->updated_at = Carbon::now();
                                $transaction->save();

                                $user->balanced = $user->balanced + $amount + $reward;
                                $user->deposited = $user->deposited + $amount + $reward;
                                $user->save();
                                
                                                                $messageText = '

┣➤ Tài Khoản: ' . $user->username . '
┣➤ Hành Động: NCổng Momo số tiền '. number_format($amount) .'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                            }
                        }
                    }
                }
            }
        }

        if($request->bankCode === 'mb') {
            $curlMb = json_decode(Http::get("https://api.sieuthicode.net/historyapimbbank/" . $payment->token . ""), true);
            $codeId = strtolower(str_replace('{id}', '', settings('commentRecharge')));

            foreach($curlMb['TranList'] as $transaction) {
                $comment        = $transaction['description'];             // NỘI DUNG CHUYỂN TIỀN
                $tranId         = $transaction['tranId'];                  // MÃ GIAO DỊCH
                $amount         = $transaction['creditAmount'];            // SỐ TIỀN CHUYỂN
                $tranId         = str_replace(' - ', '', $tranId);
                $comment        = strtolower($comment);
                $biller         = strpos($comment, $codeId);

                if($amount >= $payment->minCharge - 1) {
                    if ($biller !== false) {
                        $ch1 = explode($codeId, $comment);
                        $ch1 = strtolower($ch1[1]);
                        $ch1 = str_replace("\n", "", $ch1);
                        $ch2 = explode('.', $ch1);
                        $ch1 = $ch2[0];
                        $ch2 = explode(' ', $ch1);
                        $id = $ch2[0];

                        $user = User::find($id);
            
                        if($user) {
                            $checkTran      = Banking::where('tranId', $tranId)->first();
                            $startReward    = Carbon::createFromFormat('Y-m-d', settings('startPromotion'));
                            $stopsReward    = Carbon::createFromFormat('Y-m-d', settings('endPromotion'));
                            $timeDate       = Carbon::now();

                            if($timeDate->between($startReward, $stopsReward)) {
                                $reward = $amount * settings('percentPromotion') / 100;
                            } else {
                                $reward = 0;
                            }

                            if(!$checkTran) {
                                $banking = new Banking;
                                $banking->username = $user->username;
                                $banking->remark = "MB Bank";
                                $banking->tranId = $tranId;
                                $banking->sender = "Không xác định";
                                $banking->amount = $amount;
                                    $banking->received = $amount + $reward;
                                $banking->comment = $comment;
                                $banking->extras = json_encode($transaction);
                                $banking->created_at = Carbon::now();
                                $banking->updated_at = Carbon::now();
                                $banking->save();

                                $tranCode = "TSN_DF".rand(100000000, 999999999);

                                $transaction = new Transaction;
                                $transaction->username = $user->username;
                                $transaction->tranCode = $tranCode;
                                $transaction->typeTran = "Deposit";
                                $transaction->remark = "add";
                                $transaction->firstAmount = $user->balanced;
                                $transaction->beforeAmount = $amount + $reward;
                                $transaction->afterAmount = $user->balanced + $amount + $reward;
                                $transaction->detail = "Nạp tiền thành công từ cổng nạp MB Bank, được cộng vào tài khoản " . number_format($amount + $reward) . "đ.";
                                $transaction->ipAddress = $request->ip();
                                $transaction->created_at = Carbon::now();
                                $transaction->updated_at = Carbon::now();
                                $transaction->save();

                                $user->balanced = $user->balanced + $amount + $reward;
                                $user->deposited = $user->deposited + $amount + $reward;
                                $user->save();
                                
                                
                                                                $messageText = '

┣➤ Tài Khoản: ' . $user->username . '
┣➤ Hành Động: NCổng  MBBank số tiền '. number_format($amount) .'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                            }
                        }
                    }
                }
            }
        }

        if($request->bankCode === 'vcb') {
            $curlVcb = json_decode(Http::get("https://api.sieuthicode.net/historyapivcb/" . $payment->token . ""), true);
            $codeId = str_replace('{id}', '', settings('commentRecharge'));
            
            foreach($curlVcb['transactions'] as $transaction) {
                $comment        = $transaction['Description'];
                $tranId         = $transaction['Reference'];
                $amount         = str_replace([",", "."], "", $transaction['Amount']);
                $tranId         = str_replace(' - ', '', $tranId);
                $comment        = strtolower($comment);
                $biller         = strpos($comment, $codeId);

                if($amount >= $payment->minCharge - 1) {
                    if ($biller !== false) {
                        $ch1 = explode($codeId, $comment);
                        $ch1 = strtolower($ch1[1]);
                        $ch1 = str_replace("\n", "", $ch1);
                        $ch2 = explode('.', $ch1);
                        $ch1 = $ch2[0];
                        $ch2 = explode(' ', $ch1);
                        $id = $ch2[0];

                        $user = User::find($id);

                        if($user) {
                            $checkTran      = Banking::where('tranId', $tranId)->first();
                            $startReward    = Carbon::createFromFormat('Y-m-d', settings('startPromotion'));
                            $stopsReward    = Carbon::createFromFormat('Y-m-d', settings('endPromotion'));
                            $timeDate       = Carbon::now();

                            if($timeDate->between($startReward, $stopsReward)) {
                                $reward = $amount * settings('percentPromotion') / 100;
                            } else {
                                $reward = 0;
                            }
                            
                            if(!$checkTran) {
                                $banking = new Banking;
                                $banking->username = $user->username;
                                $banking->remark = "Vietcombank";
                                $banking->tranId = $tranId;
                                $banking->sender = "Không xác định";
                                $banking->amount = $amount;
                                $banking->received = $amount + $reward;
                                $banking->comment = $comment;
                                $banking->extras = json_encode($transaction);
                                $banking->created_at = Carbon::now();
                                $banking->updated_at = Carbon::now();
                                $banking->save();

                                $tranCode = "TSN_DF".rand(100000000, 999999999);

                                $transaction = new Transaction;
                                $transaction->username = $user->username;
                                $transaction->tranCode = $tranCode;
                                $transaction->typeTran = "Deposit";
                                $transaction->remark = "add";
                                $transaction->firstAmount = $user->balanced;
                                $transaction->beforeAmount = $amount + $reward;
                                $transaction->afterAmount = $user->balanced + $amount + $reward;
                                $transaction->detail = "Nạp tiền thành công từ cổng nạp Vietcombank, được cộng vào tài khoản " . number_format($amount + $reward) . "đ.";
                                $transaction->ipAddress = $request->ip();
                                $transaction->created_at = Carbon::now();
                                $transaction->updated_at = Carbon::now();
                                $transaction->save();

                                $user->balanced = $user->balanced + $amount + $reward;
                                $user->deposited = $user->deposited + $amount + $reward;
                                $user->save();
                                
                                $messageText = '

┣➤ Tài Khoản: ' . $user->username . '
┣➤ Hành Động: NCổng Vietcombank số tiền '. number_format($amount) .'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                            }
                        }
                    }
                }
            }
        }
    }

    public function cronCard(Request $request) {
        if(settings('maintenance') === 'on') {
            return response()->json([
                'status' => 'TSN_MAINTENANCE',
                'code' => 401,
                'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
            ]); 
        }
        $cards = Card::where('status', '!=', 'Success')->get();
        $i = 0;
        foreach($cards as $card) {
            $url = 'https://gachthe1s.com/chargingws/v2?sign='.md5(settings('partnerKey').$card->NumberCard.$card->SerialCard).'&telco='.$card->NetworkCode.'&code='.$card->NumberCard.'&serial='.$card->SerialCard.'&amount='.$card->PricesExchange.'&request_id='.$card->requestId.'&partner_id='.settings('partnerId').'&command=check';
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);

            curl_close($ch);

            $result = json_decode($response, true);

            if(isset($result) && $card->requestId === $result['request_id']) {
                if($result['status'] == 1) {
                    Card::where('requestId', $card->requestId)->update([
                        'status' => 'Success',
                    ]);
                 
                    $transaction = new Transaction;
                    $transaction->username = $card->username;
                    $transaction->tranCode = rand(1000000, 9945454). '-' . date('YmdHis');
                    $transaction->typeTran = "Deposit";
                    $transaction->remark = "add";
                    $transaction->firstAmount = $users->balanced;
                    $transaction->beforeAmount = $card->Received;
                    $transaction->afterAmount = $users->balanced + $card->Received;
                    $transaction->detail = "Nạp thành công thẻ cào mệnh giá " . number_format($card['PricesExchange']) . "VNĐ với chiết khấu " . settings('discountCard') . "%, được cộng vài tài khoản " . number_format($card->Received) . "đ.";
                    $transaction->ipAddress = request()->ip();
                    $transaction->created_at = Carbon::now();
                    $transaction->updated_at = Carbon::now();
                    $transaction->save();
                    
                    $users = User::where('username', $card->username)->first();
                    $users->balanced = $users->balanced + $card->Received;
                    $users->deposited = $users->deposited + $card->Received;
                    $users->save();
                    
                    $messageText = '

┣➤ Tài Khoản: ' . $users->username . '
┣➤ Hành Động: Nạp thẻ thành công cộng tiền '.  number_format($card->Received) .'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                }
                else if($result['status'] == 2) {
                    Card::where('requestId', $card->requestId)->update([
                        'status' => 'Wrong',
                    ]);

                    $users = User::where('username', $card->username)->first();
                 
                    $transaction = new Transaction;
                    $transaction->username = $card->username;
                    $transaction->tranCode = rand(1000000, 9945454). '-' . date('YmdHis');
                    $transaction->typeTran = "Deposit";
                    $transaction->remark = "add";
                    $transaction->firstAmount = $users->balanced;
                    $transaction->beforeAmount = 0;
                    $transaction->afterAmount = $users->balanced;
                    $transaction->detail = "Nạp thất bại thẻ cào mệnh giá " . number_format($card['PricesExchange']) . "VNĐ với chiết khấu " . settings('discountCard') . "%, số dư vẫn giữ nguyên do đã sai mệnh giá";
                    $transaction->ipAddress = request()->ip();
                    $transaction->created_at = Carbon::now();
                    $transaction->updated_at = Carbon::now();
                    $transaction->save();
                    
                      $messageText = '

┣➤ Tài Khoản: ' . $card->username . '
┣➤ Hành Động: Nạp thẻ sai mệnh giá
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                }
                else if($result['status'] == 3) {
                    Card::where('requestId', $card->requestId)->update([
                        'status' => 'Fail',
                    ]);

                    $users = User::where('username', $card->username)->first();
                 
                    $transaction = new Transaction;
                    $transaction->username = $card->username;
                    $transaction->tranCode = rand(1000000, 9945454). '-' . date('YmdHis');
                    $transaction->typeTran = "Deposit";
                    $transaction->remark = "add";
                    $transaction->firstAmount = $users->balanced;
                    $transaction->beforeAmount = 0;
                    $transaction->afterAmount = $users->balanced;
                    $transaction->detail = "Nạp thất bại thẻ cào mệnh giá " . number_format($card['PricesExchange']) . "VNĐ với chiết khấu " . settings('discountCard') . "%, số dư vẫn giữ nguyên do thẻ không hợp lệ.";
                    $transaction->ipAddress = request()->ip();
                    $transaction->created_at = Carbon::now();
                    $transaction->updated_at = Carbon::now();
                    $transaction->save();
                    
                       $messageText = '

┣➤ Tài Khoản: ' . $card->username . '
┣➤ Hành Động: Nạp thẻ sai
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                }
            }
        }
    }
}
