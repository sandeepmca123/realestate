<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::connection('mongodb')->create('inquiries', function ($collection) {
            
            $collection->index('property_id'); 
            $collection->index('user_id');     
            $collection->index('agent_id');    
            $collection->index('created_at');  

            $collection->name = null;      
            $collection->email = null;     
            $collection->phone = null;     
            $collection->message = null;   
        });
    }

    public function down()
    {
        Schema::connection('mongodb')->dropIfExists('inquiries');
    }
};