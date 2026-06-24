    @extends('page')
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/events_tet/events_tet.css') }}">
    @endpush
    @section('content')
    <section class="container">
        <div class="tet-campaign-banner"></div>
    </section>

    <!-- CONTENT LAYOUT -->
    <section class="container">
        <div class="campaign-layout">
            <!-- Left Sidebar Menu -->
            <div class="sidebar-menu">
                <a href="{{ route('events.tet.introduce') }}" class="menu-btn" data-tab="intro">
                    <i class="fas fa-info-circle"></i> Giới thiệu
                </a>
                <a href="{{ route('events.tet.rules') }}" class="menu-btn active" data-tab="rules">
                    <i class="fas fa-file-alt"></i> Thể lệ
                </a>
                <a href="{{ route('events.tet.vote') }}" class="menu-btn" data-tab="vote">
                    <i class="fas fa-heart"></i> Bình chọn
                </a>
                <a href="{{ route('events.tet.result') }}" class="menu-btn" data-tab="results">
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
                                <strong>Lựa chọn một hình ảnh chụp người đẹp nhất theo chủ đề Tết.</strong>
                            </li>
                            <li class="step-item">
                                <span class="step-badge">B2</span>
                                <strong>Điền form đăng ký tham gia cuộc thi:</strong>
                                <a href="https://forms.gle/jskkaAAKJRmXtYVB7" target="_blank" style="color: var(--tet-orange); font-weight: 700;">https://forms.gle/jskkaAAKJRmXtYVB7</a>
                                <span class="step-desc-sub">Người tham gia sử dụng trang phục áo dài của Tủ nhà Mây sẽ đủ điều kiện để đăng ký tham dự thêm hạng mục "Tết cùng Mây" do nhà tài trợ Tủ nhà Mây lựa chọn và trao giải thưởng.</span>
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
                                <li class="notice-item">Đối với giải <strong>"Tết cùng Mây"</strong>, người tham gia cần lựa chọn đăng ký trong form và ảnh dự thi bắt buộc phải xuất hiện áo dài của nhà tài trợ Tủ nhà Mây.</li>
                                <li class="notice-item">Mỗi người tham gia chỉ có thể sử dụng 1 hình ảnh để đăng ký dự thi.</li>
                                <li class="notice-item">Người tham gia chịu trách nhiệm về bản quyền hình ảnh & nội dung dự thi của mình.</li>
                                <li class="notice-item"><strong>Photonow và các Nhà tài trợ cho cuộc thi</strong> có quyền sử dụng hình ảnh & nội dung dự thi trong các hoạt động truyền thông mà không cần báo trước.</li>
                                <li class="notice-item">Trong các trường hợp: trùng ảnh, ảnh có nội dung không phù hợp thuần phong mỹ tục, ảnh bị khiếu nại về bản quyền, ảnh có tương tác ảo, ... BTC sẽ có quyền quyết định loại hình ảnh vi phạm và loại khỏi cuộc thi.</li>
                                <li class="notice-item">Đối với giải "Hình ảnh được yêu thích": trong trường hợp các ảnh dự thi có số điểm tương tác bằng nhau, BTC có quyền đưa ra lựa chọn cuối cùng.</li>
                            </ul>
                        </div>

                        <h4 class="rules-title-sub">1.3. Thời gian đăng ký</h4>
                        <p class="rules-text">
                            Từ thời điểm công bố chính thức trên <strong style="color: var(--tet-orange);">Fanpage Photonow (23/12/2024)</strong> đến 24h ngày <strong style="color: var(--tet-orange);">12/01/2025</strong>.
                            Sau ngày 12/01/2025, BTC sẽ đóng cổng đăng ký và đăng toàn bộ hình ảnh dự thi lên trang Bình chọn của event Tết ơi Tết à trên website Photonow.
                        </p>
                    </div>

                    <!-- 2. BÌNH CHỌN VÀ CÔNG BỐ GIẢI THƯỞNG -->
                    <div class="rules-block" style="border-top: 1px solid var(--border-color); padding-top: 30px;">
                        <h3 class="rules-title-main">2. Bình chọn và công bố giải thưởng</h3>

                        <h4 class="rules-title-sub">2.1. Cơ cấu giải thưởng</h4>

                        <div class="prizes-grid">
                            <!-- Giải Chính -->
                            <div class="prize-card" style="border-left: 4px solid var(--tet-gold);">
                                <div class="prize-badge-icon">
                                    <i class="fas fa-trophy" style="color: var(--tet-gold);"></i>
                                </div>
                                <div class="prize-info">
                                    <h4>01 Giải "Tết ơi Tết à"</h4>
                                    <div class="prize-value">Trị giá 9.000.000 VNĐ</div>
                                    <p class="prize-detail">Hình ảnh do Hội đồng chuyên môn của Photonow lựa chọn:</p>
                                    <ul class="prize-sub-list">
                                        <li>1 chỉ vàng 9999</li>
                                        <li>1 voucher trị giá 500.000 VNĐ khi đặt lịch chụp hình qua Photonow</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Giải Yêu thích -->
                            <div class="prize-card" style="border-left: 4px solid var(--tet-orange);">
                                <div class="prize-badge-icon">
                                    <i class="fas fa-heart" style="color: var(--tet-orange);"></i>
                                </div>
                                <div class="prize-info">
                                    <h4>03 Giải dành cho "Hình ảnh được yêu thích"</h4>
                                    <p class="prize-detail" style="margin-bottom: 8px;">Hình ảnh nhận được điểm tương tác hợp lệ cao nhất từ khán giả:</p>

                                    <div style="margin-bottom: 10px;">
                                        <strong style="color: var(--tet-orange);"><i class="fas fa-crown"></i> Giải Nhất (Trị giá 6.500.000 VNĐ):</strong>
                                        <ul class="prize-sub-list" style="margin-top: 4px;">
                                            <li>Bộ quà tặng từ nhà tài trợ <strong>Instax by Fujifilm</strong> (01 máy ảnh Instax Mini 99, 01 hộp phim trắng mini 10 tấm, 01 áo thun Instax, 01 túi tote)</li>
                                            <li>1 voucher trị giá 500.000 VNĐ khi đặt lịch chụp hình qua Photonow</li>
                                        </ul>
                                    </div>

                                    <div style="margin-bottom: 10px;">
                                        <strong style="color: #888;"><i class="fas fa-medal"></i> Giải Nhì (Trị giá 2.500.000 VNĐ):</strong>
                                        <ul class="prize-sub-list" style="margin-top: 4px;">
                                            <li>2.000.000 VNĐ tiền mặt</li>
                                            <li>1 voucher trị giá 500.000 VNĐ khi đặt lịch chụp hình qua Photonow</li>
                                        </ul>
                                    </div>

                                    <div>
                                        <strong style="color: #cd7f32;"><i class="fas fa-medal"></i> Giải Ba (Trị giá 1.500.000 VNĐ):</strong>
                                        <ul class="prize-sub-list" style="margin-top: 4px;">
                                            <li>1.000.000 VNĐ tiền mặt</li>
                                            <li>1 voucher trị giá 500.000 VNĐ khi đặt lịch chụp hình qua Photonow</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Giải Tết cùng mây -->
                            <div class="prize-card" style="border-left: 4px solid var(--accent-mint);">
                                <div class="prize-badge-icon">
                                    <i class="fas fa-cloud" style="color: var(--accent-mint);"></i>
                                </div>
                                <div class="prize-info">
                                    <h4>Giải "Tết cùng Mây"</h4>
                                    <div class="prize-value">Áo dài trị giá lên tới 2.000.000 VNĐ</div>
                                    <p class="prize-detail">Hình ảnh do nhà tài trợ Tủ nhà Mây lựa chọn:</p>
                                    <ul class="prize-sub-list">
                                        <li>1 áo dài Tủ nhà Mây tuỳ chọn tự do</li>
                                        <li>1 voucher trị giá 500.000 VNĐ khi đặt lịch chụp hình qua Photonow</li>
                                    </ul>
                                    <p class="prize-detail" style="margin-top: 8px; font-style: italic;">
                                        * Đặc biệt: Toàn bộ người đăng ký tham gia giải "Tết cùng Mây" đều sẽ nhận được voucher 200.000 VNĐ từ nhà tài trợ (áp dụng khi mua áo dài tại Tủ nhà Mây).
                                    </p>
                                    <p class="prize-detail" style="font-style: italic;">
                                        * Toàn bộ người tham gia dự thi giải "Tết cùng Mây" vẫn sẽ được tham gia xét giải thưởng "Tết ơi Tết à" và "Hình ảnh được yêu thích".
                                    </p>
                                </div>
                            </div>
                        </div>

                        <h4 class="rules-title-sub" style="margin-top: 25px;">2.2. Hình thức chấm giải</h4>
                        <ul class="step-list">
                            <li class="step-item">
                                <span class="step-badge"><i class="fas fa-camera"></i></span>
                                <strong>Giải "Tết ơi Tết à":</strong> do Team Photonow lựa chọn dựa trên các tiêu chí về nghệ thuật, chất lượng cũng như độ phù hợp về concept.
                            </li>
                            <li class="step-item">
                                <span class="step-badge"><i class="fas fa-heart"></i></span>
                                <strong>Giải "Hình ảnh được yêu thích":</strong> do cộng đồng bình chọn theo phương thức tính điểm: <strong>Mỗi lượt like hình ảnh được tính là 1 điểm.</strong>
                                <span class="step-desc-sub">
                                    <strong>Cách thức bình chọn hợp lệ:</strong><br>
                                    • <strong>Bước 1:</strong> Tạo tài khoản trên website Photonow (Bỏ qua nếu đã có tài khoản).<br>
                                    • <strong>Bước 2:</strong> Đăng nhập và bình chọn cho hình ảnh yêu thích tại trang "Tết ơi Tết à".
                                </span>
                            </li>
                            <li class="step-item">
                                <span class="step-badge"><i class="fas fa-cloud"></i></span>
                                <strong>Giải "Tết cùng Mây":</strong> do nhà tài trợ Tủ nhà Mây lựa chọn dựa trên tiêu chí riêng của nhà tài trợ.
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
                                <li class="notice-item">Các trường hợp BTC nhận thấy có dấu hiệu mua tương tác sẽ bị loại trực tiếp.</li>
                                <li class="notice-item">Trong mọi trường hợp, quyết định từ BTC là quyết định cuối cùng.</li>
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
                                    <strong>THỜI GIAN BÌNH CHỌN:</strong> từ 11h ngày <span class="timeline-highlight">13/01/2025</span> đến 24h ngày <span class="timeline-highlight">19/01/2025</span>.
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon"><i class="fas fa-bullhorn"></i></div>
                                <div class="timeline-text">
                                    <strong>THỜI GIAN CÔNG BỐ GIẢI THƯỞNG:</strong> <span class="timeline-highlight">20h ngày 20/01/2025</span>.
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
    <script src="{{ asset('js/events_tet.js') }}"></script>
    @endpush