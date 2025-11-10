@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/adminEdit.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>
@section('content')
<div class="section-container product">
    <h2 class="section-title">Chỉnh sửa sản phẩm</h2>

    {{-- Form edit sản phẩm --}}
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Hàng 1: Tên sản phẩm | Mô tả -->
    <div class="form-row">
        <div class="mb-3">
            <label for="name" class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Mô tả</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>
    </div>

    <!-- Hàng 2: Số lượng | Giá | Danh mục -->
    <div class="form-row">
        <div class="mb-3">
            <label for="quantity" class="form-label">Số lượng</label>
            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $product->stock) }}" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Giá</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Danh mục</label>
            <select name="category_id" id="category_id" class="form-select">
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" {{ $c->id == old('category_id', $product->category_id) ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Hàng 3: Ảnh -->
    <div class="form-image">
        <label>Ảnh hiện tại:</label>
        @if ($product->image)
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="image-large">
        @endif

        <label for="image" class="form-label mt-2">Thay ảnh mới:</label>
        <input type="file" name="image" id="image" class="form-control">
    </div>

    <!-- Nút ngang -->
    <div class="form-buttons">
        <button type="button" class="btn-back" onclick="window.location='{{ route('admin.products.index') }}'">
            ⬅ Quay lại
        </button>
        <button type="submit" class="btn-update">Cập nhật</button>
    </div>
</form>

</div>
@endsection