<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\SpaceUse;

class Property extends Model
{
    protected $connection = 'mongodb';
    
    protected $fillable = [
        'title',
        'description',
        'highlights',
        'property_overview',
        'about_owner',
        'property_section_id',
        'property_cat_id',
        'space_use_id',
        'agent_id',
        'location',
        'additional_location',
        'city',
        'country',
        'zip_code',
        'latitude',
        'longitude',
        'sale_price',
        'cap_rate',
        'year_built',
        'monthly_rent',
        'annual_expenses',
        'building_features',
        'nearby',
        'image',
        'building_size',
        'building_size_unit',
        'land_size',
        'land_size_unit',
        'total_space_available',
        'total_size_unit',
        'parking_available',
        'parking_ratio',
        'featured_until',
        'status',
    ];

    protected $casts = [
        'space_use_id' => 'array',
        'nearby' => 'array',
        'image' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
        'cap_rate' => 'float',
        'zip_code' => 'integer',
        'year_built' => 'integer',
        'land_size' => 'integer',
        'building_size' => 'integer',
        'total_space_available' => 'integer',
        'parking_available' => 'integer',
        'parking_ratio' => 'float',
    ];
    
    public function propertyType()
    {
        return $this->belongsTo(PropertySection::class, 'property_section_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    
    public function getSpaceUsesAttribute()
    {
        if (!$this->space_use_id) {
            return collect();
        }

        return PropertyCategory::whereIn('id', $this->space_use_id)->get();
    }

    public function filterValues()
    {
        return $this->hasMany(FilterValue::class, 'property_id', '_id');
    }
}