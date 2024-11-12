<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('filter.custom_fields_type_objects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('type_id')
                ->constrained("catalog.types");

            $table->foreignId('custom_field_id')
                ->constrained("filter.custom_fields");

            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('filter.custom_fields_type_objects');
        }
    }
};
