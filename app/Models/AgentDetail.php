<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AgentDetail extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'agent_details';

    protected $fillable = [
        'agent_id',
        'full_name',
        'designation',
        'company_name',
        'email',
        'phone',
        'whatsapp',
        'city',
        'state',
        'country',
        'address',
        'experience',
        'specialization',
        'bio',
        'agency',
        'license',
        'tax_number',
        'service_area',
        'facebook',
        'instagram',
        'linkedin',
        'youtube',
        'profile_image',
        'cover_image',
        'is_verified',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'agent_id', '_id');
    }
}
