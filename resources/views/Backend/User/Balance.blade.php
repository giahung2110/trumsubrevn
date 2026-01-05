@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Tùy Chỉnh Số Dư</h5>
                </div>
                <div class="card-body">
                    <form class="form-balance" action="" method="post">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="method">
                                <option value="">-- Chọn Phương Thức --</option>
                                <option value="add">Cộng Tiền</option>
                                <option value="minus">Trừ Tiền</option>
                            </select>
                            <label class="form-label">Phương Thức</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="username" value="{{ old('username') }}">
                            <label class="form-label">Tài Khoản</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="amount" value="{{ old('amount') }}">
                            <label class="form-label">Số Tiền</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" type="text" style="height: 150px" name="description"><{{ old('details') }}/textarea>
                            <label class="form-label">Ghi Chú</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tiến Hành</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script type="application/javascript">
    $(".form-balance").submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "/adminRemote/user/balance",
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
    });  
</script>
@endsection