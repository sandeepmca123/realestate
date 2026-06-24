<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $connection = 'mongodb';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'img',
        'otp',
        'otp_expiry',
        'role_id',
        'address',
        'city',
        'state',
        'country',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function agentDetail()
    {
        return $this->hasOne(AgentDetail::class, 'agent_id', '_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'user_id', 'id');
    }

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'agent_id', 'id');
    }
}