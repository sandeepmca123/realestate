<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('mongodb')->create('property_categories', function (Blueprint $collection) {
            $collection->id();
            $collection->string('name');
            $collection->string('parent_id')->nullable();
            $collection->text('description')->nullable();
            $collection->boolean('status')->default(true);         
            $collection->timestamps();
            $collection->index('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('property_categories');
    }
};