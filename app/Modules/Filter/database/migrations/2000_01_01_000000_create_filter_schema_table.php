<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up(): void
    {
        $schemaExist = DB::select("SELECT schema_name FROM information_schema.schemata WHERE schema_name = 'filter';");

        if (empty($schemaExist)) {
            DB::statement("CREATE SCHEMA filter;");
        }
    }

    public function down(): void
    {
        DB::statement("DROP SCHEMA IF EXISTS filter;");
    }
};
