@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-body px-4 py-0">
                    <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="list-tab" data-bs-toggle="tab" href="#list" role="tab" aria-selected="true">
                                <i class="ti ti-service-filled me-2"></i>Danh Sách
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="new-tab" data-bs-toggle="tab" href="#new" role="tab" aria-selected="true">
                                <i class="ti ti-square-rounded-plus-filled me-2"></i>Tạo Mới
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content">
                <div class="tab-pane show active" id="list" role="tabpanel" aria-labelledby="list-tab">
                    <div class="row">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quản Lý Dịch Vụ</h5>
                            </div>
                            <div class="card-body">
                                <form action="" method="get">
                                    <div class="row justify-item-center">
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="search" class="form-control" value="{{ request()->search ?? null }}" placeholder="Tìm kiếm..."/>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <select name="status" class="form-select">
                                                <option value="">-- Trạng Thái --</option>
                                                <option value="on" @if(request()->status === 'on') selected @endif>Bật</option>
                                                <option value="off" @if(request()->status === 'off') selected @endif>Tắt</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <select name="service" class="form-select">
                                                <option value="">-- Nền Tảng --</option>
                                                @foreach (App\Models\Category::orderByDesc('id')->get() as $service)
                                                <option value="{{ $service['code'] }}" @if(request()->service === $service['code']) selected @endif>{{ $service['name'] }}</option>   
                                                @endforeach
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
                                                <th>thao tác</th>
                                                <th>mã dịch vụ</th>
                                                <th>tên dịch vụ</th>
                                                <th>đường dẫn</th>
                                                <th>trạng thái</th>
                                                <th>thời gian</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(count($services) > 0)
                                            @foreach ($services as $item)
                                            <tr class="text-center">
                                                <td>#{{ $item['id'] }}</td>
                                                <td>
                                                    <a href="{{ route('adminRemote.menu.page', 'detail-service?id=' . $item['id']) }}" class="btn btn-icon btn-light-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Xem Chi Tiết"><i class="ti ti-eye-edit"></i></a>
                                                    <a href="javascript:void(0)" onclick="removeService('{{ $item['id'] }}')" class="btn btn-icon btn-light-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Xóa Dịch Vụ"><i class="ti ti-backspace"></i></a>
                                                </td>
                                                <td>{{ $item['package'] }}</td>
                                                <td>{{ $item['title'] }}</td>
                                                <td>{{ $item['path'] }}</td>
                                                <td>
                                                    {!! status_service($item['status']) !!}
                                                </td>
                                                <td>{{ $item['created_at'] }}</td>
                                            </tr>
                                            @endforeach
                                        @else
                                        <tr class="odd">
                                            <td valign="top" colspan="8" class="text-center">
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
                                {{ $services->links() }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane show" id="new" role="tabpanel" aria-labelledby="new-tab">
                    <div class="row">
                        <div class="card">
                            <div class="card-header">
                                <h5>Tạo Dịch Vụ Mới</h5>
                            </div>
                            <div class="card-body">
                                <form request="DraKeCms" action="{{ route('adminRemote.menu.page', 'create-service') }}" method="post">@csrf
                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="platform">
                                            <option value="">-- Chọn Nền Tảng</option>
                                            @foreach (App\Models\Category::orderByDesc('id')->get() as $service)
                                            <option value="{{ $service['code'] }}" @if(request()->service === $service['code']) selected @endif>{{ $service['name'] }}</option>   
                                            @endforeach
                                        </select>
                                        <label class="form-label">Nền Tảng</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" type="text" name="title" id="service-name" value="{{ old('title') }}">
                                        <label class="form-label">Tên Dịch Vụ</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" type="text" name="path" id="slug" value="{{ old('path') }}">
                                        <label class="form-label">Đường Dẫn</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <textarea class="form-control" name="details" style="height: 120px;" rows="4">{{ old('details') }}</textarea>
                                        <label class="form-label">Chú Thích</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <textarea class="form-control" name="note" style="height: 120px;" rows="4">{{ old('note') }}</textarea>
                                        <label class="form-label">Lưu Ý</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="status">
                                            <option value="">-- Chọn Trạng Thái</option>
                                            <option value="on">Bật</option>
                                            <option value="off">Tắt</option>
                                        </select>
                                        <label class="form-label">Trạng Thái</label>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary"><i class="ti ti-square-rounded-plus-filled"></i> Tạo Dịch Vụ</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script type="application/javascript">
    const removeService = (id) => {
        Swal.fire({
            title: "Thông Báo!",
            text: `Bạn đã chắc chắn xóa dịch vụ ${id} không?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Tôi đồng ý",
            cancelButtonText: "Đóng",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('adminRemote.menu.page', 'remove-service') }}",
                    method: 'POST',
                    data: {
                        id: id
                    },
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
            }
        });
    }

    $(document).ready(function() {
        $('#service-name').on('input', function () {
            let serviceName = $(this).val();
            let slug = generateSlug(serviceName);
            $('#slug').val(slug);
        }); 
    });

    const generateSlug = (text) => {
        slug = text.toLowerCase();
        slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
        slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
        slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
        slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
        slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
        slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
        slug = slug.replace(/đ/gi, 'd');
        slug = slug.replace(/\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|\'|\"|\:|\;|_/gi, '');
        slug = slug.replace(/ /gi, "-");
        slug = slug.replace(/\-\-\-\-\-/gi, '-');
        slug = slug.replace(/\-\-\-\-/gi, '-');
        slug = slug.replace(/\-\-\-/gi, '-');
        slug = slug.replace(/\-\-/gi, '-');
        slug = '@' + slug + '@';
        slug = slug.replace(/\@\-|\-\@|\@/gi, '');
        return slug;
    }
</script>
@endsection