@extends('layouts.userpage')

<head>
    <link rel="stylesheet" href="{{ asset('css/userpage.css') }}">
</head>

@section('user-content')
<div class="container mt-4">
    <h2>Đơn hàng của bạn</h2>

    <!-- Tabs trạng thái đơn hàng -->
    <div class="order-tabs mb-3">
        <a href="#" class="tab active" data-tab="all">Tất cả</a>
        <a href="#" class="tab" data-tab="waiting">Chờ xác nhận</a>
        <a href="#" class="tab" data-tab="shipping">Đang giao hàng</a>
        <a href="#" class="tab" data-tab="completed">Đã giao</a>
        <a href="#" class="tab" data-tab="cancelled">Đã hủy</a>
        <a href="#" class="tab" data-tab="returned">Trả hàng</a>
    </div>

    <!-- Search bar -->
    <div class="search-bar mb-4">
        <input type="text" class="search-input form-control" placeholder="Tìm kiếm theo ID đơn hàng hoặc Tên Sản phẩm" id="orderSearch">
    </div>

    <!-- Danh sách đơn hàng -->
    <div class="order-list">
        @php
        $statusLabel = [
        'paying' => 'Chờ thanh toán 💳',
        'waiting' => 'Chờ xác nhận ⏳',
        'shipping' => 'Đang giao hàng 🚚',
        'completed' => 'Đã giao ✅',
        'cancelled' => 'Đã hủy ❌',
        'returned' => 'Trả hàng ↩️',
        ];
        @endphp

        @foreach($orders as $order)
        <div class="order-item mb-4" data-status="{{ $order->status }}" data-order-id="{{ $order->id }}">
            <!-- Header -->
            <div class="order-header d-flex justify-content-between align-items-center">
                <div class="order-status fw-bold">
                    {{ $statusLabel[$order->status] ?? $order->status }}
                </div>
            </div>

            <!-- Nội dung đơn hàng -->
            <div class="order-content mt-2">
                @foreach($order->details as $item)
                <div class="product-info d-flex align-items-center mb-2">
                    <div class="product-image me-3">
                        <img src="{{ $item->product && $item->product->image 
                            ? asset($item->product->image) 
                            : 'https://via.placeholder.com/80' }}"
                            alt="{{ $item->product?->name ?? 'Sản phẩm' }}" width="80">
                    </div>

                    <div class="product-details flex-grow-1">
                        <div class="product-title">{{ $item->product?->name ?? 'Sản phẩm' }}</div>
                        <div class="product-variant">
                            Phân loại hàng:
                            @if($item->color || $item->variant)
                            {{ $item->color ?? '' }}{{ $item->color && $item->variant ? ' - ' : '' }}{{ $item->variant ?? '' }}
                            @else
                            -
                            @endif
                        </div>
                        <div class="product-quantity">x{{ $item->quantity }}</div>
                    </div>
                    <div class="product-price text-end">
                        <div class="current-price">{{ number_format($order->total_amount) }}đ</div>
                    </div>
                </div>
                @endforeach

                <div class="text-end text-muted" style="font-size: 14px;">
                    Vui lòng chỉ nhấn "Đã nhận được hàng" khi đơn hàng đã được giao đến bạn và sản phẩm nhận được không có vấn đề gì.
                </div>
            </div>

            <!-- Footer -->
            <div class="order-footer d-flex justify-content-between align-items-center mt-3">
                <div class="total-amount fw-bold">
                    Thành tiền: {{ number_format($order->total_amount) }}đ
                </div>
                <div class="order-actions">
                    @if($order->status === 'shipping')
                    <button class="btn btn-sm btn-success mark-completed-btn btn-primary"
                        style="background-color: var(--primary); border-color: var(--primary);"
                        data-order-id="{{ $order->id }}">
                        Đã Nhận Hàng
                    </button>
                    @elseif($order->status === 'paying')
                    <form action="{{ url('/momo_payment') }}" method="post">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="total_momo" value="{{ $order->total_amount }}">
                        <button type="submit" class="btn btn-default check_out" name="payUrl">
                            Thanh toán ngay
                        </button>
                    </form>

                    @endif
                </div>
            </div>

        </div>
        @endforeach
    </div>

</div>

<!-- JS -->
<script>
    // Search đơn hàng theo ID hoặc tên sản phẩm
    document.getElementById('orderSearch').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.order-item').forEach(item => {
            const orderId = item.dataset.orderId.toString();
            const productTitles = Array.from(item.querySelectorAll('.product-title')).map(el => el.textContent.toLowerCase()).join(' ');
            if (orderId.includes(query) || productTitles.includes(query)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Lọc theo tab
    document.querySelectorAll('.order-tabs .tab').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.order-tabs .tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const selectedStatus = this.dataset.tab; // 'all', 'waiting', ...
            document.querySelectorAll('.order-item').forEach(item => {
                const itemStatus = item.dataset.status;
                if (selectedStatus === 'all' || itemStatus === selectedStatus) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Mark completed
    document.querySelectorAll('.mark-completed-btn').forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.dataset.orderId;

            fetch(`/user/orders/complete/${orderId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.textContent = 'Đã Nhận Hàng';
                        this.disabled = true;
                        const statusEl = this.closest('.order-item').querySelector('.order-status');
                        if (statusEl) statusEl.textContent = 'Đã giao ✅';
                        this.closest('.order-item').dataset.status = 'completed';
                    } else {
                        console.error(data.message);
                    }
                })
                .catch(err => console.error(err));
        });
    });
</script>
@endsection