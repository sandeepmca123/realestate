<?php

use Illuminate\Database\Migrations\Migration;
use Jenssegers\Mongodb\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::connection('mongodb')->create('faqs', function ($collection) {
            
            $collection->index('_id'); 
            $collection->string('question');
            $collection->text('answer');
            $collection->boolean('status')->default(1); 
            $collection->string('category')->nullable();
            $collection->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('faqs');
    }
};