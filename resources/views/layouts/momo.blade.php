<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán MoMo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            background-color: #b30078;
            color: #fff;
            padding: 15px 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header .logo img {
            height: 40px;
            margin-right: 15px;
        }

        .header .title {
            font-size: 18px;
            font-weight: 500;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 40px;
            padding: 40px 20px;
        }

        .order-info,
        .checkout-wrapper {
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .order-info {
            width: 300px;
        }

        .order-info h2 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #b30078;
        }

        .order-info p {
            margin: 8px 0;
            font-size: 14px;
        }

        .order-info .amount {
            font-weight: bold;
            font-size: 20px;
            margin-top: 10px;
        }

        /* Form + QR */
        .checkout-wrapper {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            width: 500px;
        }

        .checkout-form {
            flex: 1;
        }

        .checkout-form h2 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #b30078;
        }

        .checkout-form .form-group {
            margin-bottom: 15px;
        }

        .checkout-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }

        .checkout-form input {
            width: 100%;
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .checkout-form .amount {
            margin-top: 15px;
            font-weight: bold;
            color: #b30078;
            font-size: 16px;
        }

        .checkout-form button {
            width: 100%;
            padding: 10px 0;
            background: #b30078;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .qr-section img {
            width: 200px;
            height: 200px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        /* Responsive */
        @media(max-width: 900px) {
            .container {
                flex-direction: column;
                align-items: center;
            }

            .checkout-wrapper {
                flex-direction: column;
                width: 100%;
                max-width: 400px;
            }

            .qr-section {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <div class="logo">
            <img src="{{ asset('images/logo-momo.png') }}" alt="MoMo Logo">
        </div>
        <div class="title">Cổng thanh toán MoMo</div>
    </div>

    <div class="container">
        {{-- Thông tin đơn hàng --}}
        <div class="order-info">
            <h2>Thông tin đơn hàng</h2>
            <p>Nhà cung cấp: <strong>hMADE</strong></p>
            <p>Mã đơn hàng: <strong>{{ $order->id ?? 'N/A' }}</strong></p>

            @if(isset($order->products) && $order->products->count() > 0)
                <p>Sản phẩm:</p>
                <ul style="margin: 5px 0 10px 20px; font-size:14px;">
                    @foreach($order->products as $product)
                        <li>{{ $product->title ?? 'Không xác định' }}</li>
                    @endforeach
                </ul>
            @else
                <p>Sản phẩm: <strong>{{ $order->product->title ?? 'Không xác định' }}</strong></p>
            @endif

            <p class="amount">{{ number_format($order->total_amount ?? 0) }}₫</p>

            <p style="margin-top: 10px; text-align:center;">
                <a href="{{ url()->previous() }}" style="color:#b30078;text-decoration:none;">Quay về</a>
            </p>
        </div>

        {{-- Form + QR --}}
        <div class="checkout-wrapper">
            <div class="checkout-form">
                @yield('content')

                <!-- Số tiền hiển thị ngay trong form -->
                <p class="amount">
                    Số tiền cần thanh toán: {{ number_format($order->total_amount ?? 0) }}₫
                </p>

                <button type="submit">Xác nhận thanh toán</button>
            </div>

            <div class="qr-section">
                <img src="{{ asset('images/qr-momo.jpg') }}" alt="MoMo QR Code">
                <p style="margin-top:8px; font-size:14px;">Quét mã QR bằng MoMo</p>
            </div>
        </div>
    </div>

</body>

</html>
