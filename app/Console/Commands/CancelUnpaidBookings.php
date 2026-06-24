<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class CancelUnpaidBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:cancel-unpaid';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hủy các đơn đặt lịch chưa được thanh toán cọc sau 15 phút (WAITING_DEPOSIT)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $oneHourAgo = Carbon::now()->subMinutes(15);

        $count = Booking::where('status', Booking::WAITING_DEPOSIT)
            ->where('updated_at', '<=', $oneHourAgo)
            ->update(['status' => Booking::CANCELED_CUSTOMER]);

        $this->info("Đã hủy $count đơn đặt lịch quá hạn thanh toán.");
    }
}
