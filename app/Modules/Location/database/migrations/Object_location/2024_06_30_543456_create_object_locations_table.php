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
        Schema::create('location.object_locations', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->foreignId('city_id')
                ->constrained('location.cities');

            $table->foreignId('area_id')
                ->constrained('location.areas');

            $table->string('home_number')
                ->nullable();

            $table->string('hull')
                ->nullable();

            $table->string('entrance')
                ->nullable();

            $table->string('apartment')
                ->nullable();

            $table->float('latitude')
                ->nullable();

            $table->float('longitude')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('location.object_locations');
        }
    }
};
