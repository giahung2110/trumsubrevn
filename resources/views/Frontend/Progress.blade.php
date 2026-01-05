@extends('Frontend.App')
@section('content')
<div class="grid grid-cols-1 gap-5 md:grid-cols-1">
    <div class="panel">
        <div class="mb-5 flex items-center justify-between">
			<h5 class="text-lg font-semibold dark:text-white-light">Tất Cả Tiến Trình</h5>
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
                        <th>ID</th>
                        <th>trạng thái</th>
                        <th>mã đơn hàng</th>
                        <th>đường dẫn</th>
                        <th>dịch vụ</th>
                        <th>máy chủ</th>
                        <th>số lượng</th>
                        <th>ban đầu</th>
                        <th>đã tăng</th>
                        <th>giá tiền</th>
                        <th>ghi chú</th>
                        <th>thời gian</th>
                    </tr>
                </thead>
                <tbody>
                @if(count($orders) > 0)
                    @foreach ($orders as $item)
                    <tr>
                        <td>#{{ $item['id'] }}</td>
                        <td>{!! status_order($item['status']) !!}</td>
                        <td><span class="badge bg-primary" onclick="coppy('{{ $item['tranCode'] }}')">{{ $item['tranCode'] }}</span></td>
                        <td><span onclick="coppy('{{ $item['objectId'] }}')">{{ $item['objectId'] }}</span></td>
                        <td>{{ $item['objectService'] }}</td>
                        <td><span class="badge bg-success">Máy Chủ {{ $item['objectName'] }}</span></td>
                        <td>{{ number_format($item['quantity']) }}</td>
                        <td>{{ number_format($item['start']) }}</td>
                        <td>{{ number_format($item['buff']) }}</td>
                        <td><span class="text-danger">-{{ number_format($item['payment']) }}</span></td>
                        <td>
                            <textarea class="form-control" rows="3" readonly>{!! $item['note'] !!}</textarea>
                        </td>
                        <td>{{ $item['created_at'] }}</td>
                    </tr>
                    @endforeach
                @else
                <tr class="odd">
                    <td valign="top" colspan="12" class="text-center">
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