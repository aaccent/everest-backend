<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up(): void
    {
        $schemaExist = DB::select("SELECT schema_name FROM information_schema.schemata WHERE schema_name = 'notification';");

        if (empty($schemaExist)) {
            DB::statement("CREATE SCHEMA IF NOT EXISTS notification;");
        }
    }

    public function down(): void
    {
        DB::statement("DROP SCHEMA IF NOT EXISTS notification;");
    }
};
