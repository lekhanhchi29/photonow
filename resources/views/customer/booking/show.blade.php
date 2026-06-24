@extends('page')

@push('styles')
<link href="{{ asset('css/shooting_schedule_details.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12 text-center gradient-header">
            <h1 class="display-5 fw-bold" style="color: #2c3e50; font-family: 'Outfit', sans-serif;">Chi Tiết Lịch Chụp #{{ $booking->id }}</h1>
            <p class="text-muted fs-5">{{ $booking->title }} <br> Ngày chụp: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</p>
        </div>
    </div>

    @if($booking->status == \App\Models\Booking::COMPLETED)
    <div class="row mb-5 justify-content-center">
        <div class="col-md-8 text-center">
            <div class="alert alert-premium-success shadow-sm p-5">
                <h4 class="alert-heading fw-bold text-success mb-3">🎉 Buổi chụp đã hoàn tất!</h4>
                <p class="fs-6 text-secondary">Cảm ơn bạn đã thanh toán 100%. Dưới đây là bộ ảnh gốc của bạn và hóa đơn dịch vụ.</p>
                <hr class="my-4">

                <div class="d-flex justify-content-center gap-3 mb-4">
                    <a href="{{ route('customer.booking.invoice', $booking->id) }}" class="btn btn-outline-dark btn-lg px-4 py-2" target="_blank">
                        <i class="bi bi-receipt me-2"></i> Xem Hóa Đơn
                    </a>

                    @if($booking->deliverable_zip_link)
                    <a href="{{ $booking->deliverable_zip_link }}" target="_blank" class="btn btn-premium-download btn-lg px-4 py-2">
                        <i class="bi bi-cloud-arrow-down-fill me-2 fs-5"></i> Tải Toàn Bộ Ảnh Gốc (.ZIP)
                    </a>
                    @endif
                </div>

                @if(!$booking->deliverable_zip_link)
                <p class="text-muted fst-italic">File ảnh gốc đang được tải lên Google Drive. Vui lòng quay lại sau ít phút.</p>
                @endif
            </div>
            
            <!-- Khu vực đánh giá Thợ ảnh -->
            <div class="card mt-4 shadow-sm border-0">
                <div class="card-body p-4 text-start">
                    <h5 class="fw-bold mb-3"><i class="bi bi-star-fill text-warning me-2"></i> Đánh giá Thợ ảnh</h5>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('customer.booking.rating', $booking->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted">Mức độ hài lòng của bạn</label>
                            <select name="rating" class="form-select form-select-lg" style="max-width: 200px;">
                                <option value="5" {{ ($booking->rating->rating ?? 5) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ Tuyệt vời</option>
                                <option value="4" {{ ($booking->rating->rating ?? 5) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ Tốt</option>
                                <option value="3" {{ ($booking->rating->rating ?? 5) == 3 ? 'selected' : '' }}>⭐⭐⭐ Bình thường</option>
                                <option value="2" {{ ($booking->rating->rating ?? 5) == 2 ? 'selected' : '' }}>⭐⭐ Tệ</option>
                                <option value="1" {{ ($booking->rating->rating ?? 5) == 1 ? 'selected' : '' }}>⭐ Rất tệ</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Nhận xét (Tùy chọn)</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="Chia sẻ cảm nhận của bạn về thợ ảnh...">{{ $booking->rating->comment ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-warning fw-bold text-dark">
                            Cập nhật Đánh giá
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
    @elseif($booking->status == \App\Models\Booking::WAITING_PHOTO_DELIVERY)
    <div class="row mb-4 justify-content-center">
        <div class="col-md-8 text-center">
            <div class="alert alert-warning shadow-sm p-4">
                <h4 class="alert-heading text-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i>Chờ thanh toán đợt 2</h4>
                <p>Thợ ảnh đã hoàn thành bộ ảnh! Vui lòng thanh toán <strong>70%</strong> số tiền còn lại để nhận link tải toàn bộ file chất lượng gốc.</p>
                <hr>
                <h3 class="text-danger fw-bold mb-3">{{ number_format($booking->total_price - ($booking->total_price * 0.3), 0, ',', '.') }} VNĐ</h3>
                <form action="{{ route('customer.payment.payos_final', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg" style="background-color: #30CFD0; border: none; padding: 10px 30px;">
                        <i class="bi bi-credit-card me-2"></i> Thanh Toán Nốt Bằng PayOS
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Xem trước ảnh -->
    @if($booking->galleries->count() > 0)
    <div class="gallery-masonry mt-4">
        @foreach($booking->galleries as $gallery)
        <div class="gallery-item">
            <div class="premium-gallery-card bg-white">
                <!-- Click vào ảnh có thể hiển thị full size nếu sau này cài thêm thư viện Lightbox -->
                <img src="{{ asset($gallery->image_path) }}" class="w-100" alt="Preview Image" style="cursor: pointer; display: block; border-radius: 12px;">
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center text-muted mt-5">
        <i class="bi bi-images fs-1"></i>
        <p class="mt-2">Chưa có ảnh xem trước nào được tải lên.</p>
    </div>
    @endif

</div>
@endsection