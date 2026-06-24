@extends('auth')

@section('content')
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
                <!-- Logo -->
                <div class="mb-3 d-flex justify-content-center">
                    <img src="images/logo.png" width="150">
                </div>
                <!-- Title -->
                <div class="d-flex justify-content-center mb-4">
                    <h6 class="text-success fw-bold">Đăng ký và bắt đầu trải nghiệm</h6>
                </div>
                <form action="{{ url('register-customer') }}" method="POST" id="register_customer_form">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label>Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control">
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label>Mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="re_password" class="form-control">
                        </div>
                    </div>
                    <div class="row g-3 mb-4 justify-content-end">
                        <div class="col-auto">
                            <a href="{{ url('register')}}" class="btn border rounded-3">Quay lại</a>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Đăng ký</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection