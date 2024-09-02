<?php

use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tool.custom_field_value_temp', function (Blueprint $table) {
            $table->id();

            $table->foreignId('custom_field_id')
                ->nullable()
                ->constrained('tool.custom_fields')
                ->nullOnDelete();

            $table->string('object_type');

            $table->integer('category_id')->nullable();

            $table->jsonb('value')->nullable();

            $table->string('instance_type')->default(CustomFieldInstanceEnum::OBJECT);

            $table->unique(['custom_field_id','object_type', 'category_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool.custom_field_value_temp');
    }
};
