@extends('Backend.App')
@section('content')
        <div class="col-md-3">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar bg-light-success me-3">
                            <i class="ti ti-users-group fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_users'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tổng thành viên</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar bg-light-warning me-3">
                            <i class="ti ti-coin fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_balances'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tổng số dư</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar bg-light-primary me-3">
                            <i class="ti ti-access-point fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_access'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Hoạt động hôm nay</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar bg-light-danger me-3">
                            <i class="ti ti-user-scan fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_active'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tài khoản định danh</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Danh Sách Người Dùng</h5>
                </div>
                <div class="card-body">
                    <form action="" method="get">
                        <div class="row justify-item-center">
                            <div class="col-md-4 mb-3">
                                <input type="text" name="search" class="form-control" value="{{ request()->search ?? null }}" placeholder="Tìm kiếm..."/>
                            </div>
                            <div class="col-md-2 mb-3">
                                <select name="levelMember" class="form-select">
                                    <option value="">-- Loại Tài Khoản --</option>
                                    <option value="member" @if(request()->levelMember === 'member') selected @endif>Thành Viên</option>
                                    <option value="collaborators" @if(request()->levelMember === 'collaborators') selected @endif>Cộng Tác Viên</option>
                                    <option value="agency" @if(request()->levelMember === 'agency') selected @endif>Đại Lý</option>
                                    <option value="distributor" @if(request()->levelMember === 'distributor') selected @endif>Nhà Phân Phối</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <select name="roleMember" class="form-select">
                                    <option value="">-- Chức Danh --</option>
                                    <option value="customer" @if(request()->roleMember === 'customer') selected @endif>Khách Hàng</option>
                                    <option value="admin" @if(request()->roleMember === 'admin') selected @endif>Quản Trị Viên</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <select name="statusAccount" class="form-select">
                                    <option value="">-- Trạng Thái --</option>
                                    <option value="Active" @if(request()->statusAccount === 'Active') selected @endif>Hoạt Động</option>
                                    <option value="Locked" @if(request()->statusAccount === 'Locked') selected @endif>Vô Hiệu Hóa</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <button type="submit" class="btn btn-primary w-100"><i class="ti ti-search"></i> Tìm Kiếm</button>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table compact table-striped table-bordered nowrap">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>thao tác</th>
                                    <th>họ và tên</th>
                                    <th>email</th>
                                    <th>tài khoản</th>
                                    <th>số dư</th>
                                    <th>cấp độ</th>
                                    <th>chức danh</th>
                                    <th>trạng thái</th>
                                    <th>bảo mật</th>
                                    <th>cập nhật</th>
                                    <th>địa chỉ ip</th>
                                    <th>thời gian</th>
                                </tr>
                            </thead>
                            <tbody>
                            @if(count($users) > 0)
                                @foreach ($users as $item)
                                <tr>
                                    <td>#{{ $item['id'] }}</td>
                                    <td>
                                        <a href="{{ route('adminRemote.user.page', 'history?search=' . $item['username']) }}" class="btn btn-icon btn-light-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Nhật Ký Hoạt Động"><i class="ti ti-history-toggle"></i></a>
                                        <a href="{{ route('adminRemote.user.page', 'transaction?search=' . $item['username']) }}" class="btn btn-icon btn-light-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Lịch Sử Giao Dịch"><i class="ti ti-garden-cart"></i></a>
                                        <a href="{{ route('adminRemote.user.page', 'details?username=' . $item['username']) }}" class="btn btn-icon btn-light-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Xem Chi Tiết"><i class="ti ti-eye-edit"></i></a>
                                        <a href="javascript:void(0)" onclick="removeUser('{{ $item['username'] }}')" class="btn btn-icon btn-light-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Xóa Tài Khoản"><i class="ti ti-backspace"></i></a>
                                    </td>
                                    <td>{{ $item['name'] }}</td>
                                    <td>{{ $item['email'] }}</td>
                                    <td>{{ $item['username'] }}</td>
                                    <td>{{ number_format($item['balanced']) }}<sup class="text-danger">{{ settings('defaultCurrency') }}</sup></td>
                                    <td>{{ format_level($item['levelMember']) }}</td>
                                    <td>{!! format_role($item['roleMember']) !!}</td>
                                    <td>{!! format_status($item['statusAccount']) !!}</td>
                                    <td>{!! telegram_status($item['telegram_status']) !!}</td>
                                    <td>{{ date('Y-m-d H:i:s', $item['lastLogin'] / 1000) }}</td>
                                    <td>{{ $item['ipAddress'] }}</td>
                                    <td>{{ $item['created_at'] }}</td>
                                </tr>
                                @endforeach
                            @else
                            <tr class="odd">
                                <td valign="top" colspan="13" class="text-center">
                                    <svg width="154" height="125" viewBox="0 0 184 152" xmlns="http://www.w3.org/2000/svg">
                                        <g fill="none" fill-rule="evenodd">
                                            <g transform="translate(24 31.67)">
                                                <ellipse fill-opacity=".8" fill="#F5F5F7" cx="67.797" cy="106.89" rx="67.797" ry="12.668"></ellipse>
                                                <path d="M122.034 69.674L98.109 40.229c-1.148-1.386-2.826-2.225-4.593-2.225h-51.44c-1.766 0-3.444.839-4.592 2.225L13.56 69.674v15.383h108.475V69.674z" fill="#AEB8C2"></path>
                                                <path d="M101.537 86.214L80.63 61.102c-1.001-1.207-2.507-1.867-4.048-1.867H31.724c-1.54 0-3.047.66-4.048 1.867L6.769 86.214v13.792h94.768V86.214z" fill="url(#linearGradient-1)" transform="translate(13.56)"></path>
                                                <path d="M33.83 0h67.933a4 4 0 0 1 4 4v93.344a4 4 0 0 1-4 4H33.83a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z" fill="#F5F5F7"></path>
                                                <path d="M42.678 9.953h50.237a2 2 0 0 1 2 2V36.91a2 2 0 0 1-2 2H42.678a2 2 0 0 1-2-2V11.953a2 2 0 0 1 2-2zM42.94 49.767h49.713a2.262 2.262 0 1 1 0 4.524H42.94a2.262 2.262 0 0 1 0-4.524zM42.94 61.53h49.713a2.262 2.262 0 1 1 0 4.525H42.94a2.262 2.262 0 0 1 0-4.525zM121.813 105.032c-.775 3.071-3.497 5.36-6.735 5.36H20.515c-3.238 0-5.96-2.29-6.734-5.36a7.309 7.309 0 0 1-.222-1.79V69.675h26.318c2.907 0 5.25 2.448 5.25 5.42v.04c0 2.971 2.37 5.37 5.277 5.37h34.785c2.907 0 5.277-2.421 5.277-5.393V75.1c0-2.972 2.343-5.426 5.25-5.426h26.318v33.569c0 .617-.077 1.216-.221 1.789z" fill="#DCE0E6"></path>
                                            </g>
                                            <path d="M149.121 33.292l-6.83 2.65a1 1 0 0 1-1.317-1.23l1.937-6.207c-2.589-2.944-4.109-6.534-4.109-10.408C138.802 8.102 148.92 0 161.402 0 173.881 0 184 8.102 184 18.097c0 9.995-10.118 18.097-22.599 18.097-4.528 0-8.744-1.066-12.28-2.902z" fill="#DCE0E6"></path>
                                            <g transform="translate(149.65 15.383)" fill="#FFF">
                                                <ellipse cx="20.654" cy="3.167" rx="2.849" ry="2.815"></ellipse>
                                                <path d="M5.698 5.63H0L2.898.704zM9.259.704h4.985V5.63H9.259z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </td>
                            </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script type="application/javascript">
    const removeUser = (username) => {
        Swal.fire({
            title: "Thông Báo!",
            text: `Bạn đã chắc chắn xóa tài khoản ${username} không?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Tôi đồng ý",
            cancelButtonText: "Đóng",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/adminRemote/user/remove",
                    method: 'POST',
                    data: {
                        username: username
                    },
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
    }
</script>
@endsection