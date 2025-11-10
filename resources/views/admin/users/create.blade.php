@extends('layouts.admin')
<head>
    <link rel="stylesheet" href="{{ asset('css/adminUser.css') }}">
    <link rel="stylesheet" href="{{ asset('css/createUser.css') }}">
</head>
@section('content')
<div class="user-container">
    <h2 class="user-title mb-4">Thêm người dùng</h2>
    <form action="{{ route('admin.users.store') }}" method="POST" class="user-form">
        @csrf
        <div class="form-group">
            <label>Tên</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Vai trò</label>
            <select name="role" class="form-control" required>
                <option value="user">Người dùng</option>
                <option value="admin">Quản trị</option>
            </select>
        </div>

        <div class="form-buttons">
            <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('admin.users.index') }}'">← Quay lại</button>
            <button type="submit" class="btn btn-success">Lưu</button>
        </div>
    </form>
</div>
@endsection
