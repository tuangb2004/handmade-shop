@extends('layouts.user')

@section('content')
<div class="container mt-4">
    <h2>📑 Chi tiết đơn hàng #{{ $order->id }}</h2>
    <p>Trạng thái: <b>{{ $order->status }}</b></p>
    <p>Tổng tiền: <b>{{ number_format($order->total_amount) }}đ</b></p>

    <table class="table">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Tổng</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price) }}đ</td>
                <td>{{ number_format($item->price * $item->quantity) }}đ</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($order->status === 'pending' && $order->payment_method === 'momo')
        <a href="{{ route('user.orders.momo.pay', $order->id) }}" class="btn btn-success">Thanh toán lại với MoMo</a>
    @endif
</div>
@endsection
