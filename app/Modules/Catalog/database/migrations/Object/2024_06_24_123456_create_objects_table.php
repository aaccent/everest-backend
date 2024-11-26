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
        Schema::create('catalog.objects', function (Blueprint $table) {
            $table->id();

            $table->integer('external_id')->unique()->nullable();

            $table->foreignId('complex_id')
                ->nullable()
                ->constrained('catalog.complexes')
                ->nullOnDelete();

            $table->string('title');

            $table->string('h1')
                ->nullable();

            $table->string('seo_url');

            $table->string('name')->nullable()->comment('добавлено поле для вывода в typeObjects ЖК временно');

            $table->decimal('min_area')->nullable()->comment('добавлено поле для вывода в typeObjects ЖК временно');

            $table->string('type_object');

            $table->text('description');

            $table->decimal('price_discount', 10)
                ->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('account.users');

            $table->string('main_img_path')
                ->nullable();

            $table->boolean('on_home_page')
                ->default(false);

            $table->string('deal_type')->comment('аренда/продажа');

            $table->boolean('short_term_rent')->default(false)->comment('признак сдачи посуточно');

            $table->timestamp('publication_time')
                ->nullable();

            $table->string('address')
                ->nullable();

            $table->text('seo_description')
                ->nullable();

            $table->decimal('price', 10, 2)
                ->nullable();

            $table->decimal('price_per_metre', 10, 2)
                ->nullable();

            $table->string('house_number')->nullable()->comment('Номер дома');
            $table->string('section')->nullable()->comment('Секция');

            $table->float('latitude')->nullable();
            $table->float('longitude')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(!app()->isProduction()) {
            Schema::dropIfExists('catalog.objects');
        }
    }
};
