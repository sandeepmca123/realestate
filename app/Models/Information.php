<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Information extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'informations';

    protected $fillable = [
        'title',
        'address',
        'phone',
        'email',
        'location_type',
        'location',
        'social_links',
        'short_description',
        'icons',
        'images'
    ];

    protected $casts = [
        'icons' => 'array',
        'images' => 'array',
        'social_links' => 'array'
    ];
}