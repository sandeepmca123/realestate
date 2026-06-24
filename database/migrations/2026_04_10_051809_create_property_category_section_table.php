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
        Schema::connection('mongodb')->create('property_category_section', function (Blueprint $collection) {
            $collection->id();

            $collection->string('section_id');
            $collection->string('category_id');

            $collection->timestamps();

            $collection->index('section_id');
            $collection->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_category_section');
    }
};
