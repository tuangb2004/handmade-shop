@extends('layouts.user')

<head>
    <link rel="stylesheet" href="{{ asset('css/userCheckout.css') }}">
</head>

@section('content')
<div class="checkout-container">

    <h2 class="checkout-title">Thanh toán</h2>

    @php
    $addressParts = explode(',', $user->address ?? '');
    $street = trim($addressParts[0] ?? '');
    $ward = trim($addressParts[1] ?? '');
    $city = trim($addressParts[2] ?? '');
    @endphp

    <form action="{{ route('user.checkout.process') }}" method="POST">
        @csrf

        {{-- 1. Địa chỉ giao hàng --}}
        <div class="checkout-ticket">
            <h4>Địa chỉ giao hàng</h4>
            <div class="form-group">
                <label>Số nhà, đường</label>
                <input type="text" name="street" value="{{ old('street', $street) }}" required>
            </div>
            <div class="form-group">
                <label>Xã/Phường</label>
                <input type="text" name="ward" value="{{ old('ward', $ward) }}" required>
            </div>
            <div class="form-group">
                <label>Tỉnh/Thành phố</label>
                <input type="text" name="city" value="{{ old('city', $city) }}" required>
            </div>
        </div>

        {{-- 2. Thông tin sản phẩm & ghi chú --}}
        <div class="checkout-ticket">
            <h4>Thông tin sản phẩm & Ghi chú</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Giá</th>
                        <th>Tổng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                    <tr>
                        <td>
                            {{ $item->product->name }}
                            <br>
                            <small class="text-muted">
                                Phân loại:
                                @php
                                $detail = $item->product->details
                                ->where('color', $item->color)
                                ->where('variant', $item->variant)
                                ->first();
                                @endphp

                                {{ $detail->color ?? '-' }} - {{ $detail->variant ?? '-' }}
                            </small>
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->sale_price ?? $item->product->price) }}đ</td>
                        <td>{{ number_format($item->quantity * ($item->sale_price ?? $item->product->price)) }}đ</td>
                    </tr>
                    <input type="hidden" name="selected_items[]" value="{{ $item->id }}">
                    @endforeach
                </tbody>
            </table>
            <div class="form-group">
                <label>Ghi chú đơn hàng</label>
                <textarea name="note" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao">{{ old('note') }}</textarea>
            </div>
        </div>

        {{-- 3. Phương thức thanh toán --}}
        <div class="checkout-ticket">
            <h4>Phương thức thanh toán</h4>
            <div class="payment-options">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="cod" checked>
                    <img src="{{ asset('images/logo-cod.png') }}" alt="COD">
                    <span>Thanh toán khi nhận hàng</span>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="momo">
                    <img src="{{ asset('images/logo-momo.png') }}" alt="MoMo">
                    <span>Ví MoMo</span>
                </label>
            </div>
        </div>

        <style>
            .payment-options {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .payment-option {
                display: flex;
                align-items: center;
                border: 1px solid #ddd;
                border-radius: 6px;
                padding: 8px 12px;
                cursor: pointer;
            }
            .payment-option input {
                margin-right: 10px;
            }
            .payment-option img {
                width: 28px; /* chỉnh kích thước nhỏ và bằng nhau */
                height: 28px;
                object-fit: contain;
                margin-right: 8px;
            }
            .payment-option span {
                font-size: 14px;
            }
            </style>


        {{-- 4. Chi tiết thanh toán --}}
        <div class="checkout-ticket checkout-summary">
            <h4>Chi tiết thanh toán</h4>
            <p>Số lượng sản phẩm: <b>{{ count($cartItems) }}</b></p>
            <p>Tổng tiền: <b>{{ number_format($total) }}đ</b></p>
            <p>Phí vận chuyển: <b>Miễn phí</b></p>
            <p>Thanh toán: <b>{{ number_format($total) }}đ</b></p>
            <button type="submit" class="checkout-btn">Xác nhận thanh toán</button>
        </div>
    </form>
</div>
@endsection