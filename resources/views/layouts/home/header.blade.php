<header class="main-header">
    <div class="header-content">
        <a href="{{ url('/') }}" class="logo">
            <div class="brand-logo">
                <img src="{{ asset('images/logo_nt.png') }}" alt="Logo photonow" class="logo-img">
            </div>
            <span class="logo-text">photonow</span>
        </a>
        <nav class="main-nav">
            <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Trang Chủ</a>
            <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{ url('about')}}">Về Photonow</a>
            @if(Auth::check() && Auth::user()->role == 2)
            <a href="{{ route('photographer.profile.index') }}" class="{{ Request::is('photographer*') ? 'active' : '' }}">Nhiếp Ảnh Gia</a>
            <a href="{{ route('photographer.booking.requests') }}" class="{{ Request::is('photographer/booking*') ? 'active' : '' }}">Danh sách buổi chụp</a>
            @else
            <a href="{{ url('photographers') }}" class="{{ Request::is('photographers*') ? 'active' : '' }}">Nhiếp Ảnh Gia</a>
            <a href="{{ url('booking') }}" class="{{ Request::is('booking*') ? 'active' : '' }}">Đặt Lịch</a>
            @endif
            <div class="dropdown-event-container">
                <a href="{{ url('events/tet-introduce')}}" id="eventDropdownBtn" class="dropdown-toggle-link {{ Request::is('events*') ? 'active' : '' }}">Sự Kiện <i class="fas fa-chevron-down" style="font-size: 10px; margin-left: 5px;"></i></a>
                <div class="dropdown-event-menu" id="eventDropdownMenu">
                    <a href="{{ url('events/tet-introduce')}}" class="{{ Request::is('events/tet-introduce') ? 'active' : '' }}">Tết ơi Tết à</a>
                    <a href="{{ url('events/hanoi-introduce')}}" class="{{ Request::is('events/hanoi-introduce') ? 'active' : '' }}">Hanoi In Focus</a>
                </div>
            </div>
        </nav>
        @guest
        <a href="{{ url('login')}}" class="btn-primary" style="text-decoration: none;">Đăng nhập/Đăng ký</a>
        @endguest

        @auth
        <div class="header-actions">
            <div class="icon-item notification position-relative" id="notification-btn" style="cursor: pointer;">
                <i class="fa-regular fa-bell"></i>
                <span class="badge bg-danger" id="notification-badge" style="display: none;">0</span>
                
                <!-- Notification Dropdown -->
                <div class="dropdown-menu-custom hidden" id="notification-dropdown" style="position: absolute; right: -10px; top: 40px; width: 320px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px; z-index: 1000;">
                    <div style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; display: flex; justify-content: space-between;">
                        <span>Thông báo</span>
                    </div>
                    <div id="notification-list" style="max-height: 350px; overflow-y: auto;">
                        <div style="padding: 20px; text-align: center; color: #888;">
                            <img src="{{ asset('images/logo_nt.png') }}" style="width: 50px; opacity: 0.5; margin-bottom: 10px;">
                            <p>Không có thông báo nào</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="icon-item position-relative" style="cursor: pointer;">
                <a href="{{ route('messages.index') }}" style="color: inherit; text-decoration: none;">
                    <i class="fa-regular fa-comment-dots"></i>
                    <span class="badge bg-danger" id="message-badge" style="display: none; position: absolute; top: -5px; right: -5px; font-size: 0.6rem; padding: 0.25em 0.4em; border-radius: 50%;">0</span>
                </a>
            </div>
            <div class="menu-container">
                <button id="menu-button" class="menu-avatar-btn">
                    <div class="user-avatar-small">
                        @php
                        $fallbackMiniAvatar = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'U') . '&background=4f46e5&color=fff&size=100';
                        $miniAvatarSrc = Auth::user()->avatar ? (str_starts_with(Auth::user()->avatar, 'http') ? Auth::user()->avatar : asset('storage/' . Auth::user()->avatar)) : $fallbackMiniAvatar;
                        @endphp
                        <img src="{{ $miniAvatarSrc }}" alt="User" onerror="this.onerror=null;this.src='{{ $fallbackMiniAvatar }}';">
                    </div>
                </button>

                <div id="menu-content" class="menu-content hidden">
                    @if(Auth::user()->role == 2)
                    <a href="{{ route('photographer.profile.index') }}"><i class="fa-regular fa-user"></i> Trang cá nhân</a>
                    <a href="{{ route('photographer.profile.list_of_shoots') }}"><i class="fa-solid fa-list-check"></i>Buổi chụp đã nhận</a>
                    @else
                    <a href="{{ route('customer.profile.index') }}"><i class="fa-regular fa-user"></i> Trang cá nhân</a>
                    <a href="{{ route('customer.booking.index') }}"><i class="fa-solid fa-list-check"></i> Buổi chụp của tôi</a>
                    <a href="{{ route('customer.favorites.index') }}"><i class="fa-regular fa-heart"></i> Nhiếp ảnh gia yêu thích</a>
                    @endif
                    <a href="#"><i class="fa-regular fa-circle-question"></i> Câu hỏi thường gặp</a>
                    <hr>
                    <a href="{{ url('logout') }}" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                </div>
            </div>
        </div>
        @endauth
    </div>
</header>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const notifBtn = document.getElementById('notification-btn');
    const notifDropdown = document.getElementById('notification-dropdown');
    const notifList = document.getElementById('notification-list');
    const notifBadge = document.getElementById('notification-badge');
    const msgBadge = document.getElementById('message-badge');

    if (notifBtn) {
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
            if (!notifDropdown.classList.contains('hidden')) {
                fetchNotifications();
            }
        });

        document.addEventListener('click', function(e) {
            if (!notifBtn.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    function fetchUnreadCount() {
        fetch("{{ route('notifications.unread_count') }}")
            .then(res => res.json())
            .then(data => {
                if (data.count > 0) {
                    notifBadge.style.display = 'inline-block';
                    notifBadge.innerText = data.count;
                } else {
                    notifBadge.style.display = 'none';
                }
            });
            
        // Fetch messages unread count
        fetch("{{ route('messages.unread_count') }}")
            .then(res => res.json())
            .then(data => {
                if (data.count > 0) {
                    if(msgBadge) {
                        msgBadge.style.display = 'inline-block';
                        msgBadge.innerText = data.count;
                    }
                } else {
                    if(msgBadge) msgBadge.style.display = 'none';
                }
            });
    }

    function timeAgo(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        const seconds = Math.floor((new Date() - date) / 1000);
        
        let interval = seconds / 31536000;
        if (interval >= 1) return Math.floor(interval) + " năm trước";
        interval = seconds / 2592000;
        if (interval >= 1) return Math.floor(interval) + " tháng trước";
        interval = seconds / 86400;
        if (interval >= 1) return Math.floor(interval) + " ngày trước";
        interval = seconds / 3600;
        if (interval >= 1) return Math.floor(interval) + " giờ trước";
        interval = seconds / 60;
        if (interval >= 1) return Math.floor(interval) + " phút trước";
        return "Vừa xong";
    }

    function fetchNotifications() {
        fetch("{{ route('notifications.index') }}")
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    notifList.innerHTML = `
                        <div style="padding: 20px; text-align: center; color: #888;">
                            <img src="{{ asset('images/logo_nt.png') }}" style="width: 50px; opacity: 0.5; margin-bottom: 10px;">
                            <p>Không có thông báo nào</p>
                        </div>`;
                    return;
                }

                notifList.innerHTML = '';
                data.forEach(notif => {
                    const isUnread = notif.read_at === null;
                    const item = document.createElement('div');
                    item.style.cssText = `padding: 12px 15px; border-bottom: 1px solid #eee; cursor: pointer; background: ${isUnread ? '#fff5f0' : '#fff'}`;
                    item.innerHTML = `
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                            <div style="font-weight: bold; font-size: 0.9rem; color: #333;">${notif.data.title}</div>
                            <div style="font-size: 0.7rem; color: #999; white-space: nowrap; margin-left: 10px;">${timeAgo(notif.created_at)}</div>
                        </div>
                        <div style="font-size: 0.85rem; color: #666;">${notif.data.message}</div>
                    `;
                    
                    if (isUnread) {
                        item.addEventListener('click', () => {
                            fetch(`/notifications/${notif.id}/read`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                }
                            }).then(() => {
                                fetchUnreadCount();
                                fetchNotifications();
                                if(notif.data.link) {
                                    window.location.href = notif.data.link;
                                }
                            });
                        });
                    } else {
                        item.addEventListener('click', () => {
                            if(notif.data.link) {
                                window.location.href = notif.data.link;
                            }
                        });
                    }
                    notifList.appendChild(item);
                });
            });
    }

    // Initial fetch
    fetchUnreadCount();
    // Poll every 10 seconds
    setInterval(fetchUnreadCount, 10000);
});
</script>
@endauth