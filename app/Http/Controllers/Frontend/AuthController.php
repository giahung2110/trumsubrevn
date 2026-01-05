<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function progressRegister(Request $request) {
        try {
            if($request->isMethod('GET')) {
                $title = ucwords('Đăng ký tài khoản');

                return view('Frontend.Register', compact('title'));
            }
            else if($request->isMethod('POST')) {
                //ANTI SPAM LIMIT
                $throttleKey = 'anti_cheat';
                $lastRequestTime = Cache::get($throttleKey);

                if ($lastRequestTime && now()->diffInSeconds($lastRequestTime) < 3) {
                    return redirect()->back()->with('warning', "Bạn đã thao tác quá nhanh, thử lại sau vài giây...")->withInput();
                }

                Cache::put($throttleKey, now(), 3);
                //END ANTI SPAM LIMIT

                if(Auth::check()) {
                    return redirect()->back()->with('warning', "Tài khoản đã được đăng nhập.")->withInput();
                } else {
                    $validator = Validator::make($request->all(), [
                        'name' => 'required|string|min:6|max:32|different:username',
                        'email'  => 'required|string|email|unique:users,email',
                        'username' => 'required|string|min:6|max:32|alpha_dash|unique:users,username',
                        'password' => 'required|string|min:6|max:64',
                    ], [
                        #name validation
                        'name.required' => 'Tên hiển thị không được bỏ trống.',
                        'name.string' => 'Tên hiển thị phải nhập dưới dạng chuỗi.',
                        'name.min' => 'Tên hiển thị tối thiểu 6 ký tự.',
                        'name.max' => 'Tên hiển thị tối đa 32 ký tự.',
                        'name.different' => 'Tên hiển thị không được giống với tên tài khoản.',
                        #email validation
                        'email.required' => 'Địa chỉ email không được bỏ trống.',
                        'email.string' => 'Địa chỉ email phải nhập dưới dạng chuỗi.',
                        'email.email' => 'Địa chỉ email không hợp lệ.',
                        'email.unique' => 'Địa chỉ email đã tồn tại trong hệ thống.',
                        #username validation
                        'username.required' => 'Tên tài khoản không được bỏ trống.',
                        'username.string' => 'Tên tài khoản phải nhập dưới dạng chuỗi.',
                        'username.min' => 'Tên tài khoản tối thiểu 6 ký tự.',
                        'username.max' => 'Tên tài khoản tối đa 32 ký tự.',
                        'username.alpha_dash' => 'Tên tài khoản chỉ có thể chứa chữ cái, số và dấu gạch ngang.',
                        'username.unique' => 'Tên tài khoản đã tồn tại trong hệ thống.',
                        #password validation
                        'password.required' => 'Mật khẩu không được bỏ trống.',
                        'password.string' => 'Mật khẩu phải nhập dưới dạng chuỗi.',
                        'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
                        'password.max' => 'Mật khẩu tối đa 64 ký tự.',
                    ]);
                    if ($validator->fails()) {
                        return redirect()->back()->with('warning', $validator->errors()->first())->withInput();
                    } else {
                        $existsUser = User::where('username', $request->input('username'))->first();

                        if ($existsUser) {
                            return redirect()->back()->with('warning', 'Tên tài khoản đã tồn tại trong hệ thống.')->withInput();
                        }
                        
                        $user = new User;
                        $user->name = $request->input('name');
                        $user->email = $request->input('email');
                        $user->username = $request->input('username');
                        $user->password = Hash::make($request->input('password'));
                        $user->api_token = 'eyJpdiI6'.Str::random('248').'==';
                        $user->balanced = 0;
                        $user->deposited = 0;
                        $user->avatar = 'https://ui-avatars.com/api/?background=random&name='. sha1($request->name);
                        $user->lastLogin = round(microtime(true) * 1000);
                        $user->ipAddress = $request->ip();
                        $user->created_at = Carbon::now();
                        $user->updated_at = Carbon::now();

                        if(!$existsUser) {
                            $user->save();
                             $messageText = '
┏━━━━━━━━━━━━━┓
┣➤ Tài Khoản: ' . $request->username . '
┣➤ Hành Động: Đăng Ký Tài Khoản
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
┗━━━━━━━━━━━━━┛
                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                            return redirect()->back()->with('success', 'Đăng ký thành công.');
                        } else {
                            return redirect()->back()->with('warning', 'Hệ thống mất quá nhiều thời gian để xử lý, vui lòng thử lại sau vài phút!')->withInput();
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('warning', "Đã xảy ra lỗi: ". $e->getMessage())->withInput();
        }
    }

    public function progressLogin(Request $request) {
        try {
            if($request->isMethod('GET')) {
                $title = ucwords('Đăng nhập tài khoản');

                return view('Frontend.Login', compact('title'));
            } else if($request->isMethod('POST')) {
                //ANTI SPAM LIMIT
                $throttleKey = 'anti_cheat';
                $lastRequestTime = Cache::get($throttleKey);

                if ($lastRequestTime && now()->diffInSeconds($lastRequestTime) < 3) {
                    return redirect()->back()->with('warning', "Bạn đã thao tác quá nhanh, thử lại sau vài giây...")->withInput();
                }

                Cache::put($throttleKey, now(), 3);
                //END ANTI SPAM LIMIT

                if(Auth::check()) {
                    return redirect()->back()->with('warning', "Tài khoản đã được đăng nhập.")->withInput();
                } else {
                    $validator = Validator::make($request->all(), [
                        'username' => 'required|string|min:6|max:32|alpha_dash|exists:users,username',
                        'password' => 'required|string|min:6|max:64',
                    ], [
                        #username validation
                        'username.required' => 'Tên tài khoản không được bỏ trống.',
                        'username.string' => 'Tên tài khoản phải nhập dưới dạng chuỗi.',
                        'username.min' => 'Tên tài khoản tối thiểu 6 ký tự.',
                        'username.max' => 'Tên tài khoản tối đa 32 ký tự.',
                        'username.alpha_dash' => 'Tên tài khoản chỉ có thể chứa chữ cái, số và dấu gạch ngang.',
                        'username.exists' => 'Tên tài khoản không tồn tại trong hệ thống.',
                        #password validation
                        'password.required' => 'Mật khẩu không được bỏ trống.',
                        'password.string' => 'Mật khẩu phải nhập dưới dạng chuỗi.',
                        'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
                        'password.max' => 'Mật khẩu tối đa 64 ký tự.',
                    ]);
                    if ($validator->fails()) {
                        return redirect()->back()->with('warning', $validator->errors()->first())->withInput();
                    } else {
                        $userData = User::where('username', $request->input('username'))->first();
                        if($userData->statusAccount !== 'Active') {
                            return redirect()->back()->with('warning', 'Tài khoản người dùng đã bị vô hiệu hóa bởi nhà phát triển.')->withInput();
                        }

                        if(Auth::attempt($request->only('username', 'password'), $request->has('remember'))) {
                             $messageText = '
┏━━━━━━━━━━━━━┓
┣➤ Tài Khoản: ' . Auth::user()->username . '
┣➤ Hành Động: Đăng Nhập Tài Khoản
┣➤ Số Dư: ' . number_format(Auth::user()->balanced) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
┗━━━━━━━━━━━━━┛
                                                    ';

                                                    sendTelegram(settings('telegramToken'), settings('telegramId'), $messageText);
                            if(Auth::user()->telegram_status === 'on') {
                                $message = '
┏━━━━━━━━━━━━━┓
┣➤ Tài Khoản: ' . Auth::user()->username . '
┣➤ Hành Động: Đăng Nhập Tài Khoản
┣➤ Số Dư: ' . number_format(Auth::user()->balanced) . 'đ'.'
┣➤ Thời Gian: ' . Carbon::now() . '
┣➤ Địa Chỉ IP: ' . $request->ip() . '
┗━━━━━━━━━━━━━┛
';
                                sendTelegram(settings('telegramBotToken'), Auth::user()->telegram_id, $message);
                            }
    
                            $session = new Session;
                            $session->username = $request->username;
                            $session->details = 'Đăng nhập thành công, phiên: ' . round(microtime(true) * 1000) . '.';
                            $session->ipAddress = $request->ip();
                            $session->created_at = Carbon::now();
                            $session->updated_at = Carbon::now();
                            $session->save();
    
                            $userData->lastLogin = round(microtime(true) * 1000);
                            $userData->save();
    
                            return redirect()->back()->with('success', 'Đăng nhập thành công.');
                        } else {
                            return redirect()->back()->with('warning', 'Sai tài khoản hoặc mật khẩu không đúng.')->withInput();
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('warning', "Đã xảy ra lỗi: ". $e->getMessage())->withInput();
        }
    }

    public function progressLogout() {
        try {
            Auth::logout();
            return redirect()->route('auth.login');
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'BAD REQUEST',
                'message' => 'Đã xảy ra lỗi: ' .$e->getMessage(),
                'code' => 503
            ]);
        }
    }
}
