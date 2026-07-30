<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TENANT_MUTABLE = 'id uuid NOT NULL, tenant_id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';

    private const GLOBAL_MUTABLE = 'id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';

    private const EFFECTIVE = 'effective_from timestamp(6) with time zone NOT NULL, effective_to timestamp(6) with time zone NULL';

    private const DECISION = 'decision_at timestamp(6) with time zone NULL, decided_by uuid NULL, decision_reason varchar(1000) NULL';

    private const TYPED_SCOPE = 'scope_type varchar(32) NOT NULL, company_id uuid NULL, factory_id uuid NULL, unit_id uuid NULL, floor_id uuid NULL, line_id uuid NULL, department_id uuid NULL';

    public function up(): void
    {
        $this->requirePostgreSql();

        $this->create('membership_org_assignments', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, '.self::EFFECTIVE.', tenant_membership_id uuid NOT NULL, '.self::TYPED_SCOPE.', is_primary boolean NOT NULL DEFAULT false, grant_reason varchar(1000) NOT NULL, granted_by uuid NOT NULL, revoked_at timestamp(6) with time zone NULL, revoked_by uuid NULL, revoke_reason varchar(1000) NULL');

        $this->create('roles', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, code varchar(64) NOT NULL, name_en varchar(200) NOT NULL, name_bn varchar(200) NULL, description varchar(1000) NULL, risk_class varchar(16) NOT NULL, max_scope_type varchar(32) NOT NULL, is_system_template boolean NOT NULL DEFAULT false, deactivated_at timestamp(6) with time zone NULL, deactivation_reason varchar(1000) NULL');

        $this->create('permissions', self::GLOBAL_MUTABLE.', status varchar(32) NOT NULL, code varchar(128) NOT NULL, module_code varchar(64) NOT NULL, action_code varchar(64) NOT NULL, risk_class varchar(16) NOT NULL, max_scope_type varchar(32) NOT NULL, description varchar(1000) NOT NULL, introduced_version varchar(32) NOT NULL, retired_at timestamp(6) with time zone NULL');

        $this->create('role_permissions', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, '.self::EFFECTIVE.', role_id uuid NOT NULL, permission_id uuid NOT NULL, grant_reason varchar(1000) NOT NULL, granted_by uuid NOT NULL, revoked_at timestamp(6) with time zone NULL, revoked_by uuid NULL, revoke_reason varchar(1000) NULL');

        $this->create('membership_role_assignments', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, '.self::EFFECTIVE.', tenant_membership_id uuid NOT NULL, role_id uuid NOT NULL, '.self::TYPED_SCOPE.', access_request_id uuid NULL, grant_reason varchar(1000) NOT NULL, granted_by uuid NOT NULL, revoked_at timestamp(6) with time zone NULL, revoked_by uuid NULL, revoke_reason varchar(1000) NULL');

        $this->create('access_requests', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, '.self::EFFECTIVE.', '.self::DECISION.', request_type varchar(32) NOT NULL, control_class varchar(16) NOT NULL, maker_membership_id uuid NOT NULL, target_membership_id uuid NOT NULL, checker_membership_id uuid NULL, role_id uuid NULL, permission_id uuid NULL, '.self::TYPED_SCOPE.', reason varchar(1000) NOT NULL, ticket_reference varchar(128) NULL, request_hash varchar(255) NOT NULL, approval_expires_at timestamp(6) with time zone NULL, applied_at timestamp(6) with time zone NULL, apply_result varchar(32) NULL, correlation_id uuid NOT NULL');

        $this->create('emergency_access_grants', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, '.self::EFFECTIVE.', incident_reference varchar(128) NOT NULL, incident_commander_membership_id uuid NOT NULL, target_membership_id uuid NOT NULL, role_id uuid NULL, permission_bundle_json jsonb NOT NULL, '.self::TYPED_SCOPE.', reason varchar(1000) NOT NULL, activated_at timestamp(6) with time zone NOT NULL, auto_revoke_at timestamp(6) with time zone NOT NULL, revoked_at timestamp(6) with time zone NULL, review_due_at timestamp(6) with time zone NOT NULL, reviewed_at timestamp(6) with time zone NULL, reviewed_by_membership_id uuid NULL, review_result varchar(32) NULL, correlation_id uuid NOT NULL');

        $this->create('access_recertifications', self::TENANT_MUTABLE.', status varchar(32) NOT NULL, '.self::DECISION.', membership_role_assignment_id uuid NULL, membership_org_assignment_id uuid NULL, emergency_access_grant_id uuid NULL, sponsored_access_grant_id uuid NULL, risk_class varchar(16) NOT NULL, owner_membership_id uuid NOT NULL, due_at timestamp(6) with time zone NOT NULL, reviewer_membership_id uuid NULL, decision varchar(32) NULL, next_due_at timestamp(6) with time zone NULL, correlation_id uuid NOT NULL');
    }

    public function down(): void
    {
        $this->requirePostgreSql();

        foreach (['access_recertifications', 'emergency_access_grants', 'access_requests', 'membership_role_assignments', 'role_permissions', 'permissions', 'roles', 'membership_org_assignments'] as $table) {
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
            throw new RuntimeException('CORE-MIG-004 requires PostgreSQL; no compatibility fallback is permitted.');
        }
    }
};
