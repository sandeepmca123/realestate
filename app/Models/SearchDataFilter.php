<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class SearchDataFilter extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'search_data_filters';

    protected $fillable = [
        'user_id',
        'property_type_id',
        'location',
    ];
}
