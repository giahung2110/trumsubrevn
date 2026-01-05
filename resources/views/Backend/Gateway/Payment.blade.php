@extends('Backend.App')
@section('content')
    <div class="col-md-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Thông Tin Thanh Toán</h5>
            </div>
            <div class="card-body">
                <form request="DraKeCms" action="{{ route('adminRemote.setting.page', 'save') }}" method="post">
                    <div class="form-floating mb-3">
                        <input class="form-control" type="date" name="startPromotion" value="{{ settings('startPromotion') }}">
                        <label class="form-label">Nạp Khuyến Mãi Bắt Đầu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="date" name="endPromotion" value="{{ settings('endPromotion') }}">
                        <label class="form-label">Nạp Khuyến Mãi Kết Thúc</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="number" name="percentPromotion" value="{{ settings('percentPromotion') }}">
                        <label class="form-label">Khuyến Mãi Nạp (%)</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="commentRecharge" value="{{ settings('commentRecharge') }}">
                        <label class="form-label">Nội Dung Nạp</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Thay Đổi</button>
                    </div>   
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5>Cấu Hình Thanh Toán Momo</h5>
                </div>
                <form request="DraKeCms" action="{{ route('adminRemote.payment.page', 'momo') }}" method="post">
                    <div class="form-floating mb-3">
                        <select name="status" class="form-select">
                            <option value="on" @if($momo->status === 'on') selected @endif>Bật</option>
                            <option value="off" @if($momo->status === 'off') selected @endif>Tắt</option>
                        </select>
                        <label class="form-label">Trạng Thái</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="accountName" value="{{ $momo->accountName }}">
                        <label class="form-label">Chủ Tài Khoản</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="accountNo" value="{{ $momo->accountNo }}">
                        <label class="form-label">Số Điện Thoại</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="minCharge" value="{{ $momo->minCharge }}">
                        <label class="form-label">Nạp Tối Thiểu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="token" value="{{ $momo->token }}">
                        <label class="form-label">Mã Tự Động</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Thay Đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5>Cấu Hình Thanh Toán MB Bank</h5>
                </div>
                <form request="DraKeCms" action="{{ route('adminRemote.payment.page', 'mbbank') }}" method="post">
                    <div class="form-floating mb-3">
                        <select name="status" class="form-select">
                            <option value="on" @if($mbb->status === 'on') selected @endif>Bật</option>
                            <option value="off" @if($mbb->status === 'off') selected @endif>Tắt</option>
                        </select>
                        <label class="form-label">Trạng Thái</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="accountName" value="{{ $mbb->accountName }}">
                        <label class="form-label">Chủ Tài Khoản</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="accountNo" value="{{ $mbb->accountNo }}">
                        <label class="form-label">Số Điện Thoại</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="minCharge" value="{{ $mbb->minCharge }}">
                        <label class="form-label">Nạp Tối Thiểu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="password" value="{{ $mbb->password }}">
                        <label class="form-label">Mật Khẩu Ngân Hàng</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="token" value="{{ $mbb->token }}">
                        <label class="form-label">Mã Tự Động</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Thay Đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5>Cấu Hình Thanh Toán Vietcombank</h5>
                </div>
                <form request="DraKeCms" action="{{ route('adminRemote.payment.page', 'vietcombank') }}" method="post">
                    <div class="form-floating mb-3">
                        <select name="status" class="form-select">
                            <option value="on" @if($vcb->status === 'on') selected @endif>Bật</option>
                            <option value="off" @if($vcb->status === 'off') selected @endif>Tắt</option>
                        </select>
                        <label class="form-label">Trạng Thái</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="accountName" value="{{ $vcb->accountName }}">
                        <label class="form-label">Chủ Tài Khoản</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="accountNo" value="{{ $vcb->accountNo }}">
                        <label class="form-label">Số Điện Thoại</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="minCharge" value="{{ $vcb->minCharge }}">
                        <label class="form-label">Nạp Tối Thiểu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="password" value="{{ $vcb->password }}">
                        <label class="form-label">Mật Khẩu Ngân Hàng</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="token" value="{{ $vcb->token }}">
                        <label class="form-label">Mã Tự Động</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Thay Đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection