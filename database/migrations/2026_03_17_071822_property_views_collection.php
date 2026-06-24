<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::connection('mongodb')->create('property_views', function ($collection) {
            $collection->index('property_id');
            $collection->index('agent_id');
            $collection->index('user_id')->nullable();
            $collection->index('created_at');
        });
    }

    public function down()
    {
        Schema::connection('mongodb')->dropIfExists('property_views');
    }
};