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
        Schema::table('catalog.new_building_building_progress', function (Blueprint $table) {
            $table->dropForeign(['new_building_id']);

            // Add the new foreign key constraint pointing to 'catalog.complexes'
            $table->foreign('new_building_id')
                ->references('id')
                ->on('catalog.complexes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('catalog.new_building_building_progress', function (Blueprint $table) {
            $table->dropForeign(['new_building_id']);

            // Revert the foreign key to the original reference (catalog.categories)
            $table->foreign('new_building_id')
                ->references('id')
                ->on('catalog.categories')
                ->onDelete('cascade');
        });

    }
};
