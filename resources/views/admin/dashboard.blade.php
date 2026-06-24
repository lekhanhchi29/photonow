@extends('admin')
{{-- Sidebar --}}
@section('sidebar')
<nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm min-vh-100">
    <div class="position-sticky pt-3">
        <h4 class="px-3 mb-4 text-primary fw-bold  text-center">Admin</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="{{ url('/dashboard')}}">Tổng quan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/customers-management/index')}}">Quản lý khách hàng</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/photographers-management/index')}}">Nhiếp ảnh gia</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/shotting/index')}}">Quản lý lịch chụp</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/payment/index')}}">Quản lý thanh toán</a>
            </li>
        </ul>
    </div>
</nav>
@endsection
{{-- Content --}}
@section('content')
<main class="col-md-10 ms-sm-auto px-md-4 bg-light">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Trang chủ</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ url('/logout')}}" class="btn btn-sm btn-outline-secondary">Đăng xuất</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Tổng lịch đặt</small>
                <h3 class="fw-bold">{{ number_format( $bookings->total_booking) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Doanh thu</small>
                <h3 class="fw-bold">{{ number_format($bookings->total_price) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Tổng khách hàng</small>
                <h3 class="fw-bold">{{ number_format($bookings->total_customer) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Tổng nhiếp ảnh gia</small>
                <h3 class="fw-bold">{{ number_format($bookings->total_photographer) }}</h3>
            </div>
        </div>
    </div>

    <div id="content" class="col-md-10">
        <h3>Thống kê số lịch đặt theo danh mục</h3>
        <br>
        <div class="d-flex align-items-center">
            <canvas id="chartByCategory"
                data-chart='@json($dataChart)'>
            </canvas>
        </div>
    </div>
</main>
@endsection