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
        Schema::table('catalog.new_buildings', function (Blueprint $table) {
            $table->string('gen_plan_img')->nullable()->comment('генплан проекта');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('catalog.new_buildings', function (Blueprint $table) {
            $table->float('gen_plan_img', 10, 2);
        });
    }
};
