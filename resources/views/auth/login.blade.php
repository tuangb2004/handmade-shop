@extends('layouts.user')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }

    .bg {
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 30px 0;
    }

    .login-form-wrapper {
        width: 460px;
        background: #fff;
        border-radius: 12px;
        padding: 24px; /* giảm padding */
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        transform: translate(260px, -80px);
    }

    .login-form-wrapper h2 {
        text-align: center;
        margin-bottom: 20px;
        color: var(--primary);
    }

    .login-form-wrapper input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 12px; /* giảm khoảng cách */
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

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        margin-bottom: 16px;
        white-space: nowrap;
    }

    .remember-forgot label {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #555;
    }

    .remember-forgot input[type="checkbox"] {
        margin: 0;
    }

    .remember-forgot a {
        color: var(--primary);
        text-decoration: none;
        font-weight: bold;
    }

    .login-form-wrapper button[type="submit"] {
        width: 100%;
        padding: 12px; /* giảm từ 14px */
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

    .login-form-wrapper button[type="submit"]:hover {
        opacity: 0.9;
    }

    .or-divider {
        text-align: center;
        margin: 0 0 14px;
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

    .or-divider::before { left: 0; }
    .or-divider::after { right: 0; }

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
        margin-top: 12px; /* giảm khoảng cách */
        color: #666;
    }

    .bottom-text a {
        color: var(--primary);
        font-weight: bold;
        text-decoration: none;
    }
</style>

<img src="{{ asset('images/login-register.jpg') }}" alt="Background" class="bg">

<div class="login-container">
    <div class="login-form-wrapper">
        <h2>Đăng nhập</h2>

        @if(session('error'))
            <div style="color: red; margin-bottom: 12px;">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('auth.login') }}">
            @csrf
            <input type="text" name="email" placeholder="Email / Số điện thoại" value="{{ old('email') }}" required>

            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="Mật khẩu" required>
                <span class="toggle-password" onclick="togglePassword()">
                    <i id="eyeIcon" class="fal fa-eye"></i>
                </span>
            </div>

            <div class="remember-forgot">
                <label><input type="checkbox" name="remember"> Nhớ tài khoản</label>
                <a href="#">Quên mật khẩu?</a>
            </div>

            <button type="submit">ĐĂNG NHẬP</button>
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
            Bạn chưa có tài khoản?
            <a href="{{ route('auth.showRegister') }}">Đăng ký</a>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("eyeIcon");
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
