<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Session;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function progressAccount(Request $request) {
        try {
            $title = ucwords('Thông tin tài khoản');

            $charts = [
                'runnings' => (Order::where(['username' => Auth::user()->username, 'status' => 'Running'])->count() ?? 0 / Order::where(['username' => Auth::user()->username])->count()) * 100 ?? 0,
                'pendings' => (Order::where(['username' => Auth::user()->username, 'status' => 'Pending'])->count() ?? 0 / Order::where(['username' => Auth::user()->username])->count()) * 100 ?? 0,
                'completeds' => (Order::where(['username' => Auth::user()->username, 'status' => 'Completed'])->count() ?? 0 / Order::where(['username' => Auth::user()->username])->count()) * 100 ?? 0,
                'refunds' => (Order::where(['username' => Auth::user()->username, 'status' => 'Refunded'])->count() ?? 0 / Order::where(['username' => Auth::user()->username])->count()) * 100 ?? 0,
                'others' => (Order::where(['username' => Auth::user()->username])->where('status', '!=', 'Running')->where('status', '!=', 'Pending')->where('status', '!=', 'Completed')->where('status', '!=', 'Refunded')->count() ?? 0 / Order::where(['username' => Auth::user()->username])->count()) * 100  ?? 0,
            ];

            $query = Session::where('username', Auth::user()->username)->orderByDesc('id');
            $search = $request->input('search');
    
            if ($search) {
                $sessions = $query->where(function ($subquery) use ($search) {
                    $subquery->where('id', 'like', "%$search%")
                        ->orWhere('details', 'like', "%$search%")
                        ->orWhere('ipAddress', 'like', "%$search%")
                        ->orWhere('created_at', 'like', "%$search%");
                });
            }
    
            $sessions = $query->paginate(8);
            $sessions->appends(['search' => $search]);
            $listSession = [];
            $sort = 0;
    
            foreach($sessions as $row) {
                $listSession[$sort] = $row;
                $listSession[$sort]['content'] = $row['details'];
                $listSession[$sort]['ipAddress'] = $row['ipAddress'];
                $listSession[$sort]['created_at'] = $row['created_at'];
                $sort++;
            }

            $label = [];
            $minus = [];
            $adds = [];

            for($month = 1; $month <= 12; $month ++) {
                $startDate = Carbon::create(date('Y'), $month, 1)->startOfMonth();
                $endDate = Carbon::create(date('Y'), $month, 1)->endOfMonth();

                $formatMonth = $startDate->format('M');
                $label[] = $formatMonth;

                $minu = Transaction::where(['username' => Auth::user()->username, 'remark' => 'minus'])->whereBetween('created_at', [$startDate, $endDate])->sum('beforeAmount');
                $add = Transaction::where(['username' => Auth::user()->username, 'remark' => 'add'])->whereBetween('created_at', [$startDate, $endDate])->sum('beforeAmount');
                
                $minus[] = $minu;
                $adds[] = $add;
            }

            $chartLine = [
                'labels' => $label,
                'minus' => $minus,
                'adds' => $adds,
            ];

            return view('Frontend.Account', compact('title', 'sessions', 'charts', 'chartLine'));

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'BAD REQUEST',
                'message' => 'Đã xảy ra lỗi: ' .$e->getMessage(),
                'code' => 503
            ]);
        }
    }

    public function progressChangePassword(Request $request) {
        try {
            //ANTI SPAM LIMIT
            $throttleKey = 'anti_cheat';
            $lastRequestTime = Cache::get($throttleKey);

            if ($lastRequestTime && now()->diffInSeconds($lastRequestTime) < 3) {
                return response()->json([
                    'code' => 429,
                    'message' => 'Bạn đã thao tác quá nhanh, vui lòng thử lại...',
                    'status' => 'TOO MANY REQUESTS'
                ]);
            }

            Cache::put($throttleKey, now(), 5);
            //END ANTI SPAM LIMIT

            if(!Auth::check()) {
                return response()->json([
                    'code' => 401,
                    'message' => 'Tài khoản chưa được đăng nhập.',
                    'status' => 'UNAUTHORIZED',
                ]);
            }

            $validator = Validator::make($request->all(), [
                'old_password' => 'required|string',
                'new_password' => 'required|string|min:6|max:64',
                'confirm_password' => 'required|string|same:new_password',
            ], [
                #old password validation
                'old_password.required' => 'Mật khẩu cũ không được bỏ trống.',
                'old_password.string' => 'Mật khẩu cũ phải dưới dạng chuỗi.',
                #new password validation
                'new_password.required' => 'Mật khẩu mới không được bỏ trống.',
                'new_password.string' => 'Mật khẩu mới phải dưới dạng chuỗi.',
                'new_password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
                'new_password.max' => 'Mật khẩu mới tối đa 64 ký tự.',
                #confirm password validation
                'confirm_password.required' => 'Xác nhận mật khẩu không được bỏ trống.',
                'confirm_password.string' => 'Xác nhận mật khẩu phải dưới dạng chuỗi.',
                'confirm_password.same' => 'Xác nhận mật khẩu không trùng khớp với mật khẩu mới.',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 404,
                    'message' => $validator->errors()->first(),
                    'status' => 'NOT FOUND'
                ]);
            } else {
                if(Auth::user()->statusAccount !== 'Active') {
                    return response()->json([
                        'status' => 'LOCKED',
                        'code' => 423,
                        'message' => 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.',
                    ]);
                }
                else if(!Hash::check($request->old_password, Auth::user()->password)){
                    return response()->json([
                        'code' => 404,
                        'message' => 'Mật khẩu cũ không chính xác, vui lòng kiểm tra lại!',
                        'status' => 'NOT FOUND'
                    ]);
                }
                else if($request->old_password == $request->new_password) {
                    return response()->json([
                        'code' => 404,
                        'message' => 'Mật khẩu mới không được giống với mật khẩu cũ.',
                        'status' => 'NOT FOUND'
                    ]);
                } else {
                    $user = User::where('username', Auth::user()->username)->first();
                    $user->password = Hash::make($user->new_password);

                    if($user) {
                        $user->save();

                        $session = new Session;
                        $session->username = $user->username;
                        $session->details = 'Thay đổi mật khẩu, thời gian: '. Carbon::now() . '.';
                        $session->ipAddress = $request->ip();
                        $session->created_at = Carbon::now();
                        $session->updated_at = Carbon::now();
                        $session->save();

                        return response()->json([
                            'status' => 'OK',
                            'code' => 200,
                            'message' => 'Cập nhật thành công',
                        ]);
                    } else {
                        return response()->json([
                            'status' => 'BAD GATEWAY',
                            'code' => 502,
                            'message' => 'Đã xảy ra lỗi trong quá trình xử lý.',
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressGeneratorToken(Request $request) {
        try {
            $userData = User::where('api_token', $request->header('Drk-Token'))->first();
            if(!$request->header('Drk-Token')) {
                return response()->json([
                    'status' => 'UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không được bỏ trống.',
                ]);
            } else if(!$userData) {
                return response()->json([
                    'status' => 'UNAUTHORIZED',
                    'code' => 401,
                    'message' => 'Mã truy cập người dùng không tồn tại trong hệ thống.',
                ]);
            } else if($userData->statusAccount !== 'Active') {
                return response()->json([
                    'status' => 'LOCKED',
                    'code' => 423,
                    'message' => 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.',
                ]);
            } else {
                $token = 'eyJpdiI6'.Str::random('248').'==';
                $userData->api_token = $token;
                $userData->save();

                if($userData) {
                    $session = new Session;
                    $session->username = $userData->username;
                    $session->details = 'Thay đổi tsn_token [ ' . $token . ' ], thời gian: '. Carbon::now() . '.';
                    $session->ipAddress = $request->ip();
                    $session->created_at = Carbon::now();
                    $session->updated_at = Carbon::now();
                    $session->save();

                    return response()->json([
                        'status' => 'OK',
                        'code' => 200,
                        'message' => 'Cập nhật thành công',
                    ]);
                } else {
                    return response()->json([
                        'status' => 'BAD GATEWAY',
                        'code' => 502,
                        'message' => 'Đã xảy ra lỗi trong quá trình xử lý.',
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressUpdateTelegram(Request $request) {
        try {
            //ANTI SPAM LIMIT
            $throttleKey = 'anti_cheat';
            $lastRequestTime = Cache::get($throttleKey);

            if ($lastRequestTime && now()->diffInSeconds($lastRequestTime) < 3) {
                return response()->json([
                    'code' => 429,
                    'message' => 'Bạn đã thao tác quá nhanh, vui lòng thử lại...',
                    'status' => 'TOO MANY REQUESTS'
                ]);
            }

            Cache::put($throttleKey, now(), 5);
            //END ANTI SPAM LIMIT

            if(!Auth::check()) {
                return response()->json([
                    'code' => 401,
                    'message' => 'Tài khoản chưa được đăng nhập.',
                    'status' => 'UNAUTHORIZED',
                ]);
            }

            $validator = Validator::make($request->all(), [
                'telegram_id'       => 'required|string|unique:users,telegram_id'
            ], [
                'telegram_id.required' => 'Mã chat_id không được bỏ trống.',
                'telegram_id.string' => 'Mã chat_id phải dưới dạng chuỗi.',
                'telegram_id.unique' => 'Mã chat_id đã tồn tại trong hệ thống.'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 404,
                    'message' => $validator->errors()->first(),
                    'status' => 'NOT FOUND'
                ]);
            } else {
                $message = "Chúc mừng tài khoản ". Auth::user()->username ." đã liên kết thành công với bot thông báo của hệ thống chúng tôi.";
                $verify_access = sendTelegram(settings('telegramBotToken'), $request->telegram_id, $message);

                if($verify_access) {
                    $user = User::where('username', Auth::user()->username)->first();
                    $user->telegram_id = $request->telegram_id;
                    $user->telegram_status = 'on';

                    if($user) {
                        $user->save();

                        return response()->json([
                            'status' => 'OK',
                            'code' => 200,
                            'message' => 'Liên kết thành công',
                        ]);
                    } else {
                        return response()->json([
                            'status' => 'BAD GATEWAY',
                            'code' => 502,
                            'message' => 'Liên kết thất bại do chat_id không tồn tại hoặc bạn chưa tham gia bot.',
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 'BAD GATEWAY',
                        'code' => 502,
                        'message' => "Lỗi không thể cấu hình liên kết Telegram.",
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressStatistic(Request $request) {
        try {
            $title = ucwords('Biến động số dư');

            $query = Transaction::where('username', Auth::user()->username)->orderByDesc('id');
            $search = $request->input('search');

            if ($search) {
                $transactions = $query->where(function ($subquery) use ($search) {
                    $subquery->where('id', 'like', "%$search%")
                        ->orWhere('tranCode', 'like', "%$search%")
                        ->orWhere('remark', 'like', "%$search%")
                        ->orWhere('beforeAmount', 'like', "%$search%")
                        ->orWhere('detail', 'like', "%$search%")
                        ->orWhere('created_at', 'like', "%$search%");
                });
            }

            $type = $request->input('type');
            if($type) {
                $query->where('type', $type);
            }

            $transactions = $query->paginate(8);
            $transactions->appends(['search' => $search, 'type' => $type]);
            $listTransaction = [];
            $sort = 0;

            foreach($transactions as $row) {
                $listTransaction[$sort] = $row;
                $listTransaction[$sort]['tranCode'] = $row['tranCode'];
                $listTransaction[$sort]['typeTran'] = $row['typeTran'];
                $listTransaction[$sort]['remark'] = $row['remark'];
                $listTransaction[$sort]['amount'] = $row['beforeAmount'];
                $listTransaction[$sort]['detail'] = $row['detail'];
                $listTransaction[$sort]['created_at'] = $row['created_at'];
                $sort++;
            }

            return view('Frontend.Statistic', compact('title', 'transactions'));

        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressProgress(Request $request) {
        try {
            $title = ucwords('Tất cả tiến trình');

            $query = Order::where('username', Auth::user()->username)->orderByDesc('id');
            $search = $request->input('search');

            if ($search) {
                $orders = $query->where(function ($subquery) use ($search) {
                    $subquery->where('id', 'like', "%$search%")
                        ->orWhere('tranCode', 'like', "%$search%")
                        ->orWhere('created_at', 'like', "%$search%");
                });
            }

            $orders = $query->paginate(10);
            $orders->appends(['search' => $search]);
            $listData = [];
            $sort = 0;

            foreach ($orders as $row) {
                $listData[$sort] = $row;
                $listData[$sort]['status'] = $row['status'];
                $listData[$sort]['tranCode'] = $row['tranCode'];
                $listData[$sort]['objectId'] = json_decode($row['extraOrder'], true)['objectId'];
                $listData[$sort]['objectService'] = json_decode($row['extraOrder'], true)['objectService'];
                $listData[$sort]['objectName'] = json_decode($row['extraOrder'], true)['objectName'];
                $listData[$sort]['quantity'] = json_decode($row['extraOrder'], true)['quantity'];
                $listData[$sort]['start'] = $row['start'];
                $listData[$sort]['buff'] = $row['buff'];
                $listData[$sort]['price'] = $row['price'];
                $listData[$sort]['note'] = json_decode($row['extraOrder'], true)['note'];
                $listData[$sort]['created_at'] = $row['created_at'];
                $sort++;
            }

            return view('Frontend.Progress', compact('title', 'orders'));
        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }
}
