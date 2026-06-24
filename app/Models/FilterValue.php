<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FilterValue extends Model
{
    protected $connection = 'mongodb';
    
    protected $collection = 'filter_values';

    protected $fillable = [
        'property_id',
        'filter_id',
        'values', 
    ];

    public function filter()
    {
        return $this->belongsTo(Filter::class);
    }
}