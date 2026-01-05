@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Lịch Sử Mua Hàng</h5>
                </div>
                <div class="card-body">
                    <form action="" method="get">
                        <div class="row justify-item-center">
                            <div class="col-md-7 mb-3">
                                <input type="text" name="search" class="form-control" value="{{ request()->search ?? null }}" placeholder="Tìm kiếm..."/>
                            </div>
                            <div class="col-md-3 mb-3">
                                <select name="status" class="form-select">
                                    <option value="">-- Trạng Thái --</option>
                                    <option value="Running" @if(request()->status === 'Running') selected @endif>Đang hoạt động</option>
                                    <option value="Paused" @if(request()->status === 'Paused') selected @endif>Tạm dừng</option>
                                    <option value="Canceled" @if(request()->status === 'Canceled') selected @endif>Đơn hủy</option>
                                    <option value="Pending" @if(request()->status === 'Pending') selected @endif>Chờ xử lý</option>
                                    <option value="Completed" @if(request()->status === 'Completed') selected @endif>Hoàn thành</option>
                                    <option value="Processing" @if(request()->status === 'Processing') selected @endif>Đang xử lý</option>
                                    <option value="Refund" @if(request()->status === 'Refund') selected @endif>Hoàn tiền</option>
                                    <option value="Waiting" @if(request()->status === 'Waiting') selected @endif>Chờ xử lý</option>
                                    <option value="Unknown" @if(request()->status === 'Unknown') selected @endif>Không nguồn gốc</option>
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
                                <tr class="text-center">
                                    <th>ID</th>
                                    <th>tài khoản</th>
                                    <th>mã đơn hàng</th>
                                    <th>thông tin chung</th>
                                    <th>bắt đầu</th>
                                    <th>đã tăng</th>
                                    <th>giá tiền</th>
                                    <th>thanh toán</th>
                                    <th>trạng thái</th>
                                    <th>địa chỉ ip</th>
                                    <th>thời gian</th>
                                </tr>
                            </thead>
                            <tbody>
                            @if(count($orders) > 0)
                                @foreach ($orders as $item)
                                <tr class="text-center edit-realtime" data-id="{{ $item->id }}">
                                    <td>#{{ $item['id'] }}</td>
                                    <td>{{ $item['username'] }}</td>
                                    <td>{{ $item['tranCode'] }}</td>
                                    <td class="text-start">
                                        <ul class="mb-0">
                                            <li>Mã Đơn Đối Tác: {{ $item['orderId'] }}</li>
                                            <li>Đường Dẫn: {{ $item['objectId'] }}</li>
                                            <li>Máy Chủ: {{ $item['objectName'] }}</li>
                                            <li>Dịch Vụ: {{ $item['objectService'] }}</li>
                                            <li>Số Lượng: {{ $item['quantity'] }}</li>
                                        </ul>
                                    </td>
                                    <td data-bs-name="start" data-bs-hasEdit="true">
                                        <span data-bs-table="html" data-bs-value="{{ $item['start'] }}">
                                            <span data-bs-html="true">{{ number_format($item['start'] ?? 0) }}</span>
                                        </span>
                                        <span data-bs-table="edit" data-bs-value="{{ $item['start'] }}">
                                             <input class="form-control edit-select mb-2" data-bs-edit="true" value="{{ $item['start'] }}">
                                        </span>
                                    </td>
                                    <td data-bs-name="buff" data-bs-hasEdit="true">
                                        <span data-bs-table="html" data-bs-value="{{ $item['buff'] }}">
                                            <span data-bs-html="true">{{ number_format($item['buff'] ?? 0) }}</span>
                                        </span>
                                        <span data-bs-table="edit" data-bs-value="{{ $item['buff'] }}">
                                             <input class="form-control edit-select mb-2" data-bs-edit="true" value="{{ $item['buff'] }}">
                                        </span>
                                    </td>
                                    <td>
                                        @if($item['price'] > 1000)
                                            {{ number_format($item['price'], 0, '.', ',') }} đ
                                        @else
                                            {{ $item['price'] }} đ
                                        @endif    
                                    </td>
                                    <td>{{ number_format($item['payment']) }}đ</td>
                                    <td data-bs-name="status" data-bs-hasEdit="true">
                                        <span data-bs-table="html" data-bs-value="{{ $item['status'] }}">
                                            <span data-bs-html="true">{!! status_order($item['status']) !!}</span>
                                        </span>
                                        <span data-bs-table="edit" data-bs-value="{{ $item['status'] }}">
                                            <select class="form-select edit-select mb-2" style="width: 125px;" data-bs-edit="true">
                                                <option value="Running" @if($item['status'] === 'Running') selected @endif>Đang hoạt động</option>
                                                <option value="Paused" @if($item['status'] === 'Paused') selected @endif>Tạm dừng</option>
                                                <option value="Canceled" @if($item['status'] === 'Canceled') selected @endif>Đơn hủy</option>
                                                <option value="Completed" @if($item['status'] === 'Completed') selected @endif>Hoàn thành</option>
                                                <option value="Processing" @if($item['status'] === 'Processing') selected @endif>Đang xử lý</option>
                                                <option value="Refund" @if($item['status'] === 'Refund') selected @endif>Hoàn tiền</option>
                                                <option value="Waiting" @if($item['status'] === 'Waiting') selected @endif>Chờ xử lý</option>
                                                <option value="Unknown" @if($item['status'] === 'Unknown') selected @endif>Không nguồn gốc</option>
                                            </select>
                                        </span>
                                    </td>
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
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script type="text/javascript">
$(document).ready(function () {
    $('body').on('dblclick', '.edit-realtime>td[data-bs-hasEdit="true"]>span[data-bs-table="html"]', function (e) {
        let value = $(this).attr('data-bs-value');
        let _thisEdit = $(this).parent().find(`span[data-bs-table="edit"]`);

        $(this).hide();
        _thisEdit.append(`<span data-bs-table="button"><span class="badge bg-danger hand" data-action="cancel"><i class="fas fa-times text-white"></i></span> <span class="badge bg-success hand" data-action="save"><i class="fas fa-save text-white"></i></span></span>`);
        _thisEdit.attr('data-bs-value', value).show();
        _thisEdit.find('[data-bs-edit="true"]').val(value);

        _thisEdit.find('.edit-select').show();
    })

    $('body').on('click', '.edit-realtime span[data-bs-table="button"]>span', function (e) {
        let isError;
        let action = $(this).data('action');
        let td = $(this).parent().parent().parent();
        let _thisEdit = td.find(`span[data-bs-table="edit"]`);
        let name = td.attr('data-bs-name');
        let table = td.parent().parent().data('table');
        let value = _thisEdit.attr('data-bs-value');

        if (action == 'save') {
            let id = $(this).parent().parent().parent().parent().data('id');
            value = _thisEdit.find(`[data-bs-edit="true"]`).val();

            let path = window.location.pathname.split('/');

            if (value) {
                let key = _thisEdit.find(`[data-bs-edit="true"]`).attr('data-bs-key');

                switch (key) {
                    case 'array':
                        text = value.replace(/\s+/g, '').split('-').filter(item => item);
                        break;
                    default:
                        text = value;
                        break;
                }
                axios.put(`${path[path.length - 1]}/${id}`, { [name]: text })
                    .then(result => {
                        const response = result.data;
                        swal(
                            response.message,
                            response.status === true ? "success" : "error"
                        );
                        if(response.status === true)
                        {
                            window.location.reload();
                        }
                    })
                    .catch(err => {
                        isError = true;
                        swal(err.message || err, 'error');
                    }
                )
            }

            !value && swal('Vui lòng nhập đầy đủ thông tin!', 'warning') && (isError = true);
        }

        if (!isError) {
            td.find(`span[data-bs-table="html"]`).attr('data-bs-value', value).show();
            td.find(`span[data-bs-table="html"]`).attr('data-bs-key') == 'format' && (value = Intl.NumberFormat('en-US').format(value));
            td.find(`span[data-bs-table="html"] [data-bs-html="true"]`).html(value);
            _thisEdit.hide();
            $(this).parent().remove();
        }
    })
});
</script>
@endsection