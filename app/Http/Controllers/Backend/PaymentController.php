<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Gateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class PaymentController extends Controller
{
    public function progressPayment(Request $request, $page) {
        try {
            if($request->isMethod('GET')) {
                $title = "Cấu hình thanh toán";

                $mbb = Gateway::where('bankCode', '=', 'mb')->first();
                $vcb = Gateway::where('bankCode', '=', 'vcb')->first();
                $momo = Gateway::where('bankCode', '=', 'momo')->first();

                return view('Backend.Gateway.Payment', compact('title', 'vcb', 'mbb', 'momo'));
            }
            else if($request->isMethod('POST')) {
                if($page === 'momo') {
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
                        foreach($request->all() as $key => $value) {
                            Gateway::where('bankCode', 'momo')->update([
                                $key => $value
                            ]);
                        }
                        return response()->json([
                            'code' => 200,
                            'message' => 'Lưu thành công.',
                            'status' => 'OK'
                        ]);
                    }
                }
                else if($page === 'mbbank') {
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
                        foreach($request->all() as $key => $value) {
                            Gateway::where('bankCode', 'mb')->update([
                                $key => $value
                            ]);
                        }
                        return response()->json([
                            'code' => 200,
                            'message' => 'Lưu thành công.',
                            'status' => 'OK'
                        ]);
                    }
                }
                else if($page === 'vietcombank') {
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
                        foreach($request->all() as $key => $value) {
                            Gateway::where('bankCode', 'vcb')->update([
                                $key => $value
                            ]);
                        }
                        return response()->json([
                            'code' => 200,
                            'message' => 'Lưu thành công.',
                            'status' => 'OK'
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
}
