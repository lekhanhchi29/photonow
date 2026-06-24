<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Hiển thị trang quản lý Thanh toán & Đối soát
     */
    public function index()
    {
        // 1. Tính Doanh thu tháng này (Tất cả các khoản đã thanh toán thành công trong tháng)
        $totalRevenueThisMonth = Payment::where('status', 3) // 3 là trạng thái Đã thanh toán
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');

        // 2. Tổng tiền cọc đang giữ (Những khoản type = 1 và status = 3)
        $totalDepositAmount = Payment::where('type', 1)
            ->where('status', 3)
            ->sum('amount');

        // 3. Tiền đã hoàn (Giả định trạng thái hoàn tiền là 4 hoặc chưa có thì để 0)
        $totalRefundedAmount = Payment::where('status', 4)->sum('amount');

        // 4. Danh sách giao dịch gần đây (Kết nối với bảng bookings và users)
        $recentPayments = Payment::select(
            'payments.id',
            'payments.payos_order_code',
            'payments.amount',
            'payments.status',
            'payments.type',
            'payments.created_at',
            'bookings.id as booking_id',
            'users.name as customer_name'
        )
        ->join('bookings', 'bookings.id', '=', 'payments.booking_id')
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->orderBy('payments.id', 'DESC')
        ->paginate(10);

        // Đếm tổng số giao dịch (để hiển thị dưới góc trái)
        $totalTransactionsCount = Payment::count();

        return view('admin.payments', compact(
            'totalRevenueThisMonth',
            'totalDepositAmount',
            'totalRefundedAmount',
            'recentPayments',
            'totalTransactionsCount'
        ));
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PaymentsExport, 'lich-su-doi-soat-photonow.xlsx');
    }
}