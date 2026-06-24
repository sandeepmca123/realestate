<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mongodb')->create('services', function ($collection) {
            $collection->id(); 
            $collection->string('section'); 
            $collection->string('title'); 
            $collection->string('description');
            $collection->string('icon'); 
            $collection->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('services');
    }
};