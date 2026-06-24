<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class OtherService extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'other_services';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'features'
    ];

    protected $casts = [
        'features' => 'array'
    ];
}
