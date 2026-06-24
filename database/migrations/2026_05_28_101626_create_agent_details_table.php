<?php

use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agent_details', function (Blueprint $collection) {

            $collection->id();

            // RELATION
            $collection->string('agent_id');

            // BASIC INFO
            $collection->string('full_name')->nullable();
            $collection->string('designation')->nullable();
            $collection->string('company_name')->nullable();

            // CONTACT
            $collection->string('email')->nullable();
            $collection->string('phone')->nullable();
            $collection->string('whatsapp')->nullable();

            // LOCATION
            $collection->string('city')->nullable();
            $collection->string('state')->nullable();
            $collection->string('country')->nullable();
            $collection->string('address')->nullable();

            // PROFILE
            $collection->string('experience')->nullable();
            $collection->string('specialization')->nullable();
            $collection->longText('bio')->nullable();

            // SOCIAL LINKS
            $collection->string('facebook')->nullable();
            $collection->string('instagram')->nullable();
            $collection->string('linkedin')->nullable();
            $collection->string('youtube')->nullable();

            // MEDIA
            $collection->string('profile_image')->nullable();
            $collection->string('cover_image')->nullable();

            // STATUS
            $collection->boolean('is_verified')->default(true);
            $collection->boolean('status')->default(true);

            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_details');
    }
};
