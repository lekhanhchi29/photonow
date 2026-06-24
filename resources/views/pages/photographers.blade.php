@extends('page')
@push('styles')
<meta name="favorite-photographers" content="{{ json_encode($favoritePhotographerIds ?? []) }}">
<link rel="stylesheet" href="{{ asset('css/photographer.css')}}">
@endpush
@section('content')
<div class="hero-slider">
    <div class="slider-track" id="sliderTrack">
        <div class="slide"><img src="images/photogr_sl1.png" alt="Photography slide 1"></div>
        <div class="slide"><img src="images/photogr_sl2.png" alt="Photography slide 2"></div>
        <div class="slide"><img src="images/photogr_sl3.png" alt="Photography slide 3"></div>
        <div class="slide"><img src="images/photogr_sl4.png" alt="Photography slide 4"></div>
        <div class="slide"><img src="images/photogr_sl5.png" alt="Photography slide 5"></div>
    </div>
    <div class="slider-dots">
        <div class="dot active"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
</div>

<main class="container">
    <section class="filter-section">
        <h1 class="page-title">Nhiếp ảnh gia Photonow</h1>
        <p class="page-subtitle">Bạn đang yêu thích nhiếp ảnh gia nào? Nhấn vào hồ sơ để khám phá phong cách riêng.</p>

        <form action="{{ url('photographers') }}" method="GET" class="filter-controls" id="filterForm">
            <div class="search-box">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm nhiếp ảnh gia">
                <i class="fas fa-search" onclick="document.getElementById('filterForm').submit()" style="cursor:pointer"></i>
            </div>
            <div class="filter-actions" style="position: relative; display: flex; gap: 10px;">
                <!-- Nút Bộ lọc -->
                <button class="btn-primary" type="button" id="btnFilterToggle"><i class="fas fa-filter"></i> Bộ lọc</button>
                
                <!-- Nút Sắp xếp -->
                <button class="btn-primary" type="button" id="btnSortToggle"><i class="fas fa-sort-amount-down"></i> Sắp xếp</button>

                <!-- Panel Bộ lọc (Ẩn mặc định) -->
                <div id="filterPanel" style="display: none; position: absolute; top: 100%; left: 0; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); z-index: 10; margin-top: 10px; min-width: 200px;">
                    <div style="margin-bottom: 10px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Thể loại</label>
                        <select name="category_id" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            <option value="">-- Tất cả --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Khu vực</label>
                        <select name="location_id" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            <option value="">-- Tất cả --</option>
                            @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 8px; text-align: center;">Áp dụng</button>
                </div>

                <!-- Panel Sắp xếp (Ẩn mặc định) -->
                <div id="sortPanel" style="display: none; position: absolute; top: 100%; left: 120px; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); z-index: 10; margin-top: 10px; min-width: 200px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Sắp xếp theo</label>
                    <select name="sort" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="">-- Mặc định --</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Đánh giá cao nhất</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới tham gia</option>
                    </select>
                </div>
            </div>
        </form>
    </section>

    @if(count($photographers) > 0)
    <div class="photographer-grid" id="mainGrid">
        @foreach($photographers as $photographer)
        <!-- Thẻ 1 -->
        <div class="card">
            <div class="card-image-container">
                <div class="card-slider-track">
                    @if($photographer->portfolios->count() > 0)
                    @foreach($photographer->portfolios->take(3) as $portfolio)
                    <img src="{{ str_starts_with($portfolio->image, 'http') ? $portfolio->image : asset('storage/' . $portfolio->image) }}" alt="Portfolio image">
                    @endforeach
                    @else
                    <img src="https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1920&auto=format&fit=crop" alt="Placeholder 1">
                    @endif
                </div>
                <div class="card-nav">
                    <button class="nav-btn prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="nav-btn next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="user-info">
                    <img src="{{ $photographer->avatar ? asset('storage/' . $photographer->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($photographer->name) . '&background=random' }}" class="avatar" alt="Avatar">
                    <div>
                        <div class="user-name"
                            data-photographer="{{ json_encode($photographer) }}"
                            onclick="openProfileFromData(this)">

                            {{ $photographer->name }}
                        </div>
                        <div class="badge">{{ $photographer->location_name }}</div>
                    </div>
                </div>
                <div class="user-quote">
                    {{ $photographer->category_names }}
                </div>
                <div class="card-footer">
                    @php
                        $isFavorited = in_array($photographer->id, $favoritePhotographerIds ?? []);
                    @endphp
                    @if($isFavorited)
                    <span data-id="{{ $photographer->id }}" onclick="toggleFavorite(this.dataset.id, this)" style="cursor:pointer; color: #ff4d4f;">
                        <i class="fas fa-heart"></i> Yêu thích
                    </span>
                    @else
                    <span data-id="{{ $photographer->id }}" onclick="toggleFavorite(this.dataset.id, this)" style="cursor:pointer; color: inherit;">
                        <i class="far fa-heart"></i> Yêu thích
                    </span>
                    @endif
                    <a href="javascript:void(0)"
                        data-photographer="{{ json_encode($photographer) }}"
                        onclick="openProfileFromData(this)">
                        Xem & Đặt lịch →
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div style="text-align:center; padding: 50px 0; color: #666;">
        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty" style="width: 150px; opacity: 0.5; margin-bottom: 20px;">
        <p>Không có nhiếp ảnh gia phù hợp</p>
    </div>
    @endif
</main>

<!-- =========================================
         HTML CHO MODAL HỒ SƠ (Mặc định ẩn)
         Bắt đầu từ đây
    ========================================= -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-content" id="modalContent">
        <!-- Nút đóng hồ sơ -->
        <button class="close-modal" id="closeBtn"><i class="fas fa-times"></i></button>

        <!-- Ảnh bìa Profile -->
        <div class="profile-hero">
            <img src="https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1920&auto=format&fit=crop" alt="Banner">
        </div>

        <div class="profile-body">
            <!-- Ảnh đại diện Profile -->
            <div class="p-avatar-box">
                <img id="pAvatar" src="https://ui-avatars.com/api/?name=P&background=random&size=200" alt="Avatar">
            </div>

            <!-- Tên và Nút hành động -->
            <div class="p-header-row">
                <div class="p-name-info">
                    {{-- {{ $photographer->name }} --}}
                    <h2 id="pName"></h2>
                    {{-- {{ $photographer->location_name }} --}}
                    <div class="badge" id="pBadge"></div>
                </div>
                <div class="p-actions">
                    <button class="btn-outline" id="pFavoriteBtn" onclick="toggleFavoriteFromModal()"><i class="far fa-heart"></i> Yêu thích</button>
                    <a target="_blank"
                        href="#"
                        class="btn-primary"
                        id="bookingBtn">
                        Đặt lịch ngay
                    </a>
                </div>
            </div>

            <!-- Thông tin giới thiệu -->
            <div class="p-section">
                <h4><i class="fas fa-info-circle"></i> Giới thiệu</h4>
                {{-- {{ $photographer->bio }} --}}
                <p id="pAbout" style="line-height: 1.6; color: var(--text-light);">

                </p>
            </div>

            <!-- Kinh nghiệm -->
            <div class="p-section">
                <h4><i class="fas fa-briefcase"></i> Kinh nghiệm</h4>
                <p id="pExp" style="color: var(--text-light); white-space: pre-line;"></p>
            </div>

            <!-- Thiết bị sử dụng -->
            <div class="p-section">
                <h4><i class="fas fa-camera"></i> Thiết bị</h4>
                {{-- {{ $photographer->devices }} --}}
                <p id="pDevices" style="color: var(--text-light);"></p>
            </div>

            <!-- Thể loại chụp -->
            <div class="p-section">
                Thể loại
                <h4><i class="fas fa-layer-group"></i></h4>
                {{-- {{ $photographer->category_names }} --}}
                <div class="tag-list" id="pCategories">

                </div>
            </div>

            <!-- Lưới ảnh các sản phẩm thực tế -->
            <div class="p-section">
                <h4><i class="fas fa-images"></i> Sản phẩm đã thực hiện</h4>
                <div class="p-portfolio" id="pPortfolio">
                    <!-- Images will be rendered dynamically here -->
                </div>
            </div>
        </div>
    </div>
</div>

</main>
<div class="pagination">
    <button class="page-arrow"><i class="fas fa-chevron-left"></i></button>
    <button class="page-num active">1</button>
    <button class="page-num">2</button>
    <button class="page-num">3</button>
    <button class="page-num">4</button>
    <button class="page-num">5</button>
    <button class="page-num">6</button>
    <button class="page-num">7</button>
    <button class="page-num">8</button>
    <button class="page-num">9</button>
    <button class="page-num">10</button>
    <button class="page-arrow"><i class="fas fa-chevron-right"></i></button>
</div>
</main>

<script>
    // =========================
    // SLIDER HERO
    // =========================
    const sliderTrack = document.getElementById('sliderTrack');
    const dots = document.querySelectorAll('.dot');

    let currentSlide = 0;

    function updateSlider() {
        if (!sliderTrack) return;

        sliderTrack.style.transform = `translateX(-${currentSlide * 100}%)`;

        dots.forEach((d, i) => {
            d.classList.toggle('active', i === currentSlide);
        });
    }

    setInterval(() => {
        if (dots.length === 0) return;

        currentSlide = (currentSlide + 1) % dots.length;
        updateSlider();
    }, 5000);

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            updateSlider();
        });
    });


    // =========================
    // CARD SLIDER
    // =========================
    document.querySelectorAll('.card').forEach(card => {
        const track = card.querySelector('.card-slider-track');
        const next = card.querySelector('.next');
        const prev = card.querySelector('.prev');

        if (!track || !next || !prev) return;

        let idx = 0;
        const limit = track.querySelectorAll('img').length - 1;

        next.addEventListener('click', (e) => {
            e.stopPropagation();

            idx = (idx < limit) ? idx + 1 : 0;
            track.style.transform = `translateX(-${idx * 100}%)`;
        });

        prev.addEventListener('click', (e) => {
            e.stopPropagation();

            idx = (idx > 0) ? idx - 1 : limit;
            track.style.transform = `translateX(-${idx * 100}%)`;
        });
    });


    // =========================================
    // JAVASCRIPT CHO MODAL HỒ SƠ
    // =========================================
    const modal = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('closeBtn');
    let currentPhotographerId = null;
    const favoritePhotographerIds = JSON.parse(document.querySelector('meta[name="favorite-photographers"]')?.content || '[]');

    function openProfileFromData(element) {
        // Lấy dữ liệu nhiếp ảnh gia từ thuộc tính data
        const photographer = JSON.parse(element.getAttribute('data-photographer'));
        const bookingBtn = document.getElementById('bookingBtn');
        currentPhotographerId = photographer.id;

        // Cập nhật các trường thông tin
        document.getElementById('pName').innerText = photographer.name;
        document.getElementById('pBadge').innerText = photographer.location_name;
        document.getElementById('pAbout').innerText = photographer.bio || 'Chưa cập nhật thông tin giới thiệu.';
        
        let expText = 'Chưa cập nhật kinh nghiệm.';
        if (photographer.exp_years) {
            const expMap = {1: 'Dưới 1 năm', 2: 'Từ 1-3 năm', 3: 'Trên 3 năm', 4: 'Trên 5 năm'};
            expText = expMap[photographer.exp_years] || photographer.exp_years + ' năm';
        }
        if (photographer.new_field) {
            expText += '\n' + photographer.new_field;
        }
        document.getElementById('pExp').innerText = expText;

        document.getElementById('pDevices').innerText = photographer.devices || 'Chưa cập nhật thiết bị.';

        const pFavoriteBtn = document.getElementById('pFavoriteBtn');
        if (favoritePhotographerIds.includes(photographer.id)) {
            pFavoriteBtn.style.color = '#ff4d4f';
            pFavoriteBtn.style.borderColor = '#ff4d4f';
            pFavoriteBtn.innerHTML = '<i class="fas fa-heart"></i> Đã yêu thích';
        } else {
            pFavoriteBtn.style.color = 'inherit';
            pFavoriteBtn.style.borderColor = '#ddd';
            pFavoriteBtn.innerHTML = '<i class="far fa-heart"></i> Yêu thích';
        }

        // Cập nhật ảnh đại diện (avatar) an toàn
        if (photographer.avatar) {
            document.getElementById('pAvatar').src = photographer.avatar.startsWith('http') ? photographer.avatar : '/storage/' + photographer.avatar;
        } else {
            document.getElementById('pAvatar').src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(photographer.name) + '&background=random&size=200';
        }

        // Cập nhật ảnh bìa (cover_photo) an toàn
        if (photographer.cover_photo) {
            const coverImg = document.querySelector('.profile-hero img');
            if (coverImg) coverImg.src = photographer.cover_photo.startsWith('http') ? photographer.cover_photo : '/storage/' + photographer.cover_photo;
        } else {
            const coverImg = document.querySelector('.profile-hero img');
            if (coverImg) coverImg.src = 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1920&auto=format&fit=crop';
        }

        // render categories an toàn
        let categoryHtml = '';
        if (photographer.category_names) {
            photographer.category_names.split(',').forEach(cat => {
                categoryHtml += `<span class="tag">${cat.trim()}</span>`;
            });
        }
        const tagList = document.querySelector('.tag-list');
        if (tagList) tagList.innerHTML = categoryHtml;

        // render portfolios
        let portfolioHtml = '';
        if (photographer.portfolios && photographer.portfolios.length > 0) {
            photographer.portfolios.forEach(port => {
                let imgUrl = port.image.startsWith('http') ? port.image : '/storage/' + port.image;
                portfolioHtml += `<img src="${imgUrl}" alt="Portfolio image">`;
            });
        } else {
            portfolioHtml = '<p style="color: var(--text-light); text-align: center; width: 100%; grid-column: 1 / -1;">Nhiếp ảnh gia này chưa đăng tải sản phẩm nào.</p>';
        }
        const portfolioList = document.getElementById('pPortfolio');
        if (portfolioList) portfolioList.innerHTML = portfolioHtml;

        // set booking link
        if (bookingBtn) bookingBtn.href = `/booking/${photographer.id}`;

        // mở modal
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }

    function toggleFavorite(id, btnElement) {
        fetch("{{ route('customer.favorites.toggle') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ photographer_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'error') {
                if (data.message.includes('đăng nhập')) window.location.href = '/login';
                else alert(data.message);
                return;
            }
            if (data.is_favorited) {
                btnElement.style.color = '#ff4d4f';
                btnElement.innerHTML = '<i class="fas fa-heart"></i> Yêu thích';
                if (!favoritePhotographerIds.includes(id)) {
                    favoritePhotographerIds.push(id);
                }
            } else {
                btnElement.style.color = 'inherit';
                btnElement.innerHTML = '<i class="far fa-heart"></i> Yêu thích';
                const index = favoritePhotographerIds.indexOf(id);
                if (index > -1) {
                    favoritePhotographerIds.splice(index, 1);
                }
            }
        });
    }

    function toggleFavoriteFromModal() {
        if (!currentPhotographerId) return;
        fetch("{{ route('customer.favorites.toggle') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ photographer_id: currentPhotographerId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'error') {
                if (data.message.includes('đăng nhập')) window.location.href = '/login';
                return;
            }
            
            // Tìm nút yêu thích bên ngoài thẻ và cập nhật nó luôn
            const externalBtns = document.querySelectorAll(`span[data-id="${currentPhotographerId}"]`);
            
            const pFavoriteBtn = document.getElementById('pFavoriteBtn');
            if (data.is_favorited) {
                pFavoriteBtn.style.color = '#ff4d4f';
                pFavoriteBtn.style.borderColor = '#ff4d4f';
                pFavoriteBtn.innerHTML = '<i class="fas fa-heart"></i> Đã yêu thích';
                if (!favoritePhotographerIds.includes(currentPhotographerId)) {
                    favoritePhotographerIds.push(currentPhotographerId);
                }
                externalBtns.forEach(btn => {
                    btn.style.color = '#ff4d4f';
                    btn.innerHTML = '<i class="fas fa-heart"></i> Yêu thích';
                });
            } else {
                pFavoriteBtn.style.color = 'inherit';
                pFavoriteBtn.style.borderColor = '#ddd';
                pFavoriteBtn.innerHTML = '<i class="far fa-heart"></i> Yêu thích';
                const index = favoritePhotographerIds.indexOf(currentPhotographerId);
                if (index > -1) {
                    favoritePhotographerIds.splice(index, 1);
                }
                externalBtns.forEach(btn => {
                    btn.style.color = 'inherit';
                    btn.innerHTML = '<i class="far fa-heart"></i> Yêu thích';
                });
            }
        });
    }

    // =========================================
    // JAVASCRIPT CHO NÚT BỘ LỌC VÀ SẮP XẾP
    // =========================================
    const btnFilterToggle = document.getElementById('btnFilterToggle');
    const filterPanel = document.getElementById('filterPanel');
    const btnSortToggle = document.getElementById('btnSortToggle');
    const sortPanel = document.getElementById('sortPanel');

    if (btnFilterToggle && filterPanel) {
        btnFilterToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isShowing = filterPanel.style.display === 'block';
            filterPanel.style.display = isShowing ? 'none' : 'block';
            sortPanel.style.display = 'none'; // Ẩn panel sắp xếp nếu đang mở
        });
    }

    if (btnSortToggle && sortPanel) {
        btnSortToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isShowing = sortPanel.style.display === 'block';
            sortPanel.style.display = isShowing ? 'none' : 'block';
            filterPanel.style.display = 'none'; // Ẩn panel bộ lọc nếu đang mở
        });
    }

    // Đóng panel khi click ra ngoài
    document.addEventListener('click', function(e) {
        if (filterPanel && !filterPanel.contains(e.target) && e.target !== btnFilterToggle) {
            filterPanel.style.display = 'none';
        }
        if (sortPanel && !sortPanel.contains(e.target) && e.target !== btnSortToggle) {
            sortPanel.style.display = 'none';
        }
    });

</script>
@endsection