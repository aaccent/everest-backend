<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('filter.custom_field_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('custom_field_answer_id')
                ->nullable()
                ->constrained('filter.custom_field_answers')
                ->cascadeOnDelete();

            $table->foreignId('custom_field_id')
                ->constrained('filter.custom_fields')
                ->cascadeOnDelete();

            $table->jsonb('value')
                ->nullable();

            $table->integer('instance_id');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('filter.custom_field_value');
        }
    }
};
