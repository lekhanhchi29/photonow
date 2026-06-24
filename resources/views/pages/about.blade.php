@extends('page')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush
@section('content')

<!-- SECTION 1: HERO -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>Ghi Dấu Kỷ Niệm Cùng Photonow</h1>
            <p>Bạn có bao giờ tự hỏi, làm thế nào để đóng gói một mùa hè rực rỡ hay một buổi chiều bình yên vào trong một tấm hình? Photonow ra đời với sứ mệnh giúp bạn trả lời câu hỏi đó. Chúng tôi mang đến những trải nghiệm nhiếp ảnh khác biệt, nơi bạn có thể tự tin là chính mình nhất trước ống kính. Không có sự gượng ép, không có những cách tạo dáng rập khuôn, chỉ có sự kết nối giữa con người, không gian và cảm xúc. Hãy cùng chúng tôi lật mở những chương mới trong cuốn album cuộc đời bạn bằng những gam màu rực rỡ và chân thực nhất.</p>
            <a href="{{ url('booking')}}" class="btn-explore">Đặt lịch ngay</a>
        </div>
    </div>
</section>

<!-- SECTION 2: ABOUT US (Thẻ trắng đè lên nền) -->
<section class="container about-overlap">
    <div class="about-card">
        <div class="about-text">
            <h2>About Photonow</h2>
            <p>Photonow là nền tảng đặt lịch chụp hình online đầu tiên tại Việt Nam. Chúng tôi hy vọng có thể góp phần tối ưu quy trình đặt lịch chụp hình, để mỗi chúng ta đều có thể dễ dàng ghi lại những khoảnh khắc quý giá trong cuộc sống.</p>
            <p>Photonow — Vietnam’s pioneer in online photography booking. We believe that capturing life’s golden moments should be seamless and simple. Our mission is to optimize the way you connect with photographers, so you can focus on what truly matters: living the moment while we help you keep it forever.</p>
        </div>
        <div class="about-images">
            <img src="https://i.pinimg.com/736x/a7/09/12/a70912afa754f0c998896ca0e749846b.jpg" alt="Rừng 1">
            <img src="https://i.pinimg.com/1200x/bc/2f/69/bc2f69c0b687f89fcc9c8d3f63db1438.jpg" alt="Rừng 2">
        </div>
    </div>
</section>
<!-- CHUYỆN CỦA PHOTONOW -->
<section class="story-section container">
    <div class="slogan-box">
        <i class="fas fa-quote-right"></i>
        <h2>Photonow - Your Moments, Our Passion!</h2>
    </div>
    <h2 class="story-title">Chuyện Của Potonow</h2>
    <div class="story-card">
        <div class="story-image-box">
            <img src="https://i.pinimg.com/1200x/1c/ad/3b/1cad3b31f50c8500f54b97c67589af0d.jpg" alt="Team Potonow">
        </div>
        <div class="story-content-text">
            <p>Potonow là nền tảng đặt lịch chụp hình online đầu tiên tại Việt Nam, được phát triển bởi team Potonow - những người yêu công nghệ và nhiếp ảnh, đã có trên 7 năm kinh nghiệm trong lĩnh vực sản xuất hình ảnh.</p>
            <p>Trong suốt quá trình hoạt động doanh nghiệp, chúng tôi đã thử nghiệm rất nhiều loại hình chụp ảnh khác nhau, cũng như hợp tác với hàng trăm photographer trong lĩnh vực nhiếp ảnh.</p>
            <p>Qua đó, Potonow nhận thấy có một khó khăn nổi bật mà nhiều khách hàng gặp phải, đó là mất rất nhiều thời gian và công sức để tìm kiếm được Nhiếp ảnh gia phù hợp với nhu cầu của mình. Mặt khác, nhiều Nhiếp ảnh gia cũng chia sẻ về khó khăn trong việc tìm kiếm và làm việc với khách hàng.</p>
            <p>Và, ý tưởng xây dựng Potonow - một nền tảng nhằm kết nối khách hàng với Nhiếp ảnh gia đã ra đời. Chúng tôi hy vọng có thể góp phần tối ưu quy trình đặt lịch chụp hình, để mỗi chúng ta đều có thể dễ dàng ghi lại những khoảnh khắc quý giá trong cuộc sống.</p>
        </div>
    </div>
</section>
<!-- SECTION 3: CÁC THỂ LOẠI CHỤP (Giữ nguyên bố cục của bạn) -->
<section class="container categories-section">
    <h2 class="section-title">Thông tin các thể loại chụp</h2>

    <div class="categories-grid">
        <!-- Thẻ 1 -->
        <div class="cat-card">
            <div class="cat-number">1</div>
            <div class="cat-image">
                <img src="https://i.pinimg.com/736x/32/96/c4/3296c4df151b1022ca9235db264a856e.jpg" alt="Cá nhân">
            </div>
            <div class="cat-body">
                <h3>Cá nhân</h3>
                <div class="cat-info">
                    <div><span>Phù hợp cho:</span><strong>1 Người</strong></div>
                    <div><span>Thời gian chụp:</span><strong>Tối thiểu 2 giờ</strong></div>
                    <div><span>Số ảnh chỉnh sửa:</span><strong>Tối thiểu 10 ảnh</strong></div>
                </div>
                <p class="cat-desc">Nếu bạn muốn có một bộ ảnh ghi đậm dấu ấn cá nhân, hoặc chỉ đơn giản là muốn lưu lại những khoảnh khắc đẹp nhất...</p>
            </div>
        </div>

        <!-- Thẻ 2 -->
        <div class="cat-card">
            <div class="cat-number">2</div>
            <div class="cat-image">
                <img src="https://i.pinimg.com/736x/68/c8/60/68c860eb789d48c3ef4715cd23686f36.jpg" alt="Cặp đôi">
            </div>
            <div class="cat-body">
                <h3>Cặp đôi</h3>
                <div class="cat-info">
                    <div><span>Phù hợp cho:</span><strong>2 Người</strong></div>
                    <div><span>Thời gian chụp:</span><strong>Tối thiểu 2 giờ</strong></div>
                    <div><span>Số ảnh chỉnh sửa:</span><strong>Tối thiểu 15 ảnh</strong></div>
                </div>
                <p class="cat-desc">Ghi lại những khoảnh khắc thật đẹp cùng người thương nhân dịp kỷ niệm 1 tháng, 1 năm...</p>
            </div>
        </div>

        <!-- Thẻ 3 -->
        <div class="cat-card">
            <div class="cat-number">3</div>
            <div class="cat-image">
                <img src="https://i.pinimg.com/736x/8c/fb/1b/8cfb1b1548620c59c1c19eced28f5f46.jpg" alt="Gia đình">
            </div>
            <div class="cat-body">
                <h3>Gia đình</h3>
                <div class="cat-info">
                    <div><span>Phù hợp cho:</span><strong>3-10 người</strong></div>
                    <div><span>Thời gian chụp:</span><strong>Tối thiểu 2 giờ</strong></div>
                    <div><span>Số ảnh chỉnh sửa:</span><strong>Tối thiểu 20 ảnh</strong></div>
                </div>
                <p class="cat-desc">Ba là cây nến vàng, mẹ là cây nến xanh, con là cây nến hồng... cùng lưu lại khoảnh khắc hạnh phúc.</p>
            </div>
        </div>

        <!-- Thẻ 4 -->
        <div class="cat-card">
            <div class="cat-number">4</div>
            <div class="cat-image">
                <img src="https://i.pinimg.com/1200x/f4/ec/48/f4ec4838a7dc3987190198f500d41391.jpg" alt="Nhóm">
            </div>
            <div class="cat-body">
                <h3>Nhóm</h3>
                <div class="cat-info">
                    <div><span>Phù hợp cho:</span><strong>2-10 người</strong></div>
                    <div><span>Thời gian chụp:</span><strong>Tối thiểu 2 giờ</strong></div>
                    <div><span>Số ảnh chỉnh sửa:</span><strong>Tối thiểu 15 ảnh</strong></div>
                </div>
                <p class="cat-desc">Dẹp tan nỗi lo Facebook ai người ấy đẹp bằng cách chọn ngay thể loại nhóm để ai cũng tỏa sáng.</p>
            </div>
        </div>

        <!-- Thẻ 5 -->
        <div class="cat-card">
            <div class="cat-number">5</div>
            <div class="cat-image">
                <img src="https://i.pinimg.com/736x/63/f9/b1/63f9b16cc2a226c624df7a13ed741df9.jpg" alt="HSSV">
            </div>
            <div class="cat-body">
                <h3>HSSV</h3>
                <div class="cat-info">
                    <div><span>Phù hợp cho:</span><strong>1-10 người</strong></div>
                    <div><span>Thời gian chụp:</span><strong>Tối thiểu 4 giờ</strong></div>
                    <div><span>Số ảnh chỉnh sửa:</span><strong>Tối thiểu 20 ảnh</strong></div>
                </div>
                <p class="cat-desc">Gói chụp dành cho các sự kiện của học sinh, sinh viên như chụp ảnh kỷ yếu, chụp tốt nghiệp...</p>
            </div>
        </div>

        <!-- Thẻ 6 -->
        <div class="cat-card">
            <div class="cat-number">6</div>
            <div class="cat-image">
                <img src="https://i.pinimg.com/1200x/49/8e/0f/498e0f47529f9c4ff7105a293265ce8a.jpg" alt="Sự kiện">
            </div>
            <div class="cat-body">
                <h3>Sự kiện</h3>
                <div class="cat-info">
                    <div style="grid-column: span 2;"><span>Gói chụp dành cho các sự kiện: lễ hội, thể thao, văn nghệ...</span></div>
                </div>
                <p class="cat-desc">Hãy để Photonow giúp bạn không bỏ lỡ bất kỳ giây phút quan trọng nào trong sự kiện của bạn.</p>
            </div>
        </div>
    </div>
</section>
@endsection