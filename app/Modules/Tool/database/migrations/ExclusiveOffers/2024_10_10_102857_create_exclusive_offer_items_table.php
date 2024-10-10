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
        Schema::create('tool.exclusive_offer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exclusive_offer_id')
            ->constrained('tool.exclusive_offers')
                ->onDelete('cascade');
            $table->string('title');
            $table->text('text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('tool.exclusive_offer_items');
        }
    }
};
