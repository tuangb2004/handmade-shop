@extends('layouts.userpage')

@section('title', 'Trang Cá Nhân')

@section('user-content')
    <!-- ACCOUNT -->
    <div class="user-profile" id="profile-section" style="display: block;">
        <div class="profile-info">
            <h2>{{ Auth::user()->name }}</h2>
            <p><strong>Email:</strong> {{ Auth::user()->email ?? 'Chưa cập nhật' }}</p>
            <p><strong>Số điện thoại:</strong> {{ Auth::user()->phone ?? 'Chưa cập nhật' }}</p>
            <p><strong>Địa chỉ:</strong> {{ Auth::user()->address ?? 'Chưa cập nhật' }}</p>
            <div style="margin-top: 20px;">
                <a href="#" class="btn btn-primary">Chỉnh sửa thông tin</a>
            </div>
        </div>
    </div>
    
@endsection
