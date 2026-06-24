<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class TeamMember extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'team_members';

    protected $fillable = [
        'agent_id',
        'team_id',
        'name',
        'profession',
        'photo'
    ];

}