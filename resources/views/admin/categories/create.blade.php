@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/adminEdit.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

@section('content')
<div class="section-container category">
    <h2 class="section-title">Thêm danh mục</h2>

    {{-- Form tạo category --}}
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        {{-- Hàng Tên danh mục --}}
        <div class="form-row">
            <div class="form-group">
                <label for="name" class="form-label">Tên danh mục</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Tên danh mục" value="{{ old('name') }}" required>
            </div>
        </div>

        {{-- Thông báo lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Nút hành động --}}
        <div class="form-buttons mt-3">
            <button type="button" class="btn-back" onclick="window.location='{{ route('admin.categories.index') }}'">
                ⬅ Quay lại
            </button>
            <button type="submit" class="btn-update">Lưu</button>
        </div>

    </form>
</div>
@endsection
