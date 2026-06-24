<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mongodb')->table('users', function ($collection) {

            $collection->string('phone')->nullable();
            $collection->string('img')->nullable();

        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->table('users', function ($collection) {

            $collection->dropColumn('phone');
            $collection->dropColumn('img');

        });
    }
};