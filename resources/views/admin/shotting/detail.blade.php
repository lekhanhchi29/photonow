@extends('admin')
@section('content')
 <div class="row">
    <nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm min-vh-100">
        <div class="position-sticky pt-3">
            <h4 class="px-3 mb-4 text-primary fw-bold  text-center">Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard') }}">Tổng quan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/customers-management/index') }}">Quản lý khách hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/photographers-management/index') }}">Nhiếp ảnh gia</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/shotting/index') }}">Quản lý lịch chụp</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/payment/index') }}">Quản lý thanh toán</a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="col-md-10 offset-md-2 px-md-4 py-4">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Lịch chụp chi tiết</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Thông tin gói chụp</h5>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Danh mục</div>
                            <div class="col-sm-8 fw-bold">{{ $booking->category_name }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Thời gian chụp:</div>
                            <div class="col-sm-8">
                                {{ $booking->booking_date }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Bối cảnh</div>
                            <div class="col-sm-8">
                                 {{ $booking->context == 1 ? 'Ngoài trời' : 'Studio'}}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Địa điểm:</div>
                            <div class="col-sm-8">{{ $booking->location_name }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Địa điểm chi tiết:</div>
                            <div class="col-sm-8">{{ $booking->detail_location }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Tiêu đề:</div>
                            <div class="col-sm-8">{{ $booking->title }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Ghi chú:</div>
                            <div class="col-sm-8">{{ $booking->note }}</div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4 text-muted">Tổng số người:</div>
                            <div class="col-sm-8">
                                {{ $booking->participants }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="text-muted small fw-bold mb-3 text-uppercase">Khách hàng</h6>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light p-2 rounded-3 me-3"><i class="bi bi-person h4 mb-0"></i></div>
                                    <div>
                                        <div class="fw-bold">{{ $booking->user_name }}</div>
                                        <small class="text-muted">{{ $booking->user_phone }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="text-muted small fw-bold mb-3 text-uppercase">Nhiếp ảnh gia</h6>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light p-2 rounded-3 me-3 text-primary"><i class="bi bi-camera h4 mb-0"></i></div>
                                    <div>
                                        <div class="fw-bold">{{ $booking->photographer_name }}</div>
                                        <small class="text-muted">{{ $booking->photographer_phone }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3">Thanh toán</h5>
                        <div class="display-6 fw-bold text-dark mb-1">{{ number_format($payment->total_price, 0, ',', '.') }}đ</div>
                        <p class="text-muted small mb-4">Tổng giá trị đơn hàng</p>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $payment->balance == 0 ? 'Đã thanh toán:' : 'Đã đặt cọc:' }}</span>
                            <span class="fw-bold text-success">{{ number_format($payment->deposit, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 border-top pt-2 fw-bold text-danger">
                            <span>Còn lại:</span>
                            <span>{{ number_format($payment->balance, 0, ',', '.') }}đ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection