<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tool.contacts', function (Blueprint $table) {
            $table->id();
            $table->string('address');
            $table->string('email');
            $table->string('phone');
            $table->string('photo')->nullable();
            $table->string('work_week_day_from');
            $table->string('work_week_day_to');
            $table->string('work_time_from');
            $table->string('work_time_to');
            $table->string('longitude');
            $table->string('latitude');
            $table->foreignId('city_id')
                ->constrained('location.cities')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('tool.contacts');
        }
    }
};
