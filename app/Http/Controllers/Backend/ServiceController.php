<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function __construct() {
        $this->middleware('admin');
    }

    public function progressMenu(Request $request, $page) {
        try {
            if($request->isMethod('GET')) {
                if($page === 'platform') {
                    $title = 'Quản lý nền tảng';

                    $query = Category::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $services = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('code', 'like', "%$search%")
                                ->orWhere('name', 'like', "%$search%")
                                ->orWhere('icon', 'like', "%$search%")
                                ->orWhere('path', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $services = $query->paginate(10);
                    $services->appends(['search' => $search]);
                    $dataList = [];
                    $sort = 0;

                    foreach($services as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['code'] = $row['code'];
                        $dataList[$sort]['name'] = $row['name'];
                        $dataList[$sort]['icon'] = $row['icon'];
                        $dataList[$sort]['path'] = $row['path'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Menu.Platform', compact('title', 'services'));
                }
                else if($page === 'detail-platform') {
                    $code = $request->input('code');
                    $codeData = Category::where('code', $code)->first();

                    if($codeData) {
                        $title = 'Chỉnh sửa nền tảng';
                        session(['code' => $codeData->code]);
                        return view('Backend.Menu.Detail-Platform', compact('title', 'codeData'));
                    } else {
                        return redirect()->route('adminRemote.menu.page', 'platform');
                    }
                }
                else if($page === 'service') {
                    $title = 'Quản lý dịch vụ';

                    $query = Service::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $services = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('code', 'like', "%$search%")
                                ->orWhere('title', 'like', "%$search%")
                                ->orWhere('package', 'like', "%$search%")
                                ->orWhere('details', 'like', "%$search%")
                                ->orWhere('path', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $type = $request->input('service');
                    $status = $request->input('status');
              
                    if ($type) {
                        $query->where('code', $type);
                    }
                    if ($status) {
                        $query->where('status', $status);
                    }

                    $services = $query->paginate(10);
                    $services->appends(['search' => $search, 'service' => $type, 'status' => $status]);
                    $dataList = [];
                    $sort = 0;

                    foreach($services as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['code'] = $row['code'];
                        $dataList[$sort]['title'] = $row['title'];
                        $dataList[$sort]['package'] = $row['package'];
                        $dataList[$sort]['objectType'] = $row['objectType'];
                        $dataList[$sort]['details'] = $row['details'];
                        $dataList[$sort]['path'] = $row['path'];
                        $dataList[$sort]['status'] = $row['status'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }
                    
                    return view('Backend.Menu.Service', compact('title', 'services'));
                }
                else if($page === 'detail-service') {
                    $id = $request->input('id');
                    $codeData = Service::where('id', $id)->first();
                 
                    if($codeData) {
                        $title = 'Chỉnh sửa dịch vụ';
                        session(['id' => $codeData->id]);

                        return view('Backend.Menu.Detail-Service', compact('title', 'codeData'));
                    } else {
                        return redirect()->route('adminRemote.menu.page', 'service');
                    }
                }
                else if($page === 'package') {
                    $title = 'Quản lý máy chủ';

                    $query = Package::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $services = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('objectId', 'like', "%$search%")
                                ->orWhere('name', 'like', "%$search%")
                                ->orWhere('details', 'like', "%$search%")
                                ->orWhere('getUID', 'like', "%$search%")
                                ->orWhere('min', 'like', "%$search%")
                                ->orWhere('max', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $display = $request->input('display');
                    $status = $request->input('status');
                    $service = $request->input('service');
              
                    if ($display) {
                        $query->where('visibility', $display);
                    }
                    if ($status) {
                        $query->where('status', $status);
                    }
                    if ($service) {
                        $query->where('objectType', $service);
                    }

                    $services = $query->paginate(10);
                    $services->appends(['search' => $search, 'display' => $display, 'status' => $status, 'service' => $service]);
                    $dataList = [];
                    $sort = 0;

                    foreach($services as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['objectType'] = $row['objectType'];
                        $dataList[$sort]['objectId'] = $row['objectId'];
                        $dataList[$sort]['name'] = $row['name'];
                        $dataList[$sort]['details'] = $row['details'];
                        $dataList[$sort]['getUID'] = $row['getUID'];
                        $dataList[$sort]['min'] = $row['min'];
                        $dataList[$sort]['max'] = $row['max'];
                        $dataList[$sort]['member'] = $row['member'];
                        $dataList[$sort]['collaborators'] = $row['collaborators'];
                        $dataList[$sort]['agency'] = $row['agency'];
                        $dataList[$sort]['distributor'] = $row['distributor'];
                        $dataList[$sort]['status'] = $row['status'];
                        $dataList[$sort]['visibility'] = $row['visibility'];
                        $dataList[$sort]['quantity_status'] = $row['quantity_status'];
                        $dataList[$sort]['reaction_status'] = $row['reaction_status'];
                        $dataList[$sort]['comments_status'] = $row['comments_status'];
                        $dataList[$sort]['minutes_status'] = $row['minutes_status'];
                        $dataList[$sort]['providerName'] = $row['providerName'];
                        $dataList[$sort]['providerPackage'] = $row['providerPackage'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Menu.Package', compact('title', 'services'));
                }
                else if($page === 'detail-package') {
                    $id = $request->input('id');
                    $codeData = Package::where('id', $id)->first();
                 
                    if($codeData) {
                        $title = 'Chỉnh sửa máy chủ';
                        session(['id' => $codeData->id]);

                        return view('Backend.Menu.Detail-Package', compact('title', 'codeData'));
                    } else {
                        return redirect()->route('adminRemote.menu.page', 'package');
                    }
                } else {
                    return response()->json([
                        'code' => 404,
                        'message' => 'E_ROUTE_NOT_FOUND: Cannot ' . request()->method() . ': ' . request()->path(),
                        'status' => 'NOT FOUND'
                    ]);
                }
            }
            else if($request->isMethod('POST')) {
                if($page === 'create-platform') {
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
                            'name' => 'required|string|unique:categories,name',
                            'path' => 'required|string',
                            'icon' => 'required|string',
                        ], [
                            #validation name
                            'name.required' => 'Tên dịch vụ không được bỏ trống.',
                            'name.string' => 'Tên dịch vụ phải dưới dạng chuỗi.',
                            'name.unique' => 'Tên dịch vụ đã tồn tại trên hệ thống.',
                            #validation path
                            'path.required' => 'Đường dẫn dịch vụ không được bỏ trống.',
                            'path.string' => 'Đường dẫn dịch vụ phải dưới dạng chuỗi.',
                            #validation icon
                            'icon.required' => 'Biểu tượng dịch vụ không được bỏ trống.',
                            'icon.string' => 'Biểu tượng dịch vụ phải dưới dạng chuỗi.',
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                           
                            $category = new Category;
                            $category->username = Auth::user()->username;
                            $category->code = strtolower($request->path);
                            $category->path = $request->path;
                            $category->name = $request->name;
                            $category->icon = $request->icon;
                            $category->created_at = Carbon::now();
                            $category->updated_at = Carbon::now();

                            if($category) {
                                $category->save();

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Tạo thành công.',
                                    'status' => 'NOT FOUND'
                                ]);
                            } else {
                                return response()->json([
                                    'code' => 404,
                                    'message' => "Hệ thống đã xảy ra lỗi.",
                                    'status' => 'NOT FOUND'
                                ]);
                            }
                        }
                    }
                }
                else if($page === 'detail-platform') {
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
                        $keyData = Category::where('code', session('code'))->first();

                        if($keyData) {
                            $validator = Validator::make($request->all(), [
                                'code' => 'required|string',
                                'name' => 'required|string',
                                'path' => 'required|string',
                                'icon' => 'required|string',
                            ], [
                                #validation name
                                'name.required' => 'Tên dịch vụ không được bỏ trống.',
                                'name.string' => 'Tên dịch vụ phải dưới dạng chuỗi.',
                                'name.unique' => 'Tên dịch vụ đã tồn tại trên hệ thống.',
                                #validation path
                                'path.required' => 'Đường dẫn dịch vụ không được bỏ trống.',
                                'path.string' => 'Đường dẫn dịch vụ phải dưới dạng chuỗi.',
                                #validation icon
                                'icon.required' => 'Biểu tượng dịch vụ không được bỏ trống.',
                                'icon.string' => 'Biểu tượng dịch vụ phải dưới dạng chuỗi.',
                            ]);
                            if ($validator->fails()) {
                                return response()->json([
                                    'code' => 404,
                                    'message' => $validator->errors()->first(),
                                    'status' => 'NOT FOUND'
                                ]);
                            } else {
                                $keyData->code = $request->code;
                                $keyData->path = $request->path;
                                $keyData->name = $request->name;
                            
                                if($keyData) {
                                    $keyData->save();

                                    return response()->json([
                                        'code' => 200,
                                        'message' => 'Lưu thành công.',
                                        'status' => 'NOT FOUND'
                                    ]);
                                } else {
                                    return response()->json([
                                        'code' => 404,
                                        'message' => "Hệ thống đã xảy ra lỗi.",
                                        'status' => 'NOT FOUND'
                                    ]);
                                }
                            }
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => "Hệ thống đã xảy ra lỗi.",
                                'status' => 'NOT FOUND'
                            ]);
                        }
                    }
                }
                else if($page === 'remove-platform') {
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
                        $serviceData = Category::where('code', $request->code)->first();
                        if($serviceData) {
                            $serviceData->delete();
    
                            return response()->json([
                                'code' => 200,
                                'message' => 'Xóa thành công.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => 'Dịch vụ không tồn tại.',
                                'status' => 'NOT FOUND'
                            ]);
                        }
                    }
                }
                else if($page === 'create-service') {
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
                            'platform' => 'required|string|exists:categories,code',
                            'title' => 'required|string|unique:services,title',
                            'path' => 'required|string|unique:services,path',
                            'details' => 'required|string',
                            'status' => 'required|string|in:on,off',
                        ], [
                            #validation platform
                            'platform.required' => 'Tên nền tảng không được bỏ trống.',
                            'platform.string' => 'Tên nền tảng phải dưới dạng chuỗi.',
                            'platform.exists' => 'Tên nền tảng không tồn tại trên hệ thống.',
                            #validation name
                            'title.required' => 'Tên dịch vụ không được bỏ trống.',
                            'title.string' => 'Tên dịch vụ phải dưới dạng chuỗi.',
                            'title.unique' => 'Tên dịch vụ đã tồn tại trên hệ thống.',
                            #validation path
                            'path.required' => 'Đường dẫn dịch vụ không được bỏ trống.',
                            'path.string' => 'Đường dẫn dịch vụ phải dưới dạng chuỗi.',
                            #validation details
                            'details.required' => 'Chú thích không được bỏ trống.',
                            'details.string' => 'Chú thích phải dưới dạng chuỗi.',
                            #validation status
                            'status.required' => 'Trạng thái dịch vụ không được bỏ trống.',
                            'status.string' => 'Trạng thái dịch vụ phải dưới dạng chuỗi.',
                            'status.in' => 'Trạng thái dịch vụ đã chọn không hợp lệ.',
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                            $service = new Service;
                            $service->code = $request->platform;
                            $service->title = $request->title;
                            $service->package = str_replace("-", "_", $request->path);
                            $service->objectType = str_replace("-", "_", $request->path);
                            $service->details = $request->input('details');
                            $service->note = $request->input('note');
                            $service->path = $request->path;
                            $service->status = $request->status;
                            $service->created_at = Carbon::now();
                            $service->updated_at = Carbon::now();

                            if($service) {
                                $service->save(); 

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Tạo thành công.',
                                    'status' => 'NOT FOUND'
                                ]);
                            } else {
                                return response()->json([
                                    'code' => 404,
                                    'message' => "Hệ thống đã xảy ra lỗi.",
                                    'status' => 'NOT FOUND'
                                ]);
                            }
                        }
                    }
                }
                else if($page === 'detail-service') {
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
                        $keyData = Service::where('id', session('id'))->first();

                        if($keyData) {
                            $validator = Validator::make($request->all(), [
                                'platform' => 'required|string|exists:categories,code',
                                'title' => 'required|string',
                                'path' => 'required|string',
                                'details' => 'required|string',
                                'objectType' => 'required|string',
                                'status' => 'required|string|in:on,off',
                            ], [
                                #validation platform
                                'platform.required' => 'Tên nền tảng không được bỏ trống.',
                                'platform.string' => 'Tên nền tảng phải dưới dạng chuỗi.',
                                'platform.exists' => 'Tên nền tảng không tồn tại trên hệ thống.',
                                #validation name
                                'name.required' => 'Tên dịch vụ không được bỏ trống.',
                                'name.string' => 'Tên dịch vụ phải dưới dạng chuỗi.',
                                'name.unique' => 'Tên dịch vụ đã tồn tại trên hệ thống.',
                                #validation path
                                'path.required' => 'Đường dẫn dịch vụ không được bỏ trống.',
                                'path.string' => 'Đường dẫn dịch vụ phải dưới dạng chuỗi.',
                                #validation details
                                'details.required' => 'Chú thích không được bỏ trống.',
                                'details.string' => 'Chú thích phải dưới dạng chuỗi.',
                                #validation status
                                'status.required' => 'Trạng thái dịch vụ không được bỏ trống.',
                                'status.string' => 'Trạng thái dịch vụ phải dưới dạng chuỗi.',
                                'status.in' => 'Trạng thái dịch vụ đã chọn không hợp lệ.',
                            ]);
                            if ($validator->fails()) {
                                return response()->json([
                                    'code' => 404,
                                    'message' => $validator->errors()->first(),
                                    'status' => 'NOT FOUND'
                                ]);
                            } else {
                                $keyData->code = $request->platform;
                                $keyData->title = $request->title;
                                $keyData->path = $request->path;
                                $keyData->details = $request->details;
                                $keyData->note = $request->note;
                                $keyData->objectType = $request->objectType;
                                $keyData->status = $request->status;

                                if($keyData) {
                                    $keyData->save();

                                    return response()->json([
                                        'code' => 200,
                                        'message' => 'Lưu thành công.',
                                        'status' => 'NOT FOUND'
                                    ]);
                                } else {
                                    return response()->json([
                                        'code' => 404,
                                        'message' => "Hệ thống đã xảy ra lỗi.",
                                        'status' => 'NOT FOUND'
                                    ]);
                                }
                            }
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => "Hệ thống đã xảy ra lỗi.",
                                'status' => 'NOT FOUND'
                            ]);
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
                        $serviceData = Service::where('id', $request->id)->first();
                        if($serviceData) {
                            $serviceData->delete();
    
                            return response()->json([
                                'code' => 200,
                                'message' => 'Xóa thành công.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => 'Dịch vụ không tồn tại.',
                                'status' => 'NOT FOUND'
                            ]);
                        }
                    }
                }
                else if($page === 'create-package') {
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
                            'objectType' => 'required|string|exists:services,objectType',
                            'name' => 'required|string',
                            'details' => 'required|string',
                            'packageId' => 'required|string',
                            'getUID' => 'required|string|in:on,off',
                            'min' => 'required|string|numeric',
                            'max' => 'required|string|numeric',
                            'member' => 'required|string',
                            'collaborators' => 'required|string',
                            'agency' => 'required|string',
                            'distributor' => 'required|string',
                            'reaction_status' => 'required|string|in:on,off',
                            'reaction_data' => 'required|string',
                            'quantity_status' => 'required|string|in:on,off',
                            'comments_data' => 'required|string',
                            'comments_status' => 'required|string|in:on,off',
                            'minutes_data' => 'required|string',
                            'minutes_status' => 'required|string|in:on,off',
                            'status' => 'required|string|in:on,off',
                            'display' => 'required|string|in:on,off',
                            'providerToken' => 'required|string',
                            'providerPayload' => 'required',
                            'providerServer' => 'required'
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'code' => 404,
                                'message' => $validator->errors()->first(),
                                'status' => 'NOT FOUND'
                            ]);
                        } else {
                            $package = new Package;
                            $package->objectType = $request->objectType;
                            $package->objectId = $request->packageId;
                            $package->name = $request->name;
                            $package->details = $request->details;
                            $package->getUID = $request->getUID;
                            $package->limitDay = $request->limitDay;
                            $package->min = $request->min;
                            $package->max = $request->max;
                            $package->member = $request->member;
                            $package->collaborators = $request->collaborators;
                            $package->agency = $request->agency;
                            $package->distributor = $request->distributor;
                            $package->status = $request->status;
                            $package->visibility = $request->display;
                            $package->quantity_status = $request->quantity_status;
                            $package->reaction_status = $request->reaction_status;
                            $package->reaction_data = $request->reaction_data;
                            $package->comments_status = $request->comments_status;
                            $package->comments_data = $request->comments_data;
                            $package->minutes_status = $request->minutes_status;
                            $package->minutes_data = $request->minutes_data;
                            $package->providerToken = ($request->providerToken);
                            $package->providerServer = ($request->providerServer);
                            $package->providerName = ($request->providerName);
                            $package->providerPayload = ($request->providerPayload);
                            $package->created_at = Carbon::now();
                            $package->updated_at = Carbon::now();

                            if($package) {
                                $package->save();

                                return response()->json([
                                    'code' => 200,
                                    'message' => 'Tạo thành công máy chủ mới.',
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
                else if($page === 'detail-package') {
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
                        $keyData = Package::where('id', session('id'))->first();

                        if($keyData) {
                            foreach($request->all() as $key => $value) {
                                Package::where('id', $keyData->id)->update([
                                    $key => $value
                                ]);
                            }
                            return response()->json([
                                'code' => 200,
                                'message' => 'Lưu thành công, dữ liệu được cập nhật lúc: ' . Carbon::now() . '.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 410,
                                'message' => 'Đã xảy ra lỗi thực hiện.',
                                'status' => 'GONE'
                            ]);
                        }
                    }
                }
                else if($page === 'remove-package') {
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
                        $serviceData = Package::where('id', $request->id)->first();
                        if($serviceData) {
                            $serviceData->delete();
    
                            return response()->json([
                                'code' => 200,
                                'message' => 'Xóa thành công.',
                                'status' => 'OK'
                            ]);
                        } else {
                            return response()->json([
                                'code' => 404,
                                'message' => 'Dịch vụ không tồn tại.',
                                'status' => 'NOT FOUND'
                            ]);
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
