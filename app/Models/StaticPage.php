<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; 

class StaticPage extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'static_pages'; 

  
    protected $fillable = [
        'title',
        'slug',
        'content', 
        'meta_title',
        'meta_description',
        'status', 
        'meta_keywords',  
        'robots',
    ];
}