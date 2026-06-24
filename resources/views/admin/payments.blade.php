@extends('admin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/payment.css') }}">
@endpush
{{-- Sidebar --}}
@section('sidebar')
<nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm min-vh-100">
    <div class="position-sticky pt-3">
        <h4 class="px-3 mb-4 text-primary fw-bold  text-center">Admin</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/dashboard')}}">Tổng quan</a>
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
                <a class="nav-link active" href="{{ url('/payment/index')}}">Quản lý thanh toán</a>
            </li>
        </ul>
    </div>
</nav>
@endsection
{{-- Content --}}
@section('content')

<main class="col-md-10 main-content">
    <header class="top-bar">
        <div class="position-relative">
            <i class="bi bi-search position-absolute" style="left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" class="search-input" placeholder="Tìm kiếm giao dịch, mã đơn...">
        </div>
        <div class="d-flex align-items-center gap-3">
            <img src="https://ui-avatars.com/api/?name=Admin&background=30CFD0&color=fff" class="rounded-circle" width="36" alt="Avatar">
        </div>
    </header>

    <div class="content-body">
        <div class="page-header d-flex justify-content-between align-items-start">
            <div>
                <h2 class="page-title">Thanh toán & Đối soát</h2>
                <p class="text-muted mb-0">Theo dõi doanh thu, tiền cọc và lịch sử giao dịch trên hệ thống.</p>
            </div>
            <a href="{{ route('admin.payment.export') }}" class="btn btn-outline-dark rounded-pill px-4 fw-600 shadow-sm">
                <i class="bi bi-file-earmark-bar-graph me-2"></i> Xuất đối soát
            </a>
        </div>

        <!-- Thống kê dạng Card -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <small class="text-muted fw-600 text-uppercase letter-spacing-1">Doanh thu tháng này</small>
                    <h3 class="fw-800 mt-2 mb-0">{{ number_format($totalRevenueThisMonth, 0, ',', '.') }}đ</h3>
                    <div class="small text-success mt-2"><i class="bi bi-arrow-up-short"></i> Các khoản đã thanh toán</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-piggy-bank"></i>
                    </div>
                    <small class="text-muted fw-600 text-uppercase letter-spacing-1">Tổng tiền cọc</small>
                    <h3 class="fw-800 mt-2 mb-0">{{ number_format($totalDepositAmount, 0, ',', '.') }}đ</h3>
                    <div class="small text-muted mt-2">Đang giữ bởi hệ thống</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </div>
                    <small class="text-muted fw-600 text-uppercase letter-spacing-1">Tiền đã hoàn</small>
                    <h3 class="fw-800 mt-2 mb-0">{{ number_format($totalRefundedAmount, 0, ',', '.') }}đ</h3>
                    <div class="small text-danger mt-2">Từ các đơn bị hủy</div>
                </div>
            </div>
        </div>

        <!-- Bảng lịch sử giao dịch -->
        <div class="data-card">
            <div class="card-header bg-white p-4 border-bottom">
                <h5 class="mb-0 fw-bold">Lịch sử giao dịch gần đây</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Mã GD / Ngày</th>
                            <th>Mã đơn hàng</th>
                            <th>Khách hàng</th>
                            <th>Số tiền</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">TXN-{{ $payment->id }}</div>
                                <small class="text-muted">{{ $payment->created_at->format('d/m/Y • H:i') }}</small>
                            </td>
                            <td><a href="#" class="order-link">#PN-{{ $payment->booking_id }}</a></td>
                            <td>
                                <div class="fw-semibold">{{ $payment->customer_name }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ number_format($payment->amount, 0, ',', '.') }}đ</div>
                                @if($payment->type == 1)
                                <small class="text-info fw-600">Tiền cọc</small>
                                @else
                                <small class="text-primary fw-600">Thanh toán đủ</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($payment->status == 3)
                                <span class="status-pill bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-circle-fill me-1"></i> Thành công
                                </span>
                                @elseif($payment->status == 4)
                                <span class="status-pill bg-danger bg-opacity-10 text-danger">
                                    <i class="bi bi-x-circle-fill me-1"></i> Đã hoàn
                                </span>
                                @else
                                <span class="status-pill bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-hourglass-split me-1"></i> Đang chờ
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Chưa có giao dịch nào</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination tròn hoàn hảo (Đã cập nhật) -->
            <div class="p-4 border-top d-flex justify-content-between align-items-center">
                <div class="small text-muted">Hiển thị {{ $recentPayments->count() }} trên {{ $totalTransactionsCount }} giao dịch</div>
                <nav>
                    {{ $recentPayments->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script src="{{ asset('js/payment.js?v=' . time()) }}"></script>
@endpush
@endsection