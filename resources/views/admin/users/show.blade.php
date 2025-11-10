@extends('layouts.admin')
<head>
    <link rel="stylesheet" href="{{ asset('css/adminUser.css') }}">
    <link rel="stylesheet" href="{{ asset('css/showUser.css') }}">
</head>
@section('content')
<div class="user-container">
    <h2 class="user-title mb-4">Thông tin người dùng</h2>
    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>Tên:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Vai trò:</strong> {{ $user->role }}</p>
        </div>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-3">← Quay lại</a>

</div>
@endsection