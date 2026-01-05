@extends('Backend.App')
@section('content')
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h5>Thông Tin Người Dùng</h5>
                </div>
                <div class="card-body">
                    <form class="form-edit-user" action="" method="post">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="email" name="email" value="{{ $userData['email'] }}" disabled>
                                    <label class="form-label">Địa Chỉ Email</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="username" value="{{ $userData['username'] }}" disabled>
                                    <label class="form-label">Tên Tài Khoản</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="name" value="{{ $userData['name'] }}">
                                    <label class="form-label">Họ Và Tên</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="api_token" value="{{ $userData['api_token'] }}" disabled>
                                    <label class="form-label">Access Token (dev)</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="balance" value="{{ number_format($userData['balanced']) }}đ" disabled>
                                    <label class="form-label">Số Dư Khả Dụng</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="deposit" value="{{ number_format($userData['deposited']) }}đ" disabled>
                                    <label class="form-label">Số Tiền Đã Nạp</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-floating mb-3">
                                    <select name="levelMember" class="form-select">
                                        <option value="member"@if($userData['levelMember'] === 'member') selected @endif>Thành Viên</option>
                                        <option value="collaborators"@if($userData['levelMember'] === 'collaborators') selected @endif>Cộng Tác Viên</option>
                                        <option value="agency"@if($userData['levelMember'] === 'agency') selected @endif>Đại Lý</option>
                                        <option value="distributor"@if($userData['levelMember'] === 'distributor') selected @endif>Nhà Phân Phối</option>
                                    </select>
                                    <label class="form-label">Cấp Độ</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-floating mb-3">
                                    <select name="roleMember" class="form-select">
                                        <option value="customer"@if($userData['roleMember'] === 'customer') selected @endif>Khách Hàng</option>
                                        <option value="admin"@if($userData['roleMember'] === 'admin') selected @endif>Quản Trị Viên</option>
                                    </select>
                                    <label class="form-label">Chức Danh</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-floating mb-3">
                                    <select name="statusAccount" class="form-select">
                                        <option value="Active"@if($userData['statusAccount'] === 'Active') selected @endif>Hoạt Động</option>
                                        <option value="Locked"@if($userData['statusAccount'] === 'Locked') selected @endif>Vô Hiệu Hóa</option>
                                    </select>
                                    <label class="form-label">Trạng Thái</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="telegram_id" value="{{ $userData['telegram_id'] }}" disabled>
                                    <label class="form-label">Telegram Id</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <select name="telegram_status" class="form-select" disabled>
                                        <option value="on"@if($userData['telegram_status'] === 'on') selected @endif>Bật</option>
                                        <option value="off"@if($userData['telegram_status'] === 'off') selected @endif>Tắt</option>
                                    </select>
                                    <label class="form-label">Telegram Status</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="lastLogin" value="{{ date('Y-m-d H:i:s', $userData['lastLogin'] / 1000) }}" disabled>
                                    <label class="form-label">Đăng Nhập Lần Cuối</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="ipAddress" value="{{ $userData['ipAddress'] }}" disabled>
                                    <label class="form-label">Địa Chị IP</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Thay Đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h5>Đổi mật khẩu</h5>
                </div>
                <div class="card-body">
                    <form class="form-change-password" action="" method="post">
                        <div class="form-floating mb-3">
                            <input class="form-control" type="password" name="new_password" value="{{ old('new_password') }}">
                            <label class="form-label">Mật Khẩu Mới</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="password" name="confirm_password" value="{{ old('confirm_password') }}">
                            <label class="form-label">Xác Nhận Mật Khẩu</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Thay Đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script type="application/javascript">
$(".form-edit-user").submit(function(e) {
    e.preventDefault();
    const username = $('input[name=username]').val();
    
    Swal.fire({
        title: "Thông Báo!",
        text: `Bạn đã chắc chắn thay đổi thông tin tài khoản ${username} không?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Tôi đồng ý",
        cancelButtonText: "Đóng",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "/adminRemote/user/details",
                method: 'POST',
                data: $(this).serialize(),
                dataType: "JSON",

                success: function (response) {
                    toastrNotify(
                        response.message,
                        response.code === 200 ? "success" : "error"
                    );
                    if (response.code === 200) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }
                },
                error: function (error) {
                    toastrNotify(error.message, "info");
                }
            });
        }
    });
})

$(".form-change-password").submit(function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: "Thông Báo!",
        text: `Bạn đã chắc chắn đổi mật khẩu tài khoản này chứ?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Tôi đồng ý",
        cancelButtonText: "Đóng",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "/adminRemote/user/change-password",
                method: 'POST',
                data: $(this).serialize(),
                dataType: "JSON",

                success: function (response) {
                    toastrNotify(
                        response.message,
                        response.code === 200 ? "success" : "error"
                    );
                    if (response.code === 200) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }
                },
                error: function (error) {
                    toastrNotify(error.message, "info");
                }
            });
        }
    });
})
</script>
@endsection