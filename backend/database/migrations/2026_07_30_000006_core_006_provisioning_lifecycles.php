<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TM = 'id uuid NOT NULL, tenant_id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';
    private const TI = 'id uuid NOT NULL, tenant_id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL';
    private const EFF = 'effective_from timestamp(6) with time zone NOT NULL, effective_to timestamp(6) with time zone NULL';
    private const DEC = 'decision_at timestamp(6) with time zone NULL, decided_by uuid NULL, decision_reason varchar(1000) NULL';
    private const SCOPE = 'scope_type varchar(32) NOT NULL, company_id uuid NULL, factory_id uuid NULL, unit_id uuid NULL, floor_id uuid NULL, line_id uuid NULL, department_id uuid NULL';

    public function up(): void
    {
        $this->requirePostgreSql();

        $this->create('provisioning_requests', self::TM.', status varchar(32) NOT NULL, '.self::EFF.', intended_login_blind_index varchar(255) NOT NULL, intended_login_blind_index_key_version integer NOT NULL, intended_pii_ciphertext bytea NOT NULL, intended_pii_nonce bytea NOT NULL, intended_pii_auth_tag bytea NOT NULL, intended_pii_algorithm varchar(32) NOT NULL, intended_pii_key_version integer NOT NULL, intended_encrypted_data_key_reference varchar(255) NOT NULL, population_type varchar(32) NOT NULL, source_type varchar(32) NOT NULL, source_system varchar(64) NULL, source_subject_blind_index varchar(255) NULL, source_subject_blind_index_key_version integer NULL, source_event_reference varchar(255) NULL, requester_membership_id uuid NOT NULL, sponsor_membership_id uuid NULL, reason_category varchar(64) NOT NULL, business_justification varchar(1000) NOT NULL, ticket_reference varchar(128) NULL, requested_profile_code varchar(64) NOT NULL, '.self::SCOPE.', idempotency_key varchar(128) NOT NULL, correlation_id uuid NOT NULL');
        $this->create('invitations', self::TM.', status varchar(32) NOT NULL, provisioning_request_id uuid NOT NULL, intended_canonical_identity_id uuid NULL, verifier varchar(255) NOT NULL, invitation_kind varchar(32) NOT NULL, attempt_ordinal smallint NOT NULL, issued_at timestamp(6) with time zone NOT NULL, expires_at timestamp(6) with time zone NOT NULL, consumed_at timestamp(6) with time zone NULL, revoked_at timestamp(6) with time zone NULL, revoked_by uuid NULL, revoke_reason varchar(1000) NULL, supersedes_invitation_id uuid NULL, rolling_group_hash varchar(255) NOT NULL, correlation_id uuid NOT NULL');
        $this->create('invitation_delivery_attempts', self::TI.', invitation_id uuid NOT NULL, attempted_at timestamp(6) with time zone NOT NULL, channel varchar(32) NOT NULL, provider varchar(64) NOT NULL, provider_reference_hash varchar(255) NULL, outcome varchar(32) NOT NULL, outcome_recorded_at timestamp(6) with time zone NOT NULL, redacted_evidence_json jsonb NULL, correlation_id uuid NOT NULL');
        $this->create('invitation_clearance_requests', self::TM.', status varchar(32) NOT NULL, '.self::DEC.', provisioning_request_id uuid NOT NULL, trigger_snapshot_json jsonb NOT NULL, root_cause varchar(1000) NOT NULL, verified_destination_hash varchar(255) NOT NULL, corrective_action varchar(1000) NOT NULL, sponsor_revalidated_at timestamp(6) with time zone NULL, requested_by_membership_id uuid NOT NULL, requested_at timestamp(6) with time zone NOT NULL, checker_membership_id uuid NULL, request_hash varchar(255) NOT NULL, correlation_id uuid NOT NULL');
        $this->create('identity_reconciliation_cases', self::TM.', status varchar(32) NOT NULL, '.self::DEC.', provisioning_request_id uuid NULL, source_type varchar(32) NOT NULL, source_system varchar(64) NOT NULL, source_subject_blind_index varchar(255) NOT NULL, source_subject_blind_index_key_version integer NOT NULL, source_event_reference varchar(255) NOT NULL, source_version varchar(64) NOT NULL, source_event_at timestamp(6) with time zone NOT NULL, candidate_identity_id uuid NULL, conflicting_identity_id uuid NULL, quarantine_reason varchar(64) NOT NULL, reviewer_membership_id uuid NULL, correlation_id uuid NOT NULL');
        $this->create('identity_reconciliation_evidence', self::TI.', reconciliation_case_id uuid NOT NULL, evidence_type varchar(64) NOT NULL, evidence_reference varchar(255) NOT NULL, evidence_hash varchar(255) NOT NULL, redacted_summary varchar(1000) NOT NULL, observed_at timestamp(6) with time zone NOT NULL, source_version varchar(64) NULL');
        $this->create('sponsored_access_grants', self::TM.', status varchar(32) NOT NULL, '.self::EFF.', '.self::DEC.', tenant_membership_id uuid NOT NULL, sponsor_membership_id uuid NOT NULL, provisioning_request_id uuid NULL, predecessor_grant_id uuid NULL, contract_reference varchar(128) NOT NULL, business_need varchar(1000) NOT NULL, profile_code varchar(64) NOT NULL, '.self::SCOPE.', requested_by_membership_id uuid NOT NULL, checker_membership_id uuid NULL, request_hash varchar(255) NOT NULL, expired_at timestamp(6) with time zone NULL, revoked_at timestamp(6) with time zone NULL, revoke_reason varchar(1000) NULL');
        $this->create('provisioning_events', self::TI.', event_type varchar(64) NOT NULL, aggregate_type varchar(32) NOT NULL, aggregate_id uuid NOT NULL, actor_identity_id uuid NULL, actor_membership_id uuid NULL, occurred_at timestamp(6) with time zone NOT NULL, previous_state varchar(32) NULL, new_state varchar(32) NOT NULL, reason varchar(1000) NULL, redacted_payload_json jsonb NULL, idempotency_key varchar(128) NOT NULL, correlation_id uuid NOT NULL');
        $this->create('invitation_admission_attempts', self::TI.', limit_key_hash varchar(255) NOT NULL, provisioning_request_id uuid NOT NULL, invitation_id uuid NULL, attempt_kind varchar(32) NOT NULL, attempted_at timestamp(6) with time zone NOT NULL, window_started_at timestamp(6) with time zone NOT NULL, threshold smallint NOT NULL, qualifying_count_before smallint NOT NULL, decision varchar(16) NOT NULL, decision_reason varchar(64) NOT NULL, clearance_request_id uuid NULL, actor_membership_id uuid NOT NULL, correlation_id uuid NOT NULL');
    }

    public function down(): void
    {
        $this->requirePostgreSql();
        foreach (['invitation_admission_attempts', 'provisioning_events', 'sponsored_access_grants', 'identity_reconciliation_evidence', 'identity_reconciliation_cases', 'invitation_clearance_requests', 'invitation_delivery_attempts', 'invitations', 'provisioning_requests'] as $table) {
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
            throw new RuntimeException('CORE-MIG-006 requires PostgreSQL; no compatibility fallback is permitted.');
        }
    }
};
