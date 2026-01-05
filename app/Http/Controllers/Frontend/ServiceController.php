<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Package;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function progressServices(Request $request) {
        try {
            $title = ucwords('Cấp bậc & bảng giá');

            $categories = Category::orderBy('id', 'asc')->get();
            $services = Service::where('status', 'on')->orderBy('id', 'asc')->get();
            $packages = Package::where('visibility', 'on')->orderBy('objectId', 'asc')->get();
            $servers = [];
            
            foreach ($packages as $package) {
                $servers[] = [
                    'objectType' => $package->objectType,
                    'objectId' => $package->objectId,
                    'name' => $package->name,
                    'details' => $package->details,
                    'quantity_status' => $package->quantity_status,
                    'reaction_status' => $package->reaction_status,
                    'reaction_data' => $package->reaction_data,
                    'comments_status' => $package->comments_status,
                    'comments_data' => $package->comments_data,
                    'minutes_status' => $package->minutes_status,
                    'minutes_data' => $package->minutes_data,
                ];
            }
            return view('Frontend.Services', compact('title', 'services', 'categories', 'packages'));
            
        } catch (\Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Đã xảy ra lỗi: ' . $e->getMessage(),
                'status' => 'INTERNAL SERVER ERROR',
            ]);
        }
    }

    public function progressOrder(Request $request, $service = null, $package = null) {
        try {
            $serviceData = Category::where('path', '=', $service)->first();
            if($serviceData) {
                $packageData = Service::where(['path' => $package, 'status' => 'on'])->first();
                if($packageData) {

                    $title = ucfirst($packageData['title']. ' ' . ucfirst($serviceData['code']));
                    $note = $packageData['note'];
                    $service = $packageData['objectType'];
                    $package = $packageData['code'];
                    $servers = Package::where(['objectType' => $packageData->objectType, 'visibility' => 'on'])->orderBy('objectId', 'asc')->get() ?? null;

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

                    foreach($orders as $row) {
                        $listData[$sort] = $row;
                        $listData[$sort]['tranCode'] = $row['tranCode'];
                        $listData[$sort]['objectService'] = json_decode($row['extraOrder'], true)['objectService'];
                        $listData[$sort]['objectId'] = json_decode($row['extraOrder'], true)['objectId'];
                        $listData[$sort]['objectName'] = json_decode($row['extraOrder'], true)['objectName'];
                        $listData[$sort]['quantity'] = json_decode($row['extraOrder'], true)['quantity'];
                        $listData[$sort]['start'] = $row['start'];
                        $listData[$sort]['buff'] = $row['buff'];
                        $listData[$sort]['note'] = json_decode($row['extraOrder'], true)['note'];
                        $listData[$sort]['price'] = json_decode($row['extraOrder'], true)['price'];
                        $listData[$sort]['payment'] = json_decode($row['extraOrder'], true)['payment'];
                        $listData[$sort]['status'] = $row['status'];
                        $listData[$sort]['created_at'] = $row['created_at'];
                        $sort++;
                    }

                    return view('Frontend.Order', compact('title', 'serviceData', 'packageData', 'servers', 'service', 'package', 'orders', 'note'));
                } else {
                    return response()->json([
                        'code' => 403,
                        'message' => 'You do not have permission to access the operation.',
                        'status' => 'FORBIDDEN',
                    ]);
                }
            } else {
                return response()->json([
                    'code' => 403,
                    'message' => 'You do not have permission to access the operation.',
                    'status' => 'FORBIDDEN',
                ]);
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
