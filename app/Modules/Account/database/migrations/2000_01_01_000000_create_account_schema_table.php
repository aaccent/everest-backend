<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up(): void
    {
        $schemaExist = DB::select("SELECT schema_name FROM information_schema.schemata WHERE schema_name = 'account';");

        if (empty($schemaExist)) {
            DB::statement("CREATE SCHEMA account;");
        }
    }

    public function down(): void
    {
        DB::statement("DROP SCHEMA IF EXISTS account;");
    }
};
