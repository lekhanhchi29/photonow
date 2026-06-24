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
                    <h6 class="text-success fw-bold">Trở thành nhiếp ảnh gia</h6>
                </div>
                <form action="{{ url('register-photographer')}}" method="POST" id="register_photographer_form">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="date">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control">
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password">Mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="re_password">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="re_password" class="form-control">
                        </div>
                    </div>
                    <label>Địa điểm làm việc <span class="text-danger">*</span></label>
                    <select name="location" class="form-control mb-3">
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                        @endforeach
                    </select>
                    <label>Số năm kinh nghiệm <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="experience" value="1" id="c1">
                                <label class="form-check-label" for="c1">Dưới 1 năm</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="experience" value="2" id="c2">
                                <label class="form-check-label" for="c2">Từ 1-3 năm</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="experience" value="3" id="c3">
                                <label class="form-check-label" for="c3">Trên 3 năm</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="experience" value="4" id="c4">
                                <label class="form-check-label" for="c4">Trên 5 năm</label>
                            </div>
                        </div>
                    <div>Thiết bị chụp hình đang sử dụng <span class="text-danger">*</span></div>
                    <input type="text" name="devices" required maxlength="200" class="form-control mb-3">
                    <!-- Register -->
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