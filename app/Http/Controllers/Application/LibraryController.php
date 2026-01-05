<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function findIDfromPath(Request $request) {
        if(empty($request->link)) {
            return response()->json([
                "status" => "NOT FOUND",
                "message" => "Trường đường dẫn không được bỏ trống.",
                "code" => 404,
                "data" => [
                    "id" => "",
                    "name" => "",
                ]
            ]);
        } else {
            if(strpos($request->link, "facebook.com") !== false) {
                //LẤY UID
                $client = new Client();
                $response = $client->request('POST', 'https://id.traodoisub.com/api.php', [
                    'form_params' => [
                        'link' => $request->link
                    ]
                ]);
                $result = json_decode($response->getBody(), true);
              
                if(isset($result) && $result['code'] == 200) {
                    return response()->json([
                        "status" => "OK",
                        "message" => "Lấy thành công.",
                        "code" => 200,
                        "data" => [
                            "id" => $result['id'],
                        ]
                    ]); 
                }
            }
            if(strpos($request->link, "tiktok.com") !== false) {
                $parts = explode('@', $request->link);
                $username = $parts[1];

                if(isset($username) && $username) {
                    return response()->json([
                        "status" => "OK",
                        "message" => "Lấy thành công.",
                        "code" => 200,
                        "data" => [
                            "id" => $username,
                        ]
                    ]); 
                }
            }
            if(strpos($request->link, "instagram.com") !== false) {
                $parts = explode('/', $request->link);
                $username = $parts[3];

                if(isset($username) && $username) {
                    return response()->json([
                        "status" => "OK",
                        "message" => "Lấy thành công.",
                        "code" => 200,
                        "data" => [
                            "id" => $username,
                        ]
                    ]); 
                }
            } else {
                return response()->json([
                    "status" => "OK",
                    "message" => "Lấy thành công.",
                    "code" => 200,
                    "data" => [
                        "id" => $request->link,
                    ]
                ]); 
            }
        }
    }
}
