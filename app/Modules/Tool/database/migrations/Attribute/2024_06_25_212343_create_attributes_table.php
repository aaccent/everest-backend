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
        Schema::create('tool.attributes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('entity_id')
                ->constrained('tool.entities');

            $table->string('name');

            $table->string('input_type');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('tool.attributes');
        }
    }
};
