<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mongodb')->create('properties', function ($collection) {

            $collection->string('title');
            $collection->string('description')->nullable();
            $collection->string('property_overview')->nullable();

            $collection->string('property_type_id');
            $collection->json('space_use_id')->nullable();
            $collection->string('property_status_id')->nullable();
            $collection->string('agent_id')->nullable();

            $collection->string('location');

            $collection->integer('building_size')->nullable();
            $collection->integer('land_size')->nullable();
            $collection->double('cap_rate')->nullable();
            $collection->integer('year_built')->nullable();

            $collection->integer('total_space_available')->nullable();

            $collection->integer('monthly_rent')->nullable();
            $collection->integer('annual_expenses')->nullable();

            $collection->json('space_amenities')->nullable();
            $collection->json('building_features')->nullable();
            $collection->json('nearby')->nullable();

            $collection->boolean('parking_available')->default(false);
            $collection->string('parking_ratio')->nullable();
            
            $collection->json('images')->nullable();

        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('properties');
    }
};