@extends('admin')
@section('content')
<div class="row">
    <nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm min-vh-100">
        <div class="position-sticky pt-3">
            <h4 class="px-3 mb-4 text-primary fw-bold  text-center">Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard')}}">Tổng quan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/customers-management/index')}}">Quản lý khách hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/photographers-management/index')}}">Nhiếp ảnh gia</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/shotting/index')}}">Quản lý lịch chụp</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/paymen/index')}}">Quản lý thanh toán</a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="col-md-10 offset-md-2 px-md-4 py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Hồ sơ Nhiếp ảnh gia</h2>
            <div class="mt-2">
                {{-- @if($photographer->status == 1)
                    <span class="badge bg-warning text-dark">Chờ phê duyệt</span> --}}
                @if($photographer->status == 2)
                    <span class="badge bg-success">Đang hoạt động</span>
                @elseif($photographer->status == 3)
                    <span class="badge bg-success">Tạm nghỉ</span>
                @elseif($photographer->status == 4)
                    <span class="badge bg-danger">Từ chối</span>
                @endif
            </div>

            @if($photographer->status == 1)
                <form action="{{ url('/photographers-management/store/' . $photographer->id) }}" method="POST">
                    @csrf
                    <div class="btn-group">
                        <button type="submit" name="new_status" value="2" class="btn btn-success shadow-sm rounded-pill px-4 me-2">
                            <i class="bi bi-check-lg me-1"></i> Phê duyệt
                        </button>
                        <button type="submit" name="new_status" value="4" class="btn btn-danger shadow-sm rounded-pill px-4"
                            onclick="return confirm('Bạn có chắc chắn muốn từ chối hồ sơ này?')"
                        >
                            <i class="bi bi-trash me-1"></i> Từ chối
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body text-center pt-5">
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $photographer->avatar ? asset('storage/' . $photographer->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($photographer->name) . '&background=random' }}" 
                                class="rounded-circle border border-4 border-white shadow-sm" width="120">
                        </div>
                        <h4 class="fw-bold">{{ $photographer->name }}</h4>
                        <p class="text-muted">ID: {{ $photographer->id}} • Gia nhập: {{ $photographer->created_at->format('d-m-Y') }}</p>
                        
                        <div class="d-flex justify-content-around border-top pt-3 mt-3">
                            <div>
                                <div class="fw-bold">{{ $photographer->avg_rating }} <i class="bi bi-star-fill text-warning"></i></div>
                                <small class="text-muted">Đánh giá</small>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $photographer->total_booking }}</div>
                                <small class="text-muted">Show diễn</small>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $photographer->exp_years }}</div>
                                <small class="text-muted">Kinh nghiệm</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Thông tin liên hệ</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="bi bi-envelope me-3 text-primary"></i>
                                <div>
                                    <small class="text-muted d-block">Email</small>
                                    <strong>{{ $photographer->email }}</strong>
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="bi bi-telephone me-3 text-primary"></i>
                                <div>
                                    <small class="text-muted d-block">Số điện thoại</small>
                                    <strong>{{ $photographer->phone }}</strong>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="bi bi-geo-alt me-3 text-primary"></i>
                                <div>
                                    <small class="text-muted d-block">Địa chỉ làm việc</small>
                                    <strong>{{ $photographer->location_name }}</strong>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mt-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Tài chính & Thanh toán</h5>
                        <div class="d-flex justify-content-between mb-3 p-3 bg-light rounded-3">
                            <span class="text-muted">Số dư ví:</span>
                            <strong class="text-success">{{ number_format($photographer->balance, 0, ',', '.') }} đ</strong>
                        </div>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <small class="text-muted d-block">Ngân hàng</small>
                                <strong>{{ $photographer->bank_name }}</strong>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted d-block">Số tài khoản</small>
                                <strong>{{ $photographer->account_number }}</strong>
                            </li>
                            <li>
                                <small class="text-muted d-block">Chủ tài khoản</small>
                                <strong>{{ $photographer->account_name }}</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                @if($photographer->status == 1)
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Xác minh danh tính (CCCD)</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-2">Mặt trước:</small>
                                    <img src="{{ asset('storage/' . $photographer->cccd_front) }}" class="img-fluid rounded-3 border" alt="Mặt trước CCCD">
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-2">Mặt sau:</small>
                                    <img src="{{ asset('storage/' . $photographer->cccd_back) }}" class="img-fluid rounded-3 border" alt="Mặt sau CCCD">
                                </div>
                            </div>
                            <div class="mt-3 p-2 bg-warning bg-opacity-10 border border-warning border-start-4 rounded-3">
                                <small class="text-dark"><i class="bi bi-info-circle-fill me-2"></i>Vui lòng đối chiếu tên chủ tài khoản ngân hàng và tên trên CCCD trước khi duyệt.</small>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Năng lực hành nghề</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block mb-2">Chuyên môn chính:</small>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($categories as $category)
                                        <span class="badge text-dark border px-3 py-2 me-1">{{ $category->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-2">Thiết bị sử dụng:</small>
                                <p class="mb-0 fw-bold"><i class="bi bi-camera me-2"></i>{{ $photographer->devices }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Ảnh mẫu</h5>
                        </div>
                        <div class="row g-2">
                            @foreach($portfolios as $portfolio)
                                <div class="col-md-4">
                                    <img src="{{ str_starts_with($portfolio->image, 'http') ? $portfolio->image : asset('storage/' . $portfolio->image) }}" 
                                        class="img-fluid rounded-3 object-fit-cover shadow-sm" 
                                        style="height: 150px; width: 100%;"
                                        alt="Ảnh portfolio">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection