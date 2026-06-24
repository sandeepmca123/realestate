<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Package extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'packages';

    protected $fillable = [
        'agent_id',
        'name',
        'description',
        'price',
        'listing_limit',
        'duration_days',
        'status'
    ];
}
