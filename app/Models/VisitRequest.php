<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class VisitRequest extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'visit_requests';

    protected $fillable = [
        'property_id',
        'inquiry_type',
        'date',
        'name',
        'email',
        'phone',
        'message',
        'is_military',
        'status',
        'assigned_to',
    ];

    protected $casts = [
        'is_military' => 'boolean',
        'date'        => 'date',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(TeamMember::class, 'assigned_to');
    }
}