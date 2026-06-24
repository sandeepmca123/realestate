<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CmsContent extends Model
{
    protected $fillable = ['type', 'title', 'slug', 'content', 'image', 'status'];

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
}