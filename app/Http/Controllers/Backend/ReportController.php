<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banking;
use App\Models\Order;
use App\Models\Card;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct() {
        $this->middleware('admin');
    }

    public function progressReport(Request $request, $page) {
        try {
            if($request->isMethod('GET')) {
                if($page === 'banking') {
                    $title = 'Lịch sử chuyển khoản';
                    
                    $query = Banking::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $bankings = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('remark', 'like', "%$search%")
                                ->orWhere('tranId', 'like', "%$search%")
                                ->orWhere('sender', 'like', "%$search%")
                                ->orWhere('amount', 'like', "%$search%")
                                ->orWhere('received', 'like', "%$search%")
                                ->orWhere('comment', 'like', "%$search%")
                                ->orWhere('extras', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $bankings = $query->paginate(10);
                    $bankings->appends(['search' => $search]);
                    $dataList = [];
                    $sort = 0;

                    foreach($bankings as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['remark'] = $row['remark'];
                        $dataList[$sort]['tranId'] = $row['tranId'];
                        $dataList[$sort]['sender'] = $row['sender'];
                        $dataList[$sort]['amount'] = $row['amount'];
                        $dataList[$sort]['received'] = $row['received'];
                        $dataList[$sort]['comment'] = $row['comment'];
                        $dataList[$sort]['extras'] = $row['extras'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Report.Banking', compact('title', 'bankings'));
                }
                else if($page === 'card') {
                    $title = 'Lịch sử nạp thẻ';
                    
                    $query = Card::orderByDesc('id');
                    $search = $request->input('search');
                    
                    if ($search) {
                        $bankings = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('requestId', 'like', "%$search%")
                                ->orWhere('NetworkCode', 'like', "%$search%")
                                ->orWhere('PricesExchange', 'like', "%$search%")
                                ->orWhere('SerialCard', 'like', "%$search%")
                                ->orWhere('NumberCard', 'like', "%$search%")
                                ->orWhere('FeesCard', 'like', "%$search%")
                                ->orWhere('Received', 'like', "%$search%")
                                ->orWhere('status', 'like', "%$search%")
                                ->orWhere('ipAddress	', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $bankings = $query->paginate(10);
                    $bankings->appends(['search' => $search]);
                    $dataList = [];
                    $sort = 0;
                    
                    foreach($bankings as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['requestId'] = $row['requestId'];
                        $dataList[$sort]['NetworkCode'] = $row['NetworkCode'];
                        $dataList[$sort]['PricesExchange'] = $row['PricesExchange'];
                        $dataList[$sort]['SerialCard'] = $row['SerialCard'];
                        $dataList[$sort]['NumberCard'] = $row['NumberCard'];
                        $dataList[$sort]['FeesCard'] = $row['FeesCard'];
                        $dataList[$sort]['Received'] = $row['Received'];
                        $dataList[$sort]['status'] = $row['status'];
                        $dataList[$sort]['ipAddress'] = $row['ipAddress'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Report.Card', compact('title', 'bankings'));
                }
                else if($page === 'purchase') {
                    $title = 'Lịch sử mua hàng';
                    
                    $query = Order::orderByDesc('id');
                    $search = $request->input('search');

                    if ($search) {
                        $orders = $query->where(function ($subquery) use ($search) {
                            $subquery->where('id', 'like', "%$search%")
                                ->orWhere('username', 'like', "%$search%")
                                ->orWhere('orderSource', 'like', "%$search%")
                                ->orWhere('orderId', 'like', "%$search%")
                                ->orWhere('tranCode', 'like', "%$search%")
                                ->orWhere('start', 'like', "%$search%")
                                ->orWhere('buff', 'like', "%$search%")
                                ->orWhere('price', 'like', "%$search%")
                                ->orWhere('payment', 'like', "%$search%")
                                ->orWhere('status', 'like', "%$search%")
                                ->orWhere('ipAddress', 'like', "%$search%")
                                ->orWhere('created_at', 'like', "%$search%");
                        });
                    }

                    $status = $request->input('status');
                    if($status) {
                        $query->where('status', $status);
                    }

                    $orders = $query->paginate(10);
                    $orders->appends(['search' => $search, 'status' => $status]);
                    $dataList = [];
                    $sort = 0;

                    foreach($orders as $row) {
                        $dataList[$sort] = $row;
                        $dataList[$sort]['username'] = $row['username'];
                        $dataList[$sort]['orderId'] = $row['orderId'];
                        $dataList[$sort]['tranCode'] = $row['tranCode'];
                        $dataList[$sort]['objectId'] = json_decode($row['extraOrder'], true)['objectId'];
                        $dataList[$sort]['objectService'] = json_decode($row['extraOrder'], true)['objectService'];
                        $dataList[$sort]['objectName'] = json_decode($row['extraOrder'], true)['objectName'];
                        $dataList[$sort]['quantity'] = json_decode($row['extraOrder'], true)['quantity'];
                        $dataList[$sort]['reaction'] = json_decode($row['extraOrder'], true)['reaction'];
                        $dataList[$sort]['comments'] = json_decode($row['extraOrder'], true)['comments'];
                        $dataList[$sort]['minutes'] = json_decode($row['extraOrder'], true)['minutes'];
                        $dataList[$sort]['start'] = $row['start'] ?? 0;
                        $dataList[$sort]['buff'] = $row['buff'];
                        $dataList[$sort]['price'] = $row['price'];
                        $dataList[$sort]['payment'] = $row['payment'];
                        $dataList[$sort]['status'] = $row['status'];
                        $dataList[$sort]['ipAddress'] = $row['ipAddress'];
                        $dataList[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Backend.Report.Purchase', compact('title', 'orders'));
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
    
    public function progressOrder(Request $request, $id) {
        try {
            $listServices = Order::where('id', $id)->first(); 
             if($listServices)
            {
                foreach($request->all() as $name => $value)
                {
                    Order::where('id', $listServices->id)->update([
                        $name => $value
                    ]);
                }
                return response()->json(['status' => true, 'code' => 200, 'message' => "Lưu thành công!"]);
            }
            else
            {
                return response()->json(['status' => false, 'code' => 400, 'message' => 'Loại dịch vụ không hỗ trợ.']);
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
