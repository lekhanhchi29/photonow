<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    const WAITING_CONFIRM = 1;
    const WAITING_DEPOSIT = 2;
    const CONFIRM = 3;
    const IN_PROGRESS = 4;
    const WAITING_PHOTO_DELIVERY = 5;
    const COMPLETED = 6;
    const CANCELED_CUSTOMER = 7;
    const CANCELED_PHOTOGRAPHER = 8;

    protected $table = 'bookings';

    protected $fillable = [
        'id',
        'user_id',
        'photographer_id',
        'category_id',
        'booking_date',
        'context',
        'location_id',
        'detail_location',
        'title',
        'note',
        'status',
        'deliverable_zip_link',
        'total_price',
        'participants',
        'created_at',
        'updated_at'
    ];

    public function galleries()
    {
        return $this->hasMany(BookingGallery::class, 'booking_id');
    }

    public function rating()
    {
        return $this->hasOne(Rating::class, 'booking_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function photographer()
    {
        return $this->belongsTo(Photographer::class, 'photographer_id');
    }
}
