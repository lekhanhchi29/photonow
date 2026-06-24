@extends('admin')
@section('content')
<div class="row">
    <nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm min-vh-100">
        <div class="position-sticky pt-3">
            <h4 class="px-3 mb-4 text-primary fw-bold text-center">Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard')}}">Tổng quan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/customers-management/index')}}">Quản lý khách hàng</a>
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

    <main class="col-md-10 ms-sm-auto px-md-4 bg-light min-vh-100" style="margin-left: 16.666667%;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-3">
            <div>
                <h2 class="fw-bold">Khách hàng: {{ $user->name }}</h2>
                <p class="">Tổng số lịch đã đặt: {{ $user->total }}</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 border-0">Mã đơn</th>
                                <th class="py-3 border-0">Nhiếp ảnh gia</th>
                                <th class="py-3 border-0">Danh mục</th>
                                <th class="py-3 border-0">Ngày chụp</th>
                                <th class="py-3 border-0">Bối cảnh</th>
                                <th class="py-3 border-0">Địa điểm</th>
                                <th class="py-3 border-0">Tiêu đề</th>
                                <th class="py-3 border-0">Tổng số người</th>
                                <th class="py-3 border-0">Tổng tiền</th>
                                <th class="py-3 border-0">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr>
                                <td>
                                    <div>{{ $booking->id }}</div>
                                </td>
                                <td>
                                    <div class="small">{{ $booking->photographer_name }}</div>
                                    <div class="text-muted small">{{ $booking->photographer_email }}</div>
                                </td>
                                <td>{{ $booking->category_name }}</td>
                                <td>{{ $booking->booking_date }}</td>
                                <td>{{ $booking->context }}</td>
                                <td>{{ $booking->location_name }}</td>
                                <td>{{ $booking->title }}</td>
                                <td>{{ $booking->participants }}</td>
                                <td>{{ $booking->total_price }}</td>
                                <td class="text-center" style="min-width: 80px;">
                                    <select class="form-select form-select-sm border-0 shadow-sm fw-bold rounded-pill px-3 py-2 
                                        text-warning-emphasis shadow-none">
                                        <option @if ($booking->status == 1) selected @endif value="1">Chờ xác nhận</option>
                                        <option @if ($booking->status == 2) selected @endif value="2">Chờ đặt cọc</option>
                                        <option @if ($booking->status == 3) selected @endif value="3">Đã xác nhận</option>
                                        <option @if ($booking->status == 4) selected @endif value="4">Đang diễn ra</option>
                                        <option @if ($booking->status == 5) selected @endif value="5">Chờ giao ảnh</option>
                                        <option @if ($booking->status == 6) selected @endif value="6">Hoàn thành</option>
                                        <option @if ($booking->status == 7) selected @endif value="7">Khách hủy</option>
                                        <option @if ($booking->status == 8) selected @endif value="8">Thợ hủy</option>
                                    </select>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection