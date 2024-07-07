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
            Schema::create('catalog.categories', function (Blueprint $table) {
                $table->id();

                $table->string('name');

                $table->string('seo_title', 255)->nullable();

                $table->string('seo_keywords', 255)->nullable();

                $table->string('seo_description', 255)->nullable();

                $table->string('seo_url', 255)->unique();

                $table->string('icon_url', 255)->nullable();

                $table->foreignId('type_id')
                    ->nullable()
                    ->constrained('catalog.types');

                $table->nestedSet();

                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            if(!app()->isProduction()) {
                Schema::dropIfExists('catalog.categories');
            }
        }
    };
