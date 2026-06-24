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
        Schema::connection($this->connection)->create('agent_packages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');

            $table->string('package_name'); // Basic / Pro / Premium
            $table->integer('total_listings')->default(0);
            $table->integer('used_listings')->default(0);

            $table->string('payment_id')->nullable();
            $table->string('order_id')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('currency')->default('INR');

            $table->enum('status', ['active', 'expired', 'pending'])->default('pending');

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_packages');
    }
};
