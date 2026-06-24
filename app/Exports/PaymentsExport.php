<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Carbon;

class PaymentsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Payment::select(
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
        ->get();
    }

    public function headings(): array
    {
        return [
            'Mã Giao Dịch',
            'Mã Đơn Hàng',
            'Khách Hàng',
            'Số Tiền',
            'Loại Thanh Toán',
            'Trạng Thái',
            'Ngày Giao Dịch',
        ];
    }

    public function map($payment): array
    {
        // Trạng thái thanh toán
        $statusText = 'Đang chờ';
        if ($payment->status == 3) {
            $statusText = 'Thành công';
        } elseif ($payment->status == 4) {
            $statusText = 'Đã hoàn';
        }

        // Loại thanh toán
        $typeText = $payment->type == 1 ? 'Tiền cọc' : 'Thanh toán đủ';

        return [
            'TXN-' . $payment->id,
            '#PN-' . $payment->booking_id,
            $payment->customer_name,
            $payment->amount,
            $typeText,
            $statusText,
            Carbon::parse($payment->created_at)->format('d/m/Y H:i'),
        ];
    }
}
