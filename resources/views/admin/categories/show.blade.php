@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminShow.css') }}">

</head>
@section('content')
<div class="section-container category">
    <div class="row">
        <h2 class="section-title">Chi tiết danh mục</h2>
    </div>

    <div class="row mt-3">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Tên danh mục:</strong>
                {{ $category->name }}
            </div>
        </div>
    </div>

    {{-- Nút quay lại --}}
    <button type="button" class="btn-back btn-info mt-4 d-inline-block"
        onclick="window.location='{{ route('admin.categories.index') }}'">
        ⬅ Quay lại
    </button>
</div>
@endsection