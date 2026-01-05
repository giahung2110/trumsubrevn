<?php

namespace App\Http\Controllers\CronJobs;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Price;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function cronPrice(Request $request) {
        if(settings('maintenance') === 'on') {
            return response()->json([
                'status' => 'TSN_MAINTENANCE',
                'code' => 401,
                'message' => 'Hệ thống đang bảo trì nâng cấp chất lượng dịch vụ, vui lòng quay trở lại sau.',
            ]); 
        }

        $client = new Client();
        $response = $client->request("GET", "https://submeta.vn/api/services.php", [
            'timeout' => 5,
            "headers" => [
                'Cookie' => 'Authorization=' . env('APP_TOKEN_API')
            ]
        ]);
        $result = json_decode($response->getBody(), true);
        if(isset($result) && $result['code'] === 200) {
            $data = $result['data'];
            $objectType = array();
            $package = array();

            foreach($data as $services) {
                $objectType[] = $services['objectType'];
                $package[] = $services['package'];
            }
            
            if(empty($request->objectType)) {
                return response()->json([
                    'code' => 400,
                    'message' => 'Gói dịch vụ cần lấy dữ liệu không được bỏ trống.',
                    'status' => 'TSN_REQUEST_ERROR',
                ]);
            }
            if(empty($request->package)) {
                return response()->json([
                    'code' => 400,
                    'message' => 'Dịch vụ cần lấy dữ liệu không được bỏ trống.',
                    'status' => 'TSN_REQUEST_ERROR',
                ]);
            }
            if(in_array($request->objectType, $objectType) && in_array($request->package, $package)) {
                $guzzle = new Client();
                $listPackage = $guzzle->request("POST", "https://submeta.vn/api/services.php", [
                    "timeout" => 15,
                    "headers" => [
                        'Cookie' => 'Authorization=' . env('APP_TOKEN_API')
                    ],
                    "form_params" => [
                        "objectType" => $request->objectType,
                    ]
                ]); 
                $listServer = json_decode($listPackage->getBody(), true);

                if(isset($listServer) && $listServer['code'] === 200) {
                    $dataJson = $listServer['data'];

                    $packages = Package::where('objectType', '=', $request->objectType)->orderByDesc('id')->get();
                    $foundData = null;

                    foreach($packages as $package) {
                        $drakeServer = $package['providerPayload'];
                        $drakeCost = $package['cost'];

                        foreach($dataJson as $services) {
                            if (isset($services) && $services['nameServer'] === $drakeServer) {
                                $foundData = $services;
                                break;
                            }
                        }
                        if($drakeCost !== $foundData['price']) {
                            $priceApi = $foundData['price'];

                            $prices = new Price;
                            $prices->package = $request->package;
                            $prices->objectType = $request->objectType;
                            $prices->objectId = $package->objectId;
                            $prices->priceOld = $package->cost;
                            $prices->priceNew = $foundData['price'];
                            $prices->created_at = Carbon::now();
                            $prices->updated_at = Carbon::now();
                            $prices->save();

                            $package->cost = $priceApi;
                            $package->member = $package['member'] + $foundData['price'] * settings('valueDifference') / 100;
                            $package->collaborators = $package['collaborators'] + $foundData['price'] * settings('valueDifference') / 100;
                            $package->agency = $package['agency'] + $foundData['price'] * settings('valueDifference') / 100;
                            $package->distributor = $package['distributor'] + $foundData['price'] * settings('valueDifference') / 100;
                            $package->save();

                        } 
                        die("Hoàn tất việc cập nhật giá tiền dịch vụ.");      
                    }
                }
            }
        }
    }
}
