@extends('auth')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush
@section('content')
<div class="login-bg">
    <div class="glass-card">
        <!-- Header -->
        <center>
            <div class="brand-logo">
                <img src="images/logo.png" alt="Logo photonow" class="logo-img">
            </div>
            <div class="login-title">Đăng nhập</div>
            <div class="login-subtitle">Chào mừng bạn đã quay trở lại, vui lòng đăng nhập để tiếp tục.</div>
        </center>


        <form action="{{ url('login') }}" method="post" id="login_form">
            <!-- User Name / Email -->
            <div class="input-group-custom">
                @csrf
                <input type="email" name="email" class="form-control-custom" placeholder="Tên đăng nhập hoặc Email" required>
                <i class="fa-regular fa-user"></i>
            </div>

            <!-- Password -->
            <div class="input-group-custom">
                <input type="password" name="password" id="login-password" class="form-control-custom" placeholder="Mật khẩu" required>
                <i class="fa-regular fa-eye-slash" id="toggle-password" style="cursor: pointer;"></i>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="d-flex justify-content-end px-2">
                <a href="{{ url('forgot-password') }}" class="forgot-link">Quên mật khẩu?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login-poto">Đăng nhập</button>

            <!-- Divider -->
            <div class="text-center my-3" style="font-size: 12px; opacity: 0.5;">Or</div>

            <!-- Google Login -->
            <button type="button" class="btn-google">
                <a href="{{ url('auth/google') }}">
                    <i class="fa-brands fa-google"></i> Đăng nhập với Google
                </a>
            </button>

            <!-- Signup Link -->
            <div class="signup-text">
                Bạn chưa có tài khoản? <a href="{{ url('register') }}">Đăng kí</a>
            </div>

            <!-- Footer Credit -->
            <div class="footer-credit italic">
                Được tạo bởi <strong>photonow team</strong>
            </div>
        </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('login-password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                // Toggle the type attribute
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle the eye / eye slash icon
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('fa-eye');
            });
        }
    });
</script>
@endsection