<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActorPerformanceTable extends Migration
{
    public function up()
    {
        Schema::create('actor_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->constrained('actors')->onDelete('cascade');
            $table->foreignId('performance_id')->constrained('performances')->onDelete('cascade');
            $table->string('role_name')->nullable();
            $table->timestamps();

            $table->unique(['actor_id', 'performance_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('actor_performance');
    }
}
