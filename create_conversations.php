<?php
use App\Models\Booking;
use App\Models\Conversation;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$bookings = Booking::whereIn('status', [2,3,4,5])->get();
foreach($bookings as $booking) {
    Conversation::firstOrCreate([
        'booking_id' => $booking->id,
        'customer_id' => $booking->user_id,
        'photographer_id' => $booking->photographer_id
    ]);
    echo "Created for booking {$booking->id}\n";
}
