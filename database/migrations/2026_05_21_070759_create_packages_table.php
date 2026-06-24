<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection($this->connection)->create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Basic, Premium etc
            $table->text('description')->nullable();

            $table->decimal('price', 10, 2);
            $table->integer('listing_limit')->default(0); // max properties
            $table->integer('duration_days')->default(30);

            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
