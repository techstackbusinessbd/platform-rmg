<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Prepare the reviewed PostgreSQL prerequisites for the Core schema.
     */
    public function up(): void
    {
        $this->requirePostgreSql();

        DB::unprepared('CREATE EXTENSION IF NOT EXISTS btree_gist');
        DB::unprepared('CREATE SCHEMA IF NOT EXISTS app_context');
    }

    /**
     * Remove only the project-owned empty helper schema.
     *
     * The extension is intentionally retained because it may be shared by
     * other schemas or applications in the same PostgreSQL database.
     */
    public function down(): void
    {
        $this->requirePostgreSql();

        DB::unprepared('DROP SCHEMA IF EXISTS app_context RESTRICT');
    }

    private function requirePostgreSql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            throw new RuntimeException(
                'CORE-MIG-001 requires PostgreSQL; no compatibility fallback is permitted.'
            );
        }
    }
};
