<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temple_events', function (Blueprint $table) {
            $table->id();
            $table->string('program_name');
            $table->dateTime('meets_on')->nullable();
            $table->string('hall_name');
            $table->string('priest_name');
            $table->unsignedInteger('expected')->default(0);
            $table->boolean('confirmed')->default(false);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temple_events');
    }
};
