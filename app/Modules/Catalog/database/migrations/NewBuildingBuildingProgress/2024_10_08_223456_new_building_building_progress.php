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
        Schema::create('catalog.new_building_building_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('new_building_id')
                ->constrained('catalog.categories')
                ->cascadeOnDelete();

            $table->string('image_path');

            $table->date('date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('catalog.new_building_building_progress');
        }
    }
};
