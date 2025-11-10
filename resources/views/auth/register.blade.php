@extends('layouts.user')

@section('content')
<style>
    html,
    body {
        height: 100%;
        margin: 0;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }

    .bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
    }

    .register-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 30px 0;
    }

    .register-form-wrapper {
        width: 460px;
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        /* giảm padding */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        transform: translate(260px, -80px);
    }

    .register-form-wrapper h2 {
        text-align: center;
        margin-bottom: 20px;
        color: var(--primary);
    }

    .register-form-wrapper input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 12px;
        box-sizing: border-box;
        transition: 0.3s;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 38px;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: calc(50% - 4px);
        transform: translateY(-50%);
        cursor: pointer;
        color: #888;
        font-size: 18px;
    }

    .register-form-wrapper button[type="submit"] {
        width: 100%;
        padding: 12px;
        /* giảm từ 14px */
        background: var(--primary);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(7, 7, 7, 0.3);
        transition: 0.3s;
        margin-bottom: 20px;
    }

    .register-form-wrapper button[type="submit"]:hover {
        opacity: 0.9;
    }

    .terms-text {
        font-size: 13px;
        text-align: center;
        color: #666;
        margin: -10px 0 18px;
        /* sát hơn để không cao quá */
        line-height: 1.4;
    }

    .terms-text a {
        color: var(--primary);
        font-weight: bold;
        text-decoration: none;
    }


    .or-divider {
        text-align: center;
        margin: 0 0 14px;
        /* giảm từ 18px */
        color: #999;
        font-size: 14px;
        position: relative;
    }

    .or-divider::before,
    .or-divider::after {
        content: "";
        position: absolute;
        top: 50%;
        width: 40%;
        height: 1px;
        background: #ddd;
    }

    .or-divider::before {
        left: 0;
    }

    .or-divider::after {
        right: 0;
    }

    .social-login {
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .social-login a {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        font-size: 14px;
    }

    .social-login a.google {
        background: #fff;
        border: 1px solid #ccc;
        color: #444;
    }

    .social-login a.facebook {
        background: #1877f2;
        color: #fff;
    }

    .bottom-text {
        text-align: center;
        font-size: 14px;
        margin-top: 12px;
        /* giảm từ 18px */
        color: #666;
    }

    .bottom-text a {
        color: var(--primary);
        font-weight: bold;
        text-decoration: none;
    }
</style>

<img src="{{ asset('images/login-register.jpg') }}" alt="Background" class="bg">

<div class="register-container">
    <div class="register-form-wrapper">
        <h2>Đăng ký</h2>

        {{-- Hiển thị thông báo thành công --}}
        @if(session('success'))
        <div style="color: green; margin-bottom: 12px;">{{ session('success') }}</div>
        @endif

        {{-- Hiển thị lỗi validate --}}
        @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            <ul style="margin:0; padding-left:15px; text-align:left;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('auth.register') }}">
            @csrf

            <input type="text" name="name" placeholder="Họ tên" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>

            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="Mật khẩu" required>
                <span class="toggle-password" onclick="togglePassword('password','eyeIcon1')">
                    <i id="eyeIcon1" class="fal fa-eye"></i>
                </span>
            </div>

            <div class="password-wrapper">
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Xác nhận mật khẩu" required>
                <span class="toggle-password" onclick="togglePassword('password_confirmation','eyeIcon2')">
                    <i id="eyeIcon2" class="fal fa-eye"></i>
                </span>
            </div>

            <button type="submit">ĐĂNG KÝ</button>

            <div class="terms-text">
                Bằng việc đăng ký, bạn đã đồng ý với hMADE
                <a href="#" class="link">Điều khoản sử dụng</a> và
                <a href="#" class="link">Chính sách bảo mật</a>
            </div>
        </form>


        <!-- <div class="or-divider">Hoặc</div>

        <div class="social-login">
            <a href="#" class="google">
                <img src="https://www.svgrepo.com/show/355037/google.svg" width="18"> Google
            </a>
            <a href="#" class="facebook">
                <i class="fab fa-facebook-f"></i> Facebook
            </a>
        </div> -->

        <div class="bottom-text">
            Bạn đã có tài khoản?
            <a href="{{ route('auth.showLogin') }}">Đăng nhập</a>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
@endsection