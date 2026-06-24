@extends('page')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/events_hanoi/events_hanoi.css') }}">
@endpush
@section('content')
<section class="container">
    <div class="hanoi-campaign-banner"></div>
</section>
<section class="container">
    <div class="campaign-layout">
        <!-- Left Sidebar Menu -->
        <div class="sidebar-menu">
            <a href="{{ route('events.hanoi.introduce') }}" class="menu-btn active" data-tab="intro">
                <i class="fas fa-info-circle"></i> Giới thiệu
            </a>
            <a href="{{ route('events.hanoi.rules') }}" class="menu-btn" data-tab="rules">
                <i class="fas fa-file-alt"></i> Thể lệ
            </a>
            <a href="{{ route('events.hanoi.vote') }}" class="menu-btn" data-tab="vote">
                <i class="fas fa-heart"></i> Bình chọn
            </a>
            <a href="{{ route('events.hanoi.result') }}" class="menu-btn" data-tab="results">
                <i class="fas fa-trophy"></i> Kết quả
            </a>
        </div>

        <!-- Right Content Panel -->
        <div class="content-panel">

            <!-- 1. VỀ PHOTONOW -->
            <div class="intro-section">
                <div class="brand-logo-container">
                    <div class="brand-logo-circle"><i class="fas fa-camera-retro"></i></div>
                    <h2 class="section-header">Về <span>Photonow</span></h2>
                </div>
                <div class="intro-content">
                    <p><strong>Photonow</strong> là nền tảng đặt lịch chụp hình online đầu tiên tại Việt Nam, được phát triển bởi <strong>team Photonow</strong> - những người yêu công nghệ và nhiếp ảnh, đã có trên 7 năm kinh nghiệm trong lĩnh vực sản xuất hình ảnh.</p>
                    <p>Trong suốt quá trình hoạt động doanh nghiệp, chúng tôi đã thử nghiệm rất nhiều loại hình chụp ảnh khác nhau, cũng như hợp tác với hàng trăm photographer trong lĩnh vực nhiếp ảnh.</p>
                    <p>Qua đó, Photonow nhận thấy có một khó khăn nổi bật mà nhiều khách hàng gặp phải, đó là mất rất nhiều thời gian và công sức để tìm kiếm được Nhiếp ảnh gia phù hợp với nhu cầu của mình. Mặt khác, nhiều Nhiếp ảnh gia cũng chia sẻ về khó khăn trong việc tìm kiếm và làm việc với khách hàng, do đó khó có thể duy trì việc làm nghề lâu dài.</p>
                    <p>Và, ý tưởng xây dựng Photonow - một nền tảng nhằm kết nối khách hàng với Nhiếp ảnh gia đã ra đời. Chúng tôi hy vọng có thể góp phần tối ưu quy trình đặt lịch chụp hình, để mỗi chúng ta đều có thể dễ dàng ghi lại những khoảnh khắc quý giá trong cuộc sống.</p>
                </div>
            </div>

            <!-- 2. HANOI IN FOCUS -->
            <div class="intro-section" style="border-top: 1px solid var(--border-color); padding-top: 40px;">
                <div class="brand-logo-container">
                    <div class="brand-logo-circle" style="background:#fffcf0; border-color:#fef3c7;"><i class="fas fa-map-marker-alt" style="color:var(--hanoi-ochre);"></i></div>
                    <h2 class="section-header">Hanoi in <span>Focus</span></h2>
                </div>
                <div class="intro-content">
                    <p>Hà Nội, thủ đô ngàn năm văn hiến với 36 phố phường, đài Nghiên, tháp Bút, Tây Hồ... biết bao danh lam thắng cảnh từ lâu đã đi vào thơ ca, nhạc họa.</p>
                    <p>Hà Nội không có cái nét hiện đại, sầm uất của Sài Gòn, cũng không có biển xanh, cát trắng như Đà Nẵng, nhưng từng căn nhà, từng dãy phố, từng gánh hàng rong như có ma lực níu chân du khách. Vẻ cổ kính pha lẫn hiện đại của Hà Nội cuốn hút đến lạ, dường như góc phố nào, con đường nào cũng có câu chuyện của riêng nó.</p>
                    <p>Lấy cảm hứng từ những sắc thái rất riêng đó của Hà Nội, Photonow tổ chức cuộc thi ảnh <strong>"Hanoi in Focus"</strong> với hy vọng thông qua những góc nhìn đa sắc màu của nghệ thuật, một Hà Nội chân thực, rõ nét được thể hiện một cách toàn diện. Mong rằng Photonow cùng "Hanoi in Focus" có thể mang đến nhiều cung bậc cảm xúc về một Hà Nội đẹp, yên bình và giàu truyền thống văn hóa lịch sử.</p>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
@push('scripts')
<script src="{{ asset('js/events_hanoi.js') }}"></script>
@endpush