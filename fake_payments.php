$bookingIds = \App\Models\Booking::pluck('id')->toArray();
if (count($bookingIds) == 0) {
    echo 'No bookings found.';
    exit;
}

for ($i = 0; $i < 20; $i++) {
    $type = rand(1, 2);
    $status = rand(1, 4);
    if ($status == 2) $status = 3; // make success more common
    $amount = rand(5, 50) * 100000;
    
    \App\Models\Payment::create([
        'booking_id' => $bookingIds[array_rand($bookingIds)],
        'amount' => $amount,
        'type' => $type,
        'status' => $status,
        'transaction_id' => 'TXN_' . rand(10000, 99999),
        'payos_order_code' => time() . rand(100, 999),
        'created_at' => \Carbon\Carbon::now()->subDays(rand(0, 30))->subHours(rand(1, 23)),
        'updated_at' => \Carbon\Carbon::now()
    ]);
}

echo "Created 20 fake payments successfully!";
