<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('filter.custom_fields', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->string('category_field_id');
            $table->foreign('category_field_id')
                ->references('id')
                ->on('filter.category_fields');

            $table->string('field_type');

            $table->string('instance_type');

            $table->boolean('is_main')
                ->default(false);

            $table->boolean('is_hidden')
                ->default(false);

            $table->boolean('is_rent')
                ->default(false);

            $table->string('prefix')
                ->nullable();

            $table->string('slug')
                ->comment('Нужен для того, чтобы получать характеристику по ключ значению')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('tool.category_fields');
        }
    }
};
