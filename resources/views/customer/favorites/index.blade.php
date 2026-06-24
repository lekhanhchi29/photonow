@extends('page')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/photographer.css')}}">
<style>
    .empty-state {
        text-align: center;
        padding: 100px 0;
        color: #666;
    }
    .empty-state img {
        width: 150px;
        opacity: 0.5;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<main class="container" style="min-height: 70vh; padding-top: 50px; padding-bottom: 50px;">
    <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 40px;">Nhiếp ảnh gia yêu thích</h1>

    @if(count($photographers) > 0)
    <div class="photographer-grid" id="mainGrid">
        @foreach($photographers as $photographer)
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
                    <img src="{{ $photographer->user->avatar ? asset('storage/' . $photographer->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($photographer->user->name) . '&background=random' }}" class="avatar" alt="Avatar">
                    <div>
                        <div class="user-name"
                            data-photographer="{{ json_encode(array_merge($photographer->toArray(), ['name' => $photographer->user->name, 'avatar' => $photographer->user->avatar, 'category_names' => $photographer->categories->pluck('name')->implode(', ')])) }}"
                            onclick="openProfileFromData(this)">
                            {{ $photographer->user->name }}
                        </div>
                        <div class="badge">{{ $photographer->location->name ?? 'Chưa cập nhật' }}</div>
                    </div>
                </div>
                <div class="user-quote">
                    {{ $photographer->categories->pluck('name')->implode(', ') }}
                </div>
                <div class="card-footer">
                    <span data-id="{{ $photographer->id }}" onclick="toggleFavorite(this.dataset.id, this)" style="cursor:pointer; color: #ff4d4f;">
                        <i class="fas fa-heart"></i> Đã yêu thích
                    </span>
                    <a href="javascript:void(0)"
                        data-photographer="{{ json_encode(array_merge($photographer->toArray(), ['name' => $photographer->user->name, 'avatar' => $photographer->user->avatar, 'category_names' => $photographer->categories->pluck('name')->implode(', ')])) }}"
                        onclick="openProfileFromData(this)">
                        Xem & Đặt lịch →
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty">
        <p>Không có nhiếp ảnh gia phù hợp</p>
    </div>
    @endif
</main>

<!-- Modal Profile copy from photographers.blade.php -->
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
                    <h2 id="pName">Tên</h2>
                    <div class="badge" id="pBadge">Địa điểm</div>
                </div>
                <div class="p-actions">
                    <button class="btn-outline" id="pFavoriteBtn" onclick="toggleFavoriteFromModal()"><i class="fas fa-heart" style="color: #ff4d4f;"></i> Đã yêu thích</button>
                    <a href="#" id="pBookingBtn" class="btn-primary" style="text-decoration:none;">Đặt lịch ngay</a>
                </div>
            </div>

            <!-- Thông tin giới thiệu -->
            <div class="p-section">
                <h4><i class="fas fa-info-circle"></i> Giới thiệu</h4>
                <p id="pAbout" style="line-height: 1.6; color: var(--text-light); white-space: pre-line;"></p>
            </div>

            <!-- Kinh nghiệm -->
            <div class="p-section">
                <h4><i class="fas fa-briefcase"></i> Kinh nghiệm</h4>
                <p id="pExp" style="color: var(--text-light); white-space: pre-line;"></p>
            </div>

            <!-- Thiết bị sử dụng -->
            <div class="p-section">
                <h4><i class="fas fa-camera"></i> Thiết bị</h4>
                <p id="pDevices" style="color: var(--text-light); white-space: pre-line;"></p>
            </div>

            <!-- Thể loại chụp -->
            <div class="p-section">
                <h4><i class="fas fa-layer-group"></i> Thể loại</h4>
                <div class="tag-list" id="pCategories">
                </div>
            </div>

            <!-- Lưới ảnh các sản phẩm thực tế -->
            <div class="p-section">
                <h4><i class="fas fa-images"></i> Sản phẩm đã thực hiện</h4>
                <div class="p-portfolio" id="pPortfolio">
                </div>
                <p id="pPortfolioEmpty" style="display:none; color: var(--text-light); margin-top: 10px;">Nhiếp ảnh gia này chưa đăng tải sản phẩm nào.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    // Logic điều khiển chuyển ảnh trong từng thẻ (Card)
    document.querySelectorAll('.card').forEach(card => {
        const track = card.querySelector('.card-slider-track');
        const next = card.querySelector('.next');
        const prev = card.querySelector('.prev');
        if(!next || !prev) return;
        let idx = 0;
        const limit = track.querySelectorAll('img').length - 1;
        if(limit <= 0) {
            next.style.display = 'none';
            prev.style.display = 'none';
            return;
        }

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
    let currentPhotographerId = null;

    function openProfileFromData(element) {
        const photographer = JSON.parse(element.getAttribute('data-photographer'));
        currentPhotographerId = photographer.id;

        document.getElementById('pName').innerText = photographer.name;
        document.getElementById('pBadge').innerText = photographer.location_name || (photographer.location ? photographer.location.name : 'Chưa cập nhật');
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

        if (photographer.avatar) {
            document.getElementById('pAvatar').src = photographer.avatar.startsWith('http') ? photographer.avatar : '/storage/' + photographer.avatar;
        } else {
            document.getElementById('pAvatar').src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(photographer.name) + '&background=random&size=200';
        }

        if (photographer.cover_photo) {
            const coverImg = document.querySelector('.profile-hero img');
            if (coverImg) coverImg.src = photographer.cover_photo.startsWith('http') ? photographer.cover_photo : '/storage/' + photographer.cover_photo;
        } else {
            const coverImg = document.querySelector('.profile-hero img');
            if (coverImg) coverImg.src = 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1920&auto=format&fit=crop';
        }

        const pCategories = document.getElementById('pCategories');
        pCategories.innerHTML = '';
        if (photographer.category_names) {
            const cats = photographer.category_names.split(',');
            cats.forEach(c => {
                const span = document.createElement('span');
                span.className = 'tag';
                span.innerText = c.trim();
                pCategories.appendChild(span);
            });
        }

        const pPortfolio = document.getElementById('pPortfolio');
        pPortfolio.innerHTML = '';
        const pPortfolioEmpty = document.getElementById('pPortfolioEmpty');

        if (photographer.portfolios && photographer.portfolios.length > 0) {
            pPortfolio.style.display = 'grid';
            pPortfolioEmpty.style.display = 'none';
            photographer.portfolios.forEach(p => {
                const img = document.createElement('img');
                img.src = p.image.startsWith('http') ? p.image : '/storage/' + p.image;
                pPortfolio.appendChild(img);
            });
        } else {
            pPortfolio.style.display = 'none';
            pPortfolioEmpty.style.display = 'block';
        }

        // Cập nhật link đặt lịch
        document.getElementById('pBookingBtn').href = '/booking/' + photographer.id;

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    closeBtn.onclick = closeModal;
    modal.onclick = (e) => {
        if (e.target === modal) closeModal();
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
                if (data.message.includes('đăng nhập')) {
                    window.location.href = '/login';
                } else {
                    alert(data.message);
                }
                return;
            }
            if (!data.is_favorited) {
                // Remove card from DOM
                btnElement.closest('.card').remove();
                if (document.querySelectorAll('.card').length === 0) {
                    window.location.reload(); // Reload to show empty state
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
                if (data.message.includes('đăng nhập')) {
                    window.location.href = '/login';
                }
                return;
            }
            window.location.reload();
        });
    }
</script>
@endsection
