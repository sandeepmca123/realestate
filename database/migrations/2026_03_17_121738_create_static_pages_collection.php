<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Connection name for MongoDB.
     */
    protected $connection = 'mongodb';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection($this->connection)->create('static_pages', function (Blueprint $collection) {
           
            $collection->index('title'); 
            $collection->unique('slug');

           
            $collection->index('content'); 

           
            $collection->index('meta_title');
            $collection->index('meta_description');

          
            $collection->index('status'); 
            
          
            $collection->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('static_pages');
    }
};