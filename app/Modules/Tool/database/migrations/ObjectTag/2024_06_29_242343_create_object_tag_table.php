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
        Schema::create('tool.object_tag', function (Blueprint $table) {
            $table->id();

            $table->foreignId('object_id')
                ->constrained('catalog.objects');

            $table->foreignId('tag_id')
                ->constrained('tool.tags');

            $table->string('type');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('tool.object_tag');
        }
    }
};
