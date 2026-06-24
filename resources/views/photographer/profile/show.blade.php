@extends('photographer')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/main.css')}}">
@endpush
@section('content')
<div class="container">
    @if(Auth::user()->photographer && Auth::user()->photographer->status != 2)
    <div class="alert-banner" style="background-color: #ffe4e6; color: #d32f2f; padding: 12px 20px; border-radius: 8px; margin: 20px 0; display: flex; justify-content: space-between; align-items: center; font-size: 14px;">
        <div class="alert-content">
            <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px;"></i>
            @if(Auth::user()->photographer->status == 1)
            <span>Yêu cầu trở thành Nhiếp ảnh gia của bạn đang chờ phê duyệt. Vui lòng cập nhật đủ thông tin hồ sơ để được duyệt sớm nhất!</span>
            @elseif(Auth::user()->photographer->status == 4)
            <span>Yêu cầu trở thành Nhiếp ảnh gia của bạn đã bị từ chối. Vui lòng liên hệ quản trị viên.</span>
            @elseif(Auth::user()->photographer->status == 3)
            <span>Tài khoản Nhiếp ảnh gia của bạn đang tạm nghỉ.</span>
            @else
            <span>Tài khoản Nhiếp ảnh gia của bạn chưa được kích hoạt.</span>
            @endif
        </div>
        <button class="close-alert" onclick="this.parentElement.style.display='none';" style="background: none; border: none; color: #d32f2f; cursor: pointer; font-size: 18px;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    @endif
    <section class="profile-header">
        <div class="banner">
            @php
            $fallbackCover = 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1920&auto=format&fit=crop';
            $coverSrc = $photographer->cover_photo ? asset('storage/' . $photographer->cover_photo) : $fallbackCover;
            @endphp
            <img src="{{ $coverSrc }}" alt="Banner" id="banner-img" onerror="this.onerror=null;this.src='{{ $fallbackCover }}';">

            <form id="cover-form" action="{{ route('photographer.profile.upload_cover') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="cover_photo" id="cover-input" accept="image/*" style="display: none;">

                <label for="cover-input" class="btn-edit-banner">
                    <i class="fa-solid fa-camera"></i> Đổi ảnh bìa
                </label>
            </form>
        </div>

        <div class="profile-info-wrapper">
            <div class="avatar-container">
                @php
                $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'P') . '&background=4f46e5&color=fff&size=200';
                $avatarSrc = Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : $fallbackAvatar;
                @endphp
                <img src="{{ $avatarSrc }}" alt="Avatar" class="avatar" id="avatar-preview" onerror="this.onerror=null;this.src='{{ $fallbackAvatar }}';">

                <form id="avatar-form" action="{{ route('photographer.profile.upload_avatar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="avatar" id="avatar-input" accept="image/*" style="display: none;">

                    <label for="avatar-input" class="camera-icon" style="cursor: pointer; margin: 0;">
                        <i class="fa-solid fa-camera"></i>
                    </label>
                </form>
            </div>

            <div class="basic-info">
                <h1 class="name">{{ $photographer->user->name ?? 'Chưa cập nhật tên' }}</h1>
                <p class="exp">
                    @if($photographer->exp_years)
                        <i class="fa-solid fa-briefcase"></i> Kinh nghiệm: {{ $photographer->exp_years }} năm
                    @else
                        Chưa cập nhật kinh nghiệm
                    @endif
                </p>
                <p class="location"><i class="fa-solid fa-location-dot"></i> {{ $photographer->location->name ?? 'Chưa cập nhật khu vực' }}</p>
            </div>
        </div>
    </section>

    <main class="profile-content">
        <aside class="profile-sidebar">
            <div class="card info-card">
                <h3><i class="fa-solid fa-quote-left"></i> Giới thiệu</h3>
                <p class="{{ $photographer->bio ? '' : 'empty-text' }}" style="white-space: pre-line;">{{ $photographer->bio ?? 'Chưa có thông tin giới thiệu.' }}</p>
            </div>

            <div class="card device-card">
                <h3><i class="fa-solid fa-camera-retro"></i> Thiết bị</h3>
                <p>{{ $photographer->devices ?? 'Chưa cập nhật thiết bị' }}</p>
            </div>

            <div class="action-icons">
                <button title="cập nhật thông tin" id="btn-open-update-info"><i class="fa-solid fa-pen"></i></button>
                <button title="đổi mật khẩu" id="btn-open-change-password"><i class="fa-solid fa-key"></i></button>
                <button title="xóa tài khoản"><i class="fa-solid fa-user-plus"></i></button>
            </div>
        </aside>

        <section class="main-display">
            <div class="tabs">
                <button class="tab-item active"><i class="fa-solid fa-image"></i> Ảnh đã chụp</button>
                <button class="tab-item"><i class="fa-solid fa-star"></i> Đánh giá</button>
            </div>

            <div class="portfolio-container">
                @if(session('success'))
                <div class="alert alert-success" style="padding: 12px; border-radius: 8px; margin-bottom: 15px; background: #d1e7dd; color: #0f5132;">
                    <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger" style="padding: 12px; border-radius: 8px; margin-bottom: 15px; background: #f8d7da; color: #842029;">
                    <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger" style="padding: 12px; border-radius: 8px; margin-bottom: 15px; background: #f8d7da; color: #842029;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- FORM 1: TẢI ẢNH LÊN (ẨN) -->
                <form id="portfolio-form" action="{{ route('photographer.portfolio.upload') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                    @csrf
                    <input type="file" name="portfolio_images[]" id="portfolio-input" multiple accept="image/*">
                </form>

                <!-- FORM 2: XÓA ẢNH HÀNG LOẠT -->
                <form id="bulk-delete-form" action="{{ route('photographer.portfolio.delete_multiple') }}" method="POST">
                    @csrf

                    @if(count($portfolios) > 0)
                    <!-- Giao diện khi ĐÃ CÓ ảnh -->
                    <div class="portfolio-toolbar">
                        <button type="button" id="btn-add-portfolio" class="btn-portfolio"><i class="fa-solid fa-plus"></i> Thêm ảnh</button>
                        <button type="button" id="btn-delete-portfolio" class="btn-portfolio"><i class="fa-solid fa-trash-can"></i> Xoá ảnh</button>
                        <button type="button" id="btn-sort-portfolio" class="btn-portfolio"><i class="fa-solid fa-sliders"></i> Sắp xếp</button>
                    </div>

                    <!-- Thanh công cụ xóa hàng loạt (Ẩn mặc định) -->
                    <div id="bulk-delete-toolbar" style="display: none; margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 16px;">
                                <input type="checkbox" id="select-all-portfolio" style="width: 20px; height: 20px; accent-color: var(--primary-color); cursor: pointer;"> Chọn tất cả
                            </label>
                            <span id="bulk-delete-count" style="font-size: 16px;">0/{{ count($portfolios) }}</span>
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <button type="button" id="btn-cancel-delete" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; background: white; font-weight: bold; font-size: 15px; cursor: pointer; transition: 0.2s;">Hủy</button>
                            <button type="submit" id="btn-confirm-delete" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid var(--primary-color); background: white; color: var(--primary-color); font-weight: bold; font-size: 15px; cursor: pointer; transition: 0.2s;" disabled>Xoá ảnh đã chọn</button>
                        </div>
                    </div>

                    <!-- Thanh công cụ sắp xếp ảnh (Ẩn mặc định) -->
                    <div id="sort-toolbar" style="display: none; margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <span style="font-size: 16px; font-weight: 500; color: #666;"><i class="fa-solid fa-arrows-up-down-left-right"></i> Kéo thả ảnh để thay đổi thứ tự</span>
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <button type="button" id="btn-cancel-sort" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; background: white; font-weight: bold; font-size: 15px; cursor: pointer; transition: 0.2s;">Hủy</button>
                            <button type="button" id="btn-confirm-sort" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid var(--primary-color); background: var(--primary-color); color: white; font-weight: bold; font-size: 15px; cursor: pointer; transition: 0.2s;">Lưu thứ tự</button>
                        </div>
                    </div>

                    <div class="alert-info">
                        <i class="fa-solid fa-circle-info"></i>
                        <span><strong>Lưu ý:</strong> Ảnh trong Bộ sưu tập phải do chính bạn chụp. Không đăng ảnh khách hàng khi chưa được sự cho phép. Xem thêm <strong>Quy chuẩn NAG Photonow</strong></span>
                    </div>

                    <div class="portfolio-grid">
                        @foreach($portfolios as $item)
                        <div class="portfolio-item" style="position: relative;">
                            <a href="{{ asset('storage/' . $item->image) }}" target="_blank" style="display: block; width: 100%; height: 100%;">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Portfolio">
                            </a>
                            <!-- Checkbox xóa ảnh -->
                            <input type="checkbox" name="image_ids[]" value="{{ $item->id }}" class="portfolio-checkbox" style="display: none; position: absolute; top: 10px; right: 10px; width: 22px; height: 22px; cursor: pointer; accent-color: var(--primary-color); z-index: 10;">
                        </div>
                        @endforeach
                    </div>
                    @else
                    <!-- Giao diện khi CHƯA CÓ ảnh -->
                    <div class="alert-info">
                        <i class="fa-solid fa-circle-info"></i>
                        <span><strong>Lưu ý:</strong> Ảnh trong Bộ sưu tập phải do chính bạn chụp. Không đăng ảnh khách hàng khi chưa được sự cho phép. Xem thêm <strong>Quy chuẩn NAG Photonow</strong></span>
                    </div>

                    <div class="alert-warning">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Bộ sưu tập cần có ít nhất 10 ảnh.</span>
                    </div>

                    <div class="upload-area">
                        <label for="portfolio-input" class="upload-box" style="cursor: pointer; display: block; width: 100%; height: 100%;">
                            <i class="fa-regular fa-image" style="font-size: 32px; color: #a0aec0; margin-bottom: 10px;"></i>
                            <p style="color: #718096;">Kéo file vào đây<br>hoặc nhấn vào đây để tải lên</p>
                        </label>
                    </div>
                    @endif
                </form>
            </div>

            <!-- TAB 2: ĐÁNH GIÁ -->
            <div class="ratings-container" style="display: none;">
                @if(isset($ratings) && $ratings->count() > 0)
                @foreach($ratings as $rating)
                <div class="card mb-3" style="border: 1px solid #eee; border-radius: 12px; padding: 15px; margin-bottom: 15px; background: white;">
                    <div class="d-flex align-items-center mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="{{ $rating->user && $rating->user->avatar ? asset('storage/'.$rating->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($rating->user->name ?? 'K') . '&background=4f46e5&color=fff&size=100' }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            <strong>{{ $rating->user->name ?? 'Khách hàng' }}</strong>
                        </div>
                        <div style="color: #ff7b00;">
                            @for($i = 0; $i < 5; $i++)
                                @if($i < $rating->rating)
                                <i class="fa-solid fa-star"></i>
                                @else
                                <i class="fa-regular fa-star"></i>
                                @endif
                                @endfor
                        </div>
                    </div>
                    <p style="margin: 0; color: #555;">{{ $rating->comment ?: 'Không có nhận xét.' }}</p>
                    <small style="color: #999;">{{ $rating->created_at->format('d/m/Y H:i') }}</small>
                </div>
                @endforeach
                <!-- Nếu có phân trang -->
                @if(method_exists($ratings, 'links'))
                {{ $ratings->links('pagination::bootstrap-4') }}
                @endif
                @else
                <div class="text-center p-5" style="text-align: center; padding: 40px; color: #999;">
                    <i class="fa-solid fa-star" style="font-size: 40px; color: #ddd; margin-bottom: 10px;"></i>
                    <p>Chưa có đánh giá nào.</p>
                </div>
                @endif
            </div>
        </section>
    </main>
</div>

<!-- Modal Cập nhật thông tin -->
<div class="modal-overlay" id="update-info-modal">
    <div class="modal-content" style="max-width: 800px; padding: 30px;">
        <button class="close-modal" id="btn-close-update-info"><i class="fa-solid fa-xmark"></i></button>
        <h2 style="margin-top: 0; font-size: 24px; font-weight: bold; margin-bottom: 20px;">Cập nhật thông tin</h2>

        <h4 style="color: var(--primary-color); margin-bottom: 20px;"><i class="fa-solid fa-camera-retro"></i> Profile Nhiếp ảnh gia</h4>

        <form action="{{ route('photographer.profile.update_info') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Tên hiển thị trên Photonow <span style="color: red;">*</span></label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: #f4f6f8;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Số năm kinh nghiệm <span style="color: red;">*</span></label>
                    <select name="exp_years" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: #f4f6f8;">
                        <option value="1" {{ $photographer->exp_years == 1 ? 'selected' : '' }}>Dưới 1 năm</option>
                        <option value="2" {{ $photographer->exp_years == 2 ? 'selected' : '' }}>Từ 1-3 năm</option>
                        <option value="3" {{ $photographer->exp_years == 3 ? 'selected' : '' }}>Trên 3 năm</option>
                        <option value="4" {{ $photographer->exp_years == 4 ? 'selected' : '' }}>Trên 5 năm</option>
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Địa điểm làm việc <small style="color: #999; font-weight: normal;">(đã cập nhật theo địa giới hành chính mới)</small> <span style="color: red;">*</span></label>
                <select name="location_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: #f4f6f8;">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ $photographer->location_id == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Thể loại chụp <span style="color: red;">*</span></label>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-top: 10px;">
                    @php $selectedCategories = $photographer->categories->pluck('id')->toArray(); @endphp
                    @foreach($categories as $cat)
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCategories) ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                            {{ $cat->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Mô hình làm việc <span style="color: red;">*</span></label>
                <div style="display: flex; gap: 30px; margin-top: 10px;">
                    <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                        <input type="radio" name="woking_model" value="1" {{ $photographer->woking_model == 1 ? 'checked' : '' }} required style="width: 18px; height: 18px; cursor: pointer;"> Cá nhân
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                        <input type="radio" name="woking_model" value="2" {{ $photographer->woking_model == 2 ? 'checked' : '' }} required style="width: 18px; height: 18px; cursor: pointer;"> Có Ekip
                    </label>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Thiết bị chụp hình đang sử dụng <span style="color: red;">*</span></label>
                <input type="text" name="devices" value="{{ $photographer->devices }}" required placeholder="Ví dụ: Canon EOS R10 body" style="width: 100%; padding: 15px 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: #f4f6f8; font-size: 16px;">
                <small style="color: #999; display: block; margin-top: 5px;"><i class="fa-solid fa-circle-info"></i> Loại thiết bị và thông số (ví dụ: Sony A7S3 + Lens sigma 24-70A)</small>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Kinh nghiệm liên quan đến nhiếp ảnh</label>
                <textarea name="new_field" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: #f4f6f8;">{{ $photographer->new_field }}</textarea>
                <small style="color: #999; display: block; margin-top: 5px;"><i class="fa-solid fa-circle-info"></i> Ví dụ: Tốt nghiệp Đại học liên quan đến Nhiếp ảnh, đã từng chụp những project/sản phẩm nào v...v...)</small>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Giới thiệu về bạn <span style="color: red;">*</span></label>
                <textarea name="bio" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: #f4f6f8;">{{ $photographer->bio }}</textarea>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <h4 style="color: var(--primary-color); margin-bottom: 20px;"><i class="fa-regular fa-user"></i> Thông tin cá nhân</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Cột trái -->
                <div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Email <span style="color: red;">*</span></label>
                        <input type="email" value="{{ Auth::user()->email }}" readonly style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; background: #f5f5f5; outline: none;">
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Giới tính <span style="color: red;">*</span></label>
                        <div style="display: flex; gap: 15px; margin-top: 10px;">
                            <label><input type="radio" name="gender" value="1" {{ $photographer->gender == 1 ? 'checked' : '' }}> Nam</label>
                            <label><input type="radio" name="gender" value="2" {{ $photographer->gender == 2 ? 'checked' : '' }}> Nữ</label>
                            <label><input type="radio" name="gender" value="3" {{ $photographer->gender == 3 ? 'checked' : '' }}> Khác</label>
                        </div>
                    </div>
                </div>

                <!-- Cột phải -->
                <div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Ngày sinh <span style="color: red;">*</span></label>
                        <input type="date" name="date" value="{{ Auth::user()->date }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Số điện thoại <span style="color: red;">*</span></label>
                        <input type="text" name="phone" value="{{ Auth::user()->phone }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Địa chỉ thường trú <span style="color: red;">*</span></label>
                        <input type="text" name="address" value="{{ $photographer->address }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Link Profile <span style="color: red;">*</span></label>
                <input type="url" name="link_profile" value="{{ $photographer->link_profile }}" required placeholder="Facebook/ Instagram/ Link Portfolio..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                <small style="color: #666; display: block; margin-top: 5px;"><i class="fa-solid fa-circle-info"></i> Link cập nhật những bộ ảnh bạn đã chụp để Photonow kiểm tra tính xác thực.</small>
            </div>


            <h4 style="margin-top: 25px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Thông tin nhận thanh toán</h4>
            
            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Ngân Hàng <span style="color: red;">*</span></label>
                    <input type="text" name="bank_name" value="{{ $photographer->bank_name }}" placeholder="VD: Vietcombank, Techcombank..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Số Tài Khoản <span style="color: red;">*</span></label>
                    <input type="text" name="account_number" value="{{ $photographer->account_number }}" placeholder="Nhập số tài khoản..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Tên Chủ Tài Khoản <span style="color: red;">*</span></label>
                <input type="text" name="account_name" value="{{ $photographer->account_name }}" placeholder="NGUYEN VAN A" required style="width: 100%; text-transform: uppercase; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
                <small style="color: #666; display: block; margin-top: 5px;"><i class="fa-solid fa-circle-info"></i> Photonow sẽ chuyển phần tiền thanh toán của khách hàng vào tài khoản này của bạn.</small>
            </div>



            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">CCCD (Tùy chọn tải lên lại nếu cần)</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div style="border: 2px dashed #ddd; border-radius: 12px; padding: 20px; text-align: center; position: relative;">
                        @if($photographer->cccd_front)
                        <p style="color: green; margin-bottom: 10px;"><i class="fa-solid fa-check"></i> Đã tải lên</p>
                        @else
                        <i class="fa-regular fa-id-card" style="font-size: 40px; color: #ddd; margin-bottom: 10px;"></i>
                        @endif
                        <p style="margin-bottom: 10px; font-weight: 500;">Mặt trước</p>
                        <input type="file" name="cccd_front" accept="image/*" style="width: 100%;">
                    </div>
                    <div style="border: 2px dashed #ddd; border-radius: 12px; padding: 20px; text-align: center; position: relative;">
                        @if($photographer->cccd_back)
                        <p style="color: green; margin-bottom: 10px;"><i class="fa-solid fa-check"></i> Đã tải lên</p>
                        @else
                        <i class="fa-regular fa-id-card" style="font-size: 40px; color: #ddd; margin-bottom: 10px;"></i>
                        @endif
                        <p style="margin-bottom: 10px; font-weight: 500;">Mặt sau</p>
                        <input type="file" name="cccd_back" accept="image/*" style="width: 100%;">
                    </div>
                </div>
                <small style="color: #666; display: block; margin-top: 10px;">- Lưu ý: Sử dụng cùng 1 loại giấy tờ để chụp ảnh mặt trước và mặt sau.</small>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <button type="button" id="btn-cancel-update-info" style="flex: 1; padding: 12px; border-radius: 8px; border: 2px solid var(--primary-color); background: white; color: var(--primary-color); font-weight: bold; font-size: 16px; cursor: pointer;">Hủy</button>
                <button type="submit" style="flex: 1; padding: 12px; border-radius: 8px; border: none; background: var(--primary-color); color: white; font-weight: bold; font-size: 16px; cursor: pointer;">Xác nhận</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Đổi mật khẩu -->
<div class="modal-overlay" id="change-password-modal">
    <div class="modal-content" style="max-width: 500px; padding: 30px;">
        <button class="close-modal" id="btn-close-change-password"><i class="fa-solid fa-xmark"></i></button>
        <h2 style="margin-top: 0; font-size: 24px; font-weight: bold; margin-bottom: 20px;">Đổi mật khẩu</h2>

        <form action="{{ route('photographer.profile.change_password') }}" method="POST">
            @csrf
            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Mật khẩu hiện tại <span style="color: red;">*</span></label>
                <input type="password" name="current_password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Mật khẩu mới <span style="color: red;">*</span></label>
                <input type="password" name="new_password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Xác nhận mật khẩu mới <span style="color: red;">*</span></label>
                <input type="password" name="new_password_confirmation" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="button" id="btn-cancel-change-password" style="flex: 1; padding: 12px; border-radius: 8px; border: 2px solid var(--primary-color); background: white; color: var(--primary-color); font-weight: bold; font-size: 16px; cursor: pointer;">Hủy</button>
                <button type="submit" style="flex: 1; padding: 12px; border-radius: 8px; border: none; background: var(--primary-color); color: white; font-weight: bold; font-size: 16px; cursor: pointer;">Xác nhận</button>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<!-- Thư viện kéo thả SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="{{ asset('js/photographer.js') }}"></script>
{{-- Khởi tạo $missingInfo --}}
@php
    $missingInfo = empty(Auth::user()->name) || empty(Auth::user()->date) || empty(Auth::user()->phone) || 
                   empty($photographer->gender) || empty($photographer->address) || empty($photographer->link_profile) || 
                   empty($photographer->exp_years) || empty($photographer->location_id) || empty($photographer->woking_model) || empty($photographer->devices) ||
                   empty($photographer->bank_name) || empty($photographer->account_number) || empty($photographer->account_name);
@endphp
<div id="profile-data" data-missing-info="{{ $missingInfo ? 'true' : 'false' }}" style="display: none;"></div>

@endpush