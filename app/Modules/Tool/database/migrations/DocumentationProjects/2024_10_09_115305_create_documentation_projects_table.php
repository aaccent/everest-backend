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
            Schema::create('tool.documentation_projects', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('size');
                $table->string('format');
                $table->string('file_path');
                $table->timestamps();
                $table->boolean('is_visible')->default(true);
                $table->foreignId('new_building_id')
                ->nullable()
                    ->constrained('catalog.new_buildings')
                    ->onDelete('cascade');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            if(!app()->isProduction()) {
                Schema::table('tool.documentation_projects', function (Blueprint $table) {
                    $table->dropForeign(['new_building_id']);
                    $table->dropColumn('new_building_id');
                });

                Schema::dropIfExists('tool.documentation_projects');
            }
        }
    };
