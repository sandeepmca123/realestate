<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyCategorySection extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'property_categories';
}
