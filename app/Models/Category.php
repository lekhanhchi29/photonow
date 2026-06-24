<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    const INDIVIDUAL = 1;
    const COUPLE = 2;
    const FAMILY = 3;
    const GROUP = 4;
    const HSSV = 5;
    const EVENT = 6;

    protected $table = 'categories';

    protected $fillable = ['id', 'name', 'description', 'created_at', 'updated_at'];

    public function bookings() {
        return $this->hasMany(Booking::class, 'category_id');
    }
}
