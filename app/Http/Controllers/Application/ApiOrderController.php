<?php
    
namespace App\Http\Controllers\Application;
    
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Models\Package;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
    
    class ApiOrderController extends Controller
    {
        
        public function createWarranty(Request $request) {
            $userData = User::where('api_token', $request->header('DraKe-Token'))->first();
            if(!$request->header('DraKe-Token')) {
                return response()->json([
                    'status' => 'TSN_UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không được bỏ trống.',
                ]);
            } else if(!$userData) {
                return response()->json([
                    'status' => 'TSN_UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không tồn tại trong hệ thống.',
                ]);
            } else if($userData->statusAccount !== 'Active') {
                return response()->json([
                    'status' => 'TSN_LOCKED',
                    'code' => 423,
                    'message' => 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.',
                ]);
            } else {
                if(settings('maintenance') === 'on') {
                    return response()->json([
                        'status' => 'TSN_MAINTENANCE',
                        'code' => 401,
                        'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
                    ]); 
                }
                $validator = Validator::make($request->all(), [
                    'tranCode' => 'required|exists:orders,tranCode',
                ], [
                    'tranCode.required' => 'Vui lòng nhập mã giao dịch.',
                    'tranCode.exists' => 'Mã giao dịch không tồn tại trong hệ thống.',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'code' => 400,
                        'message' => $validator->errors()->first(),
                        'status' => 'TSN_REQUEST_ERROR',
                    ]);
                } else {
                    $order = Order::where('tranCode', $request->tranCode)->first();
                    
                    if($order->status !== 'Completed' && $order->status !== 'Refund' && $order->status !== 'Waiting' && $order->status !== 'Canceled') {
                        $order->status = "Waiting";
                        $order->save();

                        $messageText = '

┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Yêu cầu bảo hành
┣➤ Mã Đơn: ' . $request->tranCode . '
┣➤ Máy Chủ: ' . $order->objectServer . '
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                                                    
                        return response()->json([
                            'code' => 200,
                            'message' => 'Tạo yêu cầu thành công.',
                            'status' => 'SUCCESSFULLY',
                        ]);
                    } else {
                        return response()->json([
                            'code' => 425,
                            'message' => "Đơn hàng của bạn đang chờ xử lý hoặc đã được xử lý.",
                            'status' => 'TSN_INACTIVE',
                        ]);
                    }
                }
            }
        }
        
        public function createRefunds(Request $request) {
            $userData = User::where('api_token', $request->header('DraKe-Token'))->first();
            if(!$request->header('DraKe-Token')) {
                return response()->json([
                    'status' => 'TSN_UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không được bỏ trống.',
                ]);
            } else if(!$userData) {
                return response()->json([
                    'status' => 'TSN_UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không tồn tại trong hệ thống.',
                ]);
            } else if($userData->statusAccount !== 'Active') {
                return response()->json([
                    'status' => 'TSN_LOCKED',
                    'code' => 423,
                    'message' => 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.',
                ]);
            } else {
                if(settings('maintenance') === 'on') {
                    return response()->json([
                        'status' => 'TSN_MAINTENANCE',
                        'code' => 401,
                        'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
                    ]); 
                }
                $validator = Validator::make($request->all(), [
                    'tranCode' => 'required|exists:orders,tranCode',
                ], [
                    'tranCode.required' => 'Vui lòng nhập mã giao dịch.',
                    'tranCode.exists' => 'Mã giao dịch không tồn tại trong hệ thống.',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'code' => 400,
                        'message' => $validator->errors()->first(),
                        'status' => 'TSN_REQUEST_ERROR',
                    ]);
                } else {
                    $order = Order::where('tranCode', $request->tranCode)->first();
                    
                    if($order->status !== 'Completed' && $order->status !== 'Refund' && $order->status !== 'Waiting' && $order->status !== 'Canceled') {
                        $order->status = "Waiting";
                        $order->save();

                        $messageText = '

┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Yêu cầu hoàn tiền
┣➤ Mã Đơn: ' . $request->tranCode . '
┣➤ Máy Chủ: ' . $order->objectServer . '
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                                                    
                        return response()->json([
                            'code' => 200,
                            'message' => 'Tạo yêu cầu thành công.',
                            'status' => 'SUCCESSFULLY',
                        ]);
                    } else {
                        return response()->json([
                            'code' => 425,
                            'message' => "Đơn hàng của bạn đang chờ xử lý hoặc đã được xử lý.",
                            'status' => 'TSN_INACTIVE',
                        ]);
                    }
                }
            }
        }
        
        public function createCancels(Request $request) {
            $userData = User::where('api_token', $request->header('DraKe-Token'))->first();
            if(!$request->header('DraKe-Token')) {
                return response()->json([
                    'status' => 'TSN_UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không được bỏ trống.',
                ]);
            } else if(!$userData) {
                return response()->json([
                    'status' => 'TSN_UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không tồn tại trong hệ thống.',
                ]);
            } else if($userData->statusAccount !== 'Active') {
                return response()->json([
                    'status' => 'TSN_LOCKED',
                    'code' => 423,
                    'message' => 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.',
                ]);
            } else {
                if(settings('maintenance') === 'on') {
                    return response()->json([
                        'status' => 'TSN_MAINTENANCE',
                        'code' => 401,
                        'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
                    ]); 
                }
                $validator = Validator::make($request->all(), [
                    'tranCode' => 'required|exists:orders,tranCode',
                ], [
                    'tranCode.required' => 'Vui lòng nhập mã giao dịch.',
                    'tranCode.exists' => 'Mã giao dịch không tồn tại trong hệ thống.',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'code' => 400,
                        'message' => $validator->errors()->first(),
                        'status' => 'TSN_REQUEST_ERROR',
                    ]);
                } else {
                    $order = Order::where('tranCode', $request->tranCode)->first();
                    
                    if($order->status !== 'Completed' && $order->status !== 'Refund' && $order->status !== 'Waiting' && $order->status !== 'Canceled') {
                        $order->status = "Canceled";
                        $order->save();

                        $messageText = '

┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Yêu cầu hủy đơn
┣➤ Mã Đơn: ' . $request->tranCode . '
┣➤ Máy Chủ: ' . $order->objectServer . '
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                                                    
                        return response()->json([
                            'code' => 200,
                            'message' => 'Tạo yêu cầu thành công.',
                            'status' => 'SUCCESSFULLY',
                        ]);
                    } else {
                        return response()->json([
                            'code' => 425,
                            'message' => "Đơn hàng của bạn đang chờ xử lý hoặc đã được xử lý.",
                            'status' => 'TSN_INACTIVE',
                        ]);
                    }
                }
            }
        }
        
        public function createOrder(Request $request) {
            try {
                $userData = User::where('api_token', $request->header('DraKe-Token'))->first();
                if(!$request->header('DraKe-Token')) {
                    return response()->json([
                        'status' => 'TSN_UNAUTHORIZED',
                        'code' => 401,
                        'message' => 'Mã truy cập người dùng không được bỏ trống.',
                    ]);
                } else if(!$userData) {
                    return response()->json([
                        'status' => 'TSN_UNAUTHORIZED',
                        'code' => 401,
                        'message' => 'Mã truy cập người dùng không tồn tại trong hệ thống.',
                    ]);
                } else if($userData->statusAccount !== 'Active') {
                    return response()->json([
                        'status' => 'TSN_LOCKED',
                        'code' => 423,
                        'message' => 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.',
                    ]);
                } else {
                    if(settings('maintenance') === 'on') {
                        return response()->json([
                            'status' => 'TSN_MAINTENANCE',
                            'code' => 401,
                            'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
                        ]); 
                    }
                    $package = $request->package; $objectType = $request->objectType; $objectId = $request->objectId; $objectName = $request->objectName; $reaction = $request->reaction; $quantity = $request->quantity; $comments = $request->comments; $minutes = $request->minutes; $note = $request->note;
    
                    $validator = Validator::make($request->all(), [
                        'objectType' => 'required|string|exists:services,objectType',
                        'package' => 'required|string|exists:services,code',
                    ], [
                        'objectType.required' => 'Vui lòng nhập loại dịch vụ cần mua.',
                        'objectType.string' => 'Loại dịch vụ đã chọn phải dưới dạng chuỗi.',
                        'objectType.exists' => 'Loại dịch vụ đã chọn không tồn tại hoặc chưa mở bán.',
                    
                        'package.required' => 'Vui lòng nhập loại dịch vụ cần mua.',
                        'package.string' => 'Loại dịch vụ đã chọn phải dưới dạng chuỗi.',
                        'package.exists' => 'Loại dịch vụ đã chọn không tồn tại hoặc chưa mở bán.',
                    ]);
                    if ($validator->fails()) {
                        return response()->json([
                            'code' => 400,
                            'message' => $validator->errors()->first(),
                            'status' => 'TSN_REQUEST_ERROR',
                        ]);
                    } else {
                        $service = Service::where(['code' => $package, 'objectType' => $objectType])->first();
                        if($service['status'] === 'off') {
                            return response()->json([
                                'code' => 425,
                                'message' => $validator->errors()->first(),
                                'status' => 'TSN_INACTIVE',
                            ]);
                        } else {
                            $requestService = Validator::make($request->all(), [
                                'objectId' => 'required|string',
                                'objectName' => 'required|string',
                            ], [
                                'objectId.required' => 'Vui lòng nhập đường dẫn mua hàng.',
                                'objectId.string' => 'Đường dẫn mua hàng phải dưới dạng chuỗi.',
                                'objectName.required' => 'Vui lòng chọn máy chủ dịch vụ.',
                                'objectName.string' => 'Máy chủ dịch vụ phải dưới dạng chuỗi.',
                            ]);
                            if ($requestService->fails()) {
                                return response()->json([
                                    'code' => 400,
                                    'message' => $requestService->errors()->first(),
                                    'status' => 'TSN_REQUEST_ERROR',
                                ]);
                            } else {
                                $objectNameParts = explode('sv', $objectName);
                                if(isset($objectNameParts[1])) {
                                    $serviceName = $objectNameParts[1];
                                    $packages = Package::where(['objectType' => $service->objectType, 'objectId' => $serviceName])->first();
                                    $orderday = Order::where(['objectType' => $objectType, 'objectServer' => $serviceName])->whereDate('created_at', Carbon::today())->count();
                                    
                                    if($packages->limitDay !== 0) {
                                        if($orderday >= $packages->limitDay) {
                                            return response()->json([
                                                'code' => 325,
                                                'message' => 'Máy chủ hiện tại đã ngừng tiếp nhận đơn hàng do quá tải hệ thống.',
                                                'status' => 'TSN_SVK_INVALID',
                                            ]);
                                        } 
                                    }
                                    
                                    if(!$packages) {
                                        return response()->json([
                                            'code' => 325,
                                            'message' => 'Máy chủ đã chọn không tồn tại trên hệ thống.',
                                            'status' => 'TSN_SVK_INVALID',
                                        ]);
                                    }
                                    else if($packages->status !== 'on') {
                                        return response()->json([
                                            'code' => 425,
                                            'message' => 'Máy chủ ["'.$objectName.'"] đang bảo trì.',
                                            'status' => 'TSN_INACTIVE',
                                        ]); 
                                    }
                                    if($packages->quantity_status === 'on') {
                                        if(empty($quantity)) {
                                            return response()->json([
                                                'code' => 400,
                                                'message' => 'Số lượng mua hàng không được bỏ trống.',
                                                'status' => 'TSN_REQUEST_ERROR',
                                            ]);
                                        }
                                    }
                                    if($packages->reaction_status === 'on') {
                                        if(empty($reaction)) {
                                            return response()->json([
                                                'code' => 400,
                                                'message' => 'Cảm xúc bài viết không được bỏ trống.',
                                                'status' => 'TSN_REQUEST_ERROR',
                                            ]);
                                        }
                                    }
                                    if($packages->comments_status === 'on') {
                                        if(empty($comments)) {
                                            return response()->json([
                                                'code' => 400,
                                                'message' => 'Nội dung bình luận không được bỏ trống.',
                                                'status' => 'TSN_REQUEST_ERROR',
                                            ]);
                                        }
                                        $quantity = intval($this->convertLines($comments));
                                    }
                                    
                                    
                                    if($quantity <= $packages->min - 1) {
                                        return response()->json([
                                            'code' => 325,
                                            'message' => 'Số lượng mua tối thiểu '.number_format($packages->min).' tương tác.',
                                            'status' => 'TSN_QUANTITY_INVALID',
                                        ]);
                                    }
                                    else if($quantity >= $packages->max + 1) {
                                        return response()->json([
                                            'code' => 325,
                                            'message' => 'Số lượng mua tối đa '.number_format($packages->max).' tương tác.',
                                            'status' => 'TSN_QUANTITY_INVALID',
                                        ]);
                                    } else {
                                        
                                        /* TOTAL PAYMENT ORDER USER */
                                        if ($userData->levelMember === 'member') {
                                            $price = $packages->member * $quantity + $packages->member * $quantity * $minutes;
                                        } elseif ($userData->levelMember === 'collaborators') {
                                            $price = $packages->collaborators * $quantity + $packages->collaborators * $quantity * $minutes;
                                        } elseif ($userData->levelMember === 'agency') {
                                            $price = $packages->agency * $quantity + $packages->agency * $quantity * $minutes;
                                        } elseif ($userData->levelMember === 'distributor') {
                                            $price = $packages->distributor * $quantity + $packages->distributor * $quantity * $minutes;
                                        }
                                        /* PRICE PACKAGE SERVICE */
                                        if ($userData->levelMember === 'member') {
                                            $rate = $packages->member;
                                        } elseif ($userData->levelMember === 'collaborators') {
                                            $rate = $packages->collaborators;
                                        } elseif ($userData->levelMember === 'agency') {
                                            $rate = $packages->agency;
                                        } elseif ($userData->levelMember === 'distributor') {
                                            $rate = $packages->distributor;
                                        }
                                        if($userData->balanced <= ceil($price) - 1) {
                                            return response()->json([
                                                'code' => 216,
                                                'message' => 'Số dư của bạn không đủ để thanh toán.',
                                                'status' => 'TSN_BALANCE_NOT_ENOUGH',
                                            ]);
                                        } else {
                                            //ĐƠN TỰ ĐỘNG
                                            if($packages->providerName === 'SubMeta') {
                                                $curl = curl_init();
    
                                                curl_setopt_array($curl, array(
                                                    CURLOPT_URL => $packages->providerToken,
                                                    CURLOPT_RETURNTRANSFER => true,
                                                    CURLOPT_ENCODING => '',
                                                    CURLOPT_MAXREDIRS => 10,
                                                    CURLOPT_FOLLOWLOCATION => true,
                                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                    CURLOPT_CUSTOMREQUEST => 'POST',
                                                    CURLOPT_POSTFIELDS => array('objectId' => $objectId, 'raw_link' => '', 'nameServer' => $packages->providerServer, 'reaction' => strtolower($reaction) ?? 'like', 'amount' => $quantity, 'minutes' => $minutes / 60, 'comment' => $comments, 'note' => $note),
                                                    CURLOPT_HTTPHEADER => array(
                                                        'Cookie: Authorization=' . env('APP_TOKEN_API_SUBMETA') . '',
                                                    ),
                                                ));
    
                                                $response = curl_exec($curl);
    
                                                curl_close($curl);
                                                $result = json_decode($response, true);
                                                
                                                if(isset($result['status']) && $result['status'] === true) {
                                                    $orderCode = $result['orderCode'];
                                                    $tranCode = "TSN_FT".rand(100000000, 999999999);
    
                                                    $extraOrder = array(
                                                        "username" => $userData['username'],
                                                        "tranCode" => $tranCode,
                                                        "objectService" => $service->title,
                                                        "package" => $package,
                                                        "objectId" => $objectId,
                                                        "objectName" => $serviceName,
                                                        "quantity" => $quantity,
                                                        "reaction" => $reaction,
                                                        "comments" => htmlentities($comments),
                                                        "minutes" => $minutes / 60,
                                                        "note" => htmlentities($note) ?? "",
                                                        "price" => $rate,
                                                        "payment" => $price,
                                                    );
    
                                                    $order = new Order;
                                                    $order->username = $userData['username'];
                                                    $order->orderSource = "SubMeta";
                                                    $order->orderType = explode("|", $packages->providerPayload)[0] ?? 0;
                                                    $order->orderPackage = explode("|", $packages->providerPayload)[1] ?? 0;
                                                    $order->objectServer = $serviceName;
                                                    $order->objectType = $objectType;
                                                    $order->orderId = $orderCode;
                                                    $order->tranCode = $tranCode;
                                                    $order->extraOrder = json_encode($extraOrder);
                                                    $order->start = 0;
                                                    $order->buff = 0;
                                                    $order->price = $rate;
                                                    $order->payment = ceil($price);
                                                    $order->status = "Processing";
                                                    $order->ipAddress = $request->ip();
                                                    $order->created_at = Carbon::now();
                                                    $order->updated_at = Carbon::now();
                                                    
                                                    if($order) {
                                                        if($userData->balanced <= ceil($price) - 1) {
                                                            $userData->statusAccount = "Locked";
                                                            $userData->save();
    
                                                            return response()->json([
                                                                'code' => 211,
                                                                'message' => 'Chúng tôi đã phát hiện bạn có hành vi gian lận nhằm phá hoại hệ thống.',
                                                                'status' => 'TSN_ACCOUNT_LOCKED',
                                                            ]);
                                                        }
    
                                                        $order->save();
    
                                                        $transaction = new Transaction;
                                                        $transaction->username = $userData->username;
                                                        $transaction->tranCode = $tranCode;
                                                        $transaction->typeTran = "Order";
                                                        $transaction->remark = "minus";
                                                        $transaction->firstAmount = $userData->balanced;
                                                        $transaction->beforeAmount = $price;
                                                        $transaction->afterAmount = $userData->balanced - $price;
                                                        $transaction->detail = "Thanh Toán Mã Đơn Hàng " . $tranCode . " | " . ucwords($service->code) . " | " . ucwords($service->title) . "[ Máy Chủ " . $serviceName . "] | Số Lượng " . number_format($quantity) . ' | Thanh toán cho chúng tôi số tiền: ' . number_format($price) . "đ, đã được trừ vào tài khoản của bạn.";
                                                        $transaction->ipAddress = $request->ip();
                                                        $transaction->created_at = Carbon::now();
                                                        $transaction->updated_at = Carbon::now();
                                                        $transaction->save();
    
                                                        $userData->balanced = $userData->balanced - $price;
                                                        $userData->save();
    
                                                        $messageText = '
    
    ┣➤ Tài Khoản: ' . $userData->username . '
    ┣➤ Hành Động: Mua Hàng
    ┣➤ Đơn Hàng: ' . ucwords($service->title) . '
    ┣➤ Dịch Vụ: ' . ucwords($service->code) . '
    ┣➤ Mã Đơn: ' . $tranCode . '
    ┣➤ Máy Chủ: ' . $serviceName . '
    ┣➤ Số Lượng: ' . number_format($quantity) . '
    ┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
    ┣➤ Thời Gian: ' . Carbon::now() . '
    ┣➤ Địa Chỉ IP: ' . $request->ip() . '
    
                                                        ';
    
                                                        sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                                                        
                                                        if($userData->telegram_status === 'on') {
                                    $message = '
    ┣➤ Tài Khoản: ' . $userData->username . '
    ┣➤ Hành Động: Mua Hàng
    ┣➤ Đơn Hàng: ' . ucwords($service->title) . '
    ┣➤ Dịch Vụ: ' . ucwords($service->code) . '
    ┣➤ Mã Đơn: ' . $tranCode . '
    ┣➤ Máy Chủ: ' . $serviceName . '
    ┣➤ Số Lượng: ' . number_format($quantity) . '
    ┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
    ┣➤  hời Gian: ' . Carbon::now() . '
    ┣➤ Địa Chỉ IP: ' . $request->ip() . '
    ';
                                    sendTelegram(settings('telegramBotToken'), $userData->telegram_id, $message);
                                }

                                                    return response()->json([
                                                        'code' => 200,
                                                        'message' => 'Hoàn tất thanh toán.',
                                                        'status' => 'SUCCESSFULLY',
                                                        "data" => array(
                                                            "price" => $rate,
                                                            "charge" => ceil($price),
                                                            "tranCode" => $tranCode,
                                                            "objectId" => $objectId,
                                                            "quantity" => $quantity,
                                                            "objectService" => $service->title,
                                                            "package" => $package,
                                                        ),
                                                    ]);
                                                } else {
                                                    return response()->json([
                                                        'code' => 351,
                                                        'message' => 'Thanh toán thất bại, hệ thống đã xảy ra lỗi.',
                                                        'status' => 'TSN_NOT_AVAILABLE',
                                                    ]);   
                                                }
                                            } else {
                                                return response()->json([
                                                    'code' => 411,
                                                    'message' => $result['message'],
                                                    'status' => 'TSN_PLATFORM_INVALID',
                                                ]);   
                                            }
                                        }
                                        else if($packages->providerName === 'SubGiaRe') {
                                            $url = $packages->providerToken;
                                            $headers[] = 'Api-Token: ' . env('APP_TOKEN_API_SUBGIARE');
                                            $headers[] = 'Content-Type: application/json';
                                            $dataPost = [
                                                'link_post' => $objectId,
                                                'idpost' => $objectId,
                                                'idpage' => $objectId,
                                                'idcomment' => $objectId,
                                                'link_story' => $objectId,
                                                'link_video' => $objectId,
                                                'username' => $objectId,
                                                'amount' => $quantity,
                                                'speed' => 'fast',
                                                'comment' => $comments,
                                                'minutes' => $minutes,
                                                'reaction' => $reaction,
                                                'server_order' => $packages->providerServer,
                                            ];
                                            
                                            $result = $this->curl($url, $headers, $dataPost);
                                          
                                            if(isset($result) && $result['status'] === true) {
                                                $orderCode = $result['data']['code_order'];
                                                $tranCode = "TSN_FT".rand(100000000, 999999999);

                                                $extraOrder = array(
                                                    "username" => $userData['username'],
                                                    "tranCode" => $tranCode,
                                                    "objectService" => $service->title,
                                                    "package" => $package,
                                                    "objectId" => $objectId,
                                                    "objectName" => $serviceName,
                                                    "quantity" => $quantity,
                                                    "reaction" => $reaction,
                                                    "comments" => htmlentities($comments),
                                                    "minutes" => $minutes / 60,
                                                    "note" => htmlentities($note) ?? "",
                                                    "price" => $rate,
                                                    "payment" => $price,
                                                );

                                                $order = new Order;
                                                $order->username = $userData['username'];
                                                $order->orderSource = "SubGiaRe";
                                                $order->orderType = explode("|", $packages->providerPayload)[0] ?? 0;
                                                $order->orderPackage = explode("|", $packages->providerPayload)[1] ?? 0;
                                                $order->objectServer = $serviceName;
                                                $order->objectType = $objectType;
                                                $order->orderId = $orderCode;
                                                $order->tranCode = $tranCode;
                                                $order->extraOrder = json_encode($extraOrder);
                                                $order->start = 0;
                                                $order->buff = 0;
                                                $order->price = $rate;
                                                $order->payment = ceil($price);
                                                $order->status = "Processing";
                                                $order->ipAddress = $request->ip();
                                                $order->created_at = Carbon::now();
                                                $order->updated_at = Carbon::now();

                                                if($order) {
                                                    if($userData->balanced <= ceil($price) - 1) {
                                                        $userData->statusAccount = "Locked";
                                                        $userData->save();

                                                        return response()->json([
                                                            'code' => 211,
                                                            'message' => 'Chúng tôi đã phát hiện bạn có hành vi gian lận nhằm phá hoại hệ thống.',
                                                            'status' => 'TSN_ACCOUNT_LOCKED',
                                                        ]);
                                                    }

                                                    $order->save();

                                                    $transaction = new Transaction;
                                                    $transaction->username = $userData->username;
                                                    $transaction->tranCode = $tranCode;
                                                    $transaction->typeTran = "Order";
                                                    $transaction->remark = "minus";
                                                    $transaction->firstAmount = $userData->balanced;
                                                    $transaction->beforeAmount = $price;
                                                    $transaction->afterAmount = $userData->balanced - $price;
                                                    $transaction->detail = "Thanh Toán Mã Đơn Hàng " . $tranCode . " | " . ucwords($service->code) . " | " . ucwords($service->title) . "[ Máy Chủ " . $serviceName . "] | Số Lượng " . number_format($quantity) . ' | Thanh toán cho chúng tôi số tiền: ' . number_format($price) . "đ, đã được trừ vào tài khoản của bạn.";
                                                    $transaction->ipAddress = $request->ip();
                                                    $transaction->created_at = Carbon::now();
                                                    $transaction->updated_at = Carbon::now();
                                                    $transaction->save();

                                                    $userData->balanced = $userData->balanced - $price;
                                                    $userData->save();

                                                    $messageText = '

┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Mua Hàng
┣➤ Đơn Hàng: ' . ucwords($service->title) . '
┣➤ Dịch Vụ: ' . ucwords($service->code) . '
┣➤ Mã Đơn: ' . $tranCode . '
┣➤ Máy Chủ: ' . $serviceName . '
┣➤ Số Lượng: ' . number_format($quantity) . '
┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                                                    
                                                    if($userData->telegram_status === 'on') {
                                $message = '
┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Mua Hàng
┣➤ Đơn Hàng: ' . ucwords($service->title) . '
┣➤ Dịch Vụ: ' . ucwords($service->code) . '
┣➤ Mã Đơn: ' . $tranCode . '
┣➤ Máy Chủ: ' . $serviceName . '
┣➤ Số Lượng: ' . number_format($quantity) . '
┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
┣➤  hời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
';
                                sendTelegram(settings('telegramBotToken'), $userData->telegram_id, $message);
                            }

                                                    return response()->json([
                                                        'code' => 200,
                                                        'message' => 'Hoàn tất thanh toán.',
                                                        'status' => 'SUCCESSFULLY',
                                                        "data" => array(
                                                            "price" => $rate,
                                                            "charge" => ceil($price),
                                                            "tranCode" => $tranCode,
                                                            "objectId" => $objectId,
                                                            "quantity" => $quantity,
                                                            "objectService" => $service->title,
                                                            "package" => $package,
                                                        ),
                                                    ]);
                                                } else {
                                                    return response()->json([
                                                        'code' => 351,
                                                        'message' => 'Thanh toán thất bại, hệ thống đã xảy ra lỗi.',
                                                        'status' => 'TSN_NOT_AVAILABLE',
                                                    ]);   
                                                }
                                            } else {
                                                return response()->json([
                                                    'code' => 411,
                                                    'message' => $result['message'],
                                                    'status' => 'TSN_PLATFORM_INVALID',
                                                ]);   
                                            }

                                        } else if ($packages->providerName === '2MXH') {
                                            $curl = curl_init();

                                            curl_setopt_array($curl, array(
                                              CURLOPT_URL => '' . $packages->providerToken . '',
                                              CURLOPT_RETURNTRANSFER => true,
                                              CURLOPT_ENCODING => '',
                                              CURLOPT_MAXREDIRS => 10,
                                              CURLOPT_TIMEOUT => 0,
                                              CURLOPT_FOLLOWLOCATION => true,
                                              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                              CURLOPT_CUSTOMREQUEST => 'POST',
                                              CURLOPT_POSTFIELDS => array(
                                                'object_id' => $objectId,
                                                'quantity' => $quantity,
                                                'server_id' => $packages->providerServer,
                                                'reaction' => strtolower($reaction),
                                                'comments' => $comments,
                                                'duration' => $minutes,
                                              ),
                                              CURLOPT_HTTPHEADER => array(
                                                'Authorization: Bearer '.env('APP_TOKEN_API_2MXH') . '',
                                              ),
                                            ));

                                            $response = curl_exec($curl);
                                            
                                            curl_close($curl);
                                          
                                            $result = json_decode($response, true);

                                            if(isset($result) && $result['status'] === 201) {
                                                $orderCode = $result['data']['order']['order_id'];
                                                $tranCode = "TSN_FT".rand(100000000, 999999999);

                                                $extraOrder = array(
                                                    "username" => $userData['username'],
                                                    "tranCode" => $tranCode,
                                                    "objectService" => $service->title,
                                                    "package" => $package,
                                                    "objectId" => $objectId,
                                                    "objectName" => $serviceName,
                                                    "quantity" => $quantity,
                                                    "reaction" => $reaction,
                                                    "comments" => htmlentities($comments),
                                                    "minutes" => $minutes / 60,
                                                    "note" => htmlentities($note) ?? "",
                                                    "price" => $rate,
                                                    "payment" => $price,
                                                );

                                                $order = new Order;
                                                $order->username = $userData['username'];
                                                $order->orderSource = "2MXH";
                                                $order->orderType = explode("|", $packages->providerPayload)[0] ?? 0;
                                                $order->orderPackage = explode("|", $packages->providerPayload)[1] ?? 0;
                                                $order->objectServer = $serviceName;
                                                $order->objectType = $objectType;
                                                $order->orderId = $orderCode;
                                                $order->tranCode = $tranCode;
                                                $order->extraOrder = json_encode($extraOrder);
                                                $order->start = 0;
                                                $order->buff = 0;
                                                $order->price = $rate;
                                                $order->payment = ceil($price);
                                                $order->status = "Processing";
                                                $order->ipAddress = $request->ip();
                                                $order->created_at = Carbon::now();
                                                $order->updated_at = Carbon::now();

                                                if($order) {
                                                    if($userData->balanced <= ceil($price) - 1) {
                                                        $userData->statusAccount = "Locked";
                                                        $userData->save();

                                                        return response()->json([
                                                            'code' => 211,
                                                            'message' => 'Chúng tôi đã phát hiện bạn có hành vi gian lận nhằm phá hoại hệ thống.',
                                                            'status' => 'TSN_ACCOUNT_LOCKED',
                                                        ]);
                                                    }

                                                    $order->save();

                                                    $transaction = new Transaction;
                                                    $transaction->username = $userData->username;
                                                    $transaction->tranCode = $tranCode;
                                                    $transaction->typeTran = "Order";
                                                    $transaction->remark = "minus";
                                                    $transaction->firstAmount = $userData->balanced;
                                                    $transaction->beforeAmount = $price;
                                                    $transaction->afterAmount = $userData->balanced - $price;
                                                    $transaction->detail = "Thanh Toán Mã Đơn Hàng " . $tranCode . " | " . ucwords($service->code) . " | " . ucwords($service->title) . "[ Máy Chủ " . $serviceName . "] | Số Lượng " . number_format($quantity) . ' | Thanh toán cho chúng tôi số tiền: ' . number_format($price) . "đ, đã được trừ vào tài khoản của bạn.";
                                                    $transaction->ipAddress = $request->ip();
                                                    $transaction->created_at = Carbon::now();
                                                    $transaction->updated_at = Carbon::now();
                                                    $transaction->save();

                                                    $userData->balanced = $userData->balanced - $price;
                                                    $userData->save();

                                                    $messageText = '

┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Mua Hàng
┣➤ Đơn Hàng: ' . ucwords($service->title) . '
┣➤ Dịch Vụ: ' . ucwords($service->code) . '
┣➤ Mã Đơn: ' . $tranCode . '
┣➤ Máy Chủ: ' . $serviceName . '
┣➤ Số Lượng: ' . number_format($quantity) . '
┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                                                    
                                                    if($userData->telegram_status === 'on') {
                                $message = '
┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Mua Hàng
┣➤ Đơn Hàng: ' . ucwords($service->title) . '
┣➤ Dịch Vụ: ' . ucwords($service->code) . '
┣➤ Mã Đơn: ' . $tranCode . '
┣➤ Máy Chủ: ' . $serviceName . '
┣➤ Số Lượng: ' . number_format($quantity) . '
┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
┣➤  hời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
';
                                sendTelegram(settings('telegramBotToken'), $userData->telegram_id, $message);
                            }

                                                    return response()->json([
                                                        'code' => 200,
                                                        'message' => 'Hoàn tất thanh toán.',
                                                        'status' => 'SUCCESSFULLY',
                                                        "data" => array(
                                                            "price" => $rate,
                                                            "charge" => ceil($price),
                                                            "tranCode" => $tranCode,
                                                            "objectId" => $objectId,
                                                            "quantity" => $quantity,
                                                            "objectService" => $service->title,
                                                            "package" => $package,
                                                        ),
                                                    ]);
                                                } else {
                                                    return response()->json([
                                                        'code' => 351,
                                                        'message' => 'Thanh toán thất bại, hệ thống đã xảy ra lỗi.',
                                                        'status' => 'TSN_NOT_AVAILABLE',
                                                    ]);   
                                                }
                                            } else {
                                                return response()->json([
                                                    'code' => 411,
                                                    'message' => $result['message'],
                                                    'status' => 'TSN_PLATFORM_INVALID',
                                                ]);   
                                            }
                                        }
                                        else if ($packages->providerName === 'DraKe') {
                                            //ĐƠN HÀNG TAY
                                            $tranCode = "TSN_FT".rand(100000000, 999999999);

                                            $extraOrder = array(
                                                "username" => $userData['username'],
                                                "tranCode" => $tranCode,
                                                "objectService" => $service->title,
                                                "package" => $package,
                                                "objectId" => $objectId,
                                                "objectName" => $serviceName,
                                                "quantity" => $quantity,
                                                "reaction" => $reaction,
                                                "comments" => htmlentities($comments),
                                                "minutes" => $minutes,
                                                "note" => htmlentities($note) ?? "",
                                                "price" => $rate,
                                                "payment" => ceil($price),
                                            );

                                            $order = new Order;
                                            $order->username = $userData['username'];
                                            $order->orderId = 'ĐƠN TAY';
                                            $order->objectServer = $serviceName;
                                            $order->objectType = $objectType;
                                            $order->tranCode = $tranCode;
                                            $order->extraOrder = json_encode($extraOrder);
                                            $order->start = 0;
                                            $order->buff = 0;
                                            $order->price = $rate;
                                            $order->payment = $price;
                                            $order->status = "Processing";
                                            $order->ipAddress = $request->ip();
                                            $order->created_at = Carbon::now();
                                            $order->updated_at = Carbon::now();
                                            
                                            if($order) {
                                                if($userData->balanced <= ceil($price) - 1) {
                                                    $userData->statusAccount = "Locked";
                                                    $userData->save();

                                                    return response()->json([
                                                        'code' => 211,
                                                        'message' => 'Chúng tôi đã phát hiện bạn có hành vi gian lận nhằm phá hoại hệ thống.',
                                                        'status' => 'TSN_ACCOUNT_LOCKED',
                                                    ]);
                                                }

                                                $order->save();

                                                $transaction = new Transaction;
                                                $transaction->username = $userData->username;
                                                $transaction->tranCode = $tranCode;
                                                $transaction->typeTran = "Order";
                                                $transaction->remark = "minus";
                                                $transaction->firstAmount = $userData->balanced;
                                                $transaction->beforeAmount = $price;
                                                $transaction->afterAmount = $userData->balanced - $price;
                                                $transaction->detail = "Thanh Toán Mã Đơn Hàng " . $tranCode . " | " . ucwords($service->code) . " | " . ucwords($service->title) . "[ Máy Chủ " . $serviceName . "] | Số Lượng " . number_format($quantity) . ' | Thanh toán cho chúng tôi số tiền: ' . number_format($price) . "đ, đã được trừ vào tài khoản của bạn.";
                                                $transaction->ipAddress = $request->ip();
                                                $transaction->created_at = Carbon::now();
                                                $transaction->updated_at = Carbon::now();
                                                $transaction->save();

                                                $userData->balanced = $userData->balanced - $price;
                                                $userData->save();

                                                $messageText = '

┣➤ Tài Khoản: ' . $userData->username . '
┣➤ Hành Động: Mua Hàng
┣➤ Đơn Hàng: ' . ucwords($service->title) . '
┣➤ Dịch Vụ: ' . ucwords($service->code) . '
┣➤ Mã Đơn: ' . $tranCode . '
┣➤ Máy Chủ: ' . $serviceName . '
┣➤ Số Lượng: ' . number_format($quantity) . '
┣➤ Thanh Toán: ' . number_format($price) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '

                                                ';

                                                sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);

                                                return response()->json([
                                                    'code' => 200,
                                                    'message' => 'Hoàn tất thanh toán.',
                                                    'status' => 'SUCCESSFULLY',
                                                    "data" => array(
                                                        "price" => $rate,
                                                        "charge" => ceil($price),
                                                        "tranCode" => $tranCode,
                                                        "objectId" => $objectId,
                                                        "quantity" => $quantity,
                                                        "objectService" => $service->title,
                                                        "package" => $package,
                                                    ),
                                                ]);
                                            } else {
                                                return response()->json([
                                                    'code' => 351,
                                                    'message' => 'Thanh toán thất bại, hệ thống đã xảy ra lỗi.',
                                                    'status' => 'TSN_NOT_AVAILABLE',
                                                ]);   
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'TSN_NODE_EXIST_EXCEPTION',
            ]);
        }
    }
    
    public function curl($path, $token, $data = []) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $token);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $result = curl_exec($ch);
        curl_close($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $res = [];
        return json_decode($result, true);
    }

    public function convertLines($text)
    {
        $lines = explode("\n", $text);
        $numLines = count($lines);
        $sum = $numLines;
        return $sum;
    }
}
