<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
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

class UserController extends Controller
{
    public function __construct() {
        $this->middleware('admin');
    }

    public function progressUser(Request $request, $page) {
        try {
            if($request->isMethod('GET')) {
                if($page === 'all') {
                    $title = 'Danh sách người dùng';

                    $statistic = [
                        '_users' => User::count(),
                        '_balances' => User::sum('balanced'),
                        '_access' => Session::whereDate('created_at', Carbon::today())->count(),
                        '_active' => User::where('statusAccount', '=', 'Active')->count(),
                    ];

                    $query = User::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $users = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('name', 'like', "%$search%")
                                ->orWhere('email', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('telegram_id', 'like', "%$search%")
                                ->orWhere('ipAddress', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $levelMember = $request->input('levelMember');
                    $roleMember = $request->input('roleMember');
                    $statusAccount = $request->input('statusAccount');

                    if ($levelMember) {
                        $query->where('levelMember', $levelMember);
                    }
                    if ($roleMember) {
                        $query->where('roleMember', $roleMember);
                    }
                    if ($statusAccount) {
                        $query->where('statusAccount', $statusAccount);
                    }

                    $users = $query->paginate(10);
                    $users->appends(['search' => $search, 'levelMember' => $levelMember, 'roleMember' => $roleMember, 'statusAccount' => $statusAccount]);
                    $dataList = [];
                    $sort = 0;

                    foreach($users as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['name'] = $row['name'];
                        $dataList[$sort]['email'] = $row['email'];
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['api_token'] = $row['api_token'];
                        $dataList[$sort]['balanced'] = $row['balanced'];
                        $dataList[$sort]['deposited'] = $row['deposited'];
                        $dataList[$sort]['levelMember'] = $row['levelMember'];
                        $dataList[$sort]['roleMember'] = $row['roleMember'];
                        $dataList[$sort]['statusAccount'] = $row['statusAccount'];
                        $dataList[$sort]['telegram_id'] = $row['telegram_id'];
                        $dataList[$sort]['telegram_status'] = $row['telegram_status'];
                        $dataList[$sort]['avatar'] = $row['avatar'];
                        $dataList[$sort]['lastLogin'] = $row['lastLogin'];
                        $dataList[$sort]['ipAddress'] = $row['ipAddress'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.User.All', compact('title', 'users', 'statistic'));
                }
                else if($page === 'details') {
                    $username = $request->input('username');
                    $userData = User::where('username', $username)->first();

                    if($userData) {
                        $title = 'Chỉnh sửa người dùng ' . $userData->username;
                        session(['username' => $userData->username]);
                        return view('Backend.User.Details', compact('title', 'userData'));
                    } else {
                        return redirect()->route('adminRemote.user.page', 'all');
                    }
                }

                else if($page === 'balance') {
                    $title = 'Thay đổi số dư người dùng';
                    return view('Backend.User.Balance', compact('title'));
                }

                else if($page === 'transaction') {
                    $title = 'Biến động số dư';

                    $query = Transaction::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $transactions = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('tranCode', 'like', "%$search%")
                                ->orWhere('firstAmount', 'like', "%$search%")
                                ->orWhere('beforeAmount', 'like', "%$search%")
                                ->orWhere('afterAmount', 'like', "%$search%")
                                ->orWhere('detail', 'like', "%$search%")
                                ->orWhere('ipAddress', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $type = $request->input('type');
              
                    if ($type) {
                        $query->where('typeTran', $type);
                    }

                    $transactions = $query->paginate(10);
                    $transactions->appends(['search' => $search, 'type' => $type]);
                    $dataList = [];
                    $sort = 0;

                    foreach($transactions as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['tranCode'] = $row['tranCode'];
                        $dataList[$sort]['typeTran'] = $row['typeTran'];
                        $dataList[$sort]['remark'] = $row['remark'];
                        $dataList[$sort]['firstAmount'] = $row['firstAmount'];
                        $dataList[$sort]['beforeAmount'] = $row['beforeAmount'];
                        $dataList[$sort]['afterAmount'] = $row['afterAmount'];
                        $dataList[$sort]['detail'] = $row['detail'];
                        $dataList[$sort]['ipAddress'] = $row['ipAddress'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.User.Transactions', compact('title', 'transactions'));
                }

                else if($page === 'history') {
                    $title = 'Lịch sử truy cập';

                    $query = Session::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $sessions = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('details', 'like', "%$search%")
                                ->orWhere('ipAddress', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $sessions = $query->paginate(10);
                    $sessions->appends(['search' => $search]);
                    $dataList = [];
                    $sort = 0;

                    foreach($sessions as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['content'] = $row['details'];
                        $dataList[$sort]['ipAddress'] = $row['ipAddress'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.User.History', compact('title', 'sessions'));

                } else {
                    return response()->json([
                        'code' => 404,
                        'message' => 'E_ROUTE_NOT_FOUND: Cannot ' . request()->method() . ': ' . request()->path(),
                        'status' => 'NOT FOUND'
                    ]);
                }
            }
            else if($request->isMethod('POST')) {
                if($page === 'details') {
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

                    Cache::put($throttleKey, now(), 1);
                    //END ANTI SPAM LIMIT

                    if(Auth::check() && Auth::user()->roleMember !== 'admin') {
                        return response()->json([
                            'code' => 403,
                            'message' => 'Bạn không có quyền thao tác.',
                            'status' => 'FORBIDDEN'
                        ]);
                    } else {
                        $userData = User::where('username', session('username'))->first();

                        if($userData) {
                            $userData->name = $request->input('name');
                            $userData->levelMember = $request->input('levelMember');
                            $userData->roleMember = $request->input('roleMember');
                            $userData->statusAccount = $request->input('statusAccount');
                            $userData->save();

                            return response()->json([
                                'status' => 'OK',
                                'code' => 200,
                                'message' => 'Cập nhật thành công',
                            ]);
                        } else {
                            return response()->json([
                                'status' => 'BAD GATEWAY',
                                'code' => 502,
                                'message' => 'Tài khoản người dùng không tồn tại.',
                            ]);
                        }
                    }
                }
                else if($page === 'change-password') {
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

                    Cache::put($throttleKey, now(), 1);
                    //END ANTI SPAM LIMIT

                    if(Auth::check() && Auth::user()->roleMember !== 'admin') {
                        return response()->json([
                            'code' => 403,
                            'message' => 'Bạn không có quyền thao tác.',
                            'status' => 'FORBIDDEN'
                        ]);
                    } else {
                        $validator = Validator::make($request->all(), [
                            'new_password' => 'required|string|min:6|max:64',
                            'confirm_password' => 'required|string|min:6|max:64|same:new_password',
                        ], [
                            #validation new password
                            'new_password.required' => 'Mật khẩu mới không được bỏ trống.',
                            'new_password.string' => 'Mật khẩu mới phải dưới dạng chuỗi.',
                            'new_password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
                            'new_password.max' => 'Mật khẩu mới tối đa 64 ký tự.',
                            #validation confirm password
                            'confirm_password.required' => 'Xác nhận mật khẩu không được bỏ trống.',
                            'confirm_password.string' => 'Xác nhận mật khẩu phải dưới dạng chuỗi.',
                            'confirm_password.min' => 'Xác nhận mật khẩu tối thiểu 6 ký tự.',
                            'confirm_password.max' => 'Xác nhận mật khẩu tối đa 64 ký tự.',
                            'confirm_password.same' => 'Xác nhận mật khẩu không trùng với mật khẩu mới.'
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                            $userData = User::where('username', session('username'))->first();
                            if($userData) {
                                $userData->password = Hash::make($request->new_password);
                                $userData->save();
    
                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Cập nhật thành công.',
                                    'status' => 'OK'
                                ]);
                            } else {
                                return response()->json([
                                    'code' => 404,
                                    'message' => 'Tài khoản người dùng không tồn tại.',
                                    'status' => 'NOT FOUND'
                                ]);
                            }
                        }

                    }
                }
                else if($page === 'remove') {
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

                    Cache::put($throttleKey, now(), 1);
                    //END ANTI SPAM LIMIT

                    if(Auth::check() && Auth::user()->roleMember !== 'admin') {
                        return response()->json([
                            'code' => 403,
                            'message' => 'Bạn không có quyền thao tác.',
                            'status' => 'FORBIDDEN'
                        ]);
                    } else {
                        $userData = User::where('username', $request->username)->first();
                        if($userData) {
                            if($userData['roleMember'] === 'admin') {
                                return response()->json([
                                    'code' => 400,
                                    'message' => 'Tài khoản người dùng là quản trị viên không thể xóa.',
                                    'status' => 'BAD REQUEST'
                                ]);
                            }

                            $userData->delete();
    
                            return response()->json([
                                'code' => 200,
                                'message' => 'Xóa tài khoản <' . $userData['username'] . '> thành công.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => 'Tài khoản người dùng không tồn tại.',
                                'status' => 'NOT FOUND'
                            ]);
                        }
                    }
                }
                else if($page === 'balance') {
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

                    Cache::put($throttleKey, now(), 1);
                    //END ANTI SPAM LIMIT

                    if(Auth::check() && Auth::user()->roleMember !== 'admin') {
                        return response()->json([
                            'code' => 403,
                            'message' => 'Bạn không có quyền thao tác.',
                            'status' => 'FORBIDDEN'
                        ]);
                    } else {
                        $validator = Validator::make($request->all(), [
                            'method' => 'required|string|in:add,minus',
                            'username' => 'required|string|exists:users,username',
                            'amount' => 'required|string',
                            'description' => 'required|string'
                        ], [
                            #validation method
                            'method.required' => 'Hành động không được bỏ trống.',
                            'method.string' => 'Hành động phải dưới dạng chuỗi.',
                            'method.in' => 'Hành động thực hiện không hợp lệ.',
                            #validation username
                            'username.required' => 'Tên tài khoản không được bỏ trống.',
                            'username.string' => 'Tên tài khoản phải dưới dạng chuỗi.',
                            'username.exists' => 'Tên tài khoản không tồn tại trong hệ thống.',
                            #validation amount
                            'amount.required' => 'Số tiền không được bỏ trống.',
                            'amount.string' => 'Số tiền phải dưới dạng chuỗi.',
                            #validation description
                            'description.required' => 'Nội dung không được bỏ trống.',
                            'description.string' => 'Nội dung phải dưới dạng chuỗi.',
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                            $userData = User::where('username', $request->username)->first();
                            if($userData->statusAccount !== 'Active') {
                                return response()->json([
                                    'code' => 400,
                                    'message' => 'Tài khoản người dùng đã bị vô hiệu hóa.',
                                    'status' => 'BAD REQUEST'
                                ]);
                            }
                            if($request->method === 'add') {
                                $transaction = new Transaction;
                                $transaction->username = $request->username;
                                $transaction->tranCode = 'MA' . strtoupper(Str::random(12));
                                $transaction->typeTran  = 'Add';
                                $transaction->remark = 'add';
                                $transaction->firstAmount = $userData->balanced;
                                $transaction->beforeAmount = str_replace(['.', ',', ' '], "", $request->amount);
                                $transaction->afterAmount = str_replace(['.', ',', ' '], "", $request->amount) + $userData->balanced;
                                $transaction->detail = $request->input('description');
                                $transaction->ipAddress = $request->ip();
                                $transaction->created_at = Carbon::now();
                                $transaction->updated_at = Carbon::now();
                                $transaction->save();

                                $userData->balanced = $userData->balanced + str_replace(['.', ','], "", $request->amount);
                                $userData->save();

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Thực hiện giao dịch thành công.',
                                    'status' => 'OK'
                                ]);
                            }
                            else if($request->method === 'minus') {
                                $transaction = new Transaction;
                                $transaction->username = $request->username;
                                $transaction->tranCode = 'MN' . strtoupper(Str::random(12));
                                $transaction->typeTran  = 'Minus';
                                $transaction->remark = 'minus';
                                $transaction->firstAmount = $userData->balanced;
                                $transaction->beforeAmount = str_replace(['.', ',', ' '], "", $request->amount);
                                $transaction->afterAmount = $userData->balanced - str_replace(['.', ',', ' '], "", $request->amount);
                                $transaction->detail = $request->input('description');
                                $transaction->ipAddress = $request->ip();
                                $transaction->created_at = Carbon::now();
                                $transaction->updated_at = Carbon::now();
                                $transaction->save();

                                $userData->balanced = $userData->balanced - str_replace(['.', ','], "", $request->amount);
                                $userData->save();

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Thực hiện giao dịch thành công.',
                                    'status' => 'OK'
                                ]);
                            } else {
                                return response()->json([
                                    'code' => 410,
                                    'message' => 'Đã xảy ra lỗi giao dịch.',
                                    'status' => 'GONE'
                                ]);
                            }
                        }
                    }
                } else {
                    return response()->json([
                        'code' => 404,
                        'message' => 'E_ROUTE_NOT_FOUND: Cannot ' . request()->method() . ': ' . request()->path(),
                        'status' => 'NOT FOUND'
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
}
