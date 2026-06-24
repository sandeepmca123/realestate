<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Team extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'teams';

    protected $fillable = [
        'user_id',
        'name',
        'photo'
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'team_id', 'id');
    }
}
