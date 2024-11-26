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
        Schema::table('filter.custom_field_answers', function (Blueprint $table) {
            $table->jsonb('external_answer_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::table('filter.custom_field_answers', function (Blueprint $table) {
                $table->dropColumn('external_answer_id');
            });
        }
    }
};
