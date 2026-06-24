<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class SpaceUse extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'space_uses';

    protected $fillable = ['name', 'icon', 'property_type_id','property_status_id'];

    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
    }
    public function propertyStatus()
    {
        return $this->belongsTo(PropertyStatus::class, 'property_status_id');
    }
}