<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up()
    {
        Schema::connection($this->connection)
            ->create('team_members', function (Blueprint $collection) {
                $collection->id();
                $collection->index('agent_id');
                $collection->index('team_id');
                $collection->string('name');
                $collection->string('profession');
                $collection->string('photo')->nullable();
                $collection->timestamps();
            });
    }

    public function down()
    {
        Schema::connection($this->connection)->dropIfExists('team_members');
    }
};