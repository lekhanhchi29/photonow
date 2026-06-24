@extends('page')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css')}}">
@endpush
@section('content')
<!-- HEADER SECTION -->

<section class="container hero-home">
    <div class="hero-banner-collage">

        <div class="banner-content">
            <p>Đặt lịch chụp hình</p>
            <h1>CÙNG PHOTONOW <span>ngay hôm nay</span></h1>
        </div>
        <!-- Thanh tìm kiếm -->
        <div class="floating-search">
            <div class="search-field">
                <i class="fas fa-camera"></i>
                <select>
                    <option>Thế loại</option>
                    <option>Cá nhân</option>
                    <option>Cặp đôi</option>
                    <option>Gia đình</option>
                </select>
            </div>
            <div class="search-field">
                <i class="far fa-calendar-alt"></i>
                <input type="text" placeholder="Thời gian">
            </div>
            <div class="search-field">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" placeholder="Địa điểm">
            </div>
            <button class="btn-blue">Đặt lịch</button>
        </div>
    </div>
</section>

<main>

    <section class="container intro-home">
        <div class="intro-card">
            <div class="intro-text-content">
                <h2>Chụp Là Thích!<br>Thích Là Chụp!</h2>
                <p>Bạn đang muốn sở hữu một bộ ảnh độc đáo và phù hợp túi tiền?</p>
                <p>Bạn đang phân vân giữa vô vàn những dịch vụ chụp hình trôi nổi trên thị trường hiện nay?</p>
                <p>Bạn đang lo ngại về chất lượng hình ảnh thực tế so với hình ảnh quảng cáo?</p>
                <p>Đừng lo, đã có Potonow!!!</p>
                <p>Potonow – Nền tảng đặt lịch chụp hình nhanh chóng, tiện lợi và phù hợp túi tiền dành riêng cho bạn!</p>
                <a href="{{asset('about')}}" class="btn-blue" style="margin-top: 20px; align-self: flex-start;">Chuyện của Potonow</a>
            </div>
            <div class="intro-img-box">
                <img src="https://i.pinimg.com/736x/a7/09/12/a70912afa754f0c998896ca0e749846b.jpg" alt="Chụp là thích">
            </div>
        </div>
    </section>
    <!-- 3 LÝ DO -->
    <section class="container reasons-section">
        <h2>3 Lý Do Để Đặt Lịch Chụp Ở Potonow</h2>
        <div class="reasons-grid">
            <div class="reason-card">
                <div class="reason-icon"><i class="fas fa-award"></i></div>
                <h3>Đảm Bảo Chất Lượng Dịch Vụ</h3>
                <p>Potonow đã kiểm duyệt thông tin và chất lượng của tất cả các nhiếp ảnh gia để đem đến trải nghiệm an tâm nhất.</p>
            </div>
            <div class="reason-card">
                <div class="reason-icon"><i class="fas fa-bolt"></i></div>
                <h3>Tổ Chức Buổi Chụp Nhanh</h3>
                <p>Potonow kết nối với tất cả các NAG phù hợp. Buổi chụp sẽ được sắp xếp xong trong tối đa 24h.</p>
            </div>
            <div class="reason-card">
                <div class="reason-icon"><i class="fas fa-sync-alt"></i></div>
                <h3>Quy Trình Cực Đơn Giản</h3>
                <p>Hệ thống hỗ trợ đầy đủ từ khi đặt lịch đến khi nhận ảnh. Đơn giản ngay cả khi bạn chưa từng chụp hình.</p>
            </div>
        </div>
    </section>

    <!-- THỂ LOẠI -->
    <section class="container cat-section">
        <h2>Đa dạng thể loại chụp hình</h2>
        <div class="cat-grid-home">
            <div class="cat-item-home">
                <div class="cat-item-img"><img src="https://i.pinimg.com/736x/32/96/c4/3296c4df151b1022ca9235db264a856e.jpg" alt="Cá nhân"></div>
                <span>Cá nhân</span>
            </div>
            <div class="cat-item-home">
                <div class="cat-item-img"><img src="https://i.pinimg.com/736x/68/c8/60/68c860eb789d48c3ef4715cd23686f36.jpg" alt="Cặp đôi"></div>
                <span>Cặp đôi</span>
            </div>
            <div class="cat-item-home">
                <div class="cat-item-img"><img src="https://i.pinimg.com/736x/8c/fb/1b/8cfb1b1548620c59c1c19eced28f5f46.jpg" alt="Gia đình"></div>
                <span>Gia đình</span>
            </div>
            <div class="cat-item-home">
                <div class="cat-item-img"><img src="https://i.pinimg.com/1200x/f4/ec/48/f4ec4838a7dc3987190198f500d41391.jpg" alt="Nhóm"></div>
                <span>Nhóm</span>
            </div>
            <div class="cat-item-home">
                <div class="cat-item-img"><img src="https://i.pinimg.com/736x/63/f9/b1/63f9b16cc2a226c624df7a13ed741df9.jpg" alt="HSSV"></div>
                <span>HSSV</span>
            </div>
            <div class="cat-item-home">
                <div class="cat-item-img"><img src="https://i.pinimg.com/1200x/49/8e/0f/498e0f47529f9c4ff7105a293265ce8a.jpg" alt="HSSV"></div>
                <span>Sự kiện</span>
            </div>
        </div>
    </section>

    <!-- DANH SÁCH SẮP TỚI -->
    <section class="upcoming-section">
        <div class="container">
            <h2>Danh sách chụp hình sắp tới</h2>
            <div class="upcoming-list">
                <div class="shoot-item">
                    <div class="shoot-header">
                        <h3>Kỷ yếu ngoài trời</h3>
                        <span class="tag-status">Đang tìm NAG</span>
                    </div>
                    <div class="shoot-details">
                        <div><i class="far fa-user"></i> Vân • 24/04</div>
                        <div><i class="fas fa-camera"></i> HSSV (1 người) • Ngoài trời</div>
                        <div><i class="far fa-clock"></i> 17/05/2026 (CN)</div>
                        <div><i class="fas fa-map-marker-alt"></i> Hà Nội • Việt Nam</div>
                    </div>
                    <div class="shoot-price">800.000 VNĐ</div>
                </div>
                <div class="shoot-item">
                    <div class="shoot-header">
                        <h3>Ảnh beauty</h3>
                        <span class="tag-status">Đang tìm NAG</span>
                    </div>
                    <div class="shoot-details">
                        <div><i class="far fa-user"></i> Nguyễn Phương • 24/04</div>
                        <div><i class="fas fa-camera"></i> Cá nhân (1 người) • Studio</div>
                        <div><i class="far fa-clock"></i> 08/05/2026 (Thứ 6)</div>
                        <div><i class="fas fa-map-marker-alt"></i> Hà Nội • Cầu Giấy</div>
                    </div>
                    <div class="shoot-price">700.000 VNĐ</div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 60px;">
                <button class="btn-blue" style="padding: 15px 50px;">Đặt lịch chụp hình ngay!</button>
            </div>
        </div>
    </section>

    <!-- NAG YÊU THÍCH -->
    <section class="container photogs-home">
        <h2>Nhiếp ảnh gia có thể bạn yêu thích</h2>
        <div class="photographer-grid" id="mainGrid">
            <!-- Thẻ 1 -->
            <div class="card">
                <div class="card-image-container">
                    <div class="card-slider-track">
                        <img src="https://i.pinimg.com/736x/7a/d4/2d/7ad42d3929814a6a2c28f84782353ff4.jpg" alt="W1">
                        <img src="https://i.pinimg.com/1200x/b0/24/b6/b024b65c9af63fa5e465de691b43dba1.jpg" alt="W2">
                        <img src="https://i.pinimg.com/1200x/20/52/6f/20526fdf46d954a0909e3ef64b4af46f.jpg" alt="W3">
                    </div>
                    <div class="card-nav">
                        <button class="nav-btn prev"><i class="fas fa-chevron-left"></i></button>
                        <button class="nav-btn next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-info">
                        <img src="https://i.pinimg.com/736x/3a/e8/32/3ae8327d174b58eb24dabaea4ab14eca.jpg" class="avatar" alt="A">
                        <div>
                            <div class="user-name" onclick="openProfile('Nguyễn Thuỷ Tiên')">Nguyễn Thuỷ Tiên</div>
                            <div class="badge">Thái Bình | Hà Nội</div>
                        </div>
                    </div>
                    <div class="user-quote">kỉ yếu | event | đám cưới | sinh nhật</div>
                    <div class="card-footer">
                        <span><i class="far fa-heart"></i> Yêu thích</span>
                        <a href="javascript:void(0)" onclick="openProfile('Nguyễn Thuỷ Tiên')" class="btn-link">Xem & Đặt lịch →</a>
                    </div>
                </div>
            </div>

            <!-- Thẻ 2 -->
            <div class="card">
                <div class="card-image-container">
                    <div class="card-slider-track">
                        <img src="https://i.pinimg.com/736x/f7/95/ad/f795ad276435c56b855655ccb72f5848.jpg" alt="W1">
                        <img src="https://i.pinimg.com/736x/a3/64/68/a3646834f3f181d31d018f1af878459a.jpg" alt="W2">
                        <img src="https://i.pinimg.com/webp85/1200x/e9/e7/9c/e9e79ca4e809255eb48e2fa43bc69637.webp" alt="W3">

                    </div>
                    <div class="card-nav">
                        <button class="nav-btn prev"><i class="fas fa-chevron-left"></i></button>
                        <button class="nav-btn next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-info">
                        <img src="https://i.pinimg.com/736x/3a/e8/32/3ae8327d174b58eb24dabaea4ab14eca.jpg" class="avatar" alt="A">
                        <div>
                            <div class="user-name" onclick="openProfile('Lê Khánh Chi')">Lê Khánh Chi</div>
                            <div class="badge">Hưng Yên | Hà Nội</div>
                        </div>
                    </div>
                    <div class="user-quote">Mình là nhiếp ảnh tự do, chụp hết mình!</div>
                    <div class="card-footer">
                        <span><i class="far fa-heart"></i> Yêu thích</span>
                        <a href="javascript:void(0)" onclick="openProfile('Lê Khánh Chi')" class="btn-link">Xem & Đặt lịch →</a>
                    </div>
                </div>
            </div>
            <!-- Thẻ 3: -->
            <div class="card">
                <div class="card-image-container">
                    <div class="card-slider-track">
                        <img src="https://i.pinimg.com/1200x/57/2b/1b/572b1b61c0ac0dbf53eb6cc0b8f9efa5.jpg" alt="W1">
                        <img src="https://i.pinimg.com/1200x/28/c9/0e/28c90ed9da73bdd5fdf5d5b44289f872.jpg" alt="W2">
                        <img src="https://i.pinimg.com/1200x/a9/f4/b1/a9f4b1d17a471b7c90344963bf4a58c2.jpg" alt="W3">

                    </div>
                    <div class="card-nav">
                        <button class="nav-btn prev"><i class="fas fa-chevron-left"></i></button>
                        <button class="nav-btn next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-info">
                        <img src="https://i.pinimg.com/736x/3a/e8/32/3ae8327d174b58eb24dabaea4ab14eca.jpg" class="avatar" alt="A">
                        <div>
                            <div class="user-name" onclick="openProfile('Phạm Bảo Nhi')">Phạm Bảo Nhi</div>
                            <div class="badge">Hà Nội</div>
                        </div>
                    </div>
                    <div class="user-quote">Mình là nhiếp ảnh tự do, chụp hết mình!</div>
                    <div class="card-footer">
                        <span><i class="far fa-heart"></i> Yêu thích</span>
                        <a href="javascript:void(0)" onclick="openProfile('Phạm Bảo Nhi')" class="btn-link">Xem & Đặt lịch →</a>
                    </div>
                </div>
            </div>
        </div>

    </section>
</main>
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-content" id="modalContent">
        <!-- Nút đóng hồ sơ -->
        <button class="close-modal" id="closeBtn"><i class="fas fa-times"></i></button>

        <!-- Ảnh bìa Profile -->
        <div class="profile-hero">
            <img src="https://i.pinimg.com/1200x/58/73/c8/5873c82c5d3fd088ecf0bed77323af60.jpg" alt="Banner">
        </div>

        <div class="profile-body">
            <!-- Ảnh đại diện Profile -->
            <div class="p-avatar-box">
                <img id="pAvatar" src="https://i.pinimg.com/1200x/41/8b/74/418b743c6e240cc8326edad140b818c1.jpg" alt="Avatar">
            </div>

            <!-- Tên và Nút hành động -->
            <div class="p-header-row">
                <div class="p-name-info">
                    <h2 id="pName">Nguyễn Thuỷ Tiên</h2>
                    <div class="badge" id="pBadge">Hà Nội</div>
                </div>
                <div class="p-actions">
                    <button class="btn-outline"><i class="far fa-heart"></i> Yêu thích</button>
                    <button class="btn-primary">Đặt lịch ngay</button>
                </div>
            </div>

            <!-- Thông tin giới thiệu -->
            <div class="p-section">
                <h4><i class="fas fa-info-circle"></i> Giới thiệu</h4>
                <p id="pAbout" style="line-height: 1.6; color: var(--text-light);">
                    Mình là Tiên, chuyên chụp các gói kỉ yếu và sự kiện. Luôn lắng nghe khách hàng để tạo ra những sản phẩm ưng ý nhất!
                </p>
            </div>

            <!-- Kinh nghiệm -->
            <div class="p-section">
                <h4><i class="fas fa-briefcase"></i> Kinh nghiệm</h4>
                <p id="pExp" style="color: var(--text-light);">3 năm</p>
            </div>

            <!-- Thiết bị sử dụng -->
            <div class="p-section">
                <h4><i class="fas fa-camera"></i> Thiết bị</h4>
                <p style="color: var(--text-light);">Sony A7IV, Lens 35mm f1.4, 85mm f1.8, Flash Godox</p>
            </div>

            <!-- Thể loại chụp -->
            <div class="p-section">
                <h4><i class="fas fa-layer-group"></i> Thể loại</h4>
                <div class="tag-list">
                    <span class="tag">Kỉ yếu</span>
                    <span class="tag">Sự kiện</span>
                    <span class="tag">Chân dung</span>
                </div>
            </div>

            <!-- Lưới ảnh các sản phẩm thực tế -->
            <div class="p-section">
                <h4><i class="fas fa-images"></i> Sản phẩm đã thực hiện</h4>
                <div class="p-portfolio">
                    <img src="https://i.pinimg.com/1200x/45/3d/af/453daf7248cdfe3eeea6e0022b1b8d8c.jpg" alt="1">
                    <img src="https://i.pinimg.com/736x/99/56/0d/99560defc978444004aa06e63724dd4d.jpg" alt="2">
                    <img src="https://i.pinimg.com/736x/60/d1/8f/60d18f8806fd5367e37d41f0818248f8.jpg" alt="3">
                    <img src="https://i.pinimg.com/736x/7d/22/52/7d22524e6cb549f198f598db28c7fbfd.jpg" alt="4">
                    <img src="https://i.pinimg.com/1200x/85/14/c1/8514c139cbc5793a3a6f6423aa7b68a0.jpg" alt="5">
                    <img src="https://i.pinimg.com/736x/f1/1f/51/f11f51f78f56d919ad49b60fefef1aa8.jpg" alt="6">
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
<script>
    // Logic phân trang đơn giản cho giao diện
    document.querySelectorAll('.p-btn').forEach(btn => {
        btn.onclick = function() {
            if (this.innerText !== '...') {
                document.querySelector('.p-btn.active').classList.remove('active');
                this.classList.add('active');
            }
        }
    });
    // Logic điều khiển chuyển ảnh trong từng thẻ (Card)
    document.querySelectorAll('.card').forEach(card => {
        const track = card.querySelector('.card-slider-track');
        const next = card.querySelector('.next');
        const prev = card.querySelector('.prev');
        let idx = 0;
        const limit = track.querySelectorAll('img').length - 1;

        next.onclick = (e) => {
            e.stopPropagation();
            if (idx < limit) idx++;
            else idx = 0;
            track.style.transform = `translateX(-${idx * 100}%)`;
        }
        prev.onclick = (e) => {
            e.stopPropagation();
            if (idx > 0) idx--;
            else idx = limit;
            track.style.transform = `translateX(-${idx * 100}%)`;
        }
    });

    // =========================================
    // JAVASCRIPT CHO MODAL HỒ SƠ
    // =========================================
    const modal = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('closeBtn');

    /**
     * Hàm mở Profile và cập nhật tên
     * @param {string} name - Tên nhiếp ảnh gia
     */
    function openProfile(name) {
        document.getElementById('pName').innerText = name;
        modal.style.display = 'flex'; // Hiển thị Modal
        document.body.style.overflow = 'hidden'; // Ngăn cuộn trang web khi đang xem profile
    }

    /**
     * Hàm đóng Profile
     */
    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Cho phép cuộn lại bình thường
    }

    closeBtn.onclick = closeModal;

    // Đóng modal khi nhấn vào vùng nền tối
    modal.onclick = (e) => {
        if (e.target === modal) closeModal();
    }
</script>
@endsection