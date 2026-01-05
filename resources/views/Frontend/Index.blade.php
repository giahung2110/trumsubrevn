@extends('Frontend.App')
@section('content')
<div class="mb-3 rounded-lg bg-danger p-2 text-center text-xl">
    <div class="text-white">Truy cập vào <a href="https://t.me/xttrumsubngon_bot" target="_blank">https://t.me/xttrumsubngon_bot</a> để nhận thông báo riêng </div>
    <div class="text-white">Truy cập vào <a href="https://zalo.me/g/bavuuu395" target="_blank">https://zalo.me/g/bavuuu395</a> để nhận thông báo chung </div>
</div>
<div class="mb-6 grid grid-cols-1 gap-6 text-white sm:grid-cols-2 xl:grid-cols-4">
    <div class="panel">
    	<div class="flex items-center font-semibold">
            <span class="grid h-12 w-12 shrink-0 place-content-center rounded-md bg-danger-light text-danger dark:bg-danger dark:text-danger-light">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6">
                    <path d="M2 10C2 7.17157 2 5.75736 2.87868 4.87868C3.75736 4 5.17157 4 8 4H13C15.8284 4 17.2426 4 18.1213 4.87868C19 5.75736 19 7.17157 19 10C19 12.8284 19 14.2426 18.1213 15.1213C17.2426 16 15.8284 16 13 16H8C5.17157 16 3.75736 16 2.87868 15.1213C2 14.2426 2 12.8284 2 10Z" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M19.0003 7.07617C19.9754 7.17208 20.6317 7.38885 21.1216 7.87873C22.0003 8.75741 22.0003 10.1716 22.0003 13.0001C22.0003 15.8285 22.0003 17.2427 21.1216 18.1214C20.2429 19.0001 18.8287 19.0001 16.0003 19.0001H11.0003C8.17187 19.0001 6.75766 19.0001 5.87898 18.1214C5.38909 17.6315 5.17233 16.9751 5.07642 16" stroke="currentColor" stroke-width="1.5"></path>
                    <path d="M13 10C13 11.3807 11.8807 12.5 10.5 12.5C9.11929 12.5 8 11.3807 8 10C8 8.61929 9.11929 7.5 10.5 7.5C11.8807 7.5 13 8.61929 13 10Z" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M16 12L16 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5" d="M5 12L5 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
            </span>
            <div class="ltr:ml-4 rtl:mr-4">
                <h3 class="text-xl text-dark dark:text-white-light">{{ number_format($statistic['balance'], 0, '.', ',') }} VNĐ</h3>
                <h6 class="text-white-dark">Số Dư Hiện Tại</h6>
            </div>
        </div>
    </div>
    <div class="panel">
    	<div class="flex items-center font-semibold">
            <span class="grid h-12 w-12 shrink-0 place-content-center rounded-md bg-warning-light text-warning dark:bg-warning dark:text-warning-light">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6">
                    <path d="M2 10C2 7.17157 2 5.75736 2.87868 4.87868C3.75736 4 5.17157 4 8 4H13C15.8284 4 17.2426 4 18.1213 4.87868C19 5.75736 19 7.17157 19 10C19 12.8284 19 14.2426 18.1213 15.1213C17.2426 16 15.8284 16 13 16H8C5.17157 16 3.75736 16 2.87868 15.1213C2 14.2426 2 12.8284 2 10Z" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M19.0003 7.07617C19.9754 7.17208 20.6317 7.38885 21.1216 7.87873C22.0003 8.75741 22.0003 10.1716 22.0003 13.0001C22.0003 15.8285 22.0003 17.2427 21.1216 18.1214C20.2429 19.0001 18.8287 19.0001 16.0003 19.0001H11.0003C8.17187 19.0001 6.75766 19.0001 5.87898 18.1214C5.38909 17.6315 5.17233 16.9751 5.07642 16" stroke="currentColor" stroke-width="1.5"></path>
                    <path d="M13 10C13 11.3807 11.8807 12.5 10.5 12.5C9.11929 12.5 8 11.3807 8 10C8 8.61929 9.11929 7.5 10.5 7.5C11.8807 7.5 13 8.61929 13 10Z" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M16 12L16 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5" d="M5 12L5 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
            </span>
            <div class="ltr:ml-4 rtl:mr-4">
                <h3 class="text-xl text-dark dark:text-white-light">{{ number_format($statistic['month'], 0, '.', ',') }} VNĐ</h3>
                <h6 class="text-white-dark">Tổng Nạp Tháng</h6>
            </div>
        </div>
    </div>
    <div class="panel">
    	<div class="flex items-center font-semibold">
            <span class="grid h-12 w-12 shrink-0 place-content-center rounded-md bg-success-light text-success dark:bg-success dark:text-success-light">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6">
                    <path d="M2 10C2 7.17157 2 5.75736 2.87868 4.87868C3.75736 4 5.17157 4 8 4H13C15.8284 4 17.2426 4 18.1213 4.87868C19 5.75736 19 7.17157 19 10C19 12.8284 19 14.2426 18.1213 15.1213C17.2426 16 15.8284 16 13 16H8C5.17157 16 3.75736 16 2.87868 15.1213C2 14.2426 2 12.8284 2 10Z" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M19.0003 7.07617C19.9754 7.17208 20.6317 7.38885 21.1216 7.87873C22.0003 8.75741 22.0003 10.1716 22.0003 13.0001C22.0003 15.8285 22.0003 17.2427 21.1216 18.1214C20.2429 19.0001 18.8287 19.0001 16.0003 19.0001H11.0003C8.17187 19.0001 6.75766 19.0001 5.87898 18.1214C5.38909 17.6315 5.17233 16.9751 5.07642 16" stroke="currentColor" stroke-width="1.5"></path>
                    <path d="M13 10C13 11.3807 11.8807 12.5 10.5 12.5C9.11929 12.5 8 11.3807 8 10C8 8.61929 9.11929 7.5 10.5 7.5C11.8807 7.5 13 8.61929 13 10Z" stroke="currentColor" stroke-width="1.5"></path>
                    <path opacity="0.5" d="M16 12L16 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5" d="M5 12L5 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
            </span>
            <div class="ltr:ml-4 rtl:mr-4">
                <h3 class="text-xl text-dark dark:text-white-light">{{ number_format($statistic['deposit'], 0, '.', ',') }} VNĐ</h3>
                <h6 class="text-white-dark">Tổng Đã Nạp</h6>
            </div>
        </div>
    </div>
    <div class="panel">
    	<div class="flex items-center font-semibold">
            <span class="grid h-12 w-12 shrink-0 place-content-center rounded-md bg-primary-light text-primary dark:bg-primary dark:text-primary-light">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5"></circle>
                    <path opacity="0.5" d="M20 17.5C20 19.9853 20 22 12 22C4 22 4 19.9853 4 17.5C4 15.0147 7.58172 13 12 13C16.4183 13 20 15.0147 20 17.5Z" stroke="currentColor" stroke-width="1.5"></path>
                </svg>
            </span>
            <div class="ltr:ml-4 rtl:mr-4">
                <h3 class="text-xl text-dark dark:text-white-light">{{ format_level($statistic['level']) }}</h3>
                <h6 class="text-white-dark">Cấp Độ Tài Khoản</h6>
            </div>
        </div>
    </div>
</div>
<div class="mb-6 grid gap-6 xl:grid-cols-3">
    <div class="panel h-full xl:col-span-2">
        <div class="mb-5 flex items-center justify-between">
            <h5 class="text-lg font-semibold dark:text-white-light">Thông Báo Gần Đây <small class="text-danger">(nên đọc thông báo thường xuyên để tránh mất tiền oan.)</small></h5>
        </div>
        <div class="ps relative h-[600px] ps--active-y">
            @foreach ($notifications as $notify)
            <div class="items-center p-3.5 rounded text-white bg-{{ $notify['color'] }} mb-3">
                {!! $notify['content'] !!}
            </div>
            @endforeach
        </div>
    </div>
    <div class="panel h-full xl:col-span-1">
        <div class="mb-5 flex items-center justify-between">
            <h5 class="text-lg font-semibold dark:text-white-light">Cập Nhật Gần Đây</h5>
        </div>
        <div class="ps relative h-[600px] ps--active-y">
            @foreach ($updates as $update)
            <div class="panel mb-3">
                <div class="flex-col gap-5 md:flex-row md:items-center">
                    <h5 class="text-lg font-semibold dark:text-white-light">--- {{ $update['created_at'] }}</h5>
                </div>
                <hr class="mb-3 mt-2">
                <div>
                    {!! $update['content'] !!}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<div x-data="modal">
    <div class="fixed inset-0 bg-[black]/60 z-[999] hidden overflow-y-auto" :class="open && '!block'">
        <div class="flex items-center justify-center min-h-screen px-4" @click.self="open = false">
            <div x-show="open" x-transition x-transition.duration.300 class="panel border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
                <div class="p-5">
                    <div class="dark:text-white-dark/70 text-base font-medium text-[#1f2937]">
                        {!! settings('notifyHome') !!}
                    </div>
                    <div class="flex justify-end items-center mt-8">
                        <button type="button" class="btn btn-outline-danger" @click="toggle">Đóng</button>
                        <button type="button" class="btn btn-primary ltr:ml-4 rtl:mr-4" @click="toggle">Tôi Đã Hiểu</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
document.addEventListener("alpine:init", () => {
    Alpine.data("modal", (initialOpenState = true) => ({
        open: initialOpenState,

        toggle() {
            this.open = !this.open;
        },
    }));
});
</script>
@endsection