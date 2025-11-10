@extends('layouts.user')

<head>
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
</head>

@section('content')
<div class="container mt-4">
    <!-- Tiêu đề -->
    <h4 class="page-title">{{ $title ?? 'Sản phẩm' }}</h4>

    <!-- Bộ lọc -->
    <div class="sort-bar mb-3 flex-wrap">
        <span class="sort-label">Sắp xếp theo</span>

        <a href="{{ request()->fullUrlWithQuery(['sort' => 'relevant']) }}"
            class="sort-btn {{ request('sort')=='relevant' ? 'active' : '' }}">
            Liên Quan
        </a>

        <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}"
            class="sort-btn {{ request('sort')=='newest' ? 'active' : '' }}">
            Mới Nhất
        </a>

        <a href="{{ request()->fullUrlWithQuery(['sort' => 'best_selling']) }}"
            class="sort-btn {{ request('sort')=='best_selling' ? 'active' : '' }}">
            Bán Chạy
        </a>

        <!-- Dropdown Giá -->
        <div class="dropdown">
            <button class="sort-btn dropdown-toggle {{ in_array(request('sort'), ['price_asc','price_desc']) ? 'active' : '' }}"
                type="button" data-bs-toggle="dropdown">
                Giá
            </button>
            <ul class="dropdown-menu sort-dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}">
                        Giá: Thấp đến Cao
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}">
                        Giá: Cao đến Thấp
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Danh sách sản phẩm -->
    <div class="row row-cols-2 row-cols-md-5 g-3">
        @forelse($products as $product)
        <div class="col">
            <a href="{{ route('sanpham.showSlug', $product->slug) }}" class="product-card"
                class="product-card d-block text-decoration-none text-dark"
                style="height: 100%;">
                <div class="card h-100 shadow-sm">
                    <!-- Ảnh sản phẩm + wishlist -->
                    <div class="product-img-wrapper">
                        <img src="{{ asset($product->image ?? 'images/default-product.jpg') }}" alt="{{ $product->name }}">
                        <i class="fa-regular fa-heart wishlist-icon"></i>
                    </div>

                    <!-- Nội dung card -->
                    <div class="card-body">
                        <h6 class="card-title">{{ $product->name }}</h6>

                        <!-- Giá -->
                        <div class="price-box">
                            @if($product->sale_price)
                            <span class="sale-price">{{ number_format($product->sale_price, 0, ',', '.') }}₫</span>
                            <span class="original-price">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                            <span class="discount-tag">
                                -{{ round(100 - ($product->sale_price / $product->price * 100)) }}%
                            </span>
                            @else
                            <span class="sale-price">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                            @endif
                        </div>

                        <!-- Rating + Sold -->
                        <div class="rating-sold">
                            <span class="sold">Đã bán {{ $product->sold_count ?? 0 }}</span>
                            <span class="stars">
                                <i class="fas fa-star"></i>
                                <span class="rating-text">
                                    {{ number_format($product->rating, 1) }} ({{ $product->rating_count ?? 0 }})
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </a>

        </div>
        @empty
        <p class="text-center">Không có sản phẩm nào.</p>
        @endforelse
    </div>

    <!-- Phân trang -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection