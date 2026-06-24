@extends('admin')
@section('content')
<div class="row">
    <nav class="col-md-2 d-none d-md-block bg-white sidebar shadow-sm min-vh-100">
        <div class="position-sticky pt-3">
            <h4 class="px-3 mb-4 text-primary fw-bold text-center">Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard')}}">Tổng quan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/customers-management/index')}}">Quản lý khách hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/photographers-management/index')}}">Nhiếp ảnh gia</a>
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

    <main class="col-md-10 ms-sm-auto px-md-4 bg-light min-vh-100" style="margin-left: 16.666667%;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-3">
            <div>
                <h2 class="fw-bold">Danh sách Khách hàng</h2>
                <p class="text-muted small">Quản lý thông tin và lịch sử đặt lịch của người dùng.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ url('/customers-management/index')}}" method="get">
                    <div class="row g-2">
                        <div class="col-lg-4">
                            <input type="text" name="customer_name" class="form-control border-0 bg-light" placeholder="Tìm tên khách hàng">
                        </div>
                        <div class="col-lg-2">
                            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 ps-4 border-0">Khách hàng</th>
                                <th class="py-3 border-0">Thông tin liên lạc</th>
                                <th class="py-3 border-0">Tổng chi tiêu</th>
                                <th class="py-3 border-0">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($customers) > 0)
                            @foreach($customers as $customer)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="role-card rounded-circle overflow-hidden me-3" style="width: 40px; height: 40px;">
                                            <img src="https://ui-avatars.com/api/?name=Huy+Hoa&background=random" class="w-100 h-100 object-fit-cover">
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $customer->name }}</div>
                                            <div class="text-muted small">ID: {{ $customer->id }}</div>
                                        </div> 
                                    </div>
                                </td>
                                <td>
                                    <div class="small">{{ $customer->email }}</div>
                                    <div class="text-muted small">{{ $customer->phone }}</div>
                                </td>
                                <td class="fw-bold text-dark">{{ number_format($customer->total_price, 0) }}đ</td>
                                <td>
                                    <a href="{{ url('/customers-management/detail/' . $customer->id) }}" class="btn btn-sm btn-primary border-0">Chi tiết</a>
                                    <a href="{{ url('/customers-management/delete/' . $customer->id) }}" class="btn btn-sm btn-danger border-0">Khóa</a>
                                </td>
                            </tr>   
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                    {{-- Phan trang --}}
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
