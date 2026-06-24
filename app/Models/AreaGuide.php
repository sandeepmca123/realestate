<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AreaGuide extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'area_guides';

    protected $fillable = [
        'title', 'slug', 'description', 'amenities', 'transport', 'price_trends', 'status', 'created_by'
    ];
}