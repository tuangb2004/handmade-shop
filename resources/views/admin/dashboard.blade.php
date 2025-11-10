@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Dashboard Content -->
@php
use Carbon\Carbon;

// Thiết lập múi giờ Việt Nam
$now = Carbon::now('Asia/Ho_Chi_Minh'); // múi giờ VN
$hour = $now->hour;
$date = $now->format('m-d');

// Xác định ngày lễ
$holiday = '';
if ($date == '01-01') {
    $holiday = 'Chúc mừng Năm mới!';
} elseif ($date == '04-30') {
    $holiday = 'Chào mừng Ngày Giải phóng miền Nam!';
} elseif ($date == '05-01') {
    $holiday = 'Chúc mừng Ngày Quốc tế Lao động!';
} elseif ($date == '09-02') {
    $holiday = 'Chúc mừng Quốc khánh!';
} elseif ($date == '08-15') {
    $holiday = 'Chúc mừng Trung thu!';
}

// Xác định buổi trong ngày nếu không phải ngày lễ
$greeting = '';
if (!$holiday) {
    if ($hour >= 5 && $hour < 12) {
        $greeting = 'Chào Buổi Sáng';
    } elseif ($hour >= 12 && $hour < 18) {
        $greeting = 'Chào Buổi Chiều';
    } elseif ($hour >= 18 && $hour < 22) {
        $greeting = 'Chào Buổi Tối';
    } else {
        $greeting = 'Chúc bạn làm việc vui vẻ';
    }
}
@endphp


<div class="container">
    <h1>
        @if($holiday)
            {{ $holiday }} {{ Auth::user()->name }}!
        @else
            {{ $greeting }}, {{ Auth::user()->name }}!
        @endif
    </h1>
    <p>Từ đây, bạn có thể quản lý sản phẩm, danh mục, đơn hàng và các chức năng khác.</p>
</div>


<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <h3 class="stat-number">{{ number_format($totalOrders) }}</h3>
                <p class="stat-label">Tổng đơn hàng</p>
            </div>
            <div class="stat-icon orders">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div>
                <h3 class="stat-number">{{ number_format($totalProducts) }}</h3>
                <p class="stat-label">Sản phẩm</p>
            </div>
            <div class="stat-icon products">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div>
                <h3 class="stat-number">{{ number_format($totalUsers) }}</h3>
                <p class="stat-label">Người dùng</p>
            </div>
            <div class="stat-icon users">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div>
                <h3 class="stat-number">₫{{ number_format($totalRevenue) }}</h3>
                <p class="stat-label">Doanh thu</p>
            </div>
            <div class="stat-icon revenue">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>
</div>



@endsection