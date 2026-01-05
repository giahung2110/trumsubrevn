<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta http-equiv="content-language" content="{{ str_replace('_', '-', app()->getLocale()) }}">
		<meta name="robots" content="index, follow">
		<title>{{ $title }}</title>
		<link rel="shortcut icon" href="{{ settings('favicon') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/plugins/animate.min.css')}}">
		<link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}" />
        <noscript>
            <h2>
              JavaScript is disabled! Why you want to do so? Please enable JavaScript
              in your web browser!
            </h2>

            <style type="text/css">
                app-root {
                    display: none;
                }
            </style>
        </noscript>
	</head>
	<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme_contrast="true" data-pc-theme="dark">
        <app-root>
            <div class="loader-bg">
                <div class="loader-track">
                    <div class="loader-fill"></div>
                </div>
            </div>
            <nav class="pc-sidebar">
                <div class="navbar-wrapper">
                    <div class="m-header">
                        <a href="{{ route('adminRemote.dashboard') }}" class="b-brand text-primary">
                            <img class="img-fluid" src="{{ settings('logo') }}" />
                        </a>
                    </div>
                    <div class="navbar-content">
                        <ul class="pc-navbar">
                            <li class="pc-item">
                                <a href="{{ route('adminRemote.dashboard') }}" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-home"></i>
                                    </span>
                                    <span class="pc-mtext">Trang Thống Kê</span>
                                </a>
                            </li>
                            <li class="pc-item pc-hasmenu">
                                <div class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-users-group"></i>
                                    </span>
                                    <span class="pc-mtext">Người Dùng</span>
                                    <span class="pc-arrow">
                                        <i data-feather="chevron-right"></i>
                                    </span>
                                </div>
                                <ul class="pc-submenu">
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.user.page', 'all') }}">Danh Sách Thành Viên</a>
                                    </li>
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.user.page', 'balance') }}">Tùy Chỉnh Số Dư</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('adminRemote.user.page', 'history') }}" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-history"></i>
                                    </span>
                                    <span class="pc-mtext">Nhật Ký Hoạt Động</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('adminRemote.user.page', 'transaction') }}" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-chart-area-line-filled"></i>
                                    </span>
                                    <span class="pc-mtext">Biến Động Số Dư</span>
                                </a>
                            </li>
                            <li class="pc-item pc-hasmenu">
                                <div class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-server"></i>
                                    </span>
                                    <span class="pc-mtext">Dịch Vụ</span>
                                    <span class="pc-arrow">
                                        <i data-feather="chevron-right"></i>
                                    </span>
                                </div>
                                <ul class="pc-submenu">
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.menu.page', 'platform') }}">Quản Lý Nền Tảng</a>
                                    </li>
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.menu.page', 'service') }}">Quản Lý Dịch Vụ</a>
                                    </li>
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.menu.page', 'package') }}">Quản Lý Gói</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pc-item pc-hasmenu">
                                <div class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-report"></i>
                                    </span>
                                    <span class="pc-mtext">Báo Cáo</span>
                                    <span class="pc-arrow">
                                        <i data-feather="chevron-right"></i>
                                    </span>
                                </div>
                                <ul class="pc-submenu">
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.report.page', 'banking') }}">Lịch Sử Chuyển Khoản</a>
                                    </li>
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.report.page', 'card') }}">Lịch Sử Nạp Thẻ</a>
                                    </li>
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.report.page', 'purchase') }}">Lịch Sử Mua Hàng</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pc-item pc-hasmenu">
                                <div class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-bell-cog"></i>
                                    </span>
                                    <span class="pc-mtext">Thông Báo Hệ Thống</span>
                                    <span class="pc-arrow">
                                        <i data-feather="chevron-right"></i>
                                    </span>
                                </div>
                                <ul class="pc-submenu">
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.notify.page', 'system') }}">Thông Báo Người Dùng</a>
                                    </li>
                                    <li class="pc-item">
                                        <a class="pc-link" href="{{ route('adminRemote.notify.page', 'service') }}">Thông Báo Dịch Vụ</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('adminRemote.price.service') }}" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-tags"></i>
                                    </span>
                                    <span class="pc-mtext">Bảng Giá Cập Nhật</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('adminRemote.payment.page', 'banking') }}" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-building-bank"></i>
                                    </span>
                                    <span class="pc-mtext">Cấu Hình Thanh Toán</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('adminRemote.setting.page', 'general') }}" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-settings-cog"></i>
                                    </span>
                                    <span class="pc-mtext">Cấu Hình Chung</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            <header class="pc-header">
                <div class="header-wrapper">
                    <div class="me-auto pc-mob-drp">
                        <ul class="list-unstyled">
                            <li class="pc-h-item pc-sidebar-collapse">
                                <a href="javascript:void(0)" class="pc-head-link ms-0" id="sidebar-hide">
                                    <i class="ti ti-menu-2"></i>
                                </a>
                            </li>
                            <li class="pc-h-item pc-sidebar-popup">
                                <a href="javascript:void(0)" class="pc-head-link ms-0" id="mobile-collapse">
                                    <i class="ti ti-menu-2"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="ms-auto">
                        <ul class="list-unstyled">
                            <li class="dropdown pc-h-item">
                                <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <svg class="pc-icon">
                                        <use xlink:href="#custom-sun-1"></use>
                                    </svg>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                                    <a href="javascript:void(0)" class="dropdown-item" onclick="layout_change('dark')">
                                        <svg class="pc-icon">
                                            <use xlink:href="#custom-moon"></use>
                                        </svg>
                                        <span>Giao Diện Tối</span>
                                    </a>
                                    <a href="javascript:void(0)" class="dropdown-item" onclick="layout_change('light')">
                                        <svg class="pc-icon">
                                            <use xlink:href="#custom-sun-1"></use>
                                        </svg>
                                        <span>Giao Diện Sáng</span>
                                    </a>
                                </div>
                            </li>
                            <li class="pc-h-item">
                                <a href="{{ route('index') }}" class="btn btn-primary">Về Trang Chủ</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            <div class="pc-container">
                <div class="pc-content">
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('adminRemote.dashboard') }}">{{ settings('nameSite') }}</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ request()->fullUrl() }}">{{ ucwords($title) }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @yield('content')
                    </div>
                </div>
            </div>
            <footer class="pc-footer">
                <div class="footer-wrapper container-fluid">
                    <div class="row">
                        <div class="text-center">
                            <p class="m-0">
                                Copyright &copy; 2023 - {{ date('Y') }} <a href="https://www.facebook.com/tantai1629" target="_blank" class="text-light">TrumSubNgon.Vn</a>. All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </app-root>
        <script type="text/javascript" src="{{ asset('assets/js/plugins/jquery.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/js/pcoded.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('assets/js/plugins/sweetalert2.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('assets/js/plugins/toastr.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('assets/css/ckeditor/ckeditor.js') }}"></script>
        <script type="text/javascript" src="{{ asset('assets/js/plugins/app.min.js') }}"></script>
        @yield('scripts')
	</body>
</html>