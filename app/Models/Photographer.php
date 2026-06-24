<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photographer extends Model
{
    use HasFactory;

    protected $table = 'photographers';

    protected $fillable = [
        'id', 'user_id', 'bio', 'exp_years', 'location_id', 'rating', 'rating_id',
        'devices', 'address', 'gender', 'link_profile', 'cccd_front', 'cccd_back',
        'woking_model', 'bank_name', 'account_number', 'account_name', 'tax_code',
        'status','new_field' ,
         'created_at', 'updated_at'
    ];
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function location() {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function portfolios() {
        return $this->hasMany(Portfolio::class, 'photographer_id')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function categories() {
        return $this->belongsToMany(Category::class, 'photographer_categories', 'photographer_id', 'category_id');
    }

    public function bookings() {
        return $this->hasMany(Booking::class, 'photographer_id');
    }

    public function ratings() {
        return $this->hasMany(Rating::class, 'photographer_id');
    }

    public function favoritedBy() {
        return $this->belongsToMany(User::class, 'favorites', 'photographer_id', 'user_id');
    }
}
