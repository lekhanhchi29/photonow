@extends('auth')

@section('content')
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
            <!-- Logo -->
            <div class="d-flex justify-content-center">
                <img src="images/logo.png" width="150">
            </div>
            <!-- Title -->
            <div class="d-flex justify-content-center">
                <h6 class="text-success fw-bold">Đăng ký và bắt đầu trải nghiệm</h6>
            </div>
            <div class="d-flex justify-content-center">
                <p class="text-muted">Bạn đăng ký với vai trò</p>
            </div>
            <!-- Role -->
            <div class="row g-3 p-4 justify-content-center">
                <div class="col-md-5 me-4 p-4">
                    <a href="{{ url('register-customer')}}">
                        <div class="role-card rounded-4 overflow-hidden">
                            <img src="images/customer.png" 
                                class="img-fluid w-100 h-100 object-fit-cover">
                        </div>
                    </a>
                </div>
                <div class="col-md-5 me-4 p-4">
                    <a href="{{ url('register-photographer')}}">
                        <div class="role-card rounded-4 overflow-hidden">
                            <img src="images/photographer.png" 
                                class="img-fluid w-100 h-100 object-fit-cover">
                        </div>
                    </a>
                </div>
            </div>
            <!-- Login -->
            <div class="d-flex justify-content-center">
                <p class="mt-3 text-muted">
                    Đã có tài khoản? 
                    <a href="{{ url('login')}}" class="text-decoration-none">
                        <span class="login-link">Đăng nhập ngay!</span>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection