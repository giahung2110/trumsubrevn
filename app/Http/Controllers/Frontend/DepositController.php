<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banking;
use App\Models\Card;
use App\Models\Gateway;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DepositController extends Controller
{
    public function progressPayment(Request $request) {
        try {
            $title = ucwords('Nạp tiền tài khoản');

            $gateways = Gateway::where('status', 'on')->orderByDesc('id')->get();

            $query = Banking::where('username', Auth::user()->username)->orderByDesc('id');
            $search = $request->input('search');
    
            if ($search) {
                $bankings = $query->where(function ($subquery) use ($search) {
                    $subquery->where('id', 'like', "%$search%")
                        ->orWhere('remark', 'like', "%$search%")
                        ->orWhere('tranId', 'like', "%$search%")
                        ->orWhere('sender', 'like', "%$search%")
                        ->orWhere('amount', 'like', "%$search%")
                        ->orWhere('comment', 'like', "%$search%")
                        ->orWhere('created_at', 'like', "%$search%");
                });
            }
    
            $bankings = $query->paginate(8);
            $bankings->appends(['search' => $search]);
            $listBanking = [];
            $sort = 0;
    
            foreach($bankings as $row) {
                $listBanking[$sort] = $row;
                $listBanking[$sort]['remark'] = $row['remark'];
                $listBanking[$sort]['tranId'] = $row['tranId'];
                $listBanking[$sort]['sender'] = $row['sender'];
                $listBanking[$sort]['amount'] = $row['amount'];
                $listBanking[$sort]['comment'] = $row['comment'];
                $listBanking[$sort]['created_at'] = $row['created_at'];
                $sort++;
            }

            return view('Frontend.Payment', compact('title', 'gateways', 'bankings'));

        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressSendCard(Request $request) {
        $validator = Validator::make($request->all(), [
            'NetworkCode'               => 'required|string|in:VIETTEL,MOBIFONE,VINAPHONE,VIETNAMOBILE',
            'PricesExchange'            => 'required|string|numeric|in:10000,20000,30000,50000,100000,200000,300000,500000,1000000',
            'SerialCard'                => 'required|string|numeric',
            'NumberCard'                => 'required|string|numeric',
        ], [
            'NetworkCode.required'      => 'Trường loại thẻ không được bỏ trống.',
            'NetworkCode.string'        => 'Trường loại thẻ phải dưới dạng chuỗi.',
            'NetworkCode.in'            => 'Trường loại thẻ không tồn tại hoặc bảo trì.',
            'PricesExchange.required'   => 'Trường mệnh giá không được bỏ trống.',
            'PricesExchange.string'     => 'Trường mệnh giá phải dưới dạng chuỗi.',
            'PricesExchange.numeric'    => 'Trường mệnh giá phải dưới dạng chữ số.',
            'PricesExchange.in'         => 'Trường mệnh giá không tồn tại hoặc bảo trì.',
            'SerialCard.required'       => 'Trường số serial không được bỏ trống.',
            'SerialCard.string'         => 'Trường số serial phải dưới dạng chuỗi.',
            'SerialCard.numeric'        => 'Trường số serial phải dưới dạng chữ số.',
            'NumberCard.required'       => 'Trường mã thẻ không được bỏ trống.',
            'NumberCard.string'         => 'Trường mã thẻ phải dưới dạng chuỗi.',
            'NumberCard.numeric'        => 'Trường mã thẻ phải dưới dạng chữ số.',
        ]);
        if($validator->fails()) {
            return response()->json([
                'code' => 404,
                'message' => $validator->errors()->first(),
                'status' => 'NOT FOUND',
            ]);
        } else {
            $availCard = Card::where(['NetworkCode' => $request->NetworkCode, 'PricesExchange' => $request->PricesExchange, 'NumberCard' => $request->NumberCard])->first();
            if($availCard)
            {
                return response()->json([
                    'code' => 404,
                    'message' => 'Thẻ cào này đã tồn tại trên hệ thống.',
                    'status' => 'NOT FOUND',
                ]);
            } else {
                $requestId = Str::random(8);  //MÃ GIAO DỊCH

                $url = 'https://gachthe1s.com/chargingws/v2?sign='.md5(settings('partnerKey').$request->NumberCard.$request->SerialCard).'&telco='.$request->NetworkCode.'&code='.$request->NumberCard.'&serial='.$request->SerialCard.'&amount='.$request->PricesExchange.'&request_id='.$requestId.'&partner_id='.settings('partnerId').'&command=charging';
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
                $response = curl_exec($ch);
    
                curl_close($ch);
    
                $result = json_decode($response, true);

                if(isset($result) && $result['status'] == 99) {
                    $card = new Card;
                    $card->username = Auth::user()->username;
                    $card->requestId = $requestId;
                    $card->NetworkCode = $request->NetworkCode;
                    $card->NumberCard = $request->NumberCard;
                    $card->SerialCard = $request->SerialCard;
                    $card->PricesExchange = $request->PricesExchange;
                    $card->FeesCard = settings('discountCard');
                    $card->Received = $request->PricesExchange - $request->PricesExchange * settings('discountCard') / 100;
                    $card->status = 'Pending';
                    $card->ipAddress = $request->ip();
                    $card->created_at = Carbon::now();
                    $card->updated_at = Carbon::now();

                    if($card) {
                        $card->save();

                        return response()->json([
                            'code' => 200,
                            'message' => 'Gửi thẻ thành công, chờ xử lý từ 15 đến 30 giây.',
                            'status' => 'OK',
                        ]);
                    } else {
                        return response()->json([
                            'code' => 404,
                            'message' => 'Lỗi xử lý dữ liệu',
                            'status' => 'NOT FOUND',
                        ]);
                    }
                } else {
                    return response()->json([
                        'code' => 404,
                        'message' => $result['message'],
                        'status' => 'NOT FOUND',
                    ]);
                }
            }
        }
    }
}
