@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/adminOrder.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

@section('content')
<div class="section-container order">
    <h2 class="section-title">Quản lý Đơn hàng</h2>

    {{-- Bộ lọc & tìm kiếm --}}
    <div class="filter-container mb-3">
        <div class="filter-item">
            <label>Trạng thái</label>
            <select id="filterStatus">
                <option value="">Tất cả</option>
                <option value="waiting">Đang chờ</option>
                <option value="shipping">Đang vận chuyển</option>
                <option value="completed">Thành công</option>
                <option value="cancelled">Hủy</option>
                <option value="returned">Trả hàng</option>
            </select>
        </div>
        <div class="filter-item">
            <label>Thanh toán</label>
            <select id="filterPayment">
                <option value="">Tất cả</option>
                <option value="paid">Đã thanh toán</option>
                <option value="unpaid">Chưa thanh toán</option>
            </select>
        </div>
        <div class="filter-item">
            <label>Từ ngày</label>
            <input type="date" id="filterFrom">
        </div>
        <div class="filter-item">
            <label>Đến ngày</label>
            <input type="date" id="filterTo">
        </div>
        <div class="filter-item search-item">
            <label>Tìm kiếm</label>
            <input type="text" id="filterSearch" placeholder="Tên khách hàng hoặc mã SP">
        </div>
    </div>

    {{-- Bảng --}}
    <div class="table-wrapper">
        <table class="table table-bordered table-hover" id="ordersTable" style="width:100%">
    <thead>
        <tr>
            <th style="width:2%">#</th>
            <th style="width:6%">Mã SP</th>
            <th style="width:15%">Khách hàng</th>
            <th style="width:8%">SĐT</th>
            <th style="width:16%">Địa chỉ</th>
            <th style="width:10%">Tổng tiền</th>
            <th style="width:7%">Thanh toán</th>
            <th style="width:18%">Giao hàng</th>
            <th style="width:8%">Ngày đặt</th>
            <th style="width:10%">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @php $orderIndex = 1; @endphp
        @foreach($orders as $order)
            @php $itemCount = $order->details->count(); @endphp
            @foreach($order->details as $i => $item)
                <tr 
                    data-order-id="{{ $order->id }}" 
                    data-status="{{ $order->status }}" 
                    data-payment="{{ $order->payment_method === 'momo' ? 'paid' : 'unpaid' }}" 
                    data-date="{{ $order->created_at->format('Y-m-d') }}"
                >
                    @if($i === 0)
                        <td rowspan="{{ $itemCount }}">{{ $orderIndex }}</td>
                    @endif

                    <td>{{ $item->product->sku ?? $item->product_id }}</td>

                    @if($i === 0)
                        <td rowspan="{{ $itemCount }}">{{ $order->name }}</td>
                        <td rowspan="{{ $itemCount }}">{{ $order->phone }}</td>
                        <td rowspan="{{ $itemCount }}">{{ $order->address }}</td>
                        <td rowspan="{{ $itemCount }}">{{ number_format($order->total_amount,0,',','.') }} đ</td>
                        <td rowspan="{{ $itemCount }}">
                            @if($order->payment_method === 'momo')
                                <span class="paid">Đã thanh toán</span>
                            @else
                                COD
                            @endif
                        </td>
                        <td rowspan="{{ $itemCount }}">
                            <select class="form-control form-control-sm status-select">
                                @foreach([
                                    'waiting' => 'Đang chờ',
                                    'shipping' => 'Đang vận chuyển',
                                    'completed' => 'Thành công',
                                    'cancelled' => 'Hủy',
                                    'returned' => 'Trả hàng'
                                ] as $key => $label)
                                    <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td rowspan="{{ $itemCount }}">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td rowspan="{{ $itemCount }}">
                            <button class="btn btn-info btn-sm"
                                style="white-space: nowrap; padding: 2px 8px; line-height: 2.4;"
                                onclick="window.location='{{ route('admin.orders.show', $order->id) }}'">
                                Chi tiết
                            </button>
                        </td>
                    @endif
                </tr>
            @endforeach
            @php $orderIndex++; @endphp
        @endforeach
    </tbody>
</table>
    </div>

    {{-- Pagination --}}
    <div id="pagination" class="pagination-container mt-3"></div>
</div>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    const rows = Array.from(document.querySelectorAll('#ordersTable tbody tr'));
    const statusFilter = document.getElementById('filterStatus');
    const paymentFilter = document.getElementById('filterPayment');
    const dateFromFilter = document.getElementById('filterFrom');
    const dateToFilter = document.getElementById('filterTo');
    const searchInput = document.getElementById('filterSearch');
    const paginationContainer = document.getElementById('pagination');
    const rowsPerPage = 20;
    let currentPage = 1;
    let filteredRows = rows;

    function filterRows() {
        const status = statusFilter.value;
        const payment = paymentFilter.value;
        const from = dateFromFilter.value;
        const to = dateToFilter.value;
        const search = searchInput.value.toLowerCase();

        filteredRows = rows.filter(row => {
            const rowStatus = row.dataset.status;
            const rowPayment = row.dataset.payment;
            const rowDate = row.dataset.date;
            const rowText = row.textContent.toLowerCase();

            let pass = true;
            if (status && rowStatus !== status) pass = false;
            if (payment && rowPayment !== payment) pass = false;
            if (from && rowDate < from) pass = false;
            if (to && rowDate > to) pass = false;
            if (search && !rowText.includes(search)) pass = false;

            return pass;
        });

        currentPage = 1;
        renderPagination();
    }

    function renderPagination() {
        rows.forEach(r => r.style.display = 'none');
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        filteredRows.slice(start, end).forEach(r => r.style.display = '');

        paginationContainer.innerHTML = '';
        if (totalPages <= 1) return;

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.innerText = i;
            btn.classList.add('page-btn');
            if (i === currentPage) btn.classList.add('active');
            btn.addEventListener('click', () => {
                currentPage = i;
                renderPagination();
            });
            paginationContainer.appendChild(btn);
        }
    }

    [statusFilter, paymentFilter, dateFromFilter, dateToFilter].forEach(el => el.addEventListener('change', filterRows));
    searchInput.addEventListener('input', filterRows);
    filterRows();

    // AJAX cập nhật trạng thái
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const row = this.closest('tr');
            const orderId = row.dataset.orderId;
            const newStatus = this.value;

            fetch(`/admin/orders/${orderId}/update-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) row.dataset.status = newStatus;
                else alert('Cập nhật trạng thái thất bại');
            })
            .catch(err => console.error(err));
        });
    });
});
</script>
@endsection
