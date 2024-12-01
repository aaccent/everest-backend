<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('filter.custom_fields_type_objects', function (Blueprint $table) {
            $table->boolean('is_main')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('filter.custom_fields_type_objects', function (Blueprint $table) {
            $table->dropColumn('is_main');
        });
    }
};
