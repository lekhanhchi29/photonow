@extends('page')

@section('content')
<div class="container" style="padding: 60px 0; min-height: 70vh; display: flex; justify-content: center; align-items: center;">
    <div class="card shadow-sm" style="max-width: 500px; width: 100%; border-radius: 12px; overflow: hidden;">
        <div class="card-header text-center" style="background: var(--primary-gradient, linear-gradient(135deg, #330867 0%, #30CFD0 100%)); color: white; padding: 20px;">
            <h4 style="margin: 0;">Thanh toán đợt 2 (Lấy ảnh)</h4>
        </div>
        <div class="card-body text-center" style="padding: 30px;">
            <p>Mã đặt lịch: <strong>#{{ $booking->id }}</strong></p>
            <p>Tổng tiền buổi chụp: <strong>{{ number_format($booking->total_price, 0, ',', '.') }} VNĐ</strong></p>
            <p>Đã cọc (30%): <strong class="text-success">{{ number_format($booking->total_price * 0.3, 0, ',', '.') }} VNĐ</strong></p>
            <hr>
            <h5 class="text-danger">Số tiền còn lại cần thanh toán (70%):</h5>
            <h2 style="color: #ff6600; font-weight: bold;">{{ number_format($booking->total_price - ($booking->total_price * 0.3), 0, ',', '.') }} VNĐ</h2>

            <div class="alert alert-info mt-3" style="font-size: 13px; text-align: left;">
                <i class="fas fa-info-circle"></i> Thợ ảnh đã hoàn tất chỉnh sửa. Vui lòng thanh toán phần còn lại qua cổng PayOS để mở khóa file ảnh chất lượng cao.
            </div>

            <div class="mt-4" style="display: flex; gap: 10px; justify-content: center;">
                <a href="{{ route('customer.booking.index') }}" class="btn btn-outline-secondary">Quay lại</a>
                <form action="{{ route('customer.payment.payos_final', $booking->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="background-color: #30CFD0; border: none;">
                        <i class="bi bi-credit-card me-2"></i>Thanh toán qua PayOS
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection