<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('catalog.objects', function (Blueprint $table) {
            $table->foreignId('type_of_layout_id')
                ->nullable()
                ->constrained('catalog.type_of_layouts')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('catalog.objects', function (Blueprint $table) {
            $table->dropColumn('type_of_layout_id');
        });
    }
};
