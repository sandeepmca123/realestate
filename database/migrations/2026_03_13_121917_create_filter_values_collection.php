<?php
use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint; 
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::connection($this->connection)->create('property_filter_values', function (Blueprint $collection) {
            $collection->index('property_id');
            $collection->index('filter_id');
            $collection->string('value'); 
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('property_filter_values');
    }
};