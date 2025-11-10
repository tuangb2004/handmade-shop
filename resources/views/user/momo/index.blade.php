@extends('layouts.momo')

@section('content')
<div class="checkout-container" style="max-width:500px;margin:auto;padding:20px;border:1px solid #ccc;border-radius:10px;">
    <h2>Thanh toán MoMo</h2>
    <p>Số tiền: <b>{{ number_format($order->total_amount, 0, ',', '.') }}đ</b></p>

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('user.momo.payment') }}">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <div class="form-group">
            <label>Tên chủ thẻ</label>
            <input type="text" name="account_name" required>
        </div>
        <div class="form-group">
            <label>Số điện thoại MoMo</label>
            <input type="text" name="momo_phone" required>
        </div>
        <div class="form-group">
            <label>Số thẻ</label>
            <input type="text" name="card_number" required>
        </div>
        <div class="form-group">
            <label>Mã PIN</label>
            <input type="password" name="pin" required>
        </div>
        <button type="submit" style="padding:10px 20px;background:#b30078;color:white;border:none;border-radius:5px;">
            Thanh toán
        </button>
    </form>
</div>
@endsection
