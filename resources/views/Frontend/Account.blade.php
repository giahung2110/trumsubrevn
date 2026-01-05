@extends('Frontend.App')
@section('content')
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
	<div class="panel">
		<div class="mb-5 flex items-center justify-between">
			<h5 class="text-lg font-semibold dark:text-white-light">Thông tin tài khoản</h5>
			<div class="ltr:ml-auto rtl:mr-auto">
                <div x-data="modal">
                    <button class="btn btn-primary" @click="toggle">
                        <span role="img" aria-label="edit">
                            <svg focusable="false" class="" data-icon="edit" width="1em" height="1em" fill="currentColor" aria-hidden="true" viewBox="64 64 896 896">
                                <path d="M257.7 752c2 0 4-.2 6-.5L431.9 722c2-.4 3.9-1.3 5.3-2.8l423.9-423.9a9.96 9.96 0 000-14.1L694.9 114.9c-1.9-1.9-4.4-2.9-7.1-2.9s-5.2 1-7.1 2.9L256.8 538.8c-1.5 1.5-2.4 3.3-2.8 5.3l-29.5 168.2a33.5 33.5 0 009.4 29.8c6.6 6.4 14.9 9.9 23.8 9.9zm67.4-174.4L687.8 215l73.3 73.3-362.7 362.6-88.9 15.7 15.6-89zM880 836H144c-17.7 0-32 14.3-32 32v36c0 4.4 3.6 8 8 8h784c4.4 0 8-3.6 8-8v-36c0-17.7-14.3-32-32-32z"></path>
                            </svg>
                        </span>
                    </button>
                    <div class="fixed inset-0 z-[999] hidden overflow-y-auto bg-[black]/60" :class="open && '!block'">
                        <div class="flex min-h-screen items-start justify-center px-4" @click.self="open = false">
                            <div x-show="open" x-transition x-transition.duration.300 class="panel my-8 w-full max-w-lg overflow-hidden rounded-lg border-0 p-0">
                                <div class="flex justify-between bg-[#fbfbfb] px-5 py-3 dark:bg-[#121c2c]">
                                    <h5 class="text-lg font-bold">Cập nhật thông tin cá nhân</h5>
                                    <button type="button" class="text-white-dark hover:text-dark" @click="toggle">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-5">
                                    <form request="DraKeCms" action="{{ route('update-telegram') }}" method="post">
                                        <div class="grid grid-cols-1 gap-5 md:grid-cols-1 mb-5">
                                            <div>
                                                <label>Telegram Id : </label>
                                                <input class="form-input" type="text" name="telegram_id" value="{{ Auth::user()->telegram_id ?? null }}">
                                            </div>
                                            <div>
                                                <label>Link Join Bot</label>
                                                <input class="form-input" onclick="coppy('{{ settings('telegramBotGroup') }}');" type="link" value="{{ settings('telegramBotGroup') }}" readonly>
                                            </div>
                                        </div>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary w-full">Lưu ngay</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
		<div>
			<form>
				<div class="grid grid-cols-1 gap-5 md:grid-cols-2 mb-5">
                    <div>
						<label>Họ Và Tên : </label>
                        <input class="form-input" type="text" value="{{ Auth::user()->name }}" disabled>
					</div>
					<div>
						<label>Địa Chỉ Email : </label>
                        <input class="form-input" type="email" value="{{ Auth::user()->email }}" disabled>
					</div>
					<div>
						<label>Tên Tài Khoản : </label>
                        <input class="form-input" type="username" value="{{ Auth::user()->username }}" disabled>
					</div>
					<div>
						<label>Cấp Độ : </label>
                        <input class="form-input" type="text" value="{{ format_level(Auth::user()->levelMember) }}" disabled>
					</div>
					<div>
						<label>Quốc Gia : </label>
                        <input class="form-input" type="text" value="Việt Nam" disabled>
					</div>
					<div>
						<label>Đăng Nhập Gần Đây : </label>
                        <input class="form-input" type="text" value="{{ date('Y-m-d H:i:s', Auth::user()->lastLogin / 1000) }}" disabled>
					</div>
				</div>
                <div class="col-span-2">
                    <div class="flex flex-col">
                        <label for="created_at">Access Token
                        <span class="text-danger">* token có hạn 90 ngày</span> : </label>
                        <div class="flex">
                            <input type="text" type="text" name="api_token" value="{{ Auth::user()->api_token }}" class="form-input ltr:rounded-r-none rtl:rounded-l-none" disabled>
                            <div class="flex cursor-pointer items-center justify-center border border-[#e0e6ed] bg-success px-3 font-semibold ltr:rounded-r-md ltr:border-l-0 rtl:rounded-l-md rtl:border-r-0 dark:border-[#17263c]">
                                <button class="btn btn-success w-auto rounded-l-none" type="button" onclick="generatorToken();">
                                    <span role="img" aria-label="reload" class="anticon anticon-reload site-form-item-icon">
                                        <svg focusable="false" class="" data-icon="reload" width="1em" height="1em" fill="currentColor" aria-hidden="true" viewBox="64 64 896 896">
                                            <path d="M909.1 209.3l-56.4 44.1C775.8 155.1 656.2 92 521.9 92 290 92 102.3 279.5 102 511.5 101.7 743.7 289.8 932 521.9 932c181.3 0 335.8-115 394.6-276.1 1.5-4.2-.7-8.9-4.9-10.3l-56.7-19.5a8 8 0 00-10.1 4.8c-1.8 5-3.8 10-5.9 14.9-17.3 41-42.1 77.8-73.7 109.4A344.77 344.77 0 01655.9 829c-42.3 17.9-87.4 27-133.8 27-46.5 0-91.5-9.1-133.8-27A341.5 341.5 0 01279 755.2a342.16 342.16 0 01-73.7-109.4c-17.9-42.4-27-87.4-27-133.9s9.1-91.5 27-133.9c17.3-41 42.1-77.8 73.7-109.4 31.6-31.6 68.4-56.4 109.3-73.8 42.3-17.9 87.4-27 133.8-27 46.5 0 91.5 9.1 133.8 27a341.5 341.5 0 01109.3 73.8c9.9 9.9 19.2 20.4 27.8 31.4l-60.2 47a8 8 0 003 14.1l175.6 43c5 1.2 9.9-2.6 9.9-7.7l.8-180.9c-.1-6.6-7.8-10.3-13-6.2z"></path>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<div class="panel">
		<div class="mb-5 flex items-center justify-between">
			<h5 class="text-lg font-semibold dark:text-white-light">Thay đổi mật khẩu</h5>
		</div>
		<div>
            <form request="DraKeCms" class="space-y-8" action="{{ route('change-password') }}" method="post">
                <div>
                    <label for="username">Mật khẩu hiện tại : </label>
                    <input class="form-input" type="password" name="old_password">
                </div>
                <div>
                    <label for="username">Mật khẩu mới : </label>
                    <input class="form-input" type="password" name="new_password">
                </div>
                <div>
                    <label for="username">Nhập lại mật khẩu mới : </label>
                    <input class="form-input" type="password" name="confirm_password">
                </div>
                <div class="mt-5">
                    <button type="submit" class="btn btn-primary w-full">Đổi mật khẩu</button>
                </div>
            </form>
		</div>
	</div>
    <div class="panel pb-[2px]">
        <div class="mb-5 flex items-center justify-between">
            <h5 class="text-lg font-semibold dark:text-white-light">Thống Kê Đơn Hàng</h5>
        </div>
        <div class="mb-5">
            <div id="myChart"></div>
        </div>
    </div>
    <div class="panel pb-[2px]">
        <div class="mb-5 flex items-center justify-between">
            <h5 class="text-lg font-semibold dark:text-white-light">Thống Kê Giao Dịch</h5>
        </div>
        <div class="mb-5">
            <div id="myChartLine"></div>
        </div>
    </div>
    <div class="panel pb-[2px] md:col-span-2">
        <div class="mb-5 flex items-center justify-between">
			<h5 class="text-lg font-semibold dark:text-white-light">Lịch Sử Hoạt Động</h5>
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
        <div>
            <div class="mb-5 space-y-4">
                <div class="datatable table-responsive whitespace-nowrap text-center font-bold">
                    <table style="table-layout: auto;" id="myTable"
                        <colgroup></colgroup>
                        <thead class="ant-table-thead">
                            <tr>
                                <th class="ant-table-cell">ID</th>
                                <th class="ant-table-cell">Nội Dung</th>
                                <th class="ant-table-cell">Địa Chỉ IP</th>
                                <th class="ant-table-cell">Thời Gian</th>
                            </tr>
                        </thead>
                        <tbody class="ant-table-tbody">
                            @if(count($sessions) > 0)
                                @foreach ($sessions as $item)
                                <tr class="ant-table-row ant-table-row-level-0">
                                    <td class="ant-table-cell">#{{ $item['id'] }}</td>
                                    <td class="ant-table-cell">{{ $item['details'] }}</td>
                                    <td class="ant-table-cell">{{ $item['ipAddress'] }}</td>
                                    <td class="ant-table-cell">{{ $item['created_at'] }}</td>
                                </tr>
                                @endforeach
                            @else
                            <tr class="odd">
                                <td valign="top" colspan="4" class="text-center">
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
                {{ $sessions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
    const myChartLine = document.getElementById('myChartLine');
    new ApexCharts(myChartLine, {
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
        colors: ['#FFBE1C', '#1C7CFF'],
        series: [
            {
                name: 'Nạp Tiền',
                data: {!! json_encode($chartLine['minus']) !!}
            },
            {
                name: 'Mua Hàng',
                data: {!! json_encode($chartLine['adds']) !!}
            },
        ],
        xaxis: {
            categories: {!! json_encode($chartLine['labels']) !!},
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

    const ctx = document.getElementById('myChart');
    new ApexCharts(ctx, {
		chart: {
            fontFamily: "inherit",
            height: 350,
            type: 'pie',
        },
        labels: ['Đang chạy', 'Đang chờ', 'Chạy xong', 'Hoàn tiền', 'Khác'],
        series: [{{ $charts['runnings'] }}, {{ $charts['pendings'] }}, {{ $charts['completeds'] }}, {{ $charts['refunds'] }}, {{ $charts['others'] }}],
        colors: ['#4680FF', '#2CA87F', '#13c2c2', '#E58A00', '#DC2626'],
        legend: {
            show: true,
            position: 'bottom'
        },
        dataLabels: {
            enabled: true,
            dropShadow: {
                enabled: false
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                legend: {
                    position: 'bottom'
                }
            }
        }]
	}).render();

    document.addEventListener("alpine:init", () => {
        Alpine.data("modal", (initialOpenState = false) => ({
            open: initialOpenState,

            toggle() {
                this.open = !this.open;
            },
        }));
    });

    function generatorToken() {
        $.ajax({
            url: "{{ route('generator-token') }}",
            type: "POST",
            data: {},
            headers: {
                "Drk-Token": profile.api_token,
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function(response) {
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
            error: function(error) {
                swal(error.message, "info");
            }
        });
    }


</script>
@endsection
