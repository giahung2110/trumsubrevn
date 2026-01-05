@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form request="DraKeCms" action="{{ route('adminRemote.menu.page', 'detail-platform') }}" method="post">
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="code" value="{{ $codeData['code'] }}">
                            <label class="form-label">Mã Dịch Vụ</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="name" id="service-name" value="{{ $codeData['name'] }}">
                            <label class="form-label">Tên Dịch Vụ</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="path" id="slug" value="{{ $codeData['path'] }}">
                            <label class="form-label">Đường Dẫn</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="icon" value="{{ $codeData['icon'] }}">
                            <label class="form-label">Biểu Tượng</label>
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