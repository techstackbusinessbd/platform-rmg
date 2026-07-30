<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->requirePostgreSql();

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.companies (
                id uuid NOT NULL,
                tenant_id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                status varchar(32) NOT NULL,
                code varchar(32) NOT NULL,
                name_en varchar(200) NOT NULL,
                name_bn varchar(200) NULL,
                legal_name varchar(300) NOT NULL,
                timezone varchar(64) NOT NULL,
                base_currency varchar(3) NOT NULL,
                deactivated_at timestamp(6) with time zone NULL,
                deactivated_by uuid NULL,
                deactivation_reason varchar(1000) NULL,
                CONSTRAINT pk_companies PRIMARY KEY (id)
            )
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.factories (
                id uuid NOT NULL,
                tenant_id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                status varchar(32) NOT NULL,
                company_id uuid NOT NULL,
                code varchar(32) NOT NULL,
                name_en varchar(200) NOT NULL,
                name_bn varchar(200) NULL,
                address_json jsonb NULL,
                timezone_override varchar(64) NULL,
                deactivated_at timestamp(6) with time zone NULL,
                deactivated_by uuid NULL,
                deactivation_reason varchar(1000) NULL,
                CONSTRAINT pk_factories PRIMARY KEY (id)
            )
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.units (
                id uuid NOT NULL,
                tenant_id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                status varchar(32) NOT NULL,
                company_id uuid NOT NULL,
                factory_id uuid NOT NULL,
                code varchar(32) NOT NULL,
                name_en varchar(200) NOT NULL,
                name_bn varchar(200) NULL,
                deactivated_at timestamp(6) with time zone NULL,
                deactivated_by uuid NULL,
                deactivation_reason varchar(1000) NULL,
                CONSTRAINT pk_units PRIMARY KEY (id)
            )
            SQL);

        foreach (['floors', 'lines', 'departments'] as $table) {
            DB::unprepared(<<<SQL
                CREATE TABLE public.{$table} (
                    id uuid NOT NULL,
                    tenant_id uuid NOT NULL,
                    created_at timestamp(6) with time zone NOT NULL,
                    created_by uuid NULL,
                    updated_at timestamp(6) with time zone NOT NULL,
                    updated_by uuid NULL,
                    version_no integer NOT NULL DEFAULT 1,
                    status varchar(32) NOT NULL,
                    company_id uuid NOT NULL,
                    factory_id uuid NOT NULL,
                    unit_id uuid NOT NULL,
                    code varchar(32) NOT NULL,
                    name_en varchar(200) NOT NULL,
                    name_bn varchar(200) NULL,
                    deactivated_at timestamp(6) with time zone NULL,
                    deactivated_by uuid NULL,
                    deactivation_reason varchar(1000) NULL,
                    CONSTRAINT pk_{$table} PRIMARY KEY (id)
                )
                SQL);
        }
    }

    public function down(): void
    {
        $this->requirePostgreSql();

        foreach (['departments', 'lines', 'floors', 'units', 'factories', 'companies'] as $table) {
            DB::unprepared("DROP TABLE IF EXISTS public.{$table} RESTRICT");
        }
    }

    private function requirePostgreSql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            throw new RuntimeException(
                'CORE-MIG-003 requires PostgreSQL; no compatibility fallback is permitted.'
            );
        }
    }
};
