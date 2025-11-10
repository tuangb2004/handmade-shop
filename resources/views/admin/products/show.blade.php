@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/adminShow.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
@section('content')
<div class="section-container product">
    <h2 class="section-title">Chi tiết sản phẩm</h2>

    <div class="product-detail-wrapper">
        {{-- Tiêu đề sản phẩm --}}
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Tên sản phẩm:</strong>
                {{ $product->name }}
            </div>
        </div>
    </div>
        {{-- Ảnh sản phẩm --}}
        @if ($product->image)
        <div class="product-image-wrapper mb-3">
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="show-image-large">
        </div>
        @endif

        {{-- Thông tin chi tiết --}}
        <div class="show-info">
            <p><strong>Mô tả:</strong> {{ $product->description ?? 'Chưa có mô tả' }}</p>
            <p><strong>Số lượng:</strong> {{ $product->stock ?? 0 }}</p>
            <p><strong>Giá:</strong> {{ number_format($product->price, 0, ',', '.') }}₫</p>
            <p><strong>Danh mục:</strong> {{ $product->category->name ?? 'Không xác định' }}</p>
        </div>

        {{-- Nút quay lại --}}
        <button type="button" class="btn-back btn-info mt-4 d-inline-block"
            onclick="window.location='{{ route('admin.products.index') }}'">
            ⬅ Quay lại
        </button>


    </div>
</div>
@endsection