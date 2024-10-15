<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('catalog.type_of_layouts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('new_building_id')
                ->constrained('catalog.new_buildings')
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('layout_path');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('catalog.type_of_layouts');
        }
    }
};
