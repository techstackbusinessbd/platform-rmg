<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Create the approved identity and membership root tables.
     */
    public function up(): void
    {
        $this->requirePostgreSql();

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.tenants (
                id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                code varchar(32) NOT NULL,
                name_en varchar(200) NOT NULL,
                name_bn varchar(200) NULL,
                status varchar(32) NOT NULL,
                default_timezone varchar(64) NOT NULL,
                default_locale varchar(16) NOT NULL,
                deactivated_at timestamp(6) with time zone NULL,
                deactivated_by uuid NULL,
                deactivation_reason varchar(1000) NULL,
                CONSTRAINT pk_tenants PRIMARY KEY (id)
            )
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.canonical_identities (
                id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                identity_type varchar(32) NOT NULL,
                pii_ciphertext bytea NOT NULL,
                pii_nonce bytea NOT NULL,
                pii_auth_tag bytea NOT NULL,
                pii_algorithm varchar(32) NOT NULL,
                pii_key_version integer NOT NULL,
                encrypted_data_key_reference varchar(255) NOT NULL,
                display_name varchar(200) NOT NULL,
                identity_status varchar(32) NOT NULL,
                email_verified_at timestamp(6) with time zone NULL,
                security_hold_until timestamp(6) with time zone NULL,
                security_hold_reason varchar(64) NULL,
                locked_at timestamp(6) with time zone NULL,
                lock_reason varchar(1000) NULL,
                last_authenticated_at timestamp(6) with time zone NULL,
                deactivated_at timestamp(6) with time zone NULL,
                CONSTRAINT pk_canonical_identities PRIMARY KEY (id)
            )
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.tenant_memberships (
                id uuid NOT NULL,
                tenant_id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                status varchar(32) NOT NULL,
                effective_from timestamp(6) with time zone NOT NULL,
                effective_to timestamp(6) with time zone NULL,
                canonical_identity_id uuid NOT NULL,
                membership_type varchar(32) NOT NULL,
                display_name_override varchar(200) NULL,
                source_type varchar(32) NOT NULL,
                sponsor_membership_id uuid NULL,
                contract_reference varchar(128) NULL,
                suspended_at timestamp(6) with time zone NULL,
                suspended_by uuid NULL,
                suspension_reason varchar(1000) NULL,
                deactivated_at timestamp(6) with time zone NULL,
                deactivated_by uuid NULL,
                deactivation_reason varchar(1000) NULL,
                CONSTRAINT pk_tenant_memberships PRIMARY KEY (id)
            )
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.bootstrap_states (
                id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                environment_key_hash varchar(255) NOT NULL,
                bootstrap_status varchar(32) NOT NULL,
                active_invitation_id uuid NULL,
                enabled_at timestamp(6) with time zone NULL,
                enabled_by_system_actor varchar(64) NULL,
                approved_ticket_reference varchar(128) NULL,
                invitation_issued_at timestamp(6) with time zone NULL,
                activated_at timestamp(6) with time zone NULL,
                setup_completed_at timestamp(6) with time zone NULL,
                sealed_at timestamp(6) with time zone NULL,
                sealed_reason varchar(64) NULL,
                correlation_id uuid NULL,
                CONSTRAINT pk_bootstrap_states PRIMARY KEY (id)
            )
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TABLE public.identity_blind_index_versions (
                id uuid NOT NULL,
                created_at timestamp(6) with time zone NOT NULL,
                created_by uuid NULL,
                updated_at timestamp(6) with time zone NOT NULL,
                updated_by uuid NULL,
                version_no integer NOT NULL DEFAULT 1,
                effective_from timestamp(6) with time zone NOT NULL,
                effective_to timestamp(6) with time zone NULL,
                canonical_identity_id uuid NOT NULL,
                index_kind varchar(16) NOT NULL,
                key_version integer NOT NULL,
                blind_index varchar(255) NOT NULL,
                is_primary boolean NOT NULL DEFAULT false,
                backfilled_at timestamp(6) with time zone NULL,
                retired_at timestamp(6) with time zone NULL,
                retirement_approval_request_id uuid NULL,
                CONSTRAINT pk_identity_blind_index_versions PRIMARY KEY (id)
            )
            SQL);
    }

    /**
     * Drop the empty/synthetic root tables in reverse dependency order.
     */
    public function down(): void
    {
        $this->requirePostgreSql();

        DB::unprepared('DROP TABLE IF EXISTS public.identity_blind_index_versions RESTRICT');
        DB::unprepared('DROP TABLE IF EXISTS public.bootstrap_states RESTRICT');
        DB::unprepared('DROP TABLE IF EXISTS public.tenant_memberships RESTRICT');
        DB::unprepared('DROP TABLE IF EXISTS public.canonical_identities RESTRICT');
        DB::unprepared('DROP TABLE IF EXISTS public.tenants RESTRICT');
    }

    private function requirePostgreSql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            throw new RuntimeException(
                'CORE-MIG-002 requires PostgreSQL; no compatibility fallback is permitted.'
            );
        }
    }
};
