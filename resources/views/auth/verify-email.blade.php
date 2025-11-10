@extends('layouts.user')

@section('content')
<div class="container mt-5">
    <h2>Xác thực Email</h2>
    <p>Vui lòng kiểm tra hộp thư để xác thực tài khoản của bạn.</p>

    {{-- Thông báo khi gửi email thành công --}}
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            Liên kết xác thực mới đã được gửi đến email của bạn.
        </div>
    @endif

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    {{-- Nút gửi lại email xác thực --}}
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary">
            Gửi lại email xác thực
        </button>
    </form>
</div>
@endsection
