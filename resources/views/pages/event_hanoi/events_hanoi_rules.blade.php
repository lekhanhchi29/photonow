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
                <a href="{{ route('events.hanoi.introduce') }}" class="menu-btn" data-tab="intro">
                    <i class="fas fa-info-circle"></i> Giới thiệu
                </a>
                <a href="{{ route('events.hanoi.rules') }}" class="menu-btn active" data-tab="rules">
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
                <h2 class="section-header">
                    <i class="fas fa-file-alt"></i> Thể lệ chương trình
                </h2>

                <div class="rules-wrapper">

                    <!-- 1. HÌNH THỨC TỔ CHỨC -->
                    <div class="rules-block">
                        <h3 class="rules-title-main">1. Hình thức tổ chức</h3>

                        <h4 class="rules-title-sub">1.1. Đối tượng dự thi</h4>
                        <p class="rules-text">Không giới hạn đối tượng.</p>

                        <h4 class="rules-title-sub">1.2. Hình thức dự thi</h4>
                        <ul class="step-list">
                            <li class="step-item">
                                <span class="step-badge">B1</span>
                                <strong>Lựa chọn một hình ảnh chụp người đẹp nhất theo chủ đề Hà Nội (văn hoá, lịch sử, danh lam thắng cảnh, etc).</strong>
                            </li>
                            <li class="step-item">
                                <span class="step-badge">B2</span>
                                <strong>Điền form đăng ký tham gia cuộc thi:</strong>
                                <a href="https://forms.gle/tnk1V6zJ7SPiiL1t7" target="_blank" style="color: var(--hanoi-ochre); font-weight: 700;">https://forms.gle/tnk1V6zJ7SPiiL1t7</a>
                            </li>
                            <li class="step-item">
                                <span class="step-badge">B3</span>
                                <strong>Kêu gọi người thân, bạn bè bình chọn hình ảnh dự thi để nhận điểm tương tác tranh giải "Hình ảnh được yêu thích".</strong>
                            </li>
                        </ul>

                        <!-- Khối lưu ý 1 -->
                        <div class="notice-box">
                            <div class="notice-header">
                                <i class="fas fa-thumbtack"></i> LƯU Ý
                            </div>
                            <ul class="notice-list">
                                <li class="notice-item">Mỗi người tham gia chỉ có thể sử dụng 1 hình ảnh để đăng ký dự thi.</li>
                                <li class="notice-item">Người tham gia chịu trách nhiệm về bản quyền hình ảnh & nội dung dự thi của mình.</li>
                                <li class="notice-item"><strong>Photonow</strong> có quyền sử dụng hình ảnh & nội dung dự thi trong các hoạt động truyền thông mà không cần báo trước.</li>
                                <li class="notice-item">Trong các trường hợp: trùng ảnh, ảnh có nội dung không phù hợp thuần phong mỹ tục, ảnh bị khiếu nại về bản quyền, ảnh có tương tác ảo, ... BTC sẽ có quyền quyết định loại hình ảnh vi phạm và loại khỏi cuộc thi.</li>
                                <li class="notice-item">Đối với giải "Hình ảnh được yêu thích": trong trường hợp các ảnh dự thi có số điểm tương tác bằng nhau, BTC có quyền đưa ra lựa chọn cuối cùng.</li>
                            </ul>
                        </div>

                        <h4 class="rules-title-sub">1.3. Thời gian đăng ký</h4>
                        <p class="rules-text">
                            Từ thời điểm công bố chính thức trên <strong style="color: var(--hanoi-ochre);">Fanpage Photonow (09/05/2026)</strong> đến 24h ngày <strong style="color: var(--hanoi-ochre);">12/05/2026</strong>.
                            Sau ngày 12/05, BTC sẽ đóng cổng đăng ký và đăng toàn bộ hình ảnh dự thi lên trang Bình chọn của event Hanoi in Focus trên website Photonow.
                        </p>
                    </div>

                    <!-- 2. BÌNH CHỌN VÀ CÔNG BỐ GIẢI THƯỞNG -->
                    <div class="rules-block" style="border-top: 1px solid var(--border-color); padding-top: 30px;">
                        <h3 class="rules-title-main">2. Bình chọn và công bố giải thưởng</h3>

                        <h4 class="rules-title-sub">2.1. Cơ cấu giải thưởng</h4>

                        <div class="prizes-grid">
                            <!-- Giải Chính -->
                            <div class="prize-card" style="border-left: 4px solid var(--hanoi-ochre);">
                                <div class="prize-badge-icon">
                                    <i class="fas fa-trophy" style="color: var(--tet-gold);"></i>
                                </div>
                                <div class="prize-info">
                                    <h4>01 Giải "Hanoi in Focus"</h4>
                                    <div class="prize-value">Trị giá 5.500.000 VNĐ</div>
                                    <p class="prize-detail">Hình ảnh do Hội đồng chuyên môn của Photonow lựa chọn:</p>
                                    <ul class="prize-sub-list">
                                        <li>5.000.000 VNĐ tiền mặt</li>
                                        <li>1 voucher trị giá 500.000 VNĐ khi đặt 1 lịch chụp hình qua Photonow</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Giải Yêu thích -->
                            <div class="prize-card" style="border-left: 4px solid var(--hanoi-red);">
                                <div class="prize-badge-icon">
                                    <i class="fas fa-heart" style="color: var(--hanoi-red);"></i>
                                </div>
                                <div class="prize-info">
                                    <h4>04 Giải dành cho "Hình ảnh được yêu thích"</h4>
                                    <p class="prize-detail" style="margin-bottom: 8px;">Hình ảnh nhận được điểm tương tác hợp lệ cao nhất từ khán giả:</p>

                                    <div style="margin-bottom: 10px;">
                                        <strong style="color: var(--hanoi-ochre);"><i class="fas fa-crown"></i> Giải Nhất (Trị giá 3.500.000 VNĐ):</strong>
                                        <ul class="prize-sub-list" style="margin-top: 4px;">
                                            <li>3.000.000 VNĐ tiền mặt</li>
                                            <li>1 voucher trị giá 500.000 VNĐ khi đặt 1 lịch chụp hình qua Photonow</li>
                                        </ul>
                                    </div>

                                    <div style="margin-bottom: 10px;">
                                        <strong style="color: #888;"><i class="fas fa-medal"></i> Giải Nhì (Trị giá 1.500.000 VNĐ):</strong>
                                        <ul class="prize-sub-list" style="margin-top: 4px;">
                                            <li>1.000.000 VNĐ tiền mặt</li>
                                            <li>1 voucher trị giá 500.000 VNĐ khi đặt 1 lịch chụp hình qua Photonow</li>
                                        </ul>
                                    </div>

                                    <div>
                                        <strong style="color: #cd7f32;"><i class="fas fa-medal"></i> 02 Giải Ba (Mỗi giải trị giá 1.000.000 VNĐ):</strong>
                                        <ul class="prize-sub-list" style="margin-top: 4px;">
                                            <li>500.000 VNĐ tiền mặt</li>
                                            <li>1 voucher trị giá 500.000 VNĐ khi đặt 1 lịch chụp hình qua Photonow</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h4 class="rules-title-sub" style="margin-top: 25px;">2.2. Hình thức chấm giải</h4>
                        <ul class="step-list">
                            <li class="step-item">
                                <span class="step-badge"><i class="fas fa-camera"></i></span>
                                <strong>Giải "Hanoi in Focus":</strong> do Team Photonow lựa chọn dựa trên các tiêu chí về nghệ thuật, chất lượng cũng như độ phù hợp về concept.
                            </li>
                            <li class="step-item">
                                <span class="step-badge"><i class="fas fa-heart"></i></span>
                                <strong>Giải "Hình ảnh được yêu thích":</strong> do cộng đồng bình chọn theo phương thức tính điểm: <strong>Mỗi lượt like hình ảnh được tính là 1 điểm.</strong>
                                <span class="step-desc-sub">
                                    <strong>Cách thức bình chọn hợp lệ:</strong><br>
                                    • <strong>Bước 1:</strong> Tạo tài khoản trên website Photonow (Bỏ qua nếu đã có tài khoản).<br>
                                    • <strong>Bước 2:</strong> Đăng nhập và bình chọn cho hình ảnh yêu thích tại trang "Hanoi in Focus".
                                </span>
                            </li>
                        </ul>

                        <!-- Khối lưu ý 2 -->
                        <div class="notice-box">
                            <div class="notice-header">
                                <i class="fas fa-thumbtack"></i> LƯU Ý
                            </div>
                            <ul class="notice-list">
                                <li class="notice-item">Một tài khoản có thể bình chọn cho nhiều hình ảnh khác nhau.</li>
                                <li class="notice-item">Đối với giải "Hình ảnh được yêu thích nhất": trong trường hợp phát hiện gian lận, BTC sẽ có quyền quyết định loại hình ảnh vi phạm khỏi cuộc thi.</li>
                                <li class="notice-item">Trong trường hợp các ảnh có số điểm bằng nhau, BTC sẽ có quyền đưa ra quyết định cuối cùng.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 3. THỜI GIAN CÔNG BỐ VÀ TRAO GIẢI -->
                    <div class="rules-block" style="border-top: 1px solid var(--border-color); padding-top: 30px; margin-bottom: 20px;">
                        <h3 class="rules-title-main">3. Thời gian công bố và trao giải</h3>

                        <div class="timeline-box">
                            <div class="timeline-item">
                                <div class="timeline-icon"><i class="fas fa-calendar-alt"></i></div>
                                <div class="timeline-text">
                                    <strong>THỜI GIAN BÌNH CHỌN:</strong> từ 11h ngày <span class="timeline-highlight">08/04/2026</span> đến 24h ngày <span class="timeline-highlight">08/05/2026</span>.
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon"><i class="fas fa-bullhorn"></i></div>
                                <div class="timeline-text">
                                    <strong>THỜI GIAN CÔNG BỐ GIẢI THƯỞNG:</strong> <span class="timeline-highlight">20h ngày 15/05/2026</span>.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    @endsection
    @push('scripts')
    <script src="{{ asset('js/events_hanoi.js') }}"></script>
    @endpush