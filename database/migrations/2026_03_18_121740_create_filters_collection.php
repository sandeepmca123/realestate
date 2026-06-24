<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mongodb')->create('filters', function ($collection) {
            $collection->id();
            $collection->string('name');

            $collection->string('section_id')->nullable();
            $collection->string('category_id')->nullable();
            $collection->string('sub_category_id')->nullable();

            $collection->string('field_type')->nullable();
            $collection->json('options')->nullable();

            $collection->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('filters');
    }
};
