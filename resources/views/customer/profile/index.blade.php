@extends('page')

@push('styles')
<link href="{{ asset('css/profileCustomer.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container customer-profile-container">
    <section class="profile-header customer-profile-header">
        <div class="banner customer-banner">
            @php
            $coverSrc = $user->cover_photo ? asset('storage/' . $user->cover_photo) : '';
            @endphp
            @if($coverSrc)
            <img src="{{ $coverSrc }}" alt="Banner" id="banner-img" class="customer-banner-img">
            @else
            <!-- Default pattern or color is handled by background-color -->
            <div class="customer-banner-placeholder">
                <img src="{{ asset('images/logo_nt.png') }}" class="customer-banner-placeholder-img">
            </div>
            @endif

            <form id="cover-form" action="{{ route('customer.profile.upload_cover') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="cover_photo" id="cover-input" accept="image/*" style="display: none;">

                <label for="cover-input" class="customer-btn-edit-banner">
                    <i class="fa-solid fa-camera"></i> Đổi ảnh bìa
                </label>
            </form>
        </div>

        <div class="customer-main-content">
            <div class="customer-profile-wrapper">
                <div class="customer-avatar-container">
                    @php
                    $avatarSrc = asset('images/avt.png');
                    if ($user->avatar) {
                        $avatarSrc = str_starts_with($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar);
                    }
                    @endphp
                    <img src="{{ $avatarSrc }}" alt="Avatar" class="customer-avatar" id="avatar-preview">
                    <form id="avatar-form" action="{{ route('customer.profile.upload_avatar') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="avatar" id="avatar-input" accept="image/*" style="display: none;">

                        <label for="avatar-input" class="customer-btn-edit-avatar">
                            <i class="fa-solid fa-camera customer-icon-gray"></i>
                        </label>
                    </form>
                </div>

                <div class="customer-name">{{ $user->name ?? 'Người dùng' }}</div>

                <div class="customer-tabs">
                    <button class="customer-tab-item active" id="tab-info"><i class="fa-regular fa-user customer-tab-icon"></i> Thông tin cá nhân</button>
                    <button class="customer-tab-item" id="tab-account"><i class="fa-solid fa-gear customer-tab-icon"></i> Tài khoản</button>
                </div>

                <!-- TAB: THÔNG TIN CÁ NHÂN -->
                <div class="customer-info-grid" id="content-info">
                    @if(session('success'))
                    <div class="customer-alert-success">
                        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="customer-alert-danger">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="customer-alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                            <li><i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="info-row">
                        <span class="info-label">Họ và tên</span>
                        <span class="info-value">{{ $user->name }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Ngày sinh</span>
                        @php
                        $formattedDate = $user->date ? \Carbon\Carbon::parse($user->date)->locale('vi')->translatedFormat('l, d/m/Y') : 'Chưa cập nhật';
                        @endphp
                        <span class="info-value">{{ $formattedDate }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Số điện thoại</span>
                        <span class="info-value">{{ $user->phone ?? 'Chưa cập nhật' }}</span>
                    </div>

                    <button class="btn-update-info" id="btn-open-update-info"><i class="fa-solid fa-pen customer-tab-icon"></i> Cập nhật thông tin</button>
                </div>

                <!-- TAB: TÀI KHOẢN -->
                <div class="customer-account-grid" id="content-account" style="display: none; max-width: 600px; margin: 0 auto; width: 100%;">
                    <div class="customer-account-actions" style="display: flex; gap: 20px;">
                        <button class="customer-btn-outline customer-btn-outline-orange" id="btn-open-change-password">
                            <i class="fa-solid fa-key customer-tab-icon"></i> Đổi mật khẩu
                        </button>
                        <button class="customer-btn-outline customer-btn-outline-red" id="btn-open-delete-account">
                            <i class="fa-solid fa-user-xmark customer-tab-icon"></i> Xoá tài khoản
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Cập nhật thông tin -->
<div class="customer-modal-overlay" id="update-info-modal">
    <div class="customer-modal-content">
        <button class="customer-btn-close-modal" id="btn-close-update-info"><i class="fa-solid fa-xmark"></i></button>
        <h2 class="customer-modal-title">Cập nhật thông tin</h2>

        <form action="{{ route('customer.profile.update_info') }}" method="POST">
            @csrf
            <div class="customer-form-group">
                <label class="customer-form-label">Họ và tên <span class="customer-required-asterisk">*</span></label>
                <input type="text" name="name" value="{{ $user->name }}" required class="customer-form-input">
            </div>

            <div class="customer-form-group">
                <label class="customer-form-label">Số điện thoại</label>
                <input type="text" name="phone" value="{{ $user->phone }}" class="customer-form-input">
            </div>

            <div class="customer-form-group customer-form-group-large">
                <label class="customer-form-label">Ngày sinh</label>
                <input type="date" name="date" value="{{ $user->date }}" class="customer-form-input">
            </div>

            <div class="customer-form-actions">
                <button type="button" id="btn-cancel-update-info" class="customer-btn-cancel">Hủy</button>
                <button type="submit" class="customer-btn-submit">Xác nhận</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Đổi mật khẩu -->
<div class="customer-modal-overlay" id="change-password-modal">
    <div class="customer-modal-content">
        <button class="customer-btn-close-modal" id="btn-close-change-password"><i class="fa-solid fa-xmark"></i></button>
        <h2 class="customer-modal-title">Đổi mật khẩu</h2>

        <form action="{{ route('customer.profile.change_password') }}" method="POST">
            @csrf
            <div class="customer-form-group">
                <label class="customer-form-label">Mật khẩu hiện tại <span class="customer-required-asterisk">*</span></label>
                <input type="password" name="current_password" required class="customer-form-input">
            </div>

            <div class="customer-form-group">
                <label class="customer-form-label">Mật khẩu mới <span class="customer-required-asterisk">*</span></label>
                <input type="password" name="new_password" required class="customer-form-input">
            </div>

            <div class="customer-form-group customer-form-group-large">
                <label class="customer-form-label">Nhập lại mật khẩu mới <span class="customer-required-asterisk">*</span></label>
                <input type="password" name="new_password_confirmation" required class="customer-form-input">
            </div>

            <div class="customer-form-actions">
                <button type="button" id="btn-cancel-change-password" class="customer-btn-cancel">Hủy</button>
                <button type="submit" class="customer-btn-submit">Xác nhận</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Xóa tài khoản -->
<div class="customer-modal-overlay" id="delete-account-modal">
    <div class="customer-modal-content">
        <button class="customer-btn-close-modal" id="btn-close-delete-account"><i class="fa-solid fa-xmark"></i></button>
        <h2 class="customer-modal-title" style="color: #dc3545;">Xác nhận xóa tài khoản</h2>
        <p style="margin-bottom: 25px; color: #666;">Bạn có chắc chắn muốn xóa tài khoản này không? Hành động này không thể hoàn tác.</p>

        <form action="{{ route('customer.profile.delete_account') }}" method="POST">
            @csrf
            <div class="customer-form-actions">
                <button type="button" id="btn-cancel-delete-account" class="customer-btn-cancel customer-btn-cancel-secondary">Hủy</button>
                <button type="submit" class="customer-btn-submit customer-btn-submit-danger">Xác nhận xóa</button>
            </div>
        </form>
    </div>
</div>
<!-- Biến ẩn để truyền dữ liệu sang Javascript một cách sạch sẽ, không bị IDE báo lỗi -->
<div id="profile-flags" data-require-update="{{ (session('require_update') || empty($user->phone)) ? 'true' : 'false' }}" style="display: none;"></div>

@endsection

@push('scripts')
<script>
    // Update Info Modal
    const updateModal = document.getElementById('update-info-modal');
    document.getElementById('btn-open-update-info').addEventListener('click', () => updateModal.style.display = 'flex');
    document.getElementById('btn-close-update-info').addEventListener('click', () => updateModal.style.display = 'none');
    document.getElementById('btn-cancel-update-info').addEventListener('click', () => updateModal.style.display = 'none');

    // Change Password Modal
    const changePasswordModal = document.getElementById('change-password-modal');
    document.getElementById('btn-open-change-password').addEventListener('click', () => changePasswordModal.style.display = 'flex');
    document.getElementById('btn-close-change-password').addEventListener('click', () => changePasswordModal.style.display = 'none');
    document.getElementById('btn-cancel-change-password').addEventListener('click', () => changePasswordModal.style.display = 'none');

    // Delete Account Modal
    const deleteAccountModal = document.getElementById('delete-account-modal');
    document.getElementById('btn-open-delete-account').addEventListener('click', () => deleteAccountModal.style.display = 'flex');
    document.getElementById('btn-close-delete-account').addEventListener('click', () => deleteAccountModal.style.display = 'none');
    document.getElementById('btn-cancel-delete-account').addEventListener('click', () => deleteAccountModal.style.display = 'none');

    // Close Modals on outside click
    window.addEventListener('click', function(e) {
        if (e.target == updateModal) updateModal.style.display = 'none';
        if (e.target == changePasswordModal) changePasswordModal.style.display = 'none';
        if (e.target == deleteAccountModal) deleteAccountModal.style.display = 'none';
    });

    // Auto submit upload forms
    document.getElementById('cover-input').addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            document.getElementById('cover-form').submit();
        }
    });

    document.getElementById('avatar-input').addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            document.getElementById('avatar-form').submit();
        }
    });

    // Tab Switching
    const tabInfo = document.getElementById('tab-info');
    const tabAccount = document.getElementById('tab-account');
    const contentInfo = document.getElementById('content-info');
    const contentAccount = document.getElementById('content-account');

    tabInfo.addEventListener('click', function() {
        tabInfo.classList.add('active');
        tabAccount.classList.remove('active');
        contentInfo.style.display = 'block';
        contentAccount.style.display = 'none';
    });

    tabAccount.addEventListener('click', function() {
        tabAccount.classList.add('active');
        tabInfo.classList.remove('active');
        contentAccount.style.display = 'block';
        contentInfo.style.display = 'none';
    });

    // Tự động mở bảng Cập nhật thông tin nếu có cờ yêu cầu
    const flagsElement = document.getElementById('profile-flags');
    if (flagsElement && flagsElement.dataset.requireUpdate === 'true') {
        updateModal.style.display = 'flex';
    }
</script>
@endpush