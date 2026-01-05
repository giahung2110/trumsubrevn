@extends('Frontend.App')
@section('content')
<div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
    <div class="panel h-full xl:col-span-2">
        <div class="mb-5 flex items-center justify-between">
			<h5 class="text-lg font-semibold dark:text-white-light">Khởi Tạo Đơn Hàng Mới</h5>
		</div>
        <div>
            <form class="space-y-3 form-order-new" action="" method="post">
                <input type="hidden" name="objectType" value="{{ $service }}">
                <input type="hidden" name="package" value="{{ $package }}">
             
                <div class="form-group mb-4 mb-3">
                    <label>Link Mua Hàng:</label>
                    <input type="link" class="form-input" onchange="findID();" name="objectId" placeholder="Nhập Link hoặc ID tuỳ máy chủ...">
                </div>
                <div class="form-group mb-4 mb-3">
                    <label>Máy Chủ:</label>
                    <div class="mb-2">
                        @foreach($servers as $server)
                        <label class="mt-1 cursor-pointer">
                            <input type="radio" class="form-radio whitespace-normal"  data-detail="{!! $server['details'] !!}" data-reaction_type="{{ $server['reaction_data'] }}" data-quantity="{{ $server['quantity_status'] }}" data-comment="{{ $server['comments_status'] }}" data-minute="{{ $server['minutes_status'] }}" data-reaction="{{ $server['reaction_status'] }}" data-price="{{ getPrice($server['objectType'], $server['objectId']) }}" data-min="{{ $server['min'] }}" data-max="{{ $server['max'] }}" data-auto_id="{{ $server['getUID'] }}" name="objectName" onchange="checkPrice();" value="sv{{ $server['objectId'] }}">
                            <span class="badge bg-success rounded-full">Sv{{ $server['objectId'] }}</span>
                            <span>{!! $server['name'] !!}</span>
                            <span class="me-2 font-bold text-danger"><span class="badge bg-primary">{{ getPrice($server['objectType'], $server['objectId']) }}đ</span>&nbsp; @if($server['status'] === 'on') <span class="badge rounded-pill bg-success">Hoạt Động</span> @else <span class="badge rounded-pill bg-warning">Bảo Trì</span> @endif @if($server['limitDay'] !== 0) <span class="badge rounded-pill bg-success"> {{ App\Models\Order::where(['objectServer' => $server->objectId, 'objectType' => $server->objectType])->whereDate('created_at', Carbon\Carbon::today())->count() }} / {{ $server['limitDay'] }} @endif </span></span>
                        </label>
                        @endforeach
                    </div>
                    <div class="flex items-center p-3.5 rounded text-white bg-warning" id="informationServer" style="display: none"></div>
                </div>
                <div class="form-group mb-4 mb-3 reactions" style="display: none">
                    <label>Cảm Xúc</label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-like" value="like" style="display: none;" checked>
                        <img src="{{ asset('assets/images/fb-reaction/like.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-love" value="love" style="display: none;">
                        <img src="{{ asset('assets/images/fb-reaction/love.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-care" value="care" style="display: none;">
                        <img src="{{ asset('assets/images/fb-reaction/care.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-haha" value="haha" style="display: none;">
                        <img src="{{ asset('assets/images/fb-reaction/haha.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-wow" value="wow" style="display: none;">
                        <img src="{{ asset('assets/images/fb-reaction/wow.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-sad" value="sad" style="display: none;">
                        <img src="{{ asset('assets/images/fb-reaction/sad.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                    <label class="inline-flex">
                        <input type="radio" name="reaction" class="reactions-angry" value="angry" style="display: none;">
                        <img src="{{ asset('assets/images/fb-reaction/angry.svg') }}" width="40px" class="mx-3 cursor-pointer rounded-full peer-checked:scale-125 peer-checked:border-2 peer-checked:border-solid peer-checked:border-[#3CCF4E]">
                    </label>
                </div>
                <div class="form-group mb-4 mb-3 quantity">
                    <label>Số Lượng ( <span id="min_quantity">100</span> ~ <span id="max_quantity">100,000</span> )</label>
                    <input class="form-input" name="quantity" onkeyup="checkPrice();" placeholder="Nhập số lượng tương tác cần tăng">
                </div>
                <div class="form-group mb-4 mb-3 comments" style="display: none;">
                    <label>Nội Dung <span class="font-bold text-danger comment-count">0 :</span></label>
                    <div>
                        <div class="flex items-center p-3.5 rounded text-white bg-warning mb-2">
                            {{ $server['comments_data'] }}
                        </div>
                        <textarea class="form-textarea" name="comments" rows="5" onkeyup="checkPrice()" placeholder="Nhập nội dung bình luận, mỗi nội dung 1 dòng..."></textarea>
                    </div>
                </div>
                <div class="form-group mb-4 mb-3 minutes" style="display: none;">
                    <label>Thời Gian</label>
                    <div>
                        <select name="minutes" class="form-select" onchange="checkPrice();">
                            @if($server['minutes_data'] !== 'NONE')
                                @php
                                    $minutesArray = explode(',', $server['minutes_data']);
                                @endphp
                        
                                @foreach ($minutesArray as $value)
                                    @php
                                        $minutes = $value / 60;
                                    @endphp
                                    <option value="{{ $minutes }}">{{ $minutes }} phút</option>
                                @endforeach
                            @endif
                        </select>                                        
                    </div>
                </div>
                <div class="form-group mb-4 mb-3">
                    <label>Ghi Chú</label>
                    <div>
                        <textarea class="form-textarea" name="note" rows="3" placeholder="Nhập ghi chú nếu cần..."></textarea>
                    </div>
                </div>
              
                <div class="text-center">
                    <div class="items-center p-3.5 rounded text-white bg-danger">
                        <h3 class="mb-2 text-white uppercase text-2xl">Tổng thanh toán: <span id="totalPayment" class="text-dark">0</span>đ</h3>
                        <h5 class="mb-0 text-white text-order text-xl">Bạn sẽ tăng <span id="sl-quantity" class="text-dark">0</span> tương tác với giá <span id="rateServer" class="text-dark">0</span> đ</h5>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-info w-full" data-order="Bạn có muốn thanh toán đơn hàng?, chúng tôi sẽ không hoàn tiền với đơn đã thanh toán."><i class="ti ti-shopping-cart"></i> Tạo tiến trình</button>
                </div>
            </form>
        </div>
    </div>
    <div class="h-full xl:col-span-1">
        <div class="items-center p-3.5 rounded text-white bg-danger mb-4">
            {!! $packageData['details'] !!}
        </div>
        <div class="flex items-center p-3.5 rounded text-white bg-info mb-3">
            {!! $note !!}
        </div>
    </div>
    <div class="panel xl:col-span-3">
        <div class="mb-5 flex items-center justify-between">
			<h5 class="text-lg font-semibold dark:text-white-light">Lịch Sử Mua Hàng</h5>
		</div>
        <form class="mb-4" action="" method="get">
            <div class="flex">
                <input name="search" type="text" placeholder="Tìm kiếm..." value="{{ request()->search ?? null }}" class="form-input ltr:rounded-r-none rtl:rounded-l-none">
                <div class="flex cursor-pointer items-center justify-center border border-[#e0e6ed] bg-success px-3 font-semibold ltr:rounded-r-md ltr:border-l-0 rtl:rounded-l-md rtl:border-r-0 dark:border-[#17263c]" @click="toggle" @click.outside="open = false">
                    <button class="btn btn-success w-auto rounded-l-none" type="submit">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="11.5" cy="11.5" r="9.5" stroke="#fff" stroke-width="1.5"/>
                            <path d="M20 20L22 22" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>                            
                    </button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table compact table-striped table-bordered nowrap">
                <thead>
                    <tr class="uppercase">
                        <th style="min-width: 100px!important;">#</th>
                        <th style="min-width: 175px!important;">Thao tác</th>
                        <th style="min-width: 175px!important;">gói dịch vụ</th>
                        <th style="min-width: 175px!important;">Mã đơn hàng</th>
                        <th>object id</th>
                        <th style="min-width: 150px!important;">máy chủ</th>
                        <th style="min-width: 75px!important;">số lượng</th>
                        <th style="min-width: 75px!important;">ban đầu</th>
                        <th style="min-width: 75px!important;">đã tăng</th>
                        <th style="min-width: 175px!important;">trạng thái</th>
                        <th style="min-width: 175px!important;">giá tiền</th>
                        <th style="min-width: 175px!important;">thanh toán</th>
                        <th>ghi chú</th>
                        <th style="min-width: 175px!important;">thời gian</th>
                    </tr>
                </thead>
                <tbody>
                @if(count($orders) > 0)
                    @foreach ($orders as $item)
                    <tr class="text-center">
                        <td>#{{ $item['id'] }}</td>
                        <td>
                            @if($item['status'] !== 'Completed' || $item['status'] !== 'Refund' || $item['status'] !== 'Canceled')
                            <div x-data="dropdown" @click.outside="open = false" class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" @click="toggle">
                                    <svg focusable="false" class="" data-icon="setting" width="1em" height="1em" fill="currentColor" aria-hidden="true" viewBox="64 64 896 896">
                                    	<path d="M924.8 625.7l-65.5-56c3.1-19 4.7-38.4 4.7-57.8s-1.6-38.8-4.7-57.8l65.5-56a32.03 32.03 0 009.3-35.2l-.9-2.6a443.74 443.74 0 00-79.7-137.9l-1.8-2.1a32.12 32.12 0 00-35.1-9.5l-81.3 28.9c-30-24.6-63.5-44-99.7-57.6l-15.7-85a32.05 32.05 0 00-25.8-25.7l-2.7-.5c-52.1-9.4-106.9-9.4-159 0l-2.7.5a32.05 32.05 0 00-25.8 25.7l-15.8 85.4a351.86 351.86 0 00-99 57.4l-81.9-29.1a32 32 0 00-35.1 9.5l-1.8 2.1a446.02 446.02 0 00-79.7 137.9l-.9 2.6c-4.5 12.5-.8 26.5 9.3 35.2l66.3 56.6c-3.1 18.8-4.6 38-4.6 57.1 0 19.2 1.5 38.4 4.6 57.1L99 625.5a32.03 32.03 0 00-9.3 35.2l.9 2.6c18.1 50.4 44.9 96.9 79.7 137.9l1.8 2.1a32.12 32.12 0 0035.1 9.5l81.9-29.1c29.8 24.5 63.1 43.9 99 57.4l15.8 85.4a32.05 32.05 0 0025.8 25.7l2.7.5a449.4 449.4 0 00159 0l2.7-.5a32.05 32.05 0 0025.8-25.7l15.7-85a350 350 0 0099.7-57.6l81.3 28.9a32 32 0 0035.1-9.5l1.8-2.1c34.8-41.1 61.6-87.5 79.7-137.9l.9-2.6c4.5-12.3.8-26.3-9.3-35zM788.3 465.9c2.5 15.1 3.8 30.6 3.8 46.1s-1.3 31-3.8 46.1l-6.6 40.1 74.7 63.9a370.03 370.03 0 01-42.6 73.6L721 702.8l-31.4 25.8c-23.9 19.6-50.5 35-79.3 45.8l-38.1 14.3-17.9 97a377.5 377.5 0 01-85 0l-17.9-97.2-37.8-14.5c-28.5-10.8-55-26.2-78.7-45.7l-31.4-25.9-93.4 33.2c-17-22.9-31.2-47.6-42.6-73.6l75.5-64.5-6.5-40c-2.4-14.9-3.7-30.3-3.7-45.5 0-15.3 1.2-30.6 3.7-45.5l6.5-40-75.5-64.5c11.3-26.1 25.6-50.7 42.6-73.6l93.4 33.2 31.4-25.9c23.7-19.5 50.2-34.9 78.7-45.7l37.9-14.3 17.9-97.2c28.1-3.2 56.8-3.2 85 0l17.9 97 38.1 14.3c28.7 10.8 55.4 26.2 79.3 45.8l31.4 25.8 92.8-32.9c17 22.9 31.2 47.6 42.6 73.6L781.8 426l6.5 39.9zM512 326c-97.2 0-176 78.8-176 176s78.8 176 176 176 176-78.8 176-176-78.8-176-176-176zm79.2 255.2A111.6 111.6 0 01512 614c-29.9 0-58-11.7-79.2-32.8A111.6 111.6 0 01400 502c0-29.9 11.7-58 32.8-79.2C454 401.6 482.1 390 512 390c29.9 0 58 11.6 79.2 32.8A111.6 111.6 0 01624 502c0 29.9-11.7 58-32.8 79.2z"></path>
                                    </svg>
                                </button>
                                <ul x-show="open" x-transition="" x-transition.duration.300ms="" class="whitespace-nowrap ltr:right-0 rtl:left-0">
                                    <li><a href="javascript:;" onclick="refundOrder('{{ $item['tranCode'] }}');" class="text-warning">Hoàn tiền</a></li>
                                    <li><a href="javascript:;" onclick="cancelOrder('{{ $item['tranCode'] }}');" class="text-danger">Hủy đơn</a></li>
                                    <li><a href="javascript:;" onclick="warrantyOrder('{{ $item['tranCode'] }}');" class="text-primary">Bảo hành</a></li>
                                </ul>
                            </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-secondary">{{ $item['objectService'] }}</span>
                        </td>
                        <td>
                            <span onclick="coppy('{{ $item['tranCode'] }}')">{{ $item['tranCode'] }}</span>
                        </td>
                        <td>
                            <span onclick="coppy('{{ $item['objectId'] }}')">{{ $item['objectId'] }}</span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">Máy Chủ {{ $item['objectName'] }}</span>
                        </td>
                        <td><span class="badge rounded-pill bg-primary">{{ number_format($item['quantity']) }}</span></td>
                        <td><span class="badge rounded-pill bg-primary">{{ number_format($item['start']) }}</span></td>
                        <td><span class="badge rounded-pill bg-primary">{{ number_format($item['buff']) }}</span></td>
                        <td>{!! status_order($item['status']) !!}</td>
                        <td>
                            <span class="badge rounded-pill bg-danger">
                            @if($item['price'] > 1000)
                                {{ number_format($item['price'], 0, '.', ',') }} đ
                            @else
                                {{ $item['price'] }} đ
                            @endif    
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-success">{{ number_format($item['payment']) }}đ</span>
                        </td>
                        <td>
                            <textarea class="form-control" style="width: 175px;" rows="3" readonly>{!! $item['note'] !!}</textarea>
                        </td>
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
@endsection
@section('scripts')
<script type="application/javascript">
    const objectType = "{{ $service }}";

    const checkPrice = () => {
        let objectName = $('[name="objectName"]:checked');
        let price = objectName.data('price');
        if(!price) return;
        showElement(".quantity", objectName.data("quantity"));
        showElement(".reactions", objectName.data("reaction"));
        showElement(".comments", objectName.data("comment"));
        showElement(".minutes", objectName.data("minute"));
        $("#informationServer").html(objectName.data("detail")) ? $("#informationServer").show() : $("#informationServer").hide(), $("#min_quantity").html(Intl.NumberFormat("en-US").format(objectName.data("min"))), $("#max_quantity").html(Intl.NumberFormat("en-US").format(objectName.data("max")))
        let quantity = $('[name="quantity"]').val() || 0;
        $('[name="comments"]').val() && (quantity = $('[name="comments"]').val().split("\n").filter(item => item).length, $(".comment-count").html(quantity));
        let minutes = $('[name="minutes"]').val();
        let totalPayment = price * quantity;
        if (minutes) {
            totalPayment = totalPayment * minutes;
        }
        $("#sl-quantity").html(formatNumber(quantity));
        $("#rateServer").html(price);
        $('#totalPayment').html(`${Intl.NumberFormat("en-US").format(totalPayment)}`);
    }

    const showElement = (element, status) => {
        if (status === 'on') {
            $(element).show();
        } else {
            $(element).hide();
        }
    };

    const findID = () => {
        let objectId = $('[name="objectId"]').val();
        let objectName = $('[name="objectName"]:checked');
        let autoId = objectName.data('auto_id');
        if(autoId === 'on') {
            if(validURL(objectId)) {
                $.ajax({
                    url: "{{ route('api.find-id-from-path') }}",
                    method: "GET",
                    dataType: "JSON",
                    data: {
                        link: objectId,
                        objectType: objectType,
                    },
                    beforeSend: () => {
                    $('[name="objectId"]').val("Đang xử lý lấy thông tin...") && $('[name="objectId"]').prop("disabled", !0)
                    },
                    success: (response) => {
                        response.data.id ? $('[name="objectId"]').val(response.data.id) && $('[name="objectId"]').prop("disabled", !1) : $('[name="objectId"]').val(response.data.id) && $('[name="objectId"]').prop("disabled", !1)
                    }
                });
            }
        }
    }

    $(".form-order-new").submit(function (e) {
        e.preventDefault();

        Swal.fire({
            title: "Xác nhận thanh toán ?",
            html: `${$(".text-order").html()}<br>Tổng thanh toán : ${$("#totalPayment").text()}đ`,
            icon: "warning",
            showCloseButton: !0,
            showCancelButton: !0,
            confirmButtonText: "Thanh toán",
            cancelButtonColor: "rgb(224, 56, 56)",
            cancelButtonText: "Hủy"
        }).then(result => {
            if(result.isConfirmed) {
                Swal.fire({
                    icon: "warning",
                    title: "Đơn hàng đang được xử lý, nghiêm cấm tắt trình duyệt, F5 tránh hụt đơn mất tiền!",
                    timer: 200000,
                    timerProgressBar: true,
                    showCancelButton: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });
                $.ajax({
                    type: "POST",
                    url: "/api/v2/service/orders",
                    data: $(this).serialize(),
                    headers: {
                        "DraKe-Token": profile.api_token,
                    },
                    dataType: "json",
                    success: function (response) {
                        swal(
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
                        console.log(error);
                    },
                });
            }
        });
    });
    
    const refundOrder = (tranCode) => {
        Swal.fire({
            title: "Xác nhận!",
            text: `Bạn có muốn hoàn tiền đơn ${tranCode} ?, chúng tôi sẽ xử lý yêu cầu của bạn trong vài giờ!`,
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonText: "Tôi đồng ý",
            cancelButtonText: "Đóng",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('v2.service.refunds') }}",
                    headers: {
                        "DraKe-Token": profile.api_token,
                    },
                    data: {
                        tranCode
                    },
                    dataType: "json",
                    success: function (response) {
                        swal(
                            response.message,
                            response.code === 200 ? "success" : "error"
                        );
                        if (response.code === 200) {
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        }
                    },
                });
            }
        });
    }
    
    const cancelOrder = (tranCode) => {
        Swal.fire({
            title: "Xác nhận!",
            text: `Bạn có muốn hoàn tiền đơn ${tranCode} ?, chúng tôi sẽ không hoàn tiền cho đơn đã hủy!`,
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonText: "Tôi đồng ý",
            cancelButtonText: "Đóng",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('v2.service.cancels') }}",
                    headers: {
                        "DraKe-Token": profile.api_token,
                    },
                    data: {
                        tranCode
                    },
                    dataType: "json",
                    success: function (response) {
                        swal(
                            response.message,
                            response.code === 200 ? "success" : "error"
                        );
                        if (response.code === 200) {
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        }
                    },
                });
            }
        });
    }
    
    const warrantyOrder = (tranCode) => {
        Swal.fire({
            title: "Xác nhận!",
            text: `Bạn có muốn yêu cầu bảo hành đơn ${tranCode} ?, chúng tôi sẽ xử lý yêu cầu của bạn trong vài giờ!`,
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonText: "Tôi đồng ý",
            cancelButtonText: "Đóng",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('v2.service.warranty') }}",
                    headers: {
                        "DraKe-Token": profile.api_token,
                    },
                    data: {
                        tranCode
                    },
                    dataType: "json",
                    success: function (response) {
                        swal(
                            response.message,
                            response.code === 200 ? "success" : "error"
                        );
                        if (response.code === 200) {
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        }
                    },
                });
            }
        });
    }
</script>
@endsection