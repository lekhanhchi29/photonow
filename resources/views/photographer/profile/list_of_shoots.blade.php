   @extends('photographer')
   @push('styles')
   <link rel="stylesheet" href="{{ asset('css/shooting_list.css')}}">
   @endpush
   @section('content')
   <main class="container">
       @if(Auth::user()->photographer && Auth::user()->photographer->status != 2)
       <div class="alert-banner">
           <div class="alert-content">
               <i class="fa-solid fa-circle-exclamation"></i>
               @if(Auth::user()->photographer->status == 1)
               <span>Yêu cầu trở thành Nhiếp ảnh gia của bạn đang chờ phê duyệt. Vui lòng cập nhật đủ thông tin hồ sơ để được duyệt sớm nhất!</span>
               @elseif(Auth::user()->photographer->status == 4)
               <span>Yêu cầu trở thành Nhiếp ảnh gia của bạn đã bị từ chối. Vui lòng liên hệ quản trị viên.</span>
               @elseif(Auth::user()->photographer->status == 3)
               <span>Tài khoản Nhiếp ảnh gia của bạn đang tạm nghỉ.</span>
               @else
               <span>Tài khoản Nhiếp ảnh gia của bạn chưa được kích hoạt.</span>
               @endif
           </div>
           <button class="close-alert"><i class="fa-solid fa-xmark"></i></button>
       </div>
       @endif

       <div class="page-header">
           <h1>Buổi chụp đã nhận</h1>
           <button class="btn-sort"><i class="fa-solid fa-bars-staggered"></i> Sắp xếp</button>
       </div>

       <div class="booking-tabs" style="display: flex; gap: 20px; border-bottom: 1px solid #ddd; margin-bottom: 20px; overflow-x: auto;">
           <button class="booking-tab-item active" style="background: none; border: none; padding: 10px 15px; font-weight: 600; cursor: pointer; color: #ff6600; border-bottom: 2px solid #ff6600;" onclick="filterBookings('all', this)">Tất cả</button>
           <button class="booking-tab-item" style="background: none; border: none; padding: 10px 15px; font-weight: 600; cursor: pointer; color: #666;" onclick="filterBookings('status-ongoing', this)">Đang diễn ra</button>
           <button class="booking-tab-item" style="background: none; border: none; padding: 10px 15px; font-weight: 600; cursor: pointer; color: #666;" onclick="filterBookings('status-5', this)">Đang xử lý ảnh</button>
           <button class="booking-tab-item" style="background: none; border: none; padding: 10px 15px; font-weight: 600; cursor: pointer; color: #666;" onclick="filterBookings('status-6', this)">Đã hoàn thành</button>
           <button class="booking-tab-item" style="background: none; border: none; padding: 10px 15px; font-weight: 600; cursor: pointer; color: #666;" onclick="filterBookings('status-closed', this)">Đã đóng</button>
       </div>

       <div class="full-width-layout">
           <section class="content-section" style="width: 100%;">
               <div class="job-list">
                   @foreach($bookings as $booking)
                   @php
                   $tabGroup = 'status-' . $booking->status;
                   if(in_array($booking->status, [3, 4])) $tabGroup = 'status-ongoing';
                   if(in_array($booking->status, [7, 8])) $tabGroup = 'status-closed';

                   $contextMap = [
                       1 => 'Ngoại cảnh',
                       2 => 'Tại nhà',
                       3 => 'Studio',
                       4 => 'Phim trường'
                   ];
                   $contextName = $contextMap[$booking->context] ?? 'Khác';
                   @endphp
                   <div class="job-card item-{{ $tabGroup }}"
                       data-location="{{ strtolower($booking->location ? $booking->location->name : '') }}"
                       data-price="{{ $booking->total_price }}"
                       data-date="{{ $booking->booking_date }}">
                       <div class="job-main-info">
                           <h2 class="job-name">{{ $booking->title }}</h2>
                           <p class="job-author"><i class="fa-regular fa-user"></i> Người đặt: {{ $booking->user ? $booking->user->name : 'Khách' }} • <span
                                   class="time">{{ $booking->created_at ? $booking->created_at->format('H:i') : '' }}</span></p>
                           <ul class="job-details">
                               <li><i class="fa-regular fa-image"></i> {{ $booking->category ? $booking->category->name : 'Chưa cập nhật' }} ({{ $booking->participants }} người) • {{ $contextName }}</li>
                               <li><i class="fa-regular fa-calendar"></i> {{ $booking->booking_date }}</li>
                               <li><i class="fa-solid fa-location-dot"></i>{{-- Hiển thị tên địa điểm thay vì ID --}}
                                   {{ $booking->location ? $booking->location->name : 'Chưa cập nhật' }}
                                   {{-- Nếu bạn muốn giữ cả detail_location thì nối thêm vào --}}
                                   @if($booking->detail_location) - {{ $booking->detail_location }} @endif
                               </li>
                           </ul>

                           <span class="tag">{{ $booking->note }}</span>
                           <p class="job-price">{{ number_format($booking->total_price) }} VNĐ</p>

                           {{-- Hiển thị trạng thái --}}
                           <div style="margin-bottom: 15px;">
                               @if($booking->status == \App\Models\Booking::WAITING_CONFIRM)
                               <span class="status-badge status-waiting-confirm">Chờ xác nhận</span>
                               @elseif($booking->status == \App\Models\Booking::WAITING_DEPOSIT)
                               <span class="status-badge status-waiting-deposit">Chờ đặt cọc</span>
                               @elseif($booking->status == \App\Models\Booking::CONFIRM)
                               <span class="status-badge status-confirm">Đã xác nhận</span>
                               @elseif($booking->status == \App\Models\Booking::IN_PROGRESS)
                               <span class="status-badge status-in-progress">Đang thực hiện</span>
                               @elseif($booking->status == \App\Models\Booking::WAITING_PHOTO_DELIVERY)
                               <span class="status-badge status-waiting-photo">Chờ giao ảnh</span>
                               @elseif($booking->status == \App\Models\Booking::COMPLETED)
                               <span class="status-badge status-completed">Đã hoàn thành</span>
                               @elseif(in_array($booking->status, [\App\Models\Booking::CANCELED_CUSTOMER, \App\Models\Booking::CANCELED_PHOTOGRAPHER]))
                               <span class="status-badge status-canceled">Đã hủy</span>
                               @endif
                           </div>

                           @if($booking->status == \App\Models\Booking::CONFIRM)
                           <form action="{{ route('photographer.booking.start', $booking->id) }}" method="POST" style="display:inline;">
                               @csrf
                               <button type="submit" class="btn-propose" style="background-color: #28a745;">Bắt đầu chụp</button>
                           </form>
                           @endif

                           @if($booking->status == \App\Models\Booking::IN_PROGRESS)
                           <form action="{{ route('photographer.booking.finish', $booking->id) }}" method="POST" style="display:inline;">
                               @csrf
                               <button type="submit" class="btn-propose" style="background-color: #f39c12;">Đã chụp xong</button>
                           </form>
                           @endif

                           @if($booking->status == \App\Models\Booking::WAITING_PHOTO_DELIVERY)
                           <a href="{{ route('photographer.booking.delivery', $booking->id) }}" class="btn-propose" style="display:inline-block; text-decoration: none; text-align: center;">Giao ảnh</a>
                           @endif

                           @if($booking->status == \App\Models\Booking::COMPLETED)
                           <a href="{{ route('photographer.booking.delivery', $booking->id) }}" class="btn-propose" style="display:inline-block; text-decoration: none; text-align: center; background-color: #6c757d;">Xem ảnh</a>
                           @endif
                       </div>
                   </div>
                   @endforeach
               </div>

               <div class="empty-state" @if($bookings->count() > 0) style="display: none; text-align: center; padding: 50px 0;" @else style="display: block; text-align: center; padding: 50px 0;" @endif>
                   <img src="{{ asset('images/logo_nt.png') }}" alt="Empty" style="max-width: 150px; opacity: 0.5;">
                   <p style="color: #666; margin-top: 15px; font-size: 16px;">Không có buổi chụp phù hợp</p>
               </div>

               <div class="pagination-container">
                   <button class="page-nav" disabled><i class="fa-solid fa-angle-left"></i></button>
                   <button class="page-number active">1</button>
                   <button class="page-number">2</button>
                   <button class="page-dots">...</button>
                   <button class="page-number">4</button>
                   <button class="page-nav"><i class="fa-solid fa-angle-right"></i></button>
               </div>
           </section>
       </div>
   </main>
   @endsection
   @push('scripts')
   <script src="{{ asset('js/photographer.js') }}"></script>

   @endpush