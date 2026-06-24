<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AgentPackage extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'agent_packages';

    protected $fillable = [
        'agent_id',
        'package_id',
        'total_listings',
        'used_listings',
        'payment_method',
        'payment_id',
        'order_id',
        'amount',
        'currency',
        'status',
        'starts_at',
        'expires_at',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function remainingListings()
    {
        return $this->total_listings - $this->used_listings;
    }

    public function isActive()
    {
        return $this->status === 'active'
            && ($this->expires_at === null || $this->expires_at > now());
    }
}
