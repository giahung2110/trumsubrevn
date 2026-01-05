@extends('Backend.App')
@section('content')
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form request="DraKeCms" action="{{ route('adminRemote.menu.page', 'detail-package') }}" method="post">
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="objectType">
                                                <option value="">-- Dịch Vụ --</option>
                                                @foreach (App\Models\Service::orderByDesc('id')->get() as $service)
                                                <option value="{{ $service['objectType'] }}" @if($codeData['objectType'] === $service['objectType']) selected @endif>{{ $service['title'] }} - {{ ucfirst($service['code']) }}</option>   
                                                @endforeach
                                            </select>
                                            <label class="form-label">Tên Dịch Vụ</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="name" value="{{ $codeData['name'] }}">
                                            <label class="form-label">Tiêu Đề Máy Chủ</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-floating">
                                            <textarea class="form-control" type="text" name="details" style="height: 175px">{{ $codeData['details'] }}</textarea>
                                            <label class="form-label">Mô Tả Máy Chủ</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="objectId">
                                                <option value="">-- Chọn Máy Chủ --</option>
                                                @for ($i=1; $i < 100; $i++)
                                                <option value="{{ $i }}" @if($codeData['objectId'] == $i) selected @endif>Máy Chủ {{ $i }}</option>
                                                @endfor
                                            </select>
                                            <label class="form-label">Số Máy Chủ</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="getUID">
                                                <option value="">-- Chọn Trạng Thái --</option>
                                                <option value="on" @if($codeData['getUID'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['getUID'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Lấy UID</label>
                                        </div>
                                    </div>
                                     <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="number" name="limitDay" value="{{ $codeData['limitDay'] }}">
                                            <label class="form-label">Giới Hạn Đơn Ngày (0 => Không giới hạn)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="number" name="min" value="{{ $codeData['min'] }}">
                                            <label class="form-label">Mua Tối Thiểu</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="number" name="max" value="{{ $codeData['max'] }}">
                                            <label class="form-label">Mua Tối Đa</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="member" value="{{ $codeData['member'] }}">
                                            <label class="form-label">Thành Viên</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="collaborators" value="{{ $codeData['collaborators'] }}">
                                            <label class="form-label">Cộng Tác Viên</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="agency" value="{{ $codeData['agency'] }}">
                                            <label class="form-label">Đại Lý</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="distributor" value="{{ $codeData['distributor'] }}">
                                            <label class="form-label">Nhà Phân Phối</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="reaction_status">
                                                <option value="">-- Chọn Trạng Thái --</option>
                                                <option value="on" @if($codeData['reaction_status'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['reaction_status'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Cảm Xúc</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="quantity_status">
                                                <option value="">-- Chọn Trạng Thái --</option>
                                                <option value="on" @if($codeData['quantity_status'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['quantity_status'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Số Lượng</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="comments_status">
                                                <option value="">-- Chọn Trạng Thái --</option>
                                                <option value="on" @if($codeData['comments_status'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['comments_status'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Bình Luận</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="minutes_status">
                                                <option value="">-- Chọn Trạng Thái --</option>
                                                <option value="on" @if($codeData['minutes_status'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['minutes_status'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Số Phút</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <textarea class="form-control" type="text" name="reaction_data" style="height: 125px" placeholder="VD: like,love,care,...">{{ $codeData['reaction_data'] }}</textarea>
                                            <label class="form-label">Dữ Liệu Cảm Xúc</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <textarea class="form-control" type="text" name="comments_data" style="height: 125px" placeholder="VD: cc,concac,matday,...">{{ $codeData['comments_data'] }}</textarea>
                                            <label class="form-label">Dữ Liệu Bình Luận (Từ Cấm)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-floating">
                                            <textarea class="form-control" type="text" name="minutes_data" style="height: 125px" placeholder="VD: 60,180,240...">{{ $codeData['minutes_data'] }}</textarea>
                                            <label class="form-label">Dữ Liệu Thời Gian (Tính Giây)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="status">
                                                <option value="">-- Chọn Trạng Thái --</option>
                                                <option value="on" @if($codeData['status'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['status'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Trạng Thái</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <select class="form-select" name="visibility">
                                                <option value="">-- Chọn Hiển Thị --</option>
                                                <option value="on" @if($codeData['visibility'] == 'on') selected @endif>Bật</option>
                                                <option value="off" @if($codeData['visibility'] == 'off') selected @endif>Tắt</option>
                                            </select>
                                            <label class="form-label">Hiển Thị</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="form-floating mb-3">
                                    <select name="providerName" class="form-select">
                                        <option value="SubMeta" @if($codeData['providerName'] === 'SubMeta') selected @endif>SubMeta.Vn</option>
                                        <option value="SubGiaRe" @if($codeData['providerName'] === 'SubGiaRe') selected @endif>SubGiaRe.Vn</option>
                                        <option value="2MXH" @if($codeData['providerName'] === '2MXH') selected @endif>2MXH.Com</option>
                                        <option value="DraKe" @if($codeData['providerName'] === 'DraKe') selected @endif>Handmade</option>
                                    </select>
                                    <label class="form-label">Nguồn Dịch Vụ</label> 
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="providerToken" value="{{ ($codeData['providerToken']) }}">
                                    <label class="form-label">Đường Dẫn API</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="providerPayload" value="{{ ($codeData['providerPayload']) }}">
                                    <label class="form-label">Mã Dịch Vụ</label>
                                </div>
                                 <div class="form-floating mb-3">
                                    <input class="form-control" type="text" name="providerServer" value="{{ ($codeData['providerServer']) }}">
                                    <label class="form-label">Máy Chủ Gốc</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu Dịch Vụ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection