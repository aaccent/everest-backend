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
        Schema::table('filter.custom_field_values', function (Blueprint $table) {
            $table->foreign('instance_id')
                ->references('id')
                ->on('objects')  // Replace with the actual table if different
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('filter.custom_field_values', function (Blueprint $table) {
            $table->dropForeign(['custom_field_values_instance_id_foreign']);
        });
    }
};
