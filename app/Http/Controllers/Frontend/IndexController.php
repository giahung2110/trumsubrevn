<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    public function progressIndex() {
        try {
            $title = ucwords('Trang chủ');
            $statistic = [
                'balance' => Auth::user()->balanced,
                'month' => Transaction::where(['typeTran' => 'Deposit', 'username' => Auth::user()->username, 'remark' => 'add'])->whereMonth('created_at', date('m'))->sum('beforeAmount'),
                'deposit' => Auth::user()->deposited,
                'level' => Auth::user()->levelMember,
            ];
            $notifications = Notification::orderByDesc('id')->get();
            $updates = Update::orderByDesc('id')->get();
            
            return view('Frontend.Index', compact('title', 'statistic', 'notifications', 'updates'));
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'BAD REQUEST',
                'message' => 'Đã xảy ra lỗi: ' .$e->getMessage(),
                'code' => 503
            ]);
        }
    }
}
