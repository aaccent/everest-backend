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
        Schema::create('tool.attribute_value', function (Blueprint $table) {
            $table->id();

            $table->foreignId('object_id')
                ->constrained('catalog.objects');

            $table->foreignId('value_id')
                ->constrained('tool.values');

            $table->foreignId('attribute_id')
                ->constrained('tool.attributes');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('tool.attribute_value');
        }
    }
};
