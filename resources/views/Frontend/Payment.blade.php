@extends('Frontend.App')
@section('content')
<div class="mb-5 rounded-lg bg-danger p-2 text-sm font-semibold text-white">
    - Bạn vui lòng chuyển khoản chính xác nội dung để được cộng tiền nhanh nhất.<br>
    - Nếu sau 10 phút từ khi tiền trong tài khoản của bạn bị trừ mà vẫn chưa được cộng tiền vui liên hệ Admin để được hỗ trợ.<br>
    - Vui lòng không nạp từ bank khác qua bank này (tránh lỗi).<br>
    - Hệ thống sẽ tự động cộng tiền sau 1 - 2 phút. Nếu nạp sai nội dung, vui lòng liên hệ admin để được hỗ trợ
</div>
<div class="mb-5">
    <div class="font-bold uppercase bg-primary text-white p-2 mb-0 text-center" style="border-radius: 10px 10px 0px 0px;">
        Nội dung: (bắt buộc ghi đúng nội dung dưới đây)
    </div>
    <div class="alert p-2 bg-light-primary border border-primary h1 fw-bold text-3xl text-center" style="border-radius: 0px 0px 10px 10px;">
        <span onclick="coppy('{{ str_replace("{id}", Auth::user()->id, settings("commentRecharge")) }}')">{{ str_replace("{id}", Auth::user()->id, settings('commentRecharge')) }}</span>
    </div>
</div>
<div class="mx-auto grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-3">
	<div class="panel space-y-4">
        <div>
			<img src="{{ settings('logo') }}" alt="MBBank" class="mx-auto h-12 cursor-pointer object-cover">
		</div>
        <div class="rounded-lg text-[18px] font-bold">
            <form request="DraKeCms" action="{{ route('send-card') }}" method="post">
                <div class="mb-3">
                    <label>Loại thẻ</label>
                    <select name="NetworkCode" class="form-select">
                        <option>Chọn loại thẻ</option>
                        <option value="VIETTEL">VIETTEL (Chiết khấu {{ settings('discountCard') }}%)</option>
                        <option value="VINAPHONE">VINAPHONE (Chiết khấu {{ settings('discountCard') }}%)</option>
                        <option value="MOBIFONE">MOBIFONE (Chiết khấu {{ settings('discountCard') }}%)</option>
                        <option value="VNMB">VIETNAMOBILE (Chiết khấu {{ settings('discountCard') }}%)</option>
                        <option value="ZING">ZING (Chiết khấu {{ settings('discountCard') }}%)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Mệnh giá</label>
                    <select name="PricesExchange" class="form-select" onchange="receivedCard();">
                        <option value="10000">10.000 đ</option>
                        <option value="20000">20.000 đ</option>
                        <option value="30000">30.000 đ</option>
                        <option value="50000">50.000 đ</option>
                        <option value="100000">100.000 đ</option>
                        <option value="200000">200.000 đ</option>
                        <option value="300000">300.000 đ</option>
                        <option value="500000">500.000 đ</option>
                        <option value="1000000">1.000.000 đ</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Số serial</label>
                    <input type="text" name="SerialCard" class="form-input" placeholder="Nhập số serial">
                </div>
                <div class="mb-4">
                    <label>Mã thẻ</label>
                    <input type="text" name="NumberCard" class="form-input" placeholder="Nhập mã thẻ">
                </div>
                <div class="mb-4 text-lg text-center">Sai Mệnh Giá Mất Thẻ</div>
                <div class="mb-3 text-white text-lg rounded-lg bg-primary p-3 text-center">
                    <span id="received">0</span>VNĐ
                </div>
                <button class="btn btn-success w-full" type="submit">Gửi Thẻ Ngay </button>
            </form>
		</div>
	</div>
    @foreach($gateways as $gateway)
	<div class="panel space-y-4">
		<div>
			<img src="{{ $gateway['logo'] }}" alt="MBBank" class="mx-auto h-12 cursor-pointer object-cover">
		</div>
		<div class="rounded-lg p-4 text-[18px] font-bold">
			<div class="flex flex-wrap justify-between">
				<span>Số tài khoản</span>
				<span><b class="text-right" onclick="coppy('{{ $gateway['accountNo'] }}');">{{ $gateway['accountNo'] }}</b></span>
			</div>
			<div class="flex flex-wrap justify-between">
				<span>Chủ tài khoản</span>
				<span class="cursor-pointer">{{ $gateway['accountName'] }}</span>
			</div>
			<div class="flex flex-wrap justify-between mb-5">
				<span>Nạp tối thiểu</span>
				<span class="cursor-pointer">{{ number_format($gateway['minCharge'], 0, ',', '.') }} VNĐ</span>
			</div>
            @if($gateway['bankCode'] === 'momo')
            <img src="https://chart.googleapis.com/chart?chs=480x480&amp;cht=qr&amp;choe=UTF-8&amp;chl=2|99|{{ $gateway['accountNo'] }}|MOMO|admin@drake.com|0|0|{{ $gateway['minCharge'] }}|{{ str_replace("{id}", Auth::user()->id, settings('commentRecharge')) }}|transfer_myqr" class="mx-auto rounded-lg object-fill w-80" alt="qr code">
            @else
            <img src="https://img.vietqr.io/image/{{ $gateway['bankCode'] }}-{{ $gateway['accountNo'] }}-qronly2.jpg?accountName={{ $gateway['accountName'] }}&addInfo={{ str_replace("{id}", Auth::user()->id, settings('commentRecharge')) }}&amount={{ $gateway['minCharge'] }}" class="mx-auto rounded-lg object-fill w-80" alt="qr code">
            @endif
		</div>
	</div>
	@endforeach
</div>
@endsection
@section('scripts')
<script>
    const receivedCard = () => {
        let PricesExchange = $('[name=PricesExchange]').val();
        let originalMoney = Math.round(PricesExchange - PricesExchange * {{ settings('discountCard') }} / 100) ?? 0;
        $('#received').html(formatNumber(originalMoney));
    }
    $(document).ready(function() {
        receivedCard();
    });
</script>
@endsection