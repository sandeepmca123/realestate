<?php
namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;
use App\Models\PropertySection;
use App\Models\PropertyCategory;

class Filter extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'filters';

    protected $fillable = [
        'name',
        'section_id',
        'category_id',
        'sub_category_id',
        'field_type',
        'options',
    ];

   
    public function section()
    {
        return PropertySection::find($this->section_id);
    }

    public function category()
    {
        return PropertyCategory::find($this->category_id);
    }

    public function subCategory()
    {
        return PropertyCategory::find($this->sub_category_id);
    }
    
}
