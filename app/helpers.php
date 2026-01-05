<?php

use App\Models\Package;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

if(!function_exists('settings')) {
    function settings($name) {
        return Setting::where('name', $name)->first()['value'] ?? null;
    }
}

if(!function_exists('sendTelegram')) {
    function sendTelegram($token = null, $chatid = null, $message = null)
    {

        $response = Http::get('https://api.telegram.org/bot'.$token.'/sendMessage?chat_id='.$chatid.'&text='.$message.'');
        $responseData = $response->json();

        if ($response->ok()) {
            return ['code' => 200, 'message' => $responseData['result']['text']];
        }
    }
}

if(!function_exists('update_env')) {
    function update_env( $data = [] ) : void {

        $path = base_path('.env');

        if (file_exists($path)) {
            foreach ($data as $key => $value) {
                file_put_contents($path, str_replace(
                    $key . '=' . env($key), $key . '=' . $value, file_get_contents($path)
                ));
            }
        }
    }
}

if(!function_exists('encryptAES256')) {
    function encryptAES256($data) {
        $iv = openssl_random_pseudo_bytes(16);
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', env('APP_SECRET'), 0, $iv);
        return base64_encode($iv . $encrypted);
    }
}

if(!function_exists('decryptAES256')) {
    function decryptAES256($data) {
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $data = substr($data, 16);
        $decrypted = openssl_decrypt($data, 'aes-256-cbc', env('APP_SECRET'), 0, $iv);
        return $decrypted;
    }
}

if(!function_exists('format_level')) {
    function format_level($name) {
        switch($name) {
            case 'member':
                return 'Thành viên';
            case 'collaborators':
                return 'Cộng tác viên';
            case 'agency':
                return 'Đại lý';
            case 'distributor':
                return 'Nhà phân phối';
            default:
                return 'Không rõ';
        }
    }
}

if(!function_exists('format_role')) {
    function format_role($name) {
        switch($name) {
            case 'customer':
                return '<span class="badge bg-primary">Khách hàng</span>';
            case 'admin':
                return '<span class="badge bg-info">Quản trị viên</span>';
            default:
                return '<span class="badge bg-dark">Không rõ</span>';
        }
    }
}

if(!function_exists('telegram_status')) {
    function telegram_status($name) {
        switch($name) {
            case 'off':
                return '<span class="badge bg-danger">Tắt</span>';
            case 'on':
                return '<span class="badge bg-success">Bật</span>';
            default:
                return '<span class="badge bg-dark">Không rõ</span>';
        }
    }
}

if(!function_exists('format_status')) {
    function format_status($name) {
        switch($name) {
            case 'Active':
                return '<span class="badge bg-success">Hoạt động</span>';
            case 'Locked':
                return '<span class="badge bg-danger">Vô hiệu hóa</span>';
            default:
                return '<span class="badge bg-dark">Không rõ</span>';
        }
    }
}

if(!function_exists('format_trans')) {
    function format_trans($trans) {
        switch($trans) {
            case 'Deposit':
                return '<span class="badge bg-warning">Nạp Tiền</span>';
            case 'Order':
                return '<span class="badge bg-success">Mua Hàng</span>';
            case 'Refund':
                return '<span class="badge bg-danger">Hoàn Tiền</span>';
            case 'Cancel':
                return '<span class="badge bg-danger">Hủy Đơn</span>';
            case 'Add':
                return '<span class="badge bg-primary">Cộng Tiền</span>';
            case 'Minus':
                return '<span class="badge bg-danger">Trừ Tiền</span>';
            default:
                return '<span class="badge bg-dark">Không rõ</span>';
        }
    }
}

if(!function_exists('status_package')) {
    function status_package($status) {
        switch($status) {
            case 'on':
                return '<span class="badge bg-success">Hoạt động</span>';
            case 'off':
                return '<span class="badge bg-warning">Bảo trì</span>';
            default:
                return '<span class="badge bg-dark">Không rõ</span>';
        }
    }
}

if(!function_exists('status_service')) {
    function status_service($name) {
        switch($name) {
            case 'off':
                return '<span class="badge bg-danger">Tắt</span>';
            case 'on':
                return '<span class="badge bg-success">Bật</span>';
            default:
                return '<span class="badge bg-dark">Không rõ</span>';
        }
    }
}

if(!function_exists('status_order')) {
    function status_order($status) {
        switch($status) {
            case 'Running':
                return '<span class="badge rounded-pill bg-primary">Đang hoạt động</span>';
            case 'Paused':
                return '<span class="badge rounded-pill bg-info">Tạm dừng</span>';
            case 'Canceled':
                return '<span class="badge rounded-pill bg-danger">Đơn hủy</span>';
            case 'Pending':
                return '<span class="badge rounded-pill bg-warning">Chờ xử lý</span>';
            case 'Completed':
                return '<span class="badge rounded-pill bg-success">Hoàn thành</span>';
            case 'Processing':
                return '<span class="badge rounded-pill bg-warning">Đang xử lý</span>';
            case 'Refund':
                return '<span class="badge rounded-pill bg-danger">Hoàn tiền</span>';
            case 'Waiting':
                return '<span class="badge rounded-pill bg-warning">Chờ xử lý</span>';
            default:
                return '<span class="badge rounded-pill bg-dark">Không xác định</span>';
        }
    }
}

if(!function_exists('getPrice')) {
    function getPrice($code, $server) {
        $package = Package::where(['objectType' => $code, 'objectId' => $server])->first();

        if (!$package) {
            return null;
        }

        $userLevel = Auth::user()->levelMember;

        $price = null;

        switch ($userLevel) {
            case 'member':
                $price = $package->member + $package->member * settings('valueDifference') / 100;
                break;

            case 'collaborators':
                $price = $package->collaborators + $package->collaborators * settings('valueDifference') / 100;
                break;

            case 'agency':
                $price = $package->agency + $package->agency * settings('valueDifference') / 100;
                break;

            case 'distributor':
                $price = $package->distributor + $package->distributor * settings('valueDifference') / 100;
                break;

            default:
                $price = null;
        }

        if ($price > 1000) {
            return number_format($price, 0, ',', '.');
        } else {
            return $price;
        }
    }
}