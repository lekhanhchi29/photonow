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
                    <a class="nav-link" href="{{ url('/payment/index')}}">Quản lý thanh toán</a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="col-md-10 offset-md-2 px-md-4 py-4">
        
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
            <div>
                <h2 class="fw-bold">Quản lý Nhiếp ảnh gia</h2>
                <p class="text-muted small">Kiểm duyệt hồ sơ, theo dõi đánh giá và trạng thái hoạt động.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ url('photographers-management/index')}}" method="get">
                    <div class="row g-2">   
                        <div class="col-lg-4">
                            <input type="text" name="photographer_name" class="form-control border-0 bg-light" placeholder="Tìm tên hoặc studio...">
                        </div>
                        <div class="col-lg-2">
                            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 ps-4">Nhiếp ảnh gia / Studio</th>
                            <th class="py-3">Năm kinh nghiệm</th>
                            <th class="py-3">Địa chỉ làm việc</th>
                            <th class="py-3">Đánh giá</th>
                            <th class="py-3">Số Show</th>
                            <th class="py-3">Doanh thu</th>
                            <th class="py-3 text-center">Trạng thái</th>
                            <th class="py-3">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($photographers) > 0)
                        @foreach($photographers as $photographer)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="role-card rounded-circle overflow-hidden me-3" style="width: 40px; height: 40px;">
                                            <img src="{{ $photographer->avatar ? asset('storage/' . $photographer->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($photographer->name) . '&background=random' }}" 
                                                class="w-100 h-100 object-fit-cover">
                                        </div>
                                    <div>
                                        <div class="fw-bold">{{ $photographer->name }}</div>
                                        <small class="text-muted">ID: {{ $photographer->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $photographer->exp_years }}</td>
                            <td>Hà Nội</td>
                            <td>
                                <div class="text-warning small">
                                    <i class="bi bi-star-fill"></i> {{ number_format(floor($photographer->avg_rating * 10) / 10, 1) }} <span class="text-muted">({{ $photographer->total_rating}})</span>
                                </div>
                            </td>
                            <td><span class="fw-bold">{{ $photographer->total_booking }}</span></td>
                            <td>{{ number_format($photographer->total_price, 0, ',', '.') }}</td>
                            <td>
                                <select class="form-select form-select-sm">
                                    <option @if ($photographer->status == 1) selected @endif value="1">Chờ duyệt</option>
                                    <option @if ($photographer->status == 2) selected @endif value="2">Đang hoạt động</option>
                                    <option @if ($photographer->status == 3) selected @endif value="3">Tạm nghỉ</option>
                                    <option @if ($photographer->status == 4) selected @endif value="4">Từ chối</option>
                                </select>
                            </td>
                            <td>
                                <a href="{{ url('/photographers-management/detail/' . $photographer->id) }}" class="btn btn-sm btn-primary border-0" title="Xem Portfolio">Chi tiết</a>
                                <a href="{{ url('/photographers-management/delete/' . $photographer->id) }}" class="btn btn-sm btn-danger border-0" title="Khóa">Khóa</a>
                            </td>
                        </tr> 
                        @endforeach
                        @endif 
                    </tbody>
                </table>
                {{-- Phan trang --}}
                {{ $photographers->links() }}
            </div>
        </div>
    </main>
</div>
@endsection