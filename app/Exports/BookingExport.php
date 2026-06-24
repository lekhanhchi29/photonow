<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Booking;

class BookingExport implements FromCollection, WithHeadings
{
    private $date;

    /**
     * @param mixed $date filter.
     */
    public function __construct($date)
    {
        $this->date = $date;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Lenh query de lay du lieu export.
        $bookings = Booking::select(
            'bookings.id',
            'bookings.created_at',
            'users.name as user_name',
            'users.phone as user_phone',
            'photographer_users.name as photographer_name',
            'bookings.booking_date',
            'locations.name as location_name',
            'bookings.status'
        )
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->join('locations', 'locations.id', '=', 'bookings.location_id')
        ->whereDate('bookings.created_at', $this->date)
        ->get();
        // kiem tra neu co du lieu thi convert lai truong status.
        if (count($bookings) > 0) {
            foreach ($bookings as $booking) {
                // convert status to text.
                // 1:Cho xac nhan 2:Cho dat coc 3:Da xac nhan 4:Dang dien ra 
                // 5:Cho giao anh 6:Hoan thanh 7:Khach huy 8:Tho huy
                if ($booking->status == Booking::WAITING_CONFIRM) {
                    $booking->status_txt = "Chờ xác nhận";
                }
                elseif ($booking->status == Booking::WAITING_DEPOSIT) {
                    $booking->status_txt = "Chờ đặt cọc";
                }
                elseif ($booking->status == Booking::CONFIRM) {
                    $booking->status_txt = "Đã xác nhận";
                }
                elseif ($booking->status == Booking::IN_PROGRESS) {
                    $booking->status_txt = "Đang diễn ra";
                }
                elseif ($booking->status == Booking::WAITING_PHOTO_DELIVERY) {
                    $booking->status_txt = "Chờ giao ảnh";
                }
                elseif ($booking->status == Booking::COMPLETED) {
                    $booking->status_txt = "Hoàn thành";
                }
                elseif ($booking->status == Booking::CANCELED_CUSTOMER) {
                    $booking->status_txt = "Khách hủy";
                }
                else {
                    $booking->status_txt = "Thợ hủy";
                }
                $booking->created_at->format('d/m/Y');
                unset($booking->status);
            }
        }
        return $bookings;
    }
    
    /**
     * Set heading for sheet.
     * @return string[]
     */
    public function headings(): array
    {
        return [
            'ID',
            'Ngày đặt',
            'Khách hàng',
            'Số điện thoại',
            'Nhiếp ảnh gia',
            'Ngày chụp',
            'Địa điểm',
            'Trạng thái'
        ];
    }
}

