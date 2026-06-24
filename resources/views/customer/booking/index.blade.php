@extends('page')

@push('styles')
<link href="{{ asset('css/profileCustomer.css') }}" rel="stylesheet">
<link href="{{ asset('css/my_shoot.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container" style="padding: 40px 0; min-height: 60vh;">
    <h2 style="margin-bottom: 30px;">Buổi chụp của tôi</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="booking-tabs">
        <button class="booking-tab-item active" onclick="filterBookings('all', this)">Tất cả</button>
        <button class="booking-tab-item" onclick="filterBookings('status-1', this)">Chờ đề nghị</button>
        <button class="booking-tab-item" onclick="filterBookings('status-2', this)">Chờ đặt cọc</button>
        <button class="booking-tab-item" onclick="filterBookings('status-ongoing', this)">Đang diễn ra</button>
        <button class="booking-tab-item" onclick="filterBookings('status-5', this)">Đang xử lý ảnh</button>
        <button class="booking-tab-item" onclick="filterBookings('status-6', this)">Đã hoàn thành</button>
        <button class="booking-tab-item" onclick="filterBookings('status-closed', this)">Đã đóng</button>
    </div>

    <div id="booking-list">
        @forelse($bookings as $booking)
        @php
        // Map status to tab group
        $statusClass = 'status-' . $booking->status;
        $tabGroup = $statusClass;
        if(in_array($booking->status, [3, 4])) $tabGroup = 'status-ongoing';
        if(in_array($booking->status, [7, 8])) $tabGroup = 'status-closed';

        $statusText = '';
        switch($booking->status) {
        case 1: $statusText = 'Chờ đề nghị'; break;
        case 2: $statusText = 'Chờ đặt cọc'; break;
        case 3: $statusText = 'Đã xác nhận'; break;
        case 4: $statusText = 'Đang diễn ra'; break;
        case 5: $statusText = 'Đang xử lý ảnh'; break;
        case 6: $statusText = 'Đã hoàn thành'; break;
        case 7: $statusText = 'Khách hủy'; break;
        case 8: $statusText = 'Thợ hủy'; break;
        }
        @endphp

        <div class="booking-card item-{{ $tabGroup }}">
            <div class="booking-header">
                <h4 style="margin: 0;">{{ $booking->title }}</h4>
                <span class="booking-status {{ $statusClass }}">{{ $statusText }}</span>
            </div>
            <div class="booking-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Ngày chụp:</strong> {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</p>
                        <p><strong>Địa điểm:</strong> {{ $booking->detail_location }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tổng tiền:</strong> {{ number_format($booking->total_price, 0, ',', '.') }} VNĐ</p>
                        <p><strong>Nhiếp ảnh gia:</strong> {{ $booking->photographer->user->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            <div class="booking-actions">
                <a href="{{ route('customer.booking.show', $booking->id) }}" class="btn btn-sm btn-outline-info">Chi tiết</a>

                @if(in_array($booking->status, [1, 2, 3]))
                <form action="{{ route('customer.booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn hủy buổi chụp này?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hủy lịch</button>
                </form>
                @endif

                @if($booking->status == 2)
                <a href="{{ route('customer.booking.deposit', $booking->id) }}" class="btn btn-sm btn-warning text-white">
                    <i class="fas fa-qrcode"></i> Thanh toán cọc 30%
                </a>
                @endif

                @if($booking->status == 5)
                <a href="{{ route('customer.booking.show', $booking->id) }}" class="btn btn-sm btn-warning text-white">
                    <i class="fas fa-credit-card"></i> Thanh toán đợt 2 (70%)
                </a>
                @endif

                @if($booking->status == 6 && $booking->deliverable_zip_link)
                <a href="{{ route('customer.booking.show', $booking->id) }}" class="btn btn-sm btn-primary">Xem link tải ảnh</a>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <img src="{{ asset('images/logo_nt.png') }}" alt="Empty">
            <p>Không có buổi chụp phù hợp</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal QR -->
<div class="qr-modal" id="qrModal">
    <div class="qr-content">
        <h3>Quét mã QR để thanh toán cọc</h3>
        <p>Vui lòng thanh toán số tiền: <strong id="qr-amount" style="color: #ff6600;">0</strong> VNĐ</p>
        <!-- Mã QR giả lập, thực tế bạn có thể tạo QR bằng API ngân hàng -->
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=ChuyenTienCocPhotonow" alt="QR Code">
        <p class="text-muted" style="font-size: 13px;">Đơn hàng sẽ tự động hủy nếu không thanh toán trong vòng 1 tiếng.</p>
        <button class="btn btn-secondary mt-3" onclick="document.getElementById('qrModal').style.display='none'">Đóng</button>
        <!-- Nút giả lập thanh toán thành công (Cho demo) -->
        <button class="btn btn-success mt-3">Đã thanh toán (Chờ xác nhận)</button>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function filterBookings(group, btn) {
        // Cập nhật nút active
        document.querySelectorAll('.booking-tab-item').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');

        // Lọc danh sách
        const cards = document.querySelectorAll('.booking-card');
        let count = 0;

        cards.forEach(card => {
            if (group === 'all' || card.classList.contains('item-' + group)) {
                card.style.display = 'block';
                count++;
            } else {
                card.style.display = 'none';
            }
        });

        // Hiện thông báo trống nếu không có
        let emptyState = document.querySelector('.empty-state');
        if (count === 0 && cards.length > 0) {
            if (!emptyState) {
                emptyState = document.createElement('div');
                emptyState.className = 'empty-state';
                const emptyImgSrc = "{{ asset('images/logo_nt.png') }}";
                emptyState.innerHTML = `<img src="${emptyImgSrc}" alt="Empty"><p>Không có buổi chụp phù hợp</p>`;
                document.getElementById('booking-list').appendChild(emptyState);
            }
            emptyState.style.display = 'block';
        } else if (emptyState) {
            emptyState.style.display = 'none';
        }
    }

    function showQrModal(amount) {
        document.getElementById('qr-amount').innerText = new Intl.NumberFormat('vi-VN').format(amount);
        document.getElementById('qrModal').style.display = 'flex';
    }
</script>
@endpush