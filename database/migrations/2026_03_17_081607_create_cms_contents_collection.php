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
      
        Schema::connection('mongodb')->create('cms_contents', function (Blueprint $collection) {

            //  'blog', 'market_news', 
            $collection->string('type');

        
            $collection->string('title');

           
            $collection->string('slug')->unique();

           
            $collection->text('content');

           
            $collection->string('image')->nullable();

           
            $collection->boolean('status')->default(true);

           
            $collection->timestamps();

            // Index for faster queries on type
            $collection->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('cms_contents');
    }
};