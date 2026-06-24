<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up()
    {
        Schema::connection($this->connection)
            ->create('information', function (Blueprint $collection) {
                $collection->id(); 
                $collection->string('title');
                $collection->string('address')->nullable();
                $collection->string('phone')->nullable();
                $collection->string('email')->nullable();
                $collection->string('location_type')->nullable(); 
                $collection->string('location')->nullable(); 
                $collection->json('social_links')->nullable();
                $collection->string('short_description')->nullable();
                $collection->json('icons')->nullable();
                $collection->json('images')->nullable(); 
                $collection->timestamps();
            });
    }

    public function down()
    {
        Schema::connection($this->connection)->dropIfExists('information');
    }
};