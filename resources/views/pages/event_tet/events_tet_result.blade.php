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
                <a href="{{ route('events.tet.rules') }}" class="menu-btn" data-tab="rules">
                    <i class="fas fa-file-alt"></i> Thể lệ
                </a>
                <a href="{{ route('events.tet.vote') }}" class="menu-btn" data-tab="vote">
                    <i class="fas fa-heart"></i> Bình chọn
                </a>
                <a href="{{ route('events.tet.result') }}" class="menu-btn active" data-tab="results">
                    <i class="fas fa-trophy"></i> Kết quả
                </a>
            </div>

            <!-- Right Content Panel -->
            <div class="content-panel">



                <!-- TAB 4: KẾT QUẢ (Active mặc định khớp screenshot) -->
                <div class="tab-content active" id="results">
                    <h2 class="result-section-title">Giải <span>"Tết Ơi Tết À"</span></h2>

                    <div class="polaroid-gallery">

                        <!-- GIẢI CHÍNH: TẾT ƠI TẾT À -->
                        <div class="award-block">
                            <div class="polaroid-card">
                                <img src="https://i.pinimg.com/1200x/29/ad/22/29ad2249ddc7f9261437042f4fcad973.jpg" alt="Mang Tết Về Nhà" class="polaroid-photo">
                                <div class="polaroid-brand">
                                    <span style="color:var(--tet-orange); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                    <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                </div>
                            </div>
                            <div class="polaroid-desc">
                                <h3>Mang Tết về Nhà</h3>
                                <p>Tết Nguyên Đán luôn là nét văn hóa không thể thiếu trong đời sống tinh thần người Việt Nam. Ngày xưa gói bánh chưng bên bếp hồng ấm áp...</p>
                                <div class="polaroid-author">Nguyễn Long Hải</div>
                            </div>
                        </div>

                        <!-- PHÂN MỤC: GIẢI HÌNH ẢNH ĐƯỢC YÊU THÍCH -->
                        <div class="award-block" style="border-top: 1px solid #f0f0f0; padding-top: 50px; margin-top: 20px;">
                            <h2 class="result-section-title">Giải <span>Hình Ảnh Được Yêu Thích</span></h2>

                            <!-- Giải Nhất -->
                            <div style="margin-bottom: 60px;">
                                <div class="award-badge-title">
                                    <i class="fas fa-crown"></i> Giải nhất
                                </div>
                                <div class="polaroid-card">
                                    <img src="https://i.pinimg.com/1200x/29/ad/22/29ad2249ddc7f9261437042f4fcad973.jpg" alt="Mang Tết Về Nhà" class="polaroid-photo">
                                    <div class="polaroid-brand">
                                        <span style="color:var(--tet-orange); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                        <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                    </div>
                                </div>
                                <div class="polaroid-desc">
                                    <h3>MANG TẾT VỀ NHÀ (500♥)</h3>
                                    <p>Bộ ảnh ghi lại khoảnh khắc sum vầy bên nồi bánh chưng ngày Tết, nơi những giá trị truyền thống được gìn giữ qua nhiều thế hệ. Hình ảnh giản dị nhưng giàu cảm xúc đã tái hiện trọn vẹn không khí ấm áp của ngày đoàn viên.</p>
                                    <div class="polaroid-author">Nguyễn Long Hải</div>
                                </div>
                            </div>

                            <!-- Giải Nhì -->
                            <div style="margin-bottom: 60px;">
                                <div class="award-badge-title">
                                    <i class="fas fa-medal" style="color: #bdc3c7;"></i> Giải nhì
                                </div>
                                <div class="polaroid-card">
                                    <img src="https://i.pinimg.com/1200x/52/e6/f7/52e6f7b886c2136bef92f851e98f6f5a.jpg" alt="Quây Quần Ngày Tết" class="polaroid-photo">
                                    <div class="polaroid-brand">
                                        <span style="color:var(--tet-orange); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                        <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                    </div>
                                </div>
                                <div class="polaroid-desc">
                                    <h3>Quây Quần Ngày Tết (420♥)</h3>
                                    <p>Cả nhà cùng nhau gói những chiếc bánh chưng xanh vuông vức bên bếp lửa hồng rực rỡ, nghe ông kể chuyện xưa.</p>
                                    <div class="polaroid-author">Nguyễn Trung Hiếu</div>
                                </div>
                            </div>

                            <!-- Giải Ba -->
                            <div style="margin-bottom: 40px;">
                                <div class="award-badge-title">
                                    <i class="fas fa-medal" style="color: #e67e22;"></i> Giải ba
                                </div>
                                <div class="polaroid-card">
                                    <img src="https://i.pinimg.com/736x/1e/7a/3e/1e7a3ec48d20efb76eec663ad7a918b8.jpg" alt="Bé Con Đón Tết" class="polaroid-photo">
                                    <div class="polaroid-brand">
                                        <span style="color:var(--tet-orange); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                        <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                    </div>
                                </div>
                                <div class="polaroid-desc">
                                    <h3>BÉ CON ĐÓN TẾT(412♥)</h3>
                                    <p>Hình ảnh lém lỉnh kháu khỉnh của em bé mầm non lẫm chẫm bước đi bên hiên nhà rộn tiếng cười.</p>
                                    <div class="polaroid-author">Lê Thị Lan Anh</div>
                                </div>
                            </div>
                        </div>

                        <!-- PHÂN MỤC: GIẢI TẾT CÙNG MÂY -->
                        <div class="award-block" style="border-top: 1px solid #f0f0f0; padding-top: 50px; margin-top: 20px;">
                            <h2 class="result-section-title">Giải <span>"Tết Cùng Mây"</span></h2>

                            <div>
                                <div class="polaroid-card">
                                    <img src="https://i.pinimg.com/webp/1200x/8a/26/8a/8a268af372afbf4f2412fcaeb51a9e8d.webp" alt="Chợ Xuân" class="polaroid-photo">
                                    <div class="polaroid-brand">
                                        <span style="color:var(--tet-orange); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                        <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                    </div>
                                </div>
                                <div class="polaroid-desc">
                                    <h3>Chợ Xuân</h3>
                                    <p>Năm nay mình chọn Ngọc Dao trắng của Mây cho bộ ảnh áo dài Tết và chọn địa điểm chụp là một khu chợ tấp nập đặc trưng mộc mạc...</p>
                                    <div class="polaroid-author">Dương Tâm Như</div>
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