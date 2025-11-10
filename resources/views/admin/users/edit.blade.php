@extends('layouts.admin')
<head>
    <link rel="stylesheet" href="{{ asset('css/adminUser.css') }}">
    <link rel="stylesheet" href="{{ asset('css/editUser.css') }}">
</head>
@section('content')
<div class="user-container">
    <h2 class="user-title mb-4">Chỉnh sửa người dùng</h2>
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="user-form">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Tên</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Vai trò</label>
            <select name="role" class="form-control" required>
                <option value="user" @selected($user->role === 'user')>Người dùng</option>
                <option value="admin" @selected($user->role === 'admin')>Quản trị</option>
            </select>
        </div>

        <div class="form-buttons">
            <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('admin.users.index') }}'">Quay lại</button>
            <button type="submit" class="btn btn-success">Cập nhật</button>
        </div>
    </form>
</div>
@endsection
