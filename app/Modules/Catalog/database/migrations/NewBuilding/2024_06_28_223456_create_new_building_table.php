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
        Schema::create('catalog.new_buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('h1')
                ->nullable();
            $table->string('title')
                ->nullable();
            $table->string('address')
                ->nullable();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('catalog.categories')
                ->onDelete('cascade');
            $table->string('code')->comment('Текстовый код (обязательно)');
            $table->string('cod_category')->comment('Текстовый код категории (обязательно)');
            $table->string('main_img')->comment('главная картинка');
            $table->text('description');
            $table->text('text')
                ->nullable();
            $table->string('developer_logo')->nullable()->comment('Лого застройщика');
            $table->string('presentation_link')->nullable()->comment('Ссылка на презентацию ЖК (файл pdf)');
            $table->boolean('on_home_page')
                ->default(false);

            $table->float('latitude')->nullable();
            $table->float('longitude')->nullable();

            $table->date('status')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!app()->isProduction()) {
            Schema::dropIfExists('catalog.new_buildings');
        }
    }
};
