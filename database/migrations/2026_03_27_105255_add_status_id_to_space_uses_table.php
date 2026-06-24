<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mongodb')->table('space_uses', function (Blueprint $collection) {
          
            $collection->string('property_status_id')->nullable(); 
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->table('space_uses', function (Blueprint $collection) {
            $collection->dropColumn('property_status_id');
        });
    }
};