<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const GM = 'id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';
    private const TM = 'id uuid NOT NULL, tenant_id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';
    private const EFF = 'effective_from timestamp(6) with time zone NOT NULL, effective_to timestamp(6) with time zone NULL';
    private const DEC = 'decision_at timestamp(6) with time zone NULL, decided_by uuid NULL, decision_reason varchar(1000) NULL';
    private const SCOPE = 'scope_type varchar(32) NOT NULL, company_id uuid NULL, factory_id uuid NULL, unit_id uuid NULL, floor_id uuid NULL, line_id uuid NULL, department_id uuid NULL';
    private const VALUES = 'value_text varchar(4000) NULL, value_boolean boolean NULL, value_integer bigint NULL, value_numeric numeric(30,10) NULL, value_timestamp timestamp(6) with time zone NULL, value_json jsonb NULL, secret_reference varchar(512) NULL';

    public function up(): void
    {
        $this->requirePostgreSql();

        $this->create('setting_definitions', self::GM.', status varchar(32) NOT NULL, "key" varchar(128) NOT NULL, owner_module varchar(64) NOT NULL, value_type varchar(32) NOT NULL, scope_type varchar(32) NOT NULL, sensitivity_class varchar(32) NOT NULL, tenant_override_allowed boolean NOT NULL DEFAULT false, json_schema_id varchar(255) NULL, json_schema_version varchar(32) NULL, validation_json jsonb NOT NULL, description varchar(1000) NOT NULL, is_secret_reference boolean NOT NULL DEFAULT false, introduced_version varchar(32) NOT NULL, retired_at timestamp(6) with time zone NULL');
        $this->create('tenant_setting_versions', self::TM.', status varchar(32) NOT NULL, '.self::EFF.', setting_definition_id uuid NOT NULL, '.self::SCOPE.', '.self::VALUES.', drafted_by uuid NOT NULL, validated_at timestamp(6) with time zone NULL, activated_at timestamp(6) with time zone NULL, supersedes_version_id uuid NULL, change_reason varchar(1000) NOT NULL, approval_request_id uuid NULL');
        $this->create('global_setting_versions', self::GM.', status varchar(32) NOT NULL, '.self::EFF.', setting_definition_id uuid NOT NULL, '.self::VALUES.', drafted_by uuid NOT NULL, validated_at timestamp(6) with time zone NULL, activated_at timestamp(6) with time zone NULL, supersedes_version_id uuid NULL, change_reason varchar(1000) NOT NULL, approval_request_id uuid NULL');
        $this->create('global_approval_requests', self::GM.', status varchar(32) NOT NULL, '.self::DEC.', request_type varchar(32) NOT NULL, control_class varchar(16) NOT NULL, maker_identity_id uuid NOT NULL, checker_identity_id uuid NULL, target_type varchar(32) NOT NULL, target_key varchar(255) NOT NULL, target_snapshot_hash varchar(255) NOT NULL, reason varchar(1000) NOT NULL, ticket_reference varchar(128) NULL, request_hash varchar(255) NOT NULL, approval_expires_at timestamp(6) with time zone NULL, applied_at timestamp(6) with time zone NULL, apply_result varchar(32) NULL, correlation_id uuid NOT NULL');
    }

    public function down(): void
    {
        $this->requirePostgreSql();
        foreach (['global_approval_requests', 'global_setting_versions', 'tenant_setting_versions', 'setting_definitions'] as $table) {
            DB::unprepared("DROP TABLE IF EXISTS public.{$table} RESTRICT");
        }
    }

    private function create(string $table, string $columns): void
    {
        DB::unprepared("CREATE TABLE public.{$table} ({$columns}, CONSTRAINT pk_{$table} PRIMARY KEY (id))");
    }

    private function requirePostgreSql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            throw new RuntimeException('CORE-MIG-007 requires PostgreSQL; no compatibility fallback is permitted.');
        }
    }
};
