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
        Schema::create('catalog.object_category', function (Blueprint $table) {
            $table->id();

            $table->foreignId('object_id')
                ->constrained('catalog.objects')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('catalog.categories')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('catalog.object_category');
        }
    }
};
