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
        
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
            <div>
                <h2 class="fw-bold text-dark">Quản lý Đơn đặt lịch</h2>
                <p class="text-muted small mb-0">Theo dõi trạng thái lịch chụp, thanh toán và tiến độ công việc.</p>
            </div>
            <form action="{{ url('/shotting/export') }}" method="get">
                <div class="d-flex align-items-center gap-2">
                    <input type="date" required name="date" class="form-control form-control-sm w-auto">
                    <button type="submit" class="btn btn-outline-dark shadow-sm rounded-pill px-4 me-2">
                        Xuất báo cáo
                    </button>
                </div>
            </form>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-2">
                        <ul class="nav nav-pills nav-fill">
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ url('/shotting/index')}}">Tất cả <span class="badge bg-white text-primary ms-1">{{ $status->total_booking }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary" href="{{ url('/shotting/processing')}}">Đang xử lý<span class="badge text-dark ms-1">{{ $status->total_pending }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary" href="{{ url('/shotting/confirm')}}">Đã xác nhận <span class="badge text-dark ms-1">{{ $status->total_confirm }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary" href="{{ url('/shotting/completed')}}">Hoàn thành <span class="badge text-dark ms-1">{{ $status->total_completed }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary" href="{{ url('/shotting/canceled')}}">Đã hủy<span class="badge text-dark ms-1">{{ $status->total_canceled }}</span></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="py-3 ps-4">Mã đơn / Ngày đặt</th>
                            <th class="py-3">Khách hàng</th>
                            <th class="py-3">Nhiếp ảnh gia</th>
                            <th class="py-3">Lịch chụp</th>
                            <th class="py-3 text-center">Trạng thái</th>
                            <th class="py-3 text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($bookings) > 0)
                        @foreach($bookings as $booking)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-primary">{{ $booking->id }}</div>
                                    <small class="text-muted">{{ $booking->created_at }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $booking->user_name }}</div>
                                    <small class="text-muted">{{ $booking->user_phone }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span>{{ $booking->photographer_name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="badge bg-light text-dark border fw-normal px-2 py-1">
                                        <i class="bi bi-calendar3 me-1"></i> {{ $booking->booking_date }}
                                    </div>
                                    <div class="small text-muted mt-1 px-1">📍 {{ $booking->location_name }}</div>
                                </td>
                                <td class="text-center">
                                    <select class="form-select form-select-sm rounded-pill border-0 shadow-sm fw-bold px-3 py-2">
                                        <option @if ($booking->status == 1) selected @endif value="1">Chờ xác nhận</option>
                                        <option @if ($booking->status == 2) selected @endif value="2">Chờ đặt cọc</option>
                                        <option @if ($booking->status == 3) selected @endif value="3">Đã xác nhận</option>
                                        <option @if ($booking->status == 4) selected @endif value="4">Đang chụp</option>
                                        <option @if ($booking->status == 5) selected @endif value="5">Chờ giao ảnh</option>
                                        <option @if ($booking->status == 6) selected @endif value="6">Hoàn thành</option>
                                        <option @if ($booking->status == 7) selected @endif value="7">Khách hủy</option>
                                        <option @if ($booking->status == 8) selected @endif value="8">Thợ hủy</option>
                                    </select>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ url('/shotting/detail/' . $booking->id) }}" class="btn btn-primary" title="Chi tiết">Chi tiết</a>
                                </td>
                            </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
                {{-- Phan trang --}}
                {{ $bookings->links() }}
            </div>
        </div>
    </main>
</div>
@endsection