<?php

namespace App\Models;


use MongoDB\Laravel\Eloquent\Model;
class PropertySection extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'property_sections';

    protected $fillable = ['name', 'description'];

    public function categories()
    {
        return $this->belongsToMany(PropertyCategory::class, null, 'section_id', 'category_id');
    }
}