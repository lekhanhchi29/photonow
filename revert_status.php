
$b = \App\Models\Booking::find(18);
if ($b) {
    $b->status = \App\Models\Booking::WAITING_PHOTO_DELIVERY; // Status 5
    $b->save();
    echo "Successfully reverted booking #18 status to WAITING_PHOTO_DELIVERY (5)\n";
} else {
    echo "Booking #18 not found\n";
}
