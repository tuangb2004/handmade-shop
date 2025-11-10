@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/adminEdit.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

@section('content')
<div class="section-container category">
    <h2 class="section-title">Chỉnh sửa danh mục</h2>

    {{-- Form edit danh mục --}}
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Hàng 1: Tên danh mục -->
        <div class="form-row">
            <div class="mb-3">
                <label for="name" class="form-label">Tên danh mục</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>
        </div>

        <!-- Nút ngang -->
        <div class="form-buttons">
            <button type="button" class="btn-back" onclick="window.location='{{ route('admin.categories.index') }}'">
                ⬅ Quay lại
            </button>
            <button type="submit" class="btn-update">Cập nhật</button>
        </div>
    </form>
</div>
@endsection
