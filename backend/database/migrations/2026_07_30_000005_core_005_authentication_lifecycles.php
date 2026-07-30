<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const MUTABLE = 'id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL, updated_at timestamp(6) with time zone NOT NULL, updated_by uuid NULL, version_no integer NOT NULL DEFAULT 1';

    private const IMMUTABLE = 'id uuid NOT NULL, created_at timestamp(6) with time zone NOT NULL, created_by uuid NULL';

    private const SOURCE = 'ip_address inet NULL, user_agent varchar(512) NULL, device_fingerprint_hash varchar(255) NULL';

    public function up(): void
    {
        $this->requirePostgreSql();

        $this->create('password_credentials', self::MUTABLE.', canonical_identity_id uuid NOT NULL, verifier varchar(255) NOT NULL, algorithm varchar(32) NOT NULL, parameters_json jsonb NOT NULL, verifier_version integer NOT NULL, password_changed_at timestamp(6) with time zone NOT NULL, force_change boolean NOT NULL DEFAULT false, force_change_reason varchar(64) NULL, credential_status varchar(32) NOT NULL');
        $this->create('password_history', self::IMMUTABLE.', canonical_identity_id uuid NOT NULL, verifier varchar(255) NOT NULL, algorithm varchar(32) NOT NULL, parameters_json jsonb NOT NULL, verifier_version integer NOT NULL, replaced_at timestamp(6) with time zone NOT NULL, ordinal smallint NOT NULL');
        $this->create('authenticators', self::MUTABLE.', status varchar(32) NOT NULL, canonical_identity_id uuid NOT NULL, factor_type varchar(32) NOT NULL, display_name varchar(100) NOT NULL, webauthn_credential_id_hash varchar(255) NULL, webauthn_public_key bytea NULL, webauthn_sign_count bigint NULL, webauthn_aaguid uuid NULL, totp_seed_ciphertext bytea NULL, totp_nonce bytea NULL, totp_auth_tag bytea NULL, totp_algorithm varchar(32) NULL, totp_key_version integer NULL, totp_encrypted_data_key_reference varchar(255) NULL, enrolled_at timestamp(6) with time zone NOT NULL, last_used_at timestamp(6) with time zone NULL, revoked_at timestamp(6) with time zone NULL, revoked_by uuid NULL, revoke_reason varchar(1000) NULL');
        $this->create('recovery_code_sets', self::MUTABLE.', status varchar(32) NOT NULL, canonical_identity_id uuid NOT NULL, set_version integer NOT NULL, issued_at timestamp(6) with time zone NOT NULL, issued_by uuid NOT NULL, acknowledged_at timestamp(6) with time zone NULL, revoked_at timestamp(6) with time zone NULL, revoked_reason varchar(64) NULL');
        $this->create('recovery_codes', self::IMMUTABLE.', recovery_code_set_id uuid NOT NULL, code_ordinal smallint NOT NULL, verifier varchar(255) NOT NULL, consumed_at timestamp(6) with time zone NULL, consumed_session_id uuid NULL, revoked_at timestamp(6) with time zone NULL');
        $this->create('password_reset_requests', self::MUTABLE.', status varchar(32) NOT NULL, '.self::SOURCE.', canonical_identity_id uuid NOT NULL, verifier varchar(255) NOT NULL, requested_at timestamp(6) with time zone NOT NULL, issued_at timestamp(6) with time zone NOT NULL, expires_at timestamp(6) with time zone NOT NULL, consumed_at timestamp(6) with time zone NULL, superseded_by_id uuid NULL, revoked_at timestamp(6) with time zone NULL, correlation_id uuid NOT NULL, delivery_channel varchar(32) NOT NULL, delivery_reference_hash varchar(255) NULL');
        $this->create('web_sessions', self::MUTABLE.', status varchar(32) NOT NULL, '.self::SOURCE.', canonical_identity_id uuid NOT NULL, tenant_membership_id uuid NULL, current_org_assignment_id uuid NULL, session_verifier varchar(255) NOT NULL, session_class varchar(32) NOT NULL, issued_at timestamp(6) with time zone NOT NULL, last_used_at timestamp(6) with time zone NOT NULL, idle_expires_at timestamp(6) with time zone NOT NULL, absolute_expires_at timestamp(6) with time zone NOT NULL, revoked_at timestamp(6) with time zone NULL, revoked_by uuid NULL, revoke_reason varchar(64) NULL, correlation_id uuid NOT NULL');
    }

    public function down(): void
    {
        $this->requirePostgreSql();

        foreach (['web_sessions', 'password_reset_requests', 'recovery_codes', 'recovery_code_sets', 'authenticators', 'password_history', 'password_credentials'] as $table) {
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
            throw new RuntimeException('CORE-MIG-005 requires PostgreSQL; no compatibility fallback is permitted.');
        }
    }
};
