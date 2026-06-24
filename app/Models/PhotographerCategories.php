<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotographerCategories extends Model
{
    use HasFactory;

    protected $table = 'photographer_categories';

    protected $fillable = [
        'id', 'photographer_id', 'category_id',
    ];
}
