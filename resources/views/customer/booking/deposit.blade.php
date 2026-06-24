@extends('page')

@section('content')
<div class="container" style="padding: 60px 0; min-height: 70vh; display: flex; justify-content: center; align-items: center;">
    <div class="card shadow-sm" style="max-width: 500px; width: 100%; border-radius: 12px; overflow: hidden;">
        <div class="card-header text-center" style="background: var(--primary-gradient, linear-gradient(135deg, #330867 0%, #30CFD0 100%)); color: white; padding: 20px;">
            <h4 style="margin: 0;">Thanh toán đặt cọc</h4>
        </div>
        <div class="card-body text-center" style="padding: 30px;">
            <p>Mã đặt lịch: <strong>#{{ $booking->id }}</strong></p>
            <p>Tổng tiền buổi chụp: <strong>{{ number_format($booking->total_price, 0, ',', '.') }} VNĐ</strong></p>
            <hr>
            <h5 class="text-danger">Số tiền cọc cần thanh toán (30%):</h5>
            <h2 style="color: #ff6600; font-weight: bold;">{{ number_format($booking->total_price * 0.3, 0, ',', '.') }} VNĐ</h2>
            
            <div class="alert alert-warning" style="font-size: 13px; text-align: left;">
                <i class="fas fa-info-circle"></i> Vui lòng thanh toán cọc qua cổng PayOS an toàn.
                Hệ thống sẽ tự động xác nhận ngay lập tức sau khi bạn chuyển khoản thành công.
                <div style="margin-top: 10px; font-weight: bold; color: #d9534f; text-align: center; font-size: 16px;">
                    Thời gian còn lại: <span id="countdown">--:--</span>
                </div>
            </div>

            <div class="mt-4" style="display: flex; gap: 10px; justify-content: center;">
                <a href="{{ route('customer.booking.index') }}" class="btn btn-outline-secondary">Quay lại</a>
                <form action="{{ route('customer.payment.payos_deposit', $booking->id) }}" method="POST" style="margin: 0;">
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lấy thời gian cập nhật của booking và cộng thêm 1 tiếng (3600000 milliseconds)
        const updatedAt = parseInt("{{ $booking->updated_at->timestamp * 1000 }}");
        const deadline = updatedAt + 3600000;
        
        const countdownEl = document.getElementById('countdown');

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = deadline - now;

            if (distance < 0) {
                countdownEl.innerHTML = "Hết thời gian";
                countdownEl.style.color = "red";
                clearInterval(timerInterval);
                return;
            }

            // Tính toán số phút và giây
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Định dạng chuỗi phút:giây (ví dụ 09:05)
            countdownEl.innerHTML = (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
        }

        updateCountdown();
        const timerInterval = setInterval(updateCountdown, 1000);
    });
</script>
@endpush
