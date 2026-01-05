<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Price;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function progressAdmin(Request $request) {
        try {
            $title = "Trang Quản Trị";

            $statistic = [
                '_users' => User::count(),
                '_balance' => User::sum('balanced'),
                '_deposit' => User::sum('deposited'),
                '_members' => User::whereDate('created_at', Carbon::today())->count(),
                '_recharge' => Transaction::where(['typeTran' => 'Deposit', 'remark' => 'add'])->whereDate('created_at', Carbon::today())->sum('beforeAmount'),
                '_purchase' => Transaction::where(['typeTran' => 'Order', 'remark' => 'minus'])->sum('beforeAmount'),
                '_refund' => Transaction::where(['typeTran' => 'Refund', 'remark' => 'add'])->sum('beforeAmount'),
                '_cancel' => Transaction::where(['typeTran' => 'Cancel', 'remark' => 'minus'])->sum('beforeAmount'),
            ];

            $label = [];
            $recharges = [];
            $purchase = [];
            $refund = [];
            $cancel = [];

            for($month = 1; $month <= 12; $month ++) {
                $startDate = Carbon::create(date('Y'), $month, 1)->startOfMonth();
                $endDate = Carbon::create(date('Y'), $month, 1)->endOfMonth();

                $formatMonth = $startDate->format('M');
                $label[] = $formatMonth;

                $recharge = Transaction::where(['typeTran' => 'Deposit'])->whereBetween('created_at', [$startDate, $endDate])->sum('beforeAmount');
                $orders = Transaction::where(['typeTran' => 'Order'])->whereBetween('created_at', [$startDate, $endDate])->sum('beforeAmount');
                $refunded = Transaction::where(['typeTran' => 'Refund'])->whereBetween('created_at', [$startDate, $endDate])->count();
                $canceled = Transaction::where(['typeTran' => 'Cancel'])->whereBetween('created_at', [$startDate, $endDate])->sum('beforeAmount');
        
                $recharges[] = $recharge;
                $purchase[] = $orders;
                $refund[] = $refunded;
                $cancel[] = $canceled;
            }

            $chart = [
                'labels' => $label,
                'recharge' => $recharges,
                'orders' => $purchase,
                'refunded' => $refund,
                'canceled' => $cancel,
            ];

            return view('Backend.Index', compact('title', 'statistic', 'chart'));

        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressPrice(Request $request) {
        try {
            $title = "Bảng giá dịch vụ mới nhất";

            $query = Price::orderByDesc('id');
            $search = $request->input('search');

            if ($search) {
                $prices = $query->where(function ($subquery) use ($search) {
                    $subquery->where('id', 'like', "%$search%")
                        ->orWhere('package', 'like', "%$search%")
                        ->orWhere('objectType', 'like', "%$search%")
                        ->orWhere('objectId', 'like', "%$search%")
                        ->orWhere('priceOld', 'like', "%$search%")
                        ->orWhere('priceNew', 'like', "%$search%")
                        ->orWhere('created_at', 'like', "%$search%");
                });
            }

            $prices = $query->paginate(10);
            $prices->appends(['search' => $search]);
            $dataList = [];
            $sort = 0;

            foreach($prices as $row) {
                $dataList[$sort] = $row;
                $dataList[$sort]['package'] = $row['package'];
                $dataList[$sort]['objectType'] = $row['objectType'];
                $dataList[$sort]['objectId'] = $row['objectId'];
                $dataList[$sort]['priceOld'] = $row['priceOld'];
                $dataList[$sort]['priceNew'] = $row['priceNew'];
                $dataList[$sort]['created_at'] = $row['created_at'];
                $sort++;
            }

            return view('Backend.Price.Service', compact('title', 'prices'));

        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }
}
