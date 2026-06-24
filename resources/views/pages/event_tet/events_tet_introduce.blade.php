    @extends('page')
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/events_tet/events_tet.css') }}">
    @endpush
    @section('content')
    <section class="container">
        <div class="tet-campaign-banner"></div>
    </section>

    <!-- CONTENT -->
    <section class="container">
        <div class="campaign-layout">
            <!-- Sidebar -->
            <div class="sidebar-menu">
                <a href="{{ route('events.tet.introduce') }}" class="menu-btn active">
                    <i class="fas fa-info-circle"></i> Giới thiệu
                </a>
                <a href="{{ route('events.tet.rules') }}" class="menu-btn">
                    <i class="fas fa-file-alt"></i> Thể lệ
                </a>
                <a href="{{ route('events.tet.vote') }}" class="menu-btn">
                    <i class="fas fa-heart"></i> Bình chọn
                </a>
                <a href="{{ route('events.tet.result') }}" class="menu-btn">
                    <i class="fas fa-trophy"></i> Kết quả
                </a>
            </div>

            <!-- Content Panel -->
            <div class="content-panel">

                <!-- Section 1: Về Photonow -->
                <div class="intro-section">
                    <div class="brand-logo-container">
                        <div class="brand-logo-circle"><i class="fas fa-camera-retro"></i></div>
                        <h2 class="section-header" style="border:none; margin:0; padding:0;">Về <span>Photonow</span></h2>
                    </div>
                    <div class="intro-content">
                        <p><strong>Photonow</strong> là nền tảng đặt lịch chụp hình online đầu tiên tại Việt Nam, được phát triển bởi <strong>team Photonow</strong> - những người yêu công nghiệp nhiếp ảnh và có hơn 5 năm kinh nghiệm trong lĩnh vực sản xuất hình ảnh.</p>
                        <p>Trong suốt quá trình hoạt động, chúng tôi nhận thấy có rất nhiều loại hình chụp ảnh khác nhau, công việc và hợp tác giữa nhiếp ảnh gia và khách hàng còn nhiều bất cập.</p>
                        <p>Qua đó, Photonow ra đời mong muốn có một nền tảng kết nối khách hàng và nhiếp ảnh gia dễ dàng hơn, tiết kiệm thời gian và công sức của cả hai bên. Khách hàng dễ dàng lựa chọn nhiếp ảnh gia phù hợp với nhu cầu của mình. Mặt khác, các nhiếp ảnh gia cũng có thể tận dụng thời gian rảnh để gia tăng thu nhập và có thêm nhiều khách hàng mới, khẳng định được thương hiệu cá nhân trên nền tảng của chúng tôi.</p>
                        <p>Với định hướng xây dựng Photonow - một nền tảng kết nối nhiếp ảnh gia lớn nhất Việt Nam. Chúng tôi hy vọng có thể góp phần tối ưu hóa quy trình đặt lịch chụp hình, để mỗi chuyến đi hay bất kỳ một dịp quan trọng nào cũng có thể lưu giữ những khoảnh khắc đẹp một cách trọn vẹn và ý nghĩa nhất.</p>
                    </div>
                </div>

                <!-- Section 2: Về Tủ nhà Mây -->
                <div class="intro-section">
                    <div class="brand-logo-container">
                        <div class="brand-logo-circle" style="background:#fffcf0; border-color:#fef3c7;"><i class="fas fa-leaf" style="color:var(--tet-orange);"></i></div>
                        <h2 class="section-header" style="border:none; margin:0; padding:0;">Về Nhà tài trợ <span>Tủ nhà Mây</span></h2>
                    </div>
                    <div class="intro-content">
                        <p><strong>Tủ nhà Mây</strong> đã có gần 10 năm phát triển tại Hà Nội với sứ mệnh mang đến vẻ đẹp vừa đơn giản, vừa duyên dáng của người phụ nữ Việt thông qua những bộ trang phục thiết kế mang đậm tính thẩm mỹ, chất lượng và đầy sáng tạo. Tủ nhà Mây hướng tới việc khơi dậy và tôn vinh nét truyền thống thông qua những đường cắt may tỉ mỉ, chất liệu cao cấp mang lại sự thoải mái nhưng vẫn giữ được vẻ đẹp quyến rũ.</p>
                        <p>Ở mỗi BST, Tủ nhà Mây luôn gửi gắm những câu chuyện thông qua màu sắc, họa tiết tinh tế, để khi mặc sản phẩm lên người, mỗi phụ nữ sẽ cảm thấy tự tin và rạng rỡ nhất. Tủ nhà Mây hy vọng sẽ luôn là nơi đồng hành cùng phái đẹp trong việc lưu giữ những khoảnh khắc đẹp và rực rỡ nhất của người con gái Việt.</p>
                    </div>
                </div>

                <!-- Section 3: Về INSTAX by Fujifilm -->
                <div class="intro-section">
                    <div class="brand-logo-container">
                        <div class="brand-logo-circle" style="background:#fafafa;"><i class="fas fa-film" style="color:#333;"></i></div>
                        <h2 class="section-header" style="border:none; margin:0; padding:0;">Về Nhà tài trợ <span>INSTAX by Fujifilm</span></h2>
                    </div>
                    <div class="intro-content">
                        <p><strong>INSTAX by Fujifilm</strong> tự hào đồng hành cùng cuộc thi "Tết ơi Tết à" với vai trò là nhà tài trợ, mang đến một thế giới ảnh lấy liền đầy màu sắc và cảm xúc. INSTAX từ lâu đã trở thành biểu tượng của việc lưu giữ những khoảnh khắc đáng quý trong cuộc sống, một cách nhanh chóng và đầy sáng tạo.</p>
                        <p>Thông qua các dòng máy INSTAX đa dạng từ trẻ trung đến lịch lãm, Fujifilm không chỉ mang lại một bức ảnh vật lý ngay lập tức mà còn tạo ra những kỷ niệm thực sự, gắn kết mọi người và mang đến niềm vui cho cuộc sống.</p>
                    </div>
                </div>

                <!-- Section 4: Ý nghĩa cuộc thi -->
                <div class="intro-section">
                    <div class="brand-logo-container">
                        <div class="brand-logo-circle" style="background:#fff1f2;"><i class="fas fa-heart" style="color:var(--tet-red);"></i></div>
                        <h2 class="section-header" style="border:none; margin:0; padding:0;">Ý nghĩa cuộc thi <span>Tết ơi Tết à</span></h2>
                    </div>
                    <div class="intro-content">
                        <p>2024 sắp qua đi, 2025 sắp tới. Có lẽ đối với mỗi chúng ta, Tết luôn là thời điểm được kỳ vọng nhất, một ngày lễ cổ truyền đầy màu sắc và mang ý nghĩa vô cùng quan trọng đối với mỗi gia đình Việt Nam.</p>
                        <p>Tết là thời điểm đoàn viên, sum vầy bên những người thân yêu nhất, là khoảnh khắc của tình thân, là dịp để chúng ta gửi gắm những lời chúc tốt đẹp nhất dành cho nhau. Cuộc thi <strong>"Tết ơi Tết à"</strong> ra đời với mong muốn tạo một sân chơi nghệ thuật lành mạnh, nơi mỗi cá nhân có thể chia sẻ những bức ảnh tuyệt đẹp ghi lại những khoảnh khắc sum vầy, ấm áp ngày Tết.</p>
                        <p>Với sự đồng hành của các Nhà tài trợ, BTC hy vọng có thể lan tỏa những giá trị văn hóa tốt đẹp của ngày Tết Việt đến mọi người, cùng nhau lưu giữ lại những tấm ảnh đẹp và nhận những phần quà hấp dẫn từ chương trình.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    @endsection
    @push('scripts')
    <script src="{{ asset('js/events_tet.js') }}"></script>
    @endpush