@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form request="DraKeCms" action="{{ route('adminRemote.menu.page', 'detail-service') }}" method="post">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="platform">
                                <option value="">-- Chọn Nền Tảng</option>
                                @foreach (App\Models\Category::orderByDesc('id')->get() as $service)
                                <option value="{{ $service['code'] }}" @if($codeData['code'] === $service['code']) selected @endif>{{ $service['name'] }}</option>   
                                @endforeach
                            </select>
                            <label class="form-label">Nền Tảng</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="objectType" value="{{ $codeData['objectType'] }}">
                            <label class="form-label">Mã Dịch Vụ</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="title" id="service-name" value="{{ $codeData['title'] }}">
                            <label class="form-label">Tên Dịch Vụ</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="path" id="slug" value="{{ $codeData['path'] }}">
                            <label class="form-label">Đường Dẫn</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="details" style="height:175px;" rows="4">{{ $codeData['details'] }}</textarea>
                            <label class="form-label">Chú Thích</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="note" style="height:175px;" rows="4">{{ $codeData['note'] }}</textarea>
                            <label class="form-label">Lưu Ý</label>
                        </div>
                        <div class="form-floating mb-3">
                            <select class="form-select" name="status">
                                <option value="on" @if($codeData['status'] === 'on') selected @endif>Bật</option>
                                <option value="off" @if($codeData['status'] === 'off') selected @endif>Tắt</option>
                            </select>
                            <label class="form-label">Trạng Thái</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Dịch Vụ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script type="application/javascript">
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