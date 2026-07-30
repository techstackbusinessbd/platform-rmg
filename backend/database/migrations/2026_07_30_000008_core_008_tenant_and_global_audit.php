<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TM = 'id uuid NOT NULL, tenant_id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';
    private const TI = 'id uuid NOT NULL, tenant_id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL';
    private const DEC = 'decision_at timestamp(6) with time zone NULL, decided_by uuid NULL, decision_reason varchar(1000) NULL';
    private const SCOPE = 'scope_type varchar(32) NOT NULL, company_id uuid NULL, factory_id uuid NULL, unit_id uuid NULL, floor_id uuid NULL, line_id uuid NULL, department_id uuid NULL';

    public function up(): void
    {
        $this->requirePostgreSql();

        DB::unprepared('CREATE TABLE public.audit_events (event_id uuid NOT NULL, lifecycle_class varchar(16) NOT NULL, occurred_at timestamp(6) with time zone NOT NULL, tenant_id uuid NOT NULL, actor_identity_id uuid NULL, actor_membership_id uuid NULL, action_code varchar(128) NOT NULL, result_code varchar(32) NOT NULL, entity_type varchar(64) NOT NULL, entity_id uuid NULL, company_id uuid NULL, factory_id uuid NULL, unit_id uuid NULL, floor_id uuid NULL, line_id uuid NULL, department_id uuid NULL, reason varchar(1000) NULL, before_redacted_json jsonb NULL, after_redacted_json jsonb NULL, ip_address inet NULL, user_agent varchar(512) NULL, session_id uuid NULL, correlation_id uuid NOT NULL, request_id uuid NULL, schema_version integer NOT NULL, CONSTRAINT pk_audit_events PRIMARY KEY (lifecycle_class, occurred_at, event_id)) PARTITION BY LIST (lifecycle_class)');
        $this->create('legal_holds', self::TM.', status varchar(32) NOT NULL, '.self::DEC.', case_reference varchar(128) NOT NULL, authority_reference varchar(255) NOT NULL, reason varchar(1000) NOT NULL, maker_membership_id uuid NOT NULL, checker_membership_id uuid NULL, placed_at timestamp(6) with time zone NULL, review_due_at timestamp(6) with time zone NULL, removed_at timestamp(6) with time zone NULL, removal_request_reason varchar(1000) NULL, correlation_id uuid NOT NULL');
        $this->create('legal_hold_targets', self::TI.', legal_hold_id uuid NOT NULL, target_type varchar(32) NOT NULL, lifecycle_class varchar(16) NULL, entity_type varchar(64) NULL, entity_id uuid NULL, range_from timestamp(6) with time zone NULL, range_to timestamp(6) with time zone NULL, '.self::SCOPE.', target_hash varchar(255) NOT NULL');
        $this->create('audit_archive_manifests', self::TI.', lifecycle_class varchar(16) NOT NULL, range_from timestamp(6) with time zone NOT NULL, range_to timestamp(6) with time zone NOT NULL, object_reference varchar(512) NOT NULL, object_version_reference varchar(255) NOT NULL, record_count bigint NOT NULL, content_checksum varchar(255) NOT NULL, schema_version integer NOT NULL, encrypted boolean NOT NULL, verified_at timestamp(6) with time zone NOT NULL, verified_by uuid NOT NULL, manifest_signature_reference varchar(512) NOT NULL, correlation_id uuid NOT NULL');
        $this->create('audit_purge_requests', self::TM.', status varchar(32) NOT NULL, '.self::DEC.', lifecycle_class varchar(16) NOT NULL, range_from timestamp(6) with time zone NOT NULL, range_to timestamp(6) with time zone NOT NULL, maker_membership_id uuid NOT NULL, checker_membership_id uuid NULL, reason varchar(1000) NOT NULL, archive_manifest_id uuid NULL, dry_run_at timestamp(6) with time zone NOT NULL, candidate_count bigint NOT NULL, candidate_checksum varchar(255) NOT NULL, request_hash varchar(255) NOT NULL, approval_expires_at timestamp(6) with time zone NULL, correlation_id uuid NOT NULL');
        $this->create('audit_purge_manifest_items', self::TI.', purge_request_id uuid NOT NULL, audit_event_id uuid NOT NULL, audit_occurred_at timestamp(6) with time zone NOT NULL, lifecycle_class varchar(16) NOT NULL, candidate_hash varchar(255) NOT NULL, eligibility_code varchar(32) NOT NULL, hold_checked_at timestamp(6) with time zone NOT NULL, purged_at timestamp(6) with time zone NULL, batch_ordinal integer NULL, result_code varchar(32) NULL');
        $this->create('audit_purge_certificates', self::TI.', purge_request_id uuid NOT NULL, executed_at timestamp(6) with time zone NOT NULL, executed_by_system_job_id uuid NOT NULL, before_count bigint NOT NULL, purged_count bigint NOT NULL, remaining_count bigint NOT NULL, manifest_checksum varchar(255) NOT NULL, result_checksum varchar(255) NOT NULL, result_code varchar(32) NOT NULL, batch_count integer NOT NULL, certificate_reference varchar(512) NOT NULL, correlation_id uuid NOT NULL');
        $this->create('audit_export_jobs', self::TM.', status varchar(32) NOT NULL, requester_membership_id uuid NOT NULL, filter_json jsonb NOT NULL, filter_hash varchar(255) NOT NULL, reason varchar(1000) NULL, requested_at timestamp(6) with time zone NOT NULL, authorized_at timestamp(6) with time zone NOT NULL, started_at timestamp(6) with time zone NULL, completed_at timestamp(6) with time zone NULL, expires_at timestamp(6) with time zone NULL, object_reference varchar(512) NULL, manifest_checksum varchar(255) NULL, record_count bigint NULL, downloaded_at timestamp(6) with time zone NULL, correlation_id uuid NOT NULL');
        $this->create('system_job_executions', self::TI.', job_type varchar(64) NOT NULL, idempotency_key varchar(128) NOT NULL, system_actor varchar(64) NOT NULL, scheduled_at timestamp(6) with time zone NOT NULL, started_at timestamp(6) with time zone NULL, completed_at timestamp(6) with time zone NULL, result_code varchar(32) NOT NULL, target_type varchar(64) NOT NULL, target_id uuid NULL, attempt_ordinal integer NOT NULL, correlation_id uuid NOT NULL, redacted_result_json jsonb NULL');
        DB::unprepared('CREATE TABLE public.global_security_audit_events (event_id uuid NOT NULL, lifecycle_class varchar(16) NOT NULL, occurred_at timestamp(6) with time zone NOT NULL, actor_identity_id uuid NULL, action_code varchar(128) NOT NULL, result_code varchar(32) NOT NULL, entity_type varchar(64) NOT NULL, entity_id uuid NULL, reason varchar(1000) NULL, before_redacted_json jsonb NULL, after_redacted_json jsonb NULL, ip_address inet NULL, user_agent varchar(512) NULL, session_id uuid NULL, correlation_id uuid NOT NULL, request_id uuid NULL, schema_version integer NOT NULL, CONSTRAINT pk_global_security_audit_events PRIMARY KEY (lifecycle_class, occurred_at, event_id)) PARTITION BY LIST (lifecycle_class)');
    }

    public function down(): void
    {
        $this->requirePostgreSql();
        foreach (['global_security_audit_events', 'system_job_executions', 'audit_export_jobs', 'audit_purge_certificates', 'audit_purge_manifest_items', 'audit_purge_requests', 'audit_archive_manifests', 'legal_hold_targets', 'legal_holds', 'audit_events'] as $table) {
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
            throw new RuntimeException('CORE-MIG-008 requires PostgreSQL; no compatibility fallback is permitted.');
        }
    }
};
