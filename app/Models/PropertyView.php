<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class PropertyView extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'property_views';

    protected $fillable = [
        'property_id',
        'customer_id',
        'name',
        'email',
        'phone',
        'visit_count',
        'last_viewed_at',
        'ip_address',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}