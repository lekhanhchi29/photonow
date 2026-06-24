@extends('page')
@push('styles')
<link href="{{ asset('css/bill.css') }}" rel="stylesheet">
@endpush
@section('content')

<div class="invoice-wrapper">
    <!-- Khu vực bill -->
    <div id="printBillArea">
        <div class="p-center">
            <h2 class="p-title">PHOTONOW</h2>
            <p style="margin: 0;">HÓA ĐƠN DỊCH VỤ</p>
        </div>

        <div class="p-line"></div>
        <div class="p-flex"><span>Số phiếu:</span> <span class="p-bold">#PN-{{ $booking->id }}</span></div>
        <div class="p-flex"><span>Ngày in:</span> <span>{{ date('d/m/Y H:i') }}</span></div>
        <div class="p-flex"><span>PTTT:</span> <span>PayOS (Chuyển khoản)</span></div>

        <div class="p-line"></div>
        <div style="margin-bottom: 8px;">
            <span class="p-bold">Gói chụp: </span><span>{{ $booking->title ?? 'Chụp ảnh' }}</span>
        </div>
        <div style="margin-bottom: 8px;">
            <span class="p-bold">Thợ ảnh: </span><span>{{ $booking->photographer->name ?? $booking->photographer_name ?? 'N/A' }}</span>
        </div>
        <div style="margin-bottom: 8px;">
            <span class="p-bold">Ngày chụp: </span><span>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</span>
        </div>

        <div class="p-line"></div>
        <div class="p-flex">
            <span>Tiền cọc (30%):</span>
            <span>{{ number_format($booking->total_price * 0.3, 0, ',', '.') }} đ</span>
        </div>
        <div class="p-flex">
            <span>Thanh toán đợt cuối:</span>
            <span>{{ number_format($booking->total_price * 0.7, 0, ',', '.') }} đ</span>
        </div>

        <div class="p-line"></div>
        <div class="p-flex p-bold" style="font-size: 18px; margin-top: 15px;">
            <span>TỔNG TIỀN:</span>
            <span>{{ number_format($booking->total_price, 0, ',', '.') }} đ</span>
        </div>
        <div class="p-line" style="margin-bottom: 30px;"></div>

        <div class="p-center" style="font-size: 12px;">
            <p style="margin: 0;">Cảm ơn Quý khách!</p>
            <p>Hẹn gặp lại</p>
        </div>
    </div>

    <!-- Khu vực nút bấm nằm ngoài bill nhưng bị ẩn khi in -->
    <div style="width: 350px;">
        <button class="btn-print" onclick="window.print()">
            <i class="bi bi-printer"></i> IN HÓA ĐƠN
        </button>
        <div class="text-center mt-3">
            <a href="{{ route('customer.booking.show', $booking->id) }}" class="text-secondary text-decoration-none" style="font-family: sans-serif;">Quay lại</a>
        </div>
    </div>
</div>
@endsection