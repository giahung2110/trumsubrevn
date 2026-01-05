@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-body px-4 py-0">
                    <ul class="nav nav-tabs profile-tabs justify-content-center" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="information-tab" data-bs-toggle="tab" href="#information" role="tab" aria-selected="true">
                                <i class="ti ti-info-circle me-2"></i>Thông Tin
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="notify-tab" data-bs-toggle="tab" href="#notify" role="tab" aria-selected="true">
                                <i class="ti ti-bell-up me-2"></i>Thông Báo
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="display-tab" data-bs-toggle="tab" href="#display" role="tab" aria-selected="true">
                                <i class="ti ti-device-tv me-2"></i>Giao Diện
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="report-tab" data-bs-toggle="tab" href="#report" role="tab" aria-selected="true">
                                <i class="ti ti-report me-2"></i>Báo Cáo
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content">
                <div class="tab-pane show active" id="information" role="tabpanel" aria-labelledby="information-tab">
                    <div class="card">
                        <div class="card-body">
                            <form request="DraKeCms" action="{{ route('adminRemote.setting.page', 'save') }}" method="post">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="nameSite" value="{{ settings('nameSite') }}">
                                            <label class="form-label">Tên Hệ Thống</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="title" value="{{ settings('title') }}">
                                            <label class="form-label">Tiêu Đề</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" type="text" style="height: 100px;" name="description">{{ settings('description') }}</textarea>
                                            <label class="form-label">Mô Tả</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" type="text" style="height: 100px;" name="keywords">{{ settings('keywords') }}</textarea>
                                            <label class="form-label">Từ Khóa</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="facebook" value="{{ settings('facebook') }}">
                                            <label class="form-label">Liên Hệ Facebook</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="zalo" value="{{ settings('zalo') }}">
                                            <label class="form-label">Liên Hệ Zalo</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="telegram" value="{{ settings('telegram') }}">
                                            <label class="form-label">Liên Hệ Telegram</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-floating mb-3">
                                            <select name="maintenance" class="form-select">
                                                <option value="on" @if(settings('maintenance') === 'on') selected @endif>Bật</option>
                                                <option value="off" @if(settings('maintenance') === 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Bảo Trì</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="valueDifference" value="{{ settings('valueDifference') }}">
                                            <label class="form-label">Lãi Tự Động</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="number" name="collaborators" value="{{ settings('collaborators') }}">
                                            <label class="form-label">Mốc Cộng Tác Viên</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="number" name="distributor" value="{{ settings('distributor') }}">
                                            <label class="form-label">Mốc Nhà Phân Phối</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="number" name="agency" value="{{ settings('agency') }}">
                                            <label class="form-label">Mốc Đại Lý</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" type="text" style="height: 175px;" name="customHeader" placeholder="<style>...</style>">{{ settings('customHeader') }}</textarea>
                                            <label class="form-label">Style Header</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" type="text" style="height: 175px;" name="customFooter" placeholder="<script>...</script>">{{ settings('customFooter') }}</textarea>
                                            <label class="form-label">Script Footer</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" type="text" style="height: 175px;" name="notifyHome" placeholder="AHhddd">{{ settings('notifyHome') }}</textarea>
                                            <label class="form-label">Thông Báo Nổi</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="discountCard" value="{{ settings('discountCard') }}">
                                            <label class="form-label">Chiết Khấu Nạp Thẻ</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="partnerId" value="{{ settings('partnerId') }}">
                                            <label class="form-label">PARTNER ID</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="partnerKey" value="{{ settings('partnerKey') }}">
                                            <label class="form-label">PARTNER KEY</label>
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
                <div class="tab-pane show" id="notify" role="tabpanel" aria-labelledby="notify-tab">
                    <div class="card">
                        <div class="card-body">
                            <form class="form-update-notify" action="{{ route('adminRemote.setting.page', 'save') }}" method="post">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="telegramBotGroup" value="{{ settings('telegramBotGroup') }}">
                                            <label class="form-label">Link Bot Telegram</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="telegramBotToken" value="{{ settings('telegramBotToken') }}">
                                            <label class="form-label">Token Bot Telegram</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">Lưu Ý</label>
                                            <textarea class="form-control" name="detailTelegram" rows="4">{{ settings('detailTelegram') }}</textarea>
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
                <div class="tab-pane show" id="display" role="tabpanel" aria-labelledby="display-tab">
                    <div class="card">
                        <div class="card-body">
                            <form request="DraKeCms" action="{{ route('adminRemote.setting.page', 'save') }}" method="post">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="favicon" value="{{ settings('favicon') }}">
                                            <label class="form-label">Biểu Tượng</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="thumbnail" value="{{ settings('thumbnail') }}">
                                            <label class="form-label">Ảnh Giới Thiệu</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="logo" value="{{ settings('logo') }}">
                                            <label class="form-label">Logo</label>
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
                <div class="tab-pane show" id="report" role="tabpanel" aria-labelledby="report-tab">
                    <div class="card">
                        <div class="card-body">
                            <div class="alert alert-warning mb-3">
                                <h5 class="text-warning">Cấu Hình Telegram</h5>
                                <ul class="mb-0">
                                    <li>Gửi Lịch Sử Mua Hàng & Nạp Tiền Của Thành Viên Về Máy Chủ Của Bạn.</li>
                                    <li>Hỗ Trợ Kiểm Soát Được Người Dùng.</li>
                                    <li>Nên Cấu Hình Để Sử Dụng Nhằm Bảo Vệ Hệ Thống Và Xử Lý Dịch Vụ Nhanh Chóng Hơn.</li>
                                </ul>
                            </div>
                            <form request="DraKeCms" action="{{ route('adminRemote.setting.page', 'save') }}" method="post">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="telegramToken" value="{{ settings('telegramToken') }}">
                                            <label class="form-label">Telegram Token</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" type="text" name="telegramId" value="{{ settings('telegramId') }}">
                                            <label class="form-label">Telegram Chat ID</label>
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
            </div>
        </div>
@endsection
@section('scripts')
<script type="application/javascript">
    CKEDITOR.replace('detailTelegram');

    $(".form-update-notify").submit(function (e) {
        e.preventDefault();
        const formData = new FormData();
        formData.append('telegramBotGroup', $('input[name="telegramBotGroup"]').val());
        formData.append('telegramBotToken', $('input[name="telegramBotToken"]').val());
        formData.append('detailTelegram', CKEDITOR.instances.detailTelegram.getData());

        $.ajax({
            type: 'POST',
            url: "{{ route('adminRemote.setting.page', 'save') }}",
            data: formData,
            contentType: false,
            processData: false,
            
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
            },
        });
    });
</script>
@endsection