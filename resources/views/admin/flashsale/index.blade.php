@extends('layouts.admin')

@section('content')
<div class="section-container flashsale">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title">Flash Sale</h2>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    {{-- Bộ lọc --}}
    <form method="GET" action="{{ route('admin.flashsale.index') }}" class="filter-container mb-3 d-flex flex-wrap gap-3">
        {{-- Danh mục --}}
        <div class="filter-item">
            <label for="filterCategory">Danh mục</label>
            <select id="filterCategory" name="category" class="form-select"
                    onchange="this.form.submit()">
                <option value="">Tất cả</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Sắp xếp --}}
        <div class="filter-item">
            <label for="filterSort">Sắp xếp</label>
            <select id="filterSort" name="sort" class="form-select"
                    onchange="this.form.submit()">
                <option value="">Mặc định</option>
                <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Giá cao → thấp</option>
                <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Giá thấp → cao</option>
                <option value="sale_price_desc" {{ request('sort')=='sale_price_desc'?'selected':'' }}>Giá KM cao → thấp</option>
                <option value="sale_price_asc" {{ request('sort')=='sale_price_asc'?'selected':'' }}>Giá KM thấp → cao</option>
                <option value="discount_desc" {{ request('sort')=='discount_desc'?'selected':'' }}>% giảm cao → thấp</option>
                <option value="discount_asc" {{ request('sort')=='discount_asc'?'selected':'' }}>% giảm thấp → cao</option>
                <option value="revenue_desc" {{ request('sort')=='revenue_desc'?'selected':'' }}>Doanh thu cao → thấp</option>
                <option value="revenue_asc" {{ request('sort')=='revenue_asc'?'selected':'' }}>Doanh thu thấp → cao</option>
            </select>
        </div>

        {{-- Tìm kiếm --}}
        <div class="filter-item flex-grow-1">
            <label for="filterSearch">Tìm kiếm</label>
            <input type="text" id="filterSearch" name="search" class="form-control"
                   placeholder="Tên / SKU / Mã sản phẩm..."
                   value="{{ request('search') }}"
                   onkeydown="if(event.key==='Enter'){this.form.submit();}">
        </div>
    </form>

    {{-- Bảng sản phẩm --}}
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th style="width:348px;">Tên sản phẩm</th>
                <th style="width:100px;">Giá gốc</th>
                <th style="width:100px;">Giá khuyến mãi</th>
                <th>Giảm (%)</th>
                <th>Đã bán</th>
                <th>Doanh thu</th>
                <th>Đánh giá</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                @php
                    $discount = $p->sale_price && $p->price > 0
                                ? round(100 - ($p->sale_price / $p->price * 100))
                                : 0;
                    $revenue  = ($p->sale_price ?? $p->price) * $p->sold_count;
                @endphp
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><img src="{{ asset($p->image) }}" width="60"></td>
                    <td>{{ $p->name }}</td>
                    <td>{{ number_format($p->price, 0, ',', '.') }} đ</td>
                    <td>
                        @if($p->sale_price)
                            <span class="text-danger fw-bold">
                                {{ number_format($p->sale_price, 0, ',', '.') }} đ
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $discount }}%</td>
                    <td>{{ $p->sold_count }}</td>
                    <td>{{ number_format($revenue, 0, ',', '.') }} đ</td>
                    <td>{{ number_format($p->rating, 1) }}⭐ ({{ $p->rating_count }})</td>
                    <td>
                        <button onclick="window.location.href='{{ route('admin.flashsale.edit', $p->id) }}'"
                                class="btn-edit btn btn-sm btn-primary">
                            Chỉnh sửa
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Phân trang custom --}}
    @if ($products->lastPage() > 1)
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                {{-- Nút trước --}}
                @if ($products->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">&lt;</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}">&lt;</a></li>
                @endif

                {{-- Hiển thị tối đa 4 trang --}}
                @php
                    $total   = $products->lastPage();
                    $current = $products->currentPage();
                    $start   = max(1, min($current, $total - 3));
                    $pages   = range($start, min($start + 3, $total));
                @endphp

                @foreach ($pages as $page)
                    @if ($page == $current)
                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a></li>
                    @endif
                @endforeach

                {{-- Nút tiếp --}}
                @if ($products->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}">&gt;</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">&gt;</span></li>
                @endif
            </ul>
        </nav>
    @endif
</div>
@endsection
