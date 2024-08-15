<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tool.custom_field_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('custom_field_id')
                ->constrained("tool.custom_fields")
                ->cascadeOnDelete();

            $table->foreignId('object_id')
                ->nullable()
                ->constrained("catalog.objects")
                ->nullOnDelete();

            $table->jsonb('value')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('tool.custom_field_value');
        }
    }
};
