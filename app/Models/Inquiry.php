<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Inquiry extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'inquiries';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'location',
        'property_type_id',
        'budget',
        'inquiry_type',
        'message',
    ];

    public function property()
    {
        return $this->belongsTo(PropertySection::class, 'property_type_id');
    }
}