<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('filter.custom_field_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('custom_field_id')
                ->constrained('filter.custom_fields')
                ->cascadeOnDelete();

            $table->string('answer')
                ->nullable();

            $table->unique(['custom_field_id', 'answer']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('filter.custom_field_answers');
        }
    }
};
