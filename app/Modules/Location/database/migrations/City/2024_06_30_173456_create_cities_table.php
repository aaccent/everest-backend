<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('location.cities', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->string('slug')
                ->unique();

            $table->float('latitude')
                ->nullable();

            $table->float('longitude')
                ->nullable();

            $table->foreignId('country_id')
                ->constrained('location.countries');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('location.cities');
        }
    }
};
