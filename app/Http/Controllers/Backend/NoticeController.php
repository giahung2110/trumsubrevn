<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Update;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class NoticeController extends Controller
{
    public function progressNotify(Request $request, $page) {
        try {
            if($request->isMethod('GET')) {
                if($page === 'system') {
                    $title = 'Thông báo người dùng';

                    $query = Notification::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $notifications = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('color', 'like', "%$search%")
                                ->orWhere('title', 'like', "%$search%")
                                ->orWhere('content', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $notifications = $query->paginate(10);
                    $notifications->appends(['search' => $search]);
                    $dataList = [];
                    $sort = 0;

                    foreach($notifications as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['color'] = $row['color'];
                        $dataList[$sort]['title'] = $row['title'];
                        $dataList[$sort]['content'] = $row['content'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Notify.System', compact('title', 'notifications'));
                
                }
                else if($page === 'service') {
                    $title = 'Thông báo dịch vụ';

                    $query = Update::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $notifications = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('title', 'like', "%$search%")
                                ->orWhere('content', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $notifications = $query->paginate(10);
                    $notifications->appends(['search' => $search]);
                    $dataList = [];
                    $sort = 0;

                    foreach($notifications as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['title'] = $row['title'];
                        $dataList[$sort]['content'] = $row['content'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Notify.Service', compact('title', 'notifications'));
                
                } else {
                    return response()->json([
                        'code' => 404,
                        'message' => 'E_ROUTE_NOT_FOUND: Cannot ' . request()->method() . ': ' . request()->path(),
                        'status' => 'NOT FOUND'
                    ]);
                }
            }
            else if($request->isMethod('POST')) {
                if($page === 'system-new') {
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
                            'color' => 'required|string',
                            'title' => 'required|string',
                            'content' => 'required|string',
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                            $notification = new Notification;
                            $notification->username = Auth::user()->username;
                            $notification->color = $request->color;
                            $notification->title = $request->title;
                            $notification->content = $request->content;
                            $notification->created_at = Carbon::now();
                            $notification->updated_at = Carbon::now();

                            if($notification) {
                                $notification->save();

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Tạo thành công.',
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
                }
                else if($page === 'remove-system') {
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
                        $userData = Notification::where('id', $request->id)->first();
                        if($userData) {
                            $userData->delete();
    
                            return response()->json([
                                'code' => 200,
                                'message' => 'Xóa thành công.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => 'Nội dung không tồn tại.',
                                'status' => 'NOT FOUND'
                            ]);
                        }
                    }
                }
                else if($page === 'service-new') {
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
                            'title' => 'required|string',
                            'content' => 'required|string',
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                            $notification = new Update;
                            $notification->username = Auth::user()->username;
                            $notification->title = $request->title;
                            $notification->content = $request->content;
                            $notification->created_at = Carbon::now();
                            $notification->updated_at = Carbon::now();

                            if($notification) {
                                $notification->save();

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Tạo thành công.',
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
                }
                else if($page === 'remove-service') {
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
                        $userData = Update::where('id', $request->id)->first();
                        if($userData) {
                            $userData->delete();
    
                            return response()->json([
                                'code' => 200,
                                'message' => 'Xóa thành công.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => 'Nội dung không tồn tại.',
                                'status' => 'NOT FOUND'
                            ]);
                        }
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
