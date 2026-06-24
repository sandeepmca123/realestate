<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class PropertyCategory extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'property_categories';

    protected $fillable = [
        'name',
        'parent_id'
    ];

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function sections()
    {
        return $this->belongsToMany(PropertySection::class, null, 'category_id', 'section_id');
    }
}