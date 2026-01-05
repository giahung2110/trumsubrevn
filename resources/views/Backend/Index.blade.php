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
                            <h4 class="mb-0">{{ number_format($statistic['_balance'], 0, '.', ',') }}</h4>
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
                            <i class="ti ti-coin fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_deposit'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tổng đã nạp</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar bg-light-info me-3">
                            <i class="ti ti-users-group fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_members'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">thành viên hôm nay</p>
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
                            <h4 class="mb-0">{{ number_format($statistic['_purchase'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tổng doanh thu</p>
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
                            <i class="ti ti-coin fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_refund'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tổng hoàn tiền</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar bg-light-info me-3">
                            <i class="ti ti-coin fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_cancel'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Tổng hủy đơn</p>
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
                            <i class="ti ti-coin fs-2"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ number_format($statistic['_recharge'], 0, '.', ',') }}</h4>
                            <p class="mb-0 text-opacity-75 capitalize">Nạp tiền hôm nay</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Thống Kê Biến Động Doanh Thu</h5>
                </div>
                <div class="card-body">
                    <div id="myChart"></div>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script type="text/javascript" src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
<script type="application/javascript">
	const ctx = document.getElementById('myChart');
	new ApexCharts(ctx, {
		chart: {
            fontFamily: "inherit",
            height: 350,
            type: 'line',
        },
		dataLabels: {
            enabled: false
        },
        stroke: {
            width: 2,
            curve: 'smooth'
        },
        colors: ['#FFBE1C', '#1C7CFF', '#FF1C1C', '#831CFF'],
        series: [
            {
                name: 'Nạp Tiền',
                data: {!! json_encode($chart['recharge']) !!}
            },
            {
                name: 'Mua Hàng',
                data: {!! json_encode($chart['orders']) !!}
            },
            {
                name: 'Hoàn Tiền',  
                data: {!! json_encode($chart['refunded']) !!}
            },
            {
                name: 'Hủy Đơn',
                data: {!! json_encode($chart['canceled']) !!}
            }
        ],
        xaxis: {
            categories: {!! json_encode($chart['labels']) !!},
            fill: {
                type: "solid",
                opacity: 1
            },
        },
        tooltip: {
            x: {
                format: 'dd/mm/yyyy'
            }
        }
	}).render();
</script>
@endsection