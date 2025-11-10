@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/adminCreateProduct.css') }}">
</head>

@section('content')
<div class="section-container product">
    <h2 class="section-title">Thêm sản phẩm</h2>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf

        {{-- Tên + Mô tả --}}
        <div class="form-row">
            <div class="form-group">
                <label for="name">Tên sản phẩm</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea name="description" id="description" class="form-control"></textarea>
            </div>
        </div>

        {{-- Giá + Danh mục + Material --}}
        <div class="form-row">
            <div class="form-group">
                <label for="price">Giá</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="category_id">Danh mục</label>
                <select name="category_id" id="category_id" class="form-select">
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="material">Chất liệu</label>
                <input type="text" name="material" id="material" class="form-control">
            </div>
        </div>

        {{-- Benefit --}}
        <div class="form-row">
            <label>Benefit</label>
            @foreach($benefits as $b)
                <div class="checkbox-inline">
                    <input type="checkbox" name="benefit[]" value="{{ $b }}"> {{ $b }}
                </div>
            @endforeach
        </div>

        {{-- Biến thể sản phẩm --}}
        <div class="form-row variants-container">
            <label>Biến thể sản phẩm</label>
            <div class="variant-row">
                <input type="text" name="color[]" placeholder="Màu" class="form-control">
                <input type="text" name="variant[]" placeholder="Loại" class="form-control">
                <input type="number" name="stock[]" placeholder="Số lượng" class="form-control">
            </div>
            <button type="button" class="btn-add-variant">+ Thêm biến thể</button>
        </div>

        {{-- Ảnh --}}
        <div class="form-row">
            <div class="form-group">
                <label for="image_main">Ảnh chính</label>
                <input type="file" name="image_main" id="image_main" class="form-control" accept="image/*">
                <div id="preview-main" class="image-preview"></div>
            </div>
            <div class="form-group">
                <label for="images">Ảnh phụ (tối đa 8)</label>
                <input type="file" name="images[]" id="images" class="form-control" accept="image/*" multiple>
                <div id="preview-images" class="image-preview"></div>
            </div>
        </div>

        <div class="form-buttons">
            <button type="button" class="btn-back" onclick="window.location='{{ route('admin.products.index') }}'">⬅ Quay lại</button>
            <button type="submit" class="btn-update">Lưu</button>
        </div>
    </form>
</div>

<script>
    // Preview ảnh chính
    document.getElementById('image_main').addEventListener('change', function(e){
        const preview = document.getElementById('preview-main');
        preview.innerHTML = '';
        const file = e.target.files[0];
        if(file){
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.classList.add('preview-img');
            preview.appendChild(img);
        }
    });

    // Preview ảnh phụ
    document.getElementById('images').addEventListener('change', function(e){
        const preview = document.getElementById('preview-images');
        preview.innerHTML = '';
        Array.from(e.target.files).slice(0,8).forEach(file => {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.classList.add('preview-img');
            preview.appendChild(img);
        });
    });

    // Thêm biến thể
    document.querySelector('.btn-add-variant').addEventListener('click', function(){
        const container = document.querySelector('.variants-container');
        const firstRow = container.querySelector('.variant-row');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelectorAll('input').forEach(i => i.value = '');
        container.insertBefore(newRow, this); // chèn trước nút +
    });
</script>
@endsection
