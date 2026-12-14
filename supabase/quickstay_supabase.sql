--
-- PostgreSQL database dump
--


-- Dumped from database version 16.16 (Ubuntu 16.16-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.16 (Ubuntu 16.16-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.verification_documents DROP CONSTRAINT IF EXISTS verification_documents_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.verification_documents DROP CONSTRAINT IF EXISTS verification_documents_owner_verification_id_foreign;
ALTER TABLE IF EXISTS ONLY public.user_roles DROP CONSTRAINT IF EXISTS user_roles_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.user_roles DROP CONSTRAINT IF EXISTS user_roles_role_id_foreign;
ALTER TABLE IF EXISTS ONLY public.user_roles DROP CONSTRAINT IF EXISTS user_roles_assigned_by_foreign;
ALTER TABLE IF EXISTS ONLY public.tenants DROP CONSTRAINT IF EXISTS tenants_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tenants DROP CONSTRAINT IF EXISTS tenants_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tenants DROP CONSTRAINT IF EXISTS tenants_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tenants DROP CONSTRAINT IF EXISTS tenants_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tenants DROP CONSTRAINT IF EXISTS tenants_bedspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.system_settings DROP CONSTRAINT IF EXISTS system_settings_updated_by_foreign;
ALTER TABLE IF EXISTS ONLY public.support_tickets DROP CONSTRAINT IF EXISTS support_tickets_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.support_tickets DROP CONSTRAINT IF EXISTS support_tickets_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.support_tickets DROP CONSTRAINT IF EXISTS support_tickets_assigned_to_foreign;
ALTER TABLE IF EXISTS ONLY public.rooms DROP CONSTRAINT IF EXISTS rooms_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.roommates DROP CONSTRAINT IF EXISTS roommates_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_moderated_by_foreign;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_contract_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_tenant_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_bedspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_application_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_tenant_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_tenant_record_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_bedspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_application_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_tenant_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_reviewed_by_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_inquiry_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_bedspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_tenant_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_contract_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_bedspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.property_images DROP CONSTRAINT IF EXISTS property_images_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.property_feedback DROP CONSTRAINT IF EXISTS property_feedback_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.property_feedback DROP CONSTRAINT IF EXISTS property_feedback_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_renter_id_foreign;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_location_id_foreign;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_approved_by_foreign;
ALTER TABLE IF EXISTS ONLY public.permission_role DROP CONSTRAINT IF EXISTS permission_role_role_id_foreign;
ALTER TABLE IF EXISTS ONLY public.permission_role DROP CONSTRAINT IF EXISTS permission_role_permission_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_verified_by_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_tenant_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_reservation_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_invoice_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_contract_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payment_events DROP CONSTRAINT IF EXISTS payment_events_payment_id_foreign;
ALTER TABLE IF EXISTS ONLY public.payment_events DROP CONSTRAINT IF EXISTS payment_events_actor_id_foreign;
ALTER TABLE IF EXISTS ONLY public.owner_verifications DROP CONSTRAINT IF EXISTS owner_verifications_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.owner_verifications DROP CONSTRAINT IF EXISTS owner_verifications_reviewed_by_foreign;
ALTER TABLE IF EXISTS ONLY public.notifications DROP CONSTRAINT IF EXISTS notifications_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_receiver_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_conversation_id_foreign;
ALTER TABLE IF EXISTS ONLY public.maintenance_requests DROP CONSTRAINT IF EXISTS maintenance_requests_tenant_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.maintenance_requests DROP CONSTRAINT IF EXISTS maintenance_requests_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.maintenance_requests DROP CONSTRAINT IF EXISTS maintenance_requests_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.maintenance_requests DROP CONSTRAINT IF EXISTS maintenance_requests_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.maintenance_requests DROP CONSTRAINT IF EXISTS maintenance_requests_bedspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.inquiries DROP CONSTRAINT IF EXISTS inquiries_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.inquiries DROP CONSTRAINT IF EXISTS inquiries_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.house_rules DROP CONSTRAINT IF EXISTS house_rules_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.house_amenities DROP CONSTRAINT IF EXISTS house_amenities_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.house_amenities DROP CONSTRAINT IF EXISTS house_amenities_amenity_id_foreign;
ALTER TABLE IF EXISTS ONLY public.favorites DROP CONSTRAINT IF EXISTS favorites_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.favorites DROP CONSTRAINT IF EXISTS favorites_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.expenses DROP CONSTRAINT IF EXISTS expenses_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.expenses DROP CONSTRAINT IF EXISTS expenses_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.conversations DROP CONSTRAINT IF EXISTS conversations_tenant_id_foreign;
ALTER TABLE IF EXISTS ONLY public.conversations DROP CONSTRAINT IF EXISTS conversations_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.conversations DROP CONSTRAINT IF EXISTS conversations_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bedspaces DROP CONSTRAINT IF EXISTS bedspaces_room_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bedspaces DROP CONSTRAINT IF EXISTS bedspaces_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bedspaces DROP CONSTRAINT IF EXISTS bedspaces_active_tenant_id_foreign;
ALTER TABLE IF EXISTS ONLY public.audit_logs DROP CONSTRAINT IF EXISTS audit_logs_actor_id_foreign;
DROP INDEX IF EXISTS public.users_account_status_index;
DROP INDEX IF EXISTS public.tenants_status_index;
DROP INDEX IF EXISTS public.support_tickets_status_index;
DROP INDEX IF EXISTS public.sessions_user_id_index;
DROP INDEX IF EXISTS public.sessions_last_activity_index;
DROP INDEX IF EXISTS public.rooms_status_index;
DROP INDEX IF EXISTS public.reviews_status_index;
DROP INDEX IF EXISTS public.reservations_status_index;
DROP INDEX IF EXISTS public.rental_contracts_status_index;
DROP INDEX IF EXISTS public.rental_applications_status_index;
DROP INDEX IF EXISTS public.rent_invoices_status_index;
DROP INDEX IF EXISTS public.properties_publication_status_index;
DROP INDEX IF EXISTS public.properties_province_index;
DROP INDEX IF EXISTS public.properties_barangay_index;
DROP INDEX IF EXISTS public.payments_status_index;
DROP INDEX IF EXISTS public.owner_verifications_status_index;
DROP INDEX IF EXISTS public.notifications_user_id_is_read_index;
DROP INDEX IF EXISTS public.notifications_is_read_index;
DROP INDEX IF EXISTS public.maintenance_requests_status_index;
DROP INDEX IF EXISTS public.locations_province_index;
DROP INDEX IF EXISTS public.locations_municipality_index;
DROP INDEX IF EXISTS public.locations_barangay_index;
DROP INDEX IF EXISTS public.jobs_queue_index;
DROP INDEX IF EXISTS public.bedspaces_status_index;
DROP INDEX IF EXISTS public.bedspaces_active_tenant_unique;
DROP INDEX IF EXISTS public.audit_logs_entity_type_index;
DROP INDEX IF EXISTS public.audit_logs_entity_id_index;
DROP INDEX IF EXISTS public.audit_logs_action_index;
ALTER TABLE IF EXISTS ONLY public.verification_documents DROP CONSTRAINT IF EXISTS verification_documents_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_email_unique;
ALTER TABLE IF EXISTS ONLY public.user_roles DROP CONSTRAINT IF EXISTS user_roles_user_id_role_id_unique;
ALTER TABLE IF EXISTS ONLY public.user_roles DROP CONSTRAINT IF EXISTS user_roles_pkey;
ALTER TABLE IF EXISTS ONLY public.tenants DROP CONSTRAINT IF EXISTS tenants_pkey;
ALTER TABLE IF EXISTS ONLY public.system_settings DROP CONSTRAINT IF EXISTS system_settings_pkey;
ALTER TABLE IF EXISTS ONLY public.system_settings DROP CONSTRAINT IF EXISTS system_settings_key_unique;
ALTER TABLE IF EXISTS ONLY public.support_tickets DROP CONSTRAINT IF EXISTS support_tickets_ticket_number_unique;
ALTER TABLE IF EXISTS ONLY public.support_tickets DROP CONSTRAINT IF EXISTS support_tickets_pkey;
ALTER TABLE IF EXISTS ONLY public.sessions DROP CONSTRAINT IF EXISTS sessions_pkey;
ALTER TABLE IF EXISTS ONLY public.rooms DROP CONSTRAINT IF EXISTS rooms_property_id_room_number_unique;
ALTER TABLE IF EXISTS ONLY public.rooms DROP CONSTRAINT IF EXISTS rooms_pkey;
ALTER TABLE IF EXISTS ONLY public.roommates DROP CONSTRAINT IF EXISTS roommates_pkey;
ALTER TABLE IF EXISTS ONLY public.roles DROP CONSTRAINT IF EXISTS roles_slug_unique;
ALTER TABLE IF EXISTS ONLY public.roles DROP CONSTRAINT IF EXISTS roles_pkey;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_pkey;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_reservation_code_unique;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_pkey;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_pkey;
ALTER TABLE IF EXISTS ONLY public.rental_contracts DROP CONSTRAINT IF EXISTS rental_contracts_contract_number_unique;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_pkey;
ALTER TABLE IF EXISTS ONLY public.rental_applications DROP CONSTRAINT IF EXISTS rental_applications_application_number_unique;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_pkey;
ALTER TABLE IF EXISTS ONLY public.rent_invoices DROP CONSTRAINT IF EXISTS rent_invoices_invoice_number_unique;
ALTER TABLE IF EXISTS ONLY public.property_images DROP CONSTRAINT IF EXISTS property_images_pkey;
ALTER TABLE IF EXISTS ONLY public.property_feedback DROP CONSTRAINT IF EXISTS property_feedback_pkey;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_pkey;
ALTER TABLE IF EXISTS ONLY public.permissions DROP CONSTRAINT IF EXISTS permissions_slug_unique;
ALTER TABLE IF EXISTS ONLY public.permissions DROP CONSTRAINT IF EXISTS permissions_pkey;
ALTER TABLE IF EXISTS ONLY public.permission_role DROP CONSTRAINT IF EXISTS permission_role_pkey;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_receipt_number_unique;
ALTER TABLE IF EXISTS ONLY public.payments DROP CONSTRAINT IF EXISTS payments_pkey;
ALTER TABLE IF EXISTS ONLY public.payment_events DROP CONSTRAINT IF EXISTS payment_events_pkey;
ALTER TABLE IF EXISTS ONLY public.password_reset_tokens DROP CONSTRAINT IF EXISTS password_reset_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.owner_verifications DROP CONSTRAINT IF EXISTS owner_verifications_pkey;
ALTER TABLE IF EXISTS ONLY public.notifications DROP CONSTRAINT IF EXISTS notifications_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_pkey;
ALTER TABLE IF EXISTS ONLY public.maintenance_requests DROP CONSTRAINT IF EXISTS maintenance_requests_pkey;
ALTER TABLE IF EXISTS ONLY public.locations DROP CONSTRAINT IF EXISTS locations_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.inquiries DROP CONSTRAINT IF EXISTS inquiries_pkey;
ALTER TABLE IF EXISTS ONLY public.house_rules DROP CONSTRAINT IF EXISTS house_rules_pkey;
ALTER TABLE IF EXISTS ONLY public.house_amenities DROP CONSTRAINT IF EXISTS house_amenities_property_id_amenity_id_unique;
ALTER TABLE IF EXISTS ONLY public.house_amenities DROP CONSTRAINT IF EXISTS house_amenities_pkey;
ALTER TABLE IF EXISTS ONLY public.favorites DROP CONSTRAINT IF EXISTS favorites_user_id_property_id_unique;
ALTER TABLE IF EXISTS ONLY public.favorites DROP CONSTRAINT IF EXISTS favorites_pkey;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.expenses DROP CONSTRAINT IF EXISTS expenses_pkey;
ALTER TABLE IF EXISTS ONLY public.conversations DROP CONSTRAINT IF EXISTS conversations_property_id_tenant_id_owner_id_unique;
ALTER TABLE IF EXISTS ONLY public.conversations DROP CONSTRAINT IF EXISTS conversations_pkey;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.bedspaces DROP CONSTRAINT IF EXISTS bedspaces_room_id_bed_code_unique;
ALTER TABLE IF EXISTS ONLY public.bedspaces DROP CONSTRAINT IF EXISTS bedspaces_pkey;
ALTER TABLE IF EXISTS ONLY public.audit_logs DROP CONSTRAINT IF EXISTS audit_logs_pkey;
ALTER TABLE IF EXISTS ONLY public.amenities DROP CONSTRAINT IF EXISTS amenities_slug_unique;
ALTER TABLE IF EXISTS ONLY public.amenities DROP CONSTRAINT IF EXISTS amenities_pkey;
ALTER TABLE IF EXISTS public.verification_documents ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.users ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.user_roles ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.tenants ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.system_settings ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.support_tickets ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.rooms ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.roommates ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.roles ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.reviews ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.reservations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.rental_contracts ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.rental_applications ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.rent_invoices ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.property_images ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.property_feedback ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.properties ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.permissions ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.payments ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.payment_events ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.owner_verifications ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.notifications ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.messages ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.maintenance_requests ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.locations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.inquiries ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.house_rules ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.house_amenities ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.favorites ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.expenses ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.conversations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.bedspaces ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.audit_logs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.amenities ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.verification_documents_id_seq;
DROP TABLE IF EXISTS public.verification_documents;
DROP SEQUENCE IF EXISTS public.users_id_seq;
DROP TABLE IF EXISTS public.users;
DROP SEQUENCE IF EXISTS public.user_roles_id_seq;
DROP TABLE IF EXISTS public.user_roles;
DROP SEQUENCE IF EXISTS public.tenants_id_seq;
DROP TABLE IF EXISTS public.tenants;
DROP SEQUENCE IF EXISTS public.system_settings_id_seq;
DROP TABLE IF EXISTS public.system_settings;
DROP SEQUENCE IF EXISTS public.support_tickets_id_seq;
DROP TABLE IF EXISTS public.support_tickets;
DROP TABLE IF EXISTS public.sessions;
DROP SEQUENCE IF EXISTS public.rooms_id_seq;
DROP TABLE IF EXISTS public.rooms;
DROP SEQUENCE IF EXISTS public.roommates_id_seq;
DROP TABLE IF EXISTS public.roommates;
DROP SEQUENCE IF EXISTS public.roles_id_seq;
DROP TABLE IF EXISTS public.roles;
DROP SEQUENCE IF EXISTS public.reviews_id_seq;
DROP TABLE IF EXISTS public.reviews;
DROP SEQUENCE IF EXISTS public.reservations_id_seq;
DROP TABLE IF EXISTS public.reservations;
DROP SEQUENCE IF EXISTS public.rental_contracts_id_seq;
DROP TABLE IF EXISTS public.rental_contracts;
DROP SEQUENCE IF EXISTS public.rental_applications_id_seq;
DROP TABLE IF EXISTS public.rental_applications;
DROP SEQUENCE IF EXISTS public.rent_invoices_id_seq;
DROP TABLE IF EXISTS public.rent_invoices;
DROP SEQUENCE IF EXISTS public.property_images_id_seq;
DROP TABLE IF EXISTS public.property_images;
DROP SEQUENCE IF EXISTS public.property_feedback_id_seq;
DROP TABLE IF EXISTS public.property_feedback;
DROP SEQUENCE IF EXISTS public.properties_id_seq;
DROP TABLE IF EXISTS public.properties;
DROP SEQUENCE IF EXISTS public.permissions_id_seq;
DROP TABLE IF EXISTS public.permissions;
DROP TABLE IF EXISTS public.permission_role;
DROP SEQUENCE IF EXISTS public.payments_id_seq;
DROP TABLE IF EXISTS public.payments;
DROP SEQUENCE IF EXISTS public.payment_events_id_seq;
DROP TABLE IF EXISTS public.payment_events;
DROP TABLE IF EXISTS public.password_reset_tokens;
DROP SEQUENCE IF EXISTS public.owner_verifications_id_seq;
DROP TABLE IF EXISTS public.owner_verifications;
DROP SEQUENCE IF EXISTS public.notifications_id_seq;
DROP TABLE IF EXISTS public.notifications;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP SEQUENCE IF EXISTS public.messages_id_seq;
DROP TABLE IF EXISTS public.messages;
DROP SEQUENCE IF EXISTS public.maintenance_requests_id_seq;
DROP TABLE IF EXISTS public.maintenance_requests;
DROP SEQUENCE IF EXISTS public.locations_id_seq;
DROP TABLE IF EXISTS public.locations;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP SEQUENCE IF EXISTS public.inquiries_id_seq;
DROP TABLE IF EXISTS public.inquiries;
DROP SEQUENCE IF EXISTS public.house_rules_id_seq;
DROP TABLE IF EXISTS public.house_rules;
DROP SEQUENCE IF EXISTS public.house_amenities_id_seq;
DROP TABLE IF EXISTS public.house_amenities;
DROP SEQUENCE IF EXISTS public.favorites_id_seq;
DROP TABLE IF EXISTS public.favorites;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP SEQUENCE IF EXISTS public.expenses_id_seq;
DROP TABLE IF EXISTS public.expenses;
DROP SEQUENCE IF EXISTS public.conversations_id_seq;
DROP TABLE IF EXISTS public.conversations;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
DROP SEQUENCE IF EXISTS public.bedspaces_id_seq;
DROP TABLE IF EXISTS public.bedspaces;
DROP SEQUENCE IF EXISTS public.audit_logs_id_seq;
DROP TABLE IF EXISTS public.audit_logs;
DROP SEQUENCE IF EXISTS public.amenities_id_seq;
DROP TABLE IF EXISTS public.amenities;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: amenities; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.amenities (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    category character varying(255) DEFAULT 'facilities'::character varying NOT NULL,
    icon character varying(255) DEFAULT 'check'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: amenities_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.amenities_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: amenities_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.amenities_id_seq OWNED BY public.amenities.id;


--
-- Name: audit_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.audit_logs (
    id bigint NOT NULL,
    actor_id bigint,
    actor_role character varying(255),
    action character varying(255) NOT NULL,
    entity_type character varying(255) NOT NULL,
    entity_id bigint,
    ip_address character varying(45),
    metadata json,
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: audit_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.audit_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: audit_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.audit_logs_id_seq OWNED BY public.audit_logs.id;


--
-- Name: bedspaces; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bedspaces (
    id bigint NOT NULL,
    room_id bigint NOT NULL,
    property_id bigint NOT NULL,
    bed_code character varying(255) NOT NULL,
    monthly_rate numeric(10,2) NOT NULL,
    status character varying(255) DEFAULT 'available'::character varying NOT NULL,
    active_tenant_id bigint,
    occupied_at timestamp(0) without time zone,
    notes character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: bedspaces_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bedspaces_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bedspaces_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bedspaces_id_seq OWNED BY public.bedspaces.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: conversations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.conversations (
    id bigint NOT NULL,
    property_id bigint,
    tenant_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    last_message_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: conversations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.conversations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: conversations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.conversations_id_seq OWNED BY public.conversations.id;


--
-- Name: expenses; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.expenses (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    category character varying(255) DEFAULT 'utilities'::character varying NOT NULL,
    title character varying(255) NOT NULL,
    amount numeric(10,2) NOT NULL,
    expense_date date NOT NULL,
    description text,
    receipt_url text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: expenses_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.expenses_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: expenses_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.expenses_id_seq OWNED BY public.expenses.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: favorites; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.favorites (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    property_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: favorites_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.favorites_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: favorites_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.favorites_id_seq OWNED BY public.favorites.id;


--
-- Name: house_amenities; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.house_amenities (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    amenity_id bigint NOT NULL,
    notes character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: house_amenities_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.house_amenities_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: house_amenities_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.house_amenities_id_seq OWNED BY public.house_amenities.id;


--
-- Name: house_rules; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.house_rules (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    category character varying(255) DEFAULT 'general'::character varying NOT NULL,
    title character varying(255) NOT NULL,
    description text,
    sort_order integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: house_rules_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.house_rules_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: house_rules_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.house_rules_id_seq OWNED BY public.house_rules.id;


--
-- Name: inquiries; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.inquiries (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    user_id bigint NOT NULL,
    message text NOT NULL,
    status character varying(255) DEFAULT 'new'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    preferred_move_in date,
    occupants integer DEFAULT 1 NOT NULL,
    contact_number character varying(30),
    decision character varying(20) DEFAULT 'pending'::character varying NOT NULL,
    host_notes text,
    responded_at timestamp(0) without time zone,
    CONSTRAINT inquiries_status_check CHECK (((status)::text = ANY ((ARRAY['new'::character varying, 'read'::character varying, 'responded'::character varying])::text[])))
);


--
-- Name: inquiries_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.inquiries_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: inquiries_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.inquiries_id_seq OWNED BY public.inquiries.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: locations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.locations (
    id bigint NOT NULL,
    province character varying(255) DEFAULT 'Oriental Mindoro'::character varying NOT NULL,
    municipality character varying(255) NOT NULL,
    barangay character varying(255),
    street_address character varying(255),
    latitude numeric(10,7),
    longitude numeric(10,7),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: locations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.locations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: locations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.locations_id_seq OWNED BY public.locations.id;


--
-- Name: maintenance_requests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.maintenance_requests (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    room_id bigint,
    bedspace_id bigint,
    tenant_user_id bigint,
    owner_id bigint NOT NULL,
    title character varying(255) NOT NULL,
    description text NOT NULL,
    priority character varying(255) DEFAULT 'medium'::character varying NOT NULL,
    status character varying(255) DEFAULT 'open'::character varying NOT NULL,
    cost numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    resolution_notes text,
    resolved_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: maintenance_requests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.maintenance_requests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: maintenance_requests_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.maintenance_requests_id_seq OWNED BY public.maintenance_requests.id;


--
-- Name: messages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.messages (
    id bigint NOT NULL,
    property_id bigint,
    user_id bigint NOT NULL,
    receiver_id bigint NOT NULL,
    content text NOT NULL,
    is_read boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    conversation_id bigint
);


--
-- Name: messages_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.messages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: messages_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.messages_id_seq OWNED BY public.messages.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notifications (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    type character varying(255) DEFAULT 'system'::character varying NOT NULL,
    title character varying(255) NOT NULL,
    body text NOT NULL,
    action_url character varying(255),
    data json,
    is_read boolean DEFAULT false NOT NULL,
    read_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: notifications_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.notifications_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: notifications_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.notifications_id_seq OWNED BY public.notifications.id;


--
-- Name: owner_verifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.owner_verifications (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    business_name character varying(255),
    business_address character varying(255),
    government_id_type character varying(255),
    government_id_number character varying(255),
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    reviewed_by bigint,
    reviewed_at timestamp(0) without time zone,
    rejection_reason text,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: owner_verifications_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.owner_verifications_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: owner_verifications_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.owner_verifications_id_seq OWNED BY public.owner_verifications.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: payment_events; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payment_events (
    id bigint NOT NULL,
    payment_id bigint NOT NULL,
    event_type character varying(255) NOT NULL,
    actor_id bigint,
    payload json,
    notes text,
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: payment_events_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.payment_events_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: payment_events_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.payment_events_id_seq OWNED BY public.payment_events.id;


--
-- Name: payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payments (
    id bigint NOT NULL,
    receipt_number character varying(255) NOT NULL,
    invoice_id bigint,
    contract_id bigint,
    reservation_id bigint,
    tenant_user_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    property_id bigint NOT NULL,
    amount numeric(10,2) NOT NULL,
    method character varying(255) DEFAULT 'cash'::character varying NOT NULL,
    payment_type character varying(255) DEFAULT 'monthly_rent'::character varying NOT NULL,
    reference_number character varying(255),
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    is_manual boolean DEFAULT false NOT NULL,
    paid_at timestamp(0) without time zone,
    verified_by bigint,
    verified_at timestamp(0) without time zone,
    notes text,
    proof_url text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: payments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.payments_id_seq OWNED BY public.payments.id;


--
-- Name: permission_role; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.permission_role (
    role_id bigint NOT NULL,
    permission_id bigint NOT NULL
);


--
-- Name: permissions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.permissions (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    module character varying(255) DEFAULT 'general'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: permissions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.permissions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: permissions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.permissions_id_seq OWNED BY public.permissions.id;


--
-- Name: properties; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.properties (
    id bigint NOT NULL,
    owner_id bigint NOT NULL,
    title character varying(255) NOT NULL,
    description text,
    address character varying(255) NOT NULL,
    price numeric(10,2) NOT NULL,
    capacity integer DEFAULT 1 NOT NULL,
    latitude numeric(10,7),
    longitude numeric(10,7),
    amenities json,
    status character varying(255) DEFAULT 'available'::character varying NOT NULL,
    is_verified boolean DEFAULT false NOT NULL,
    rules text,
    available_rooms integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    image_url character varying(255),
    renter_id bigint,
    property_type character varying(255) DEFAULT 'Apartment'::character varying NOT NULL,
    city character varying(255),
    is_featured boolean DEFAULT false NOT NULL,
    location_id bigint,
    publication_status character varying(255) DEFAULT 'pending_verification'::character varying NOT NULL,
    province character varying(255) DEFAULT 'Oriental Mindoro'::character varying NOT NULL,
    barangay character varying(255),
    curfew_time character varying(255),
    gender_policy character varying(255) DEFAULT 'Co-ed / Mixed'::character varying NOT NULL,
    advance_months smallint DEFAULT '1'::smallint NOT NULL,
    deposit_amount numeric(10,2),
    electricity_policy character varying(255),
    water_policy character varying(255),
    visitor_policy text,
    utilities_policy text,
    quiet_hours character varying(255),
    furnished boolean DEFAULT false NOT NULL,
    has_wifi boolean DEFAULT false NOT NULL,
    has_ac boolean DEFAULT false NOT NULL,
    electricity_included boolean DEFAULT false NOT NULL,
    water_included boolean DEFAULT false NOT NULL,
    due_day_of_month smallint DEFAULT '5'::smallint NOT NULL,
    rejection_reason text,
    approved_at timestamp(0) without time zone,
    approved_by bigint,
    CONSTRAINT properties_status_check CHECK (((status)::text = ANY (ARRAY['available'::text, 'full'::text, 'partial'::text, 'reserved'::text, 'maintenance'::text])))
);


--
-- Name: properties_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.properties_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: properties_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.properties_id_seq OWNED BY public.properties.id;


--
-- Name: property_feedback; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.property_feedback (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    user_id bigint NOT NULL,
    rating smallint NOT NULL,
    comment text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: property_feedback_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.property_feedback_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: property_feedback_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.property_feedback_id_seq OWNED BY public.property_feedback.id;


--
-- Name: property_images; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.property_images (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    path character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: property_images_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.property_images_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: property_images_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.property_images_id_seq OWNED BY public.property_images.id;


--
-- Name: rent_invoices; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rent_invoices (
    id bigint NOT NULL,
    invoice_number character varying(255) NOT NULL,
    contract_id bigint,
    property_id bigint NOT NULL,
    room_id bigint,
    bedspace_id bigint,
    tenant_user_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    billing_period character varying(255) NOT NULL,
    billing_month smallint NOT NULL,
    billing_year smallint NOT NULL,
    due_date date NOT NULL,
    rent_amount numeric(10,2) NOT NULL,
    utilities_amount numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    other_charges numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    credits_amount numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    late_fee numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    total_amount numeric(10,2) NOT NULL,
    paid_amount numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    status character varying(255) DEFAULT 'unpaid'::character varying NOT NULL,
    notes text,
    reminded_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rent_invoices_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.rent_invoices_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: rent_invoices_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.rent_invoices_id_seq OWNED BY public.rent_invoices.id;


--
-- Name: rental_applications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rental_applications (
    id bigint NOT NULL,
    application_number character varying(255) NOT NULL,
    property_id bigint NOT NULL,
    room_id bigint,
    bedspace_id bigint,
    tenant_id bigint NOT NULL,
    inquiry_id bigint,
    requested_move_in date,
    duration_months integer DEFAULT 6 NOT NULL,
    occupants_count integer DEFAULT 1 NOT NULL,
    applicant_phone character varying(255),
    emergency_contact character varying(255),
    occupation_or_school character varying(255),
    message text,
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    decision_reason text,
    reviewed_by bigint,
    reviewed_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rental_applications_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.rental_applications_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: rental_applications_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.rental_applications_id_seq OWNED BY public.rental_applications.id;


--
-- Name: rental_contracts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rental_contracts (
    id bigint NOT NULL,
    contract_number character varying(255) NOT NULL,
    property_id bigint NOT NULL,
    room_id bigint NOT NULL,
    bedspace_id bigint,
    tenant_user_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    tenant_record_id bigint,
    application_id bigint,
    start_date date NOT NULL,
    end_date date NOT NULL,
    monthly_rent numeric(10,2) NOT NULL,
    security_deposit numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    advance_payment numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    due_day smallint DEFAULT '5'::smallint NOT NULL,
    utilities_terms text,
    house_rules_snapshot text,
    status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    renewal_requested_at timestamp(0) without time zone,
    move_out_notice_at timestamp(0) without time zone,
    move_out_reason text,
    ended_at timestamp(0) without time zone,
    signed_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rental_contracts_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.rental_contracts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: rental_contracts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.rental_contracts_id_seq OWNED BY public.rental_contracts.id;


--
-- Name: reservations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reservations (
    id bigint NOT NULL,
    reservation_code character varying(255) NOT NULL,
    property_id bigint NOT NULL,
    room_id bigint NOT NULL,
    bedspace_id bigint,
    tenant_id bigint NOT NULL,
    application_id bigint,
    reserved_from date NOT NULL,
    reserved_until date,
    expires_at timestamp(0) without time zone,
    reservation_fee numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    payment_status character varying(255) DEFAULT 'unpaid'::character varying NOT NULL,
    status character varying(255) DEFAULT 'pending_payment'::character varying NOT NULL,
    cancellation_reason text,
    confirmed_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: reservations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.reservations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: reservations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.reservations_id_seq OWNED BY public.reservations.id;


--
-- Name: reviews; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reviews (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    user_id bigint NOT NULL,
    rating smallint NOT NULL,
    comment text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    status character varying(255) DEFAULT 'published'::character varying NOT NULL,
    moderation_notes text,
    moderated_by bigint,
    contract_id bigint
);


--
-- Name: reviews_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.reviews_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: reviews_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.reviews_id_seq OWNED BY public.reviews.id;


--
-- Name: roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.roles (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.roles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- Name: roommates; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.roommates (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    status character varying(255) DEFAULT 'Active'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: roommates_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.roommates_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: roommates_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.roommates_id_seq OWNED BY public.roommates.id;


--
-- Name: rooms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rooms (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    room_number character varying(255) NOT NULL,
    room_type character varying(255) DEFAULT 'shared_room'::character varying NOT NULL,
    capacity integer DEFAULT 1 NOT NULL,
    monthly_rate numeric(10,2) NOT NULL,
    deposit_amount numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    advance_amount numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    status character varying(255) DEFAULT 'available'::character varying NOT NULL,
    floor_label character varying(255),
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rooms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.rooms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: rooms_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.rooms_id_seq OWNED BY public.rooms.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: support_tickets; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.support_tickets (
    id bigint NOT NULL,
    ticket_number character varying(255) NOT NULL,
    user_id bigint NOT NULL,
    property_id bigint,
    assigned_to bigint,
    category character varying(255) DEFAULT 'general'::character varying NOT NULL,
    subject character varying(255) NOT NULL,
    description text NOT NULL,
    priority character varying(255) DEFAULT 'medium'::character varying NOT NULL,
    status character varying(255) DEFAULT 'open'::character varying NOT NULL,
    resolution_notes text,
    resolved_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: support_tickets_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.support_tickets_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: support_tickets_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.support_tickets_id_seq OWNED BY public.support_tickets.id;


--
-- Name: system_settings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.system_settings (
    id bigint NOT NULL,
    key character varying(255) NOT NULL,
    value text,
    "group" character varying(255) DEFAULT 'general'::character varying NOT NULL,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: system_settings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.system_settings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: system_settings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.system_settings_id_seq OWNED BY public.system_settings.id;


--
-- Name: tenants; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tenants (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    property_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    room_id bigint,
    bedspace_id bigint,
    status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    move_in_date date NOT NULL,
    expected_move_out_date date,
    actual_move_out_date date,
    emergency_contact character varying(255),
    school_or_workplace character varying(255),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: tenants_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tenants_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tenants_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tenants_id_seq OWNED BY public.tenants.id;


--
-- Name: user_roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.user_roles (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    role_id bigint NOT NULL,
    assigned_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: user_roles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.user_roles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: user_roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.user_roles_id_seq OWNED BY public.user_roles.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role character varying(255) DEFAULT 'renter'::character varying NOT NULL,
    is_verified boolean DEFAULT false NOT NULL,
    phone character varying(255),
    valid_id character varying(255),
    address character varying(255),
    veriff_session_id character varying(255),
    profile_photo character varying(255),
    avatar character varying(255),
    contact_number character varying(255),
    bio text,
    account_status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    suspended_at timestamp(0) without time zone,
    suspended_reason text,
    emergency_contact character varying(255),
    school_or_workplace character varying(255)
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: verification_documents; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.verification_documents (
    id bigint NOT NULL,
    owner_verification_id bigint NOT NULL,
    user_id bigint NOT NULL,
    document_type character varying(255) DEFAULT 'government_id'::character varying NOT NULL,
    file_path text NOT NULL,
    original_name character varying(255),
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: verification_documents_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.verification_documents_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: verification_documents_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.verification_documents_id_seq OWNED BY public.verification_documents.id;


--
-- Name: amenities id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.amenities ALTER COLUMN id SET DEFAULT nextval('public.amenities_id_seq'::regclass);


--
-- Name: audit_logs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.audit_logs ALTER COLUMN id SET DEFAULT nextval('public.audit_logs_id_seq'::regclass);


--
-- Name: bedspaces id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bedspaces ALTER COLUMN id SET DEFAULT nextval('public.bedspaces_id_seq'::regclass);


--
-- Name: conversations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.conversations ALTER COLUMN id SET DEFAULT nextval('public.conversations_id_seq'::regclass);


--
-- Name: expenses id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expenses ALTER COLUMN id SET DEFAULT nextval('public.expenses_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: favorites id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.favorites ALTER COLUMN id SET DEFAULT nextval('public.favorites_id_seq'::regclass);


--
-- Name: house_amenities id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_amenities ALTER COLUMN id SET DEFAULT nextval('public.house_amenities_id_seq'::regclass);


--
-- Name: house_rules id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_rules ALTER COLUMN id SET DEFAULT nextval('public.house_rules_id_seq'::regclass);


--
-- Name: inquiries id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries ALTER COLUMN id SET DEFAULT nextval('public.inquiries_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: locations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.locations ALTER COLUMN id SET DEFAULT nextval('public.locations_id_seq'::regclass);


--
-- Name: maintenance_requests id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests ALTER COLUMN id SET DEFAULT nextval('public.maintenance_requests_id_seq'::regclass);


--
-- Name: messages id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages ALTER COLUMN id SET DEFAULT nextval('public.messages_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: notifications id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications ALTER COLUMN id SET DEFAULT nextval('public.notifications_id_seq'::regclass);


--
-- Name: owner_verifications id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.owner_verifications ALTER COLUMN id SET DEFAULT nextval('public.owner_verifications_id_seq'::regclass);


--
-- Name: payment_events id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_events ALTER COLUMN id SET DEFAULT nextval('public.payment_events_id_seq'::regclass);


--
-- Name: payments id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments ALTER COLUMN id SET DEFAULT nextval('public.payments_id_seq'::regclass);


--
-- Name: permissions id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permissions ALTER COLUMN id SET DEFAULT nextval('public.permissions_id_seq'::regclass);


--
-- Name: properties id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.properties ALTER COLUMN id SET DEFAULT nextval('public.properties_id_seq'::regclass);


--
-- Name: property_feedback id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_feedback ALTER COLUMN id SET DEFAULT nextval('public.property_feedback_id_seq'::regclass);


--
-- Name: property_images id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_images ALTER COLUMN id SET DEFAULT nextval('public.property_images_id_seq'::regclass);


--
-- Name: rent_invoices id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices ALTER COLUMN id SET DEFAULT nextval('public.rent_invoices_id_seq'::regclass);


--
-- Name: rental_applications id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications ALTER COLUMN id SET DEFAULT nextval('public.rental_applications_id_seq'::regclass);


--
-- Name: rental_contracts id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts ALTER COLUMN id SET DEFAULT nextval('public.rental_contracts_id_seq'::regclass);


--
-- Name: reservations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations ALTER COLUMN id SET DEFAULT nextval('public.reservations_id_seq'::regclass);


--
-- Name: reviews id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews ALTER COLUMN id SET DEFAULT nextval('public.reviews_id_seq'::regclass);


--
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- Name: roommates id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roommates ALTER COLUMN id SET DEFAULT nextval('public.roommates_id_seq'::regclass);


--
-- Name: rooms id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rooms ALTER COLUMN id SET DEFAULT nextval('public.rooms_id_seq'::regclass);


--
-- Name: support_tickets id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.support_tickets ALTER COLUMN id SET DEFAULT nextval('public.support_tickets_id_seq'::regclass);


--
-- Name: system_settings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.system_settings ALTER COLUMN id SET DEFAULT nextval('public.system_settings_id_seq'::regclass);


--
-- Name: tenants id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants ALTER COLUMN id SET DEFAULT nextval('public.tenants_id_seq'::regclass);


--
-- Name: user_roles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_roles ALTER COLUMN id SET DEFAULT nextval('public.user_roles_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: verification_documents id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.verification_documents ALTER COLUMN id SET DEFAULT nextval('public.verification_documents_id_seq'::regclass);


--
-- Data for Name: amenities; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.amenities (id, slug, name, category, icon, created_at, updated_at) FROM stdin;
1	wi-fi	Wi-Fi	connectivity	wifi	2026-12-14 12:03:53	2026-12-14 12:03:53
2	water-included	Water Included	utilities	droplets	2026-12-14 12:03:53	2026-12-14 12:03:53
3	electricity-included	Electricity Included	utilities	zap	2026-12-14 12:03:53	2026-12-14 12:03:53
4	air-conditioning	Air Conditioning	comfort	wind	2026-12-14 12:03:53	2026-12-14 12:03:53
5	furnished	Furnished	comfort	bed	2026-12-14 12:03:53	2026-12-14 12:03:53
6	shared-kitchen	Shared Kitchen	facilities	utensils	2026-12-14 12:03:53	2026-12-14 12:03:53
7	laundry-area	Laundry Area	facilities	shirt	2026-12-14 12:03:53	2026-12-14 12:03:53
8	study-area	Study Area	study	book-open	2026-12-14 12:03:53	2026-12-14 12:03:53
9	cctv-security	CCTV Security	security	shield-check	2026-12-14 12:03:53	2026-12-14 12:03:53
10	parking	Parking	facilities	car	2026-12-14 12:03:53	2026-12-14 12:03:53
11	drinking-water	Drinking Water	facilities	cup-soda	2026-12-14 12:03:53	2026-12-14 12:03:53
12	private-bath	Private Bath	comfort	bath	2026-12-14 12:03:53	2026-12-14 12:03:53
\.


--
-- Data for Name: audit_logs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.audit_logs (id, actor_id, actor_role, action, entity_type, entity_id, ip_address, metadata, created_at) FROM stdin;
1	1	admin	platform.seeded	Property	2	127.0.0.1	{"note":"Initial Mindoro boarding house workflow baseline seeded."}	2026-12-14 12:03:54
\.


--
-- Data for Name: bedspaces; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.bedspaces (id, room_id, property_id, bed_code, monthly_rate, status, active_tenant_id, occupied_at, notes, created_at, updated_at) FROM stdin;
1	1	1	Private Unit 101-A	4750.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
2	2	1	Bed A	3800.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
3	2	1	Bed B	3800.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
4	2	1	Bed C	3800.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
5	2	1	Bed D	3800.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
6	3	1	Bed 201-A	4180.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
7	3	1	Bed 201-B	4180.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
8	4	2	Private Unit 101-A	3125.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
11	5	2	Bed C	2500.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
12	5	2	Bed D	2500.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
13	6	2	Bed 201-A	2750.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
14	6	2	Bed 201-B	2750.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
15	7	3	Private Unit 101-A	2375.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
16	8	3	Bed A	1900.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
17	8	3	Bed B	1900.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
18	8	3	Bed C	1900.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
19	8	3	Bed D	1900.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
20	9	3	Bed 201-A	2090.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
21	9	3	Bed 201-B	2090.00	available	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
22	10	4	Private Unit 101-A	6000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
23	11	4	Bed A	4800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
24	11	4	Bed B	4800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
25	11	4	Bed C	4800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
26	11	4	Bed D	4800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
27	12	4	Bed 201-A	5280.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
28	12	4	Bed 201-B	5280.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
29	13	5	Private Unit 101-A	3500.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
30	14	5	Bed A	2800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
31	14	5	Bed B	2800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
32	14	5	Bed C	2800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
33	14	5	Bed D	2800.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
34	15	5	Bed 201-A	3080.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
35	15	5	Bed 201-B	3080.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
36	16	6	Private Unit 101-A	3000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
37	17	6	Bed A	2400.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
38	17	6	Bed B	2400.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
39	17	6	Bed C	2400.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
40	17	6	Bed D	2400.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
41	18	6	Bed 201-A	2640.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
42	18	6	Bed 201-B	2640.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
43	19	7	Private Unit 101-A	4000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
44	20	7	Bed A	3200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
45	20	7	Bed B	3200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
46	20	7	Bed C	3200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
47	20	7	Bed D	3200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
48	21	7	Bed 201-A	3520.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
49	21	7	Bed 201-B	3520.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
50	22	8	Private Unit 101-A	2750.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
51	23	8	Bed A	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
52	23	8	Bed B	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
53	23	8	Bed C	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
54	23	8	Bed D	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
55	24	8	Bed 201-A	2420.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
56	24	8	Bed 201-B	2420.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
57	25	9	Private Unit 101-A	2500.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
58	26	9	Bed A	2000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
59	26	9	Bed B	2000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
60	26	9	Bed C	2000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
61	26	9	Bed D	2000.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
62	27	9	Bed 201-A	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
63	27	9	Bed 201-B	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
64	28	10	Private Unit 101-A	3250.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
65	29	10	Bed A	2600.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
66	29	10	Bed B	2600.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
67	29	10	Bed C	2600.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
68	29	10	Bed D	2600.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
69	30	10	Bed 201-A	2860.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
70	30	10	Bed 201-B	2860.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
71	31	11	Private Unit 101-A	5625.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
72	32	11	Bed A	4500.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
73	32	11	Bed B	4500.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
74	32	11	Bed C	4500.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
75	32	11	Bed D	4500.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
76	33	11	Bed 201-A	4950.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
77	33	11	Bed 201-B	4950.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
78	34	12	Private Unit 101-A	2750.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
79	35	12	Bed A	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
80	35	12	Bed B	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
81	35	12	Bed C	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
82	35	12	Bed D	2200.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
83	36	12	Bed 201-A	2420.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
84	36	12	Bed 201-B	2420.00	available	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
9	5	2	Bed A	2500.00	occupied	5	2026-11-01 00:00:00	\N	2026-12-14 12:03:53	2026-12-14 12:03:54
10	5	2	Bed B	2500.00	reserved	\N	\N	\N	2026-12-14 12:03:53	2026-12-14 12:03:54
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: conversations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.conversations (id, property_id, tenant_id, owner_id, last_message_at, created_at, updated_at) FROM stdin;
1	2	5	2	2026-12-14 12:03:54	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: expenses; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.expenses (id, property_id, owner_id, category, title, amount, expense_date, description, receipt_url, created_at, updated_at) FROM stdin;
1	2	2	utilities	ORMECO Electric & Calapan Water Utility Settlement	4850.00	2026-12-11	Monthly common hallway lighting, water pump & Wi-Fi router power.	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
2	2	2	internet	Fiber 200Mbps Boarding House Plan	1699.00	2026-12-09	Converge/PLDT Fiber monthly subscription for tenant study lounge.	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: favorites; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.favorites (id, user_id, property_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: house_amenities; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.house_amenities (id, property_id, amenity_id, notes, created_at, updated_at) FROM stdin;
1	1	6	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
2	1	7	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
3	2	6	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
4	2	7	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
5	3	7	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
6	4	4	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
7	4	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
8	5	6	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
9	5	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
10	6	6	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
11	6	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
12	7	6	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
13	8	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
14	9	6	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
15	9	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
16	10	1	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
17	10	2	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
18	10	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
19	10	8	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
20	10	9	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
21	10	5	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
22	11	1	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
23	11	4	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
24	11	2	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
25	11	3	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
26	11	12	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
27	11	5	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
28	11	10	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
29	12	1	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
30	12	2	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
31	12	6	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
32	12	7	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
33	12	11	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: house_rules; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.house_rules (id, property_id, category, title, description, sort_order, created_at, updated_at) FROM stdin;
1	1	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:53	2026-12-14 12:03:53
2	1	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:53	2026-12-14 12:03:53
3	1	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:53	2026-12-14 12:03:53
4	2	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:53	2026-12-14 12:03:53
5	2	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:53	2026-12-14 12:03:53
6	2	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:53	2026-12-14 12:03:53
7	3	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:53	2026-12-14 12:03:53
8	3	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:53	2026-12-14 12:03:53
9	3	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:53	2026-12-14 12:03:53
10	4	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
11	4	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
12	4	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
13	5	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
14	5	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
15	5	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
16	6	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
17	6	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
18	6	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
19	7	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
20	7	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
21	7	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
22	8	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
23	8	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
24	8	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
25	9	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
26	9	visitor	Visitor Policy	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
27	9	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
28	10	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
29	10	visitor	Visitor Policy	Lobby visitors allowed 8:00 AM - 7:00 PM with guard logbook.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
30	10	quiet_hours	Study & Quiet Hours	9:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
31	11	curfew	Gate Curfew Schedule	Flexible (Keycard Access) main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
32	11	visitor	Visitor Policy	Day visitors allowed 8:00 AM - 8:00 PM.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
33	11	quiet_hours	Study & Quiet Hours	10:00 PM - 6:00 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
34	12	curfew	Gate Curfew Schedule	10:30 PM main gate lockup; coordinate late duty in advance.	1	2026-12-14 12:03:54	2026-12-14 12:03:54
35	12	visitor	Visitor Policy	Main porch only until 7:00 PM.	2	2026-12-14 12:03:54	2026-12-14 12:03:54
36	12	quiet_hours	Study & Quiet Hours	9:30 PM - 5:30 AM for uninterrupted student rest and review.	3	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: inquiries; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.inquiries (id, property_id, user_id, message, status, created_at, updated_at, preferred_move_in, occupants, contact_number, decision, host_notes, responded_at) FROM stdin;
1	1	5	Good day Kuya Marco! Available pa po ba ang solo boarding room for review season starting next month? Pwede po mag-ocular visit sa Calapan this Saturday?	responded	2026-12-14 12:03:52	2026-12-14 12:03:52	\N	1	\N	pending	\N	\N
2	2	7	Hello! Checking if the remaining lower bunk in Masipit has its own electric fan outlet and wardrobe.	read	2026-12-14 12:03:52	2026-12-14 12:03:52	\N	1	\N	pending	\N	\N
3	3	6	Hi Ma'am Claire, pwede po bang mag-reserve ng two bedspace slots malapit sa MinSU Victoria starting Monday?	new	2026-12-14 12:03:52	2026-12-14 12:03:52	\N	1	\N	pending	\N	\N
4	8	8	Hi! May open bunk pa ba this semester malapit sa Bagumbayan / Dangay port?	new	2026-12-14 12:03:52	2026-12-14 12:03:52	\N	1	\N	pending	\N	\N
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: locations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.locations (id, province, municipality, barangay, street_address, latitude, longitude, created_at, updated_at) FROM stdin;
1	Oriental Mindoro	Calapan City	Poblacion	Poblacion Hub, Calapan City	13.4149000	121.1788000	2026-12-14 12:03:53	2026-12-14 12:03:53
2	Oriental Mindoro	Puerto Galera	Poblacion	Poblacion Hub, Puerto Galera	13.5015000	120.9542000	2026-12-14 12:03:53	2026-12-14 12:03:53
3	Oriental Mindoro	Baco	Poblacion	Poblacion Hub, Baco	13.3578000	121.0968000	2026-12-14 12:03:53	2026-12-14 12:03:53
4	Oriental Mindoro	San Teodoro	Poblacion	Poblacion Hub, San Teodoro	13.4357000	121.0211000	2026-12-14 12:03:53	2026-12-14 12:03:53
5	Oriental Mindoro	Naujan	Poblacion I	Poblacion Hub, Naujan	13.3238000	121.3029000	2026-12-14 12:03:53	2026-12-14 12:03:53
6	Oriental Mindoro	Victoria	Poblacion I	Poblacion Hub, Victoria	13.1775000	121.2782000	2026-12-14 12:03:53	2026-12-14 12:03:53
7	Oriental Mindoro	Socorro	Zone I	Poblacion Hub, Socorro	13.0581000	121.4096000	2026-12-14 12:03:53	2026-12-14 12:03:53
8	Oriental Mindoro	Pola	Poblacion	Poblacion Hub, Pola	13.1445000	121.4400000	2026-12-14 12:03:53	2026-12-14 12:03:53
9	Oriental Mindoro	Pinamalayan	Zone I (Poblacion)	Poblacion Hub, Pinamalayan	13.0389000	121.4832000	2026-12-14 12:03:53	2026-12-14 12:03:53
10	Oriental Mindoro	Gloria	Maligaya (Poblacion)	Poblacion Hub, Gloria	12.9718000	121.4775000	2026-12-14 12:03:53	2026-12-14 12:03:53
11	Oriental Mindoro	Bansud	Poblacion	Poblacion Hub, Bansud	12.8632000	121.4547000	2026-12-14 12:03:53	2026-12-14 12:03:53
12	Oriental Mindoro	Bongabong	Poblacion	Poblacion Hub, Bongabong	12.7478000	121.4867000	2026-12-14 12:03:53	2026-12-14 12:03:53
13	Oriental Mindoro	Roxas	Bagumbayan (Poblacion)	Poblacion Hub, Roxas	12.5877000	121.5194000	2026-12-14 12:03:53	2026-12-14 12:03:53
14	Oriental Mindoro	Mansalay	Poblacion	Poblacion Hub, Mansalay	12.5210000	121.4384000	2026-12-14 12:03:53	2026-12-14 12:03:53
15	Oriental Mindoro	Bulalacao	Poblacion	Poblacion Hub, Bulalacao	12.3264000	121.3455000	2026-12-14 12:03:53	2026-12-14 12:03:53
16	Occidental Mindoro	San Jose	Poblacion Barangay 1	Poblacion Hub, San Jose	12.3526000	121.0676000	2026-12-14 12:03:53	2026-12-14 12:03:53
17	Occidental Mindoro	Mamburao	Poblacion 1	Poblacion Hub, Mamburao	13.2233000	120.5960000	2026-12-14 12:03:53	2026-12-14 12:03:53
18	Occidental Mindoro	Sablayan	Buenavista	Poblacion Hub, Sablayan	12.8339000	120.7720000	2026-12-14 12:03:53	2026-12-14 12:03:53
19	Occidental Mindoro	Abra de Ilog	Poblacion	Poblacion Hub, Abra de Ilog	13.4437000	120.7270000	2026-12-14 12:03:53	2026-12-14 12:03:53
20	Occidental Mindoro	Paluan	Alipaoy	Poblacion Hub, Paluan	13.4147000	120.4612000	2026-12-14 12:03:53	2026-12-14 12:03:53
21	Occidental Mindoro	Santa Cruz	Alacaak	Poblacion Hub, Santa Cruz	13.0736000	120.7186000	2026-12-14 12:03:53	2026-12-14 12:03:53
22	Occidental Mindoro	Rizal	Adela	Poblacion Hub, Rizal	12.4730000	121.0419000	2026-12-14 12:03:53	2026-12-14 12:03:53
23	Occidental Mindoro	Calintaan	Concepcion	Poblacion Hub, Calintaan	12.5677000	120.9333000	2026-12-14 12:03:53	2026-12-14 12:03:53
24	Occidental Mindoro	Magsaysay	Alibog	Poblacion Hub, Magsaysay	12.3372000	121.1489000	2026-12-14 12:03:53	2026-12-14 12:03:53
25	Occidental Mindoro	Looc	Agkawayan	Poblacion Hub, Looc	13.7191000	120.2512000	2026-12-14 12:03:53	2026-12-14 12:03:53
26	Occidental Mindoro	Lubang	Araw at Bituin (Poblacion)	Poblacion Hub, Lubang	13.8562000	120.1211000	2026-12-14 12:03:53	2026-12-14 12:03:53
27	Oriental Mindoro	Victoria	Poblacion	Strong Republic Nautical Hwy, Poblacion I, Victoria, Oriental Mindoro	13.1733000	121.2787000	2026-12-14 12:03:53	2026-12-14 12:03:53
28	Oriental Mindoro	Pinamalayan	Poblacion	Mabini St, Zone II, Pinamalayan, Oriental Mindoro	13.0387000	121.4801000	2026-12-14 12:03:54	2026-12-14 12:03:54
29	Oriental Mindoro	Naujan	Poblacion	Estrella St, Poblacion I, Naujan, Oriental Mindoro	13.3242000	121.3030000	2026-12-14 12:03:54	2026-12-14 12:03:54
30	Oriental Mindoro	Socorro	Poblacion	Zone I, Strong Republic Nautical Hwy, Socorro, Oriental Mindoro	13.0591000	121.4066000	2026-12-14 12:03:54	2026-12-14 12:03:54
31	Oriental Mindoro	Roxas	Poblacion	Brgy. Bagumbayan, Roxas, Oriental Mindoro	12.5906000	121.5176000	2026-12-14 12:03:54	2026-12-14 12:03:54
32	Occidental Mindoro	San Jose	Pag-Asa	Rizal St., Brgy. Pag-Asa, San Jose, Occidental Mindoro	12.3548000	121.0691000	2026-12-14 12:03:54	2026-12-14 12:03:54
33	Occidental Mindoro	Mamburao	Payompon	Capitol Road, Brgy. Payompon, Mamburao, Occidental Mindoro	13.2255000	120.5982000	2026-12-14 12:03:54	2026-12-14 12:03:54
34	Occidental Mindoro	Sablayan	Poblacion (Lumangbayan)	Quezon St., Brgy. Poblacion, Sablayan, Occidental Mindoro	12.8351000	120.7740000	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: maintenance_requests; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.maintenance_requests (id, property_id, room_id, bedspace_id, tenant_user_id, owner_id, title, description, priority, status, cost, resolution_notes, resolved_at, created_at, updated_at) FROM stdin;
1	2	5	9	5	2	Desk study lamp outlet check in Room 102	Top two-prong outlet near Bed A feels slightly loose when plugging laptop charger.	medium	in_progress	350.00	Scheduled house electrician visit on Saturday morning.	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: messages; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.messages (id, property_id, user_id, receiver_id, content, is_read, created_at, updated_at, conversation_id) FROM stdin;
1	1	5	2	Hi Kuya Marco! Nakita ko ang Ibaba East Scholar's Boarding House sa QuickStay—malakas po ba Wi-Fi signal inside Room 2?	t	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
2	1	2	5	Hello Sophia! Yes, fiber mesh covers every room cleanly and ORMECO power line is backed by solar lobby lights.	t	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
3	1	5	2	Pwede po akong dumaan on Saturday 2:00 PM galing Naujan para makita ang room?	t	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
4	1	2	5	Sige po, I penciled you in for Saturday 2:00 PM. Walk-in from J.P. Rizal St corner Ibaba East chapel.	f	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
5	2	7	2	Hi Kuya Marco, walking distance po ba ang Masipit Ladies Boarding sa jeepney route going to Capitol?	f	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
6	3	6	3	Hello Ma'am Claire, may shaded parking po ba para sa motor at bike sa Victoria boarding house?	t	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
7	3	3	6	Hi Miguel! Yes, gated roofed garage sa loob with CCTV along Nautical Highway.	f	2026-12-14 12:03:52	2026-12-14 12:03:52	\N
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2025_10_10_141316_add_role_to_users_table	1
5	2025_10_10_141418_create_properties_table	1
6	2025_10_10_141419_create_property_images_table	1
7	2025_10_10_141420_create_reviews_table	1
8	2025_10_10_141421_create_inquiries_table	1
9	2025_10_11_102348_add_image_url_to_properties_table	1
10	2025_10_11_105102_create_roommates_table	1
11	2025_10_11_133127_create_property_feedback_table	1
12	2025_10_12_023833_create_messages_table	1
13	2025_10_12_042934_add_is_read_to_messages_table	1
14	2025_10_19_020119_add_profile_photo_to_users_table	1
15	2025_10_19_031012_add_renter_id_to_properties_table	1
16	2026_12_13_000001_add_property_type_and_user_profile_fields	1
17	2026_12_14_000001_migrate_to_oriental_mindoro_boarding_houses	1
18	2026_12_14_000002_create_favorites_table	1
19	2026_12_14_000003_enhance_inquiries_table	1
20	2026_12_14_000004_create_rbac_and_location_tables	1
21	2026_12_14_000005_create_rooms_bedspaces_and_rental_workflow_tables	1
\.


--
-- Data for Name: notifications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.notifications (id, user_id, type, title, body, action_url, data, is_read, read_at, created_at, updated_at) FROM stdin;
1	5	invoice	Monthly Rent Invoice Issued	Your December 2026 rent statement for Masipit Campus View Ladies Boarding House is ready to view.	/tenant/payments	\N	f	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
2	2	application	New Tenant Application Pending Review	Camille Lim applied for Room 102 — Bed C.	/owner/applications	\N	f	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
3	1	verification	Owner Verification Waiting in Queue	Rafael Cruz submitted host verification documents and boarding house details for approval.	/admin/users?role=pending_owners	\N	f	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: owner_verifications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.owner_verifications (id, user_id, business_name, business_address, government_id_type, government_id_number, status, reviewed_by, reviewed_at, rejection_reason, notes, created_at, updated_at) FROM stdin;
1	2	Marco Santos Boarding Residences	Brgy. Ibaba East, Calapan City, Oriental Mindoro	UMID / PhilSys National ID	OM-00002	approved	1	2026-12-02 12:03:54	\N	Identity & boarding address confirmed.	2026-12-14 12:03:54	2026-12-14 12:03:54
2	3	Claire Mendoza Boarding Residences	Brgy. Poblacion, Victoria, Oriental Mindoro	UMID / PhilSys National ID	OM-00003	approved	1	2026-12-02 12:03:54	\N	Identity & boarding address confirmed.	2026-12-14 12:03:54	2026-12-14 12:03:54
3	10	Elena Magsaysay Boarding Residences	Brgy. Pag-Asa, San Jose, Occidental Mindoro	UMID / PhilSys National ID	OM-00010	approved	1	2026-12-02 12:03:54	\N	Identity & boarding address confirmed.	2026-12-14 12:03:54	2026-12-14 12:03:54
4	4	Rafael Cruz Boarding Residences	Zone II, Pinamalayan, Oriental Mindoro	UMID / PhilSys National ID	OM-00004	pending	\N	\N	\N	Awaiting admin inspection.	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: payment_events; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.payment_events (id, payment_id, event_type, actor_id, payload, notes, created_at) FROM stdin;
1	1	verified	2	{"receipt_number":"RCPT-202611-0001","amount":2820}	Owner confirmed receipt of GCash transfer.	2026-12-14 12:03:55
\.


--
-- Data for Name: payments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.payments (id, receipt_number, invoice_id, contract_id, reservation_id, tenant_user_id, owner_id, property_id, amount, method, payment_type, reference_number, status, is_manual, paid_at, verified_by, verified_at, notes, proof_url, created_at, updated_at) FROM stdin;
1	RCPT-202611-0001	1	1	\N	5	2	2	2820.00	gcash	monthly_rent	GC-8941220193	verified	f	2026-11-04 12:03:54	2	2026-11-04 12:03:54	Verified via owner GCash screenshot	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: permission_role; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.permission_role (role_id, permission_id) FROM stdin;
1	1
1	2
2	3
2	4
2	5
2	6
3	7
3	8
3	9
3	10
3	11
3	12
3	13
3	14
3	15
4	1
4	2
4	3
4	4
4	5
4	6
4	7
4	8
4	9
4	10
4	11
4	12
4	13
4	14
4	15
4	16
4	17
4	18
4	19
\.


--
-- Data for Name: permissions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.permissions (id, slug, name, module, created_at, updated_at) FROM stdin;
1	tenant.apply	Submit Rental Applications & Reservations	tenant	2026-12-14 12:03:52	2026-12-14 12:03:52
2	tenant.pay	Submit Rent Payments & Receipts	tenant	2026-12-14 12:03:52	2026-12-14 12:03:52
3	owner.properties.manage	Manage Owned Boarding Houses	owner	2026-12-14 12:03:52	2026-12-14 12:03:52
4	owner.rooms.manage	Manage Rooms & Bedspaces	owner	2026-12-14 12:03:53	2026-12-14 12:03:53
5	owner.tenants.manage	Manage Tenants & Contracts	owner	2026-12-14 12:03:53	2026-12-14 12:03:53
6	owner.payments.record	Generate Invoices & Record Payments	owner	2026-12-14 12:03:53	2026-12-14 12:03:53
7	listings.approve	Approve & Publish Boarding House Listings	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
8	owners.verify	Verify Owner Government IDs & Permits	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
9	users.manage	Manage Tenant & Owner Accounts	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
10	rentals.monitor	Monitor Applications, Reservations & Contracts	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
11	payments.monitor	Monitor Invoices & Payment Records	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
12	complaints.manage	Investigate Complaints & Listing Reports	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
13	reviews.moderate	Moderate & Hide Policy-Violating Reviews	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
14	support.manage	Handle User Support Tickets	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
15	reports.view	View Platform Analytics & Reports	admin	2026-12-14 12:03:53	2026-12-14 12:03:53
16	audit.view	Inspect Platform Audit Logs	super_admin	2026-12-14 12:03:53	2026-12-14 12:03:53
17	admins.manage	Create & Manage Administrator Accounts	super_admin	2026-12-14 12:03:53	2026-12-14 12:03:53
18	roles.manage	Configure Role Permissions Matrix	super_admin	2026-12-14 12:03:53	2026-12-14 12:03:53
19	settings.manage	Modify Platform Configuration & Policies	super_admin	2026-12-14 12:03:53	2026-12-14 12:03:53
\.


--
-- Data for Name: properties; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.properties (id, owner_id, title, description, address, price, capacity, latitude, longitude, amenities, status, is_verified, rules, available_rooms, created_at, updated_at, image_url, renter_id, property_type, city, is_featured, location_id, publication_status, province, barangay, curfew_time, gender_policy, advance_months, deposit_amount, electricity_policy, water_policy, visitor_policy, utilities_policy, quiet_hours, furnished, has_wifi, has_ac, electricity_included, water_included, due_day_of_month, rejection_reason, approved_at, approved_by) FROM stdin;
10	10	OMSC San Jose Horizon Boarding House	Clean ladies boarding house two blocks from Occidental Mindoro State College (OMSC) San Jose main campus with guarded gate, study tables, and reliable fiber Wi-Fi.	Rizal St., Brgy. Pag-Asa, San Jose, Occidental Mindoro	2600.00	16	12.3548000	121.0691000	["Wi-Fi","Water Included","Laundry Area","Study Area","CCTV Security","Furnished"]	available	t	10:30 PM gate curfew. Quiet study hours start 9:00 PM. Visitors until 7:00 PM at lobby only.	7	2026-12-14 12:03:53	2026-12-14 12:03:54	/images/properties/dorm-taft.jpg	\N	Dormitory	San Jose	t	32	published	Occidental Mindoro	Pag-Asa	10:30 PM	Ladies Only	1	2600.00	Sub-metered per room (Shared)	Included in monthly rent	Lobby visitors allowed 8:00 AM - 7:00 PM with guard logbook.	Water included; room electricity divided evenly by sub-meter reading.	9:00 PM - 6:00 AM	t	t	f	f	t	5	\N	2026-12-14 12:03:53	1
2	2	Masipit Campus View Ladies Boarding House	Safe, breezy ladies-only boarding house along the Masipit campus corridor near MinSU Calapan and Provincial Capitol. Every bedspace comes with an individual wooden locker, reading lamp, and weekly common-area cleaning.	Gov. Infantado St, Brgy. Masipit, Calapan City, Oriental Mindoro	2500.00	4	13.3869000	121.1603000	["Free Wi-Fi","Drinking Water Station","Shared Kitchen","Laundry Area","Electric Fan Included","24\\/7 CCTV & Gate"]	available	t	Female boarders only. Male visitors strictly limited to the front porch until 8:00 PM. Clean-as-you-go pantry.	5	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/coliving-makati.jpg	\N	Female-Only Boarding	Calapan City	t	1	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:53	1
3	3	Victoria Timber MinSU Boarding House	Warm timber student boarding house right in Victoria Poblacion with quick tricycle rides to Mindoro State University (MinSU Main Campus). High ceiling airflow, quiet study hallway, and zero hidden utility charges.	Strong Republic Nautical Hwy, Poblacion I, Victoria, Oriental Mindoro	1900.00	6	13.1733000	121.2787000	["Free Wi-Fi","Study Desk","Drinking Water Station","Laundry Area","24\\/7 CCTV & Gate","Private Wardrobe \\/ Locker"]	available	t	Student-friendly curfew exempt with ID scan. Free potable drinking water and bike rack inside gate.	7	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/loft-katipunan.jpg	\N	Bedspacer	Victoria	t	27	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:53	1
4	4	Puerto Galera Bayview Boarding Residence	Tropical courtyard boarding rooms walking distance from Muelle Pier and Poblacion Puerto Galera. Quiet shaded terrace, backup solar lighting, split-type AC rooms, and secure motorcycle parking.	Concepcion St, Brgy. Poblacion, Puerto Galera, Oriental Mindoro	4800.00	2	13.5008000	120.9544000	["Air Conditioning","Free Wi-Fi","Private Wardrobe \\/ Locker","Laundry Area","24\\/7 CCTV & Gate","Sub-metered Water & Power"]	available	t	Ideal for hospitality staff, LGU personnel, and remote workers. 1-month advance, 1-month deposit.	7	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/villa-cebu.jpg	\N	Studio Boarding	Puerto Galera	t	2	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:53	1
5	3	Pinamalayan Garden Shared Boarding	Organized 2-person and 4-person boarding rooms near Pinamalayan commercial district, schools, and highway van terminal. Features blackout bed curtains, individual outlets, and shaded sampayan laundry yard.	Mabini St, Zone II, Pinamalayan, Oriental Mindoro	2800.00	4	13.0387000	121.4801000	["Free Wi-Fi","Study Desk","Shared Kitchen","Electric Fan Included","Laundry Area","Drinking Water Station"]	available	t	No loud speakers past 9:30 PM. Shared kitchen clean-up roster posted weekly.	7	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/dorm-taft.jpg	\N	Shared Room	Pinamalayan	t	28	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:54	1
6	2	Naujan Town Commons Boarding House	Welcoming town-center boarding house minutes from Naujan Public Market and municipal hall with spacious dining table and reliable deep-well plus municipal water supply.	Estrella St, Poblacion I, Naujan, Oriental Mindoro	2400.00	4	13.3242000	121.3030000	["Free Wi-Fi","Shared Kitchen","Laundry Area","Drinking Water Station","24\\/7 CCTV & Gate"]	available	t	Clean-as-you-go dining hall. Inquire early to join next month move-out waitlist.	7	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/lounge-ortigas.jpg	\N	Shared Room	Naujan	f	29	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:54	1
7	3	Socorro Highway Breeze Boarding House	Clean single rooms situated right along the Strong Republic Nautical Highway in Zone I, Socorro—ideal for commuters traveling between Victoria, Pinamalayan, and Pola.	Zone I, Strong Republic Nautical Hwy, Socorro, Oriental Mindoro	3200.00	2	13.0591000	121.4066000	["Free Wi-Fi","Study Desk","Shared Kitchen","Electric Fan Included","Sub-metered Water & Power"]	available	t	Minimum 1-month stay. Peaceful compound with gated scooter parking.	7	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/condo-quezon.jpg	\N	Single Room	Socorro	f	30	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:54	1
9	4	Bongabong Campus Gate Boarding House	Newly constructed boarding annex minutes from MinSU Bongabong Campus and municipal plaza with spacious study veranda and clean tiled restrooms.	Brgy. Poblacion, Bongabong, Oriental Mindoro	2000.00	4	12.7470000	121.4878000	["Free Wi-Fi","Study Desk","Shared Kitchen","Drinking Water Station","Laundry Area"]	available	f	Student-priority boarding house with quiet study hours 9:00 PM – 6:00 AM.	7	2026-12-14 12:03:52	2026-12-14 12:03:54	/images/properties/loft-katipunan.jpg	\N	Bedspacer	Bongabong	f	12	pending_verification	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	\N	\N
12	10	Sablayan Eco-Port Bedspace & Rooms	Budget-friendly bunk bedspaces and twin boarding rooms walking distance to Sablayan Public Market and municipal hall.	Quezon St., Brgy. Poblacion, Sablayan, Occidental Mindoro	2200.00	10	12.8351000	120.7740000	["Wi-Fi","Water Included","Shared Kitchen","Laundry Area","Drinking Water"]	available	t	Respect shared bedspace lockers and keep bunk areas tidy.	7	2026-12-14 12:03:53	2026-12-14 12:03:55	/images/properties/coliving-makati.jpg	\N	Bedspace	Sablayan	f	34	published	Occidental Mindoro	Poblacion (Lumangbayan)	10:30 PM	Co-ed / Mixed	1	2200.00	Flat +P250/month share	Included in monthly rent	Main porch only until 7:00 PM.	Water & filtered drinking water free; shared flat power contribution.	9:30 PM - 5:30 AM	t	t	f	f	t	5	\N	2026-12-14 12:03:53	1
1	2	Ibaba East Scholar's Boarding House	Sunlit single boarding rooms two blocks from Divine Word College of Calapan and Calapan City Public Market. Includes a dedicated oak study table, fiber Wi-Fi, shared cooking pantry, and flood-free elevated entry.	J.P. Rizal St, Brgy. Ibaba East, Calapan City, Oriental Mindoro	3800.00	2	13.4149000	121.1788000	["Free Wi-Fi","Study Desk","Sub-metered Water & Power","Shared Kitchen","Laundry Area","24\\/7 CCTV & Gate"]	available	t	Quiet study hours after 10:00 PM. Visitors allowed in the common receiving area until 8:30 PM. Non-smoking boarding house.	7	2026-12-14 12:03:52	2026-12-14 12:03:55	/images/properties/studio-bgc.jpg	\N	Single Room	Calapan City	t	1	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:53	1
8	4	Roxas Southern Harbor Gentlemen's Boarding	Ventilated concrete-and-hardwood gentlemen's boarding house near Dangay Port and Roxas business district. Built with sturdy double-deck bunks, personal lockers, and covered motorcycle bays.	Brgy. Bagumbayan, Roxas, Oriental Mindoro	2200.00	6	12.5906000	121.5176000	["Free Wi-Fi","Private Wardrobe \\/ Locker","Laundry Area","24\\/7 CCTV & Gate","Drinking Water Station"]	available	t	Male boarders only. Curfew gate locked at 10:30 PM with spare key privilege for night-shift port workers.	7	2026-12-14 12:03:52	2026-12-14 12:03:55	/images/properties/suite-pasig.jpg	\N	Male-Only Boarding	Roxas	t	31	published	Oriental Mindoro	\N	\N	Co-ed / Mixed	1	\N	\N	\N	Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.	\N	10:00 PM - 6:00 AM	f	f	f	f	f	5	\N	2026-12-14 12:03:54	1
11	10	Mamburao Capitol Bay Boarding Residence	Quiet private and semi-private boarding rooms designed for Capitol employees, medical interns, and reviewees in Mamburao.	Capitol Road, Brgy. Payompon, Mamburao, Occidental Mindoro	4500.00	8	13.2255000	120.5982000	["Wi-Fi","Air Conditioning","Water Included","Electricity Included","Private Bath","Furnished","Parking"]	available	t	11:00 PM quiet hours. No indoor smoking. Cooking permitted in common kitchen.	7	2026-12-14 12:03:53	2026-12-14 12:03:55	/images/properties/studio-bgc.jpg	\N	Private Room	Mamburao	f	33	published	Occidental Mindoro	Payompon	Flexible (Keycard Access)	Co-ed / Mixed	1	4500.00	Included (with standard AC cap)	Included in monthly rent	Day visitors allowed 8:00 AM - 8:00 PM.	Water and basic electricity included.	10:00 PM - 6:00 AM	t	t	t	t	t	5	\N	2026-12-14 12:03:53	1
\.


--
-- Data for Name: property_feedback; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.property_feedback (id, property_id, user_id, rating, comment, created_at, updated_at) FROM stdin;
1	1	5	5	Super convenient walk to DWCC and the plaza. Strong fiber Wi-Fi and Sir Marco replies quickly!	2026-12-14 12:03:52	2026-12-14 12:03:52
2	1	7	5	Very clean common kitchen, peaceful at night, and never had water interruption during brownouts.	2026-12-14 12:03:52	2026-12-14 12:03:52
3	2	5	5	Feels very safe with CCTV and gated entrance right along Masipit road.	2026-12-14 12:03:52	2026-12-14 12:03:52
4	2	6	4	Booked for my sister attending MinSU Calapan—clean rooms and organized house rules.	2026-12-14 12:03:52	2026-12-14 12:03:52
5	3	6	5	Best value bedspacer near MinSU Victoria! Free purified drinking water saves us so much every week.	2026-12-14 12:03:52	2026-12-14 12:03:52
6	3	8	4	Breezy hallways and spacious study desks for thesis nights.	2026-12-14 12:03:52	2026-12-14 12:03:52
7	5	8	5	Easy commute along Nautical Highway and clean privacy curtains in shared rooms.	2026-12-14 12:03:52	2026-12-14 12:03:52
8	5	6	4	Host Claire keeps the kitchen spotless and utilities transparent.	2026-12-14 12:03:52	2026-12-14 12:03:52
9	4	7	5	Solar backup kept lights and Wi-Fi working smoothly during windy evenings near Poblacion Pier.	2026-12-14 12:03:52	2026-12-14 12:03:52
10	6	7	5	Great community vibe and super easy ride north to Calapan City.	2026-12-14 12:03:52	2026-12-14 12:03:52
11	8	8	5	Solid lockable cabinets and 5 minutes from Roxas port and market.	2026-12-14 12:03:52	2026-12-14 12:03:52
\.


--
-- Data for Name: property_images; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.property_images (id, property_id, path, created_at, updated_at) FROM stdin;
1	1	/images/properties/studio-bgc.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
2	1	/images/properties/lounge-ortigas.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
3	2	/images/properties/coliving-makati.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
4	2	/images/properties/lounge-ortigas.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
5	3	/images/properties/loft-katipunan.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
6	3	/images/properties/condo-quezon.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
7	4	/images/properties/villa-cebu.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
8	4	/images/properties/suite-pasig.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
9	5	/images/properties/dorm-taft.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
10	6	/images/properties/lounge-ortigas.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
11	6	/images/properties/coliving-makati.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
12	7	/images/properties/condo-quezon.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
13	8	/images/properties/suite-pasig.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
14	9	/images/properties/loft-katipunan.jpg	2026-12-14 12:03:52	2026-12-14 12:03:52
15	10	/images/properties/dorm-taft.jpg	2026-12-14 12:03:53	2026-12-14 12:03:53
16	11	/images/properties/studio-bgc.jpg	2026-12-14 12:03:53	2026-12-14 12:03:53
17	12	/images/properties/coliving-makati.jpg	2026-12-14 12:03:53	2026-12-14 12:03:53
\.


--
-- Data for Name: rent_invoices; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rent_invoices (id, invoice_number, contract_id, property_id, room_id, bedspace_id, tenant_user_id, owner_id, billing_period, billing_month, billing_year, due_date, rent_amount, utilities_amount, other_charges, credits_amount, late_fee, total_amount, paid_amount, status, notes, reminded_at, created_at, updated_at) FROM stdin;
1	INV-202611-0001	1	2	5	9	5	2	November 2026	11	2026	2026-11-05	2500.00	320.00	0.00	0.00	0.00	2820.00	2820.00	paid	Monthly rent + shared electric sub-meter	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
2	INV-202612-0002	1	2	5	9	5	2	December 2026	12	2026	2026-12-05	2500.00	340.00	0.00	0.00	0.00	2840.00	0.00	overdue	Current monthly rent billing	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: rental_applications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rental_applications (id, application_number, property_id, room_id, bedspace_id, tenant_id, inquiry_id, requested_move_in, duration_months, occupants_count, applicant_phone, emergency_contact, occupation_or_school, message, status, decision_reason, reviewed_by, reviewed_at, created_at, updated_at) FROM stdin;
1	APP-202612-0001	2	5	9	5	\N	2026-11-01	10	1	+63 917 320 9912	Mrs. Elena Mendoza (+63 917 889 4401)	BS Accountancy Student — DWCC Calapan	Looking for a quiet scholar bedspace close to DWCC for the full school year.	converted	Approved for Room 102 Bed A. Security deposit confirmed.	2	2026-10-14 12:03:54	2026-12-14 12:03:54	2026-12-14 12:03:54
2	APP-202612-0002	2	5	10	6	\N	2026-12-19	6	1	+63 918 441 7822	\N	IT Support Engineer — Calapan Poblacion	Ready to move in next week, requesting Room 102 Bed B hold.	approved	Approved; awaiting move-in reservation fee.	2	2026-12-13 12:03:54	2026-12-14 12:03:54	2026-12-14 12:03:54
3	APP-202612-0003	2	5	11	7	\N	2026-12-24	12	1	+63 919 321 5543	\N	MinSU Calapan Education Student	Hello Kuya Marco, can I apply for Bed C starting next Monday?	pending	\N	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: rental_contracts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rental_contracts (id, contract_number, property_id, room_id, bedspace_id, tenant_user_id, owner_id, tenant_record_id, application_id, start_date, end_date, monthly_rent, security_deposit, advance_payment, due_day, utilities_terms, house_rules_snapshot, status, renewal_requested_at, move_out_notice_at, move_out_reason, ended_at, signed_at, created_at, updated_at) FROM stdin;
1	CTR-2026-0001	2	5	9	5	2	1	1	2026-11-01	2027-09-30	2500.00	2500.00	2500.00	5	Water included; shared electric sub-meter billed monthly.	Female boarders only. Male visitors strictly limited to the front porch until 8:00 PM. Clean-as-you-go pantry.	active	\N	\N	\N	\N	2026-10-14 12:03:54	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: reservations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.reservations (id, reservation_code, property_id, room_id, bedspace_id, tenant_id, application_id, reserved_from, reserved_until, expires_at, reservation_fee, payment_status, status, cancellation_reason, confirmed_at, created_at, updated_at) FROM stdin;
1	RES-202612-0001	2	5	10	6	2	2026-12-19	2027-06-14	2026-12-16 12:03:54	1000.00	paid	confirmed	\N	2026-12-13 12:03:54	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: reviews; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.reviews (id, property_id, user_id, rating, comment, created_at, updated_at, status, moderation_notes, moderated_by, contract_id) FROM stdin;
1	1	5	5	Super convenient walk to DWCC and the plaza. Strong fiber Wi-Fi and Sir Marco replies quickly!	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
2	1	7	5	Very clean common kitchen, peaceful at night, and never had water interruption during brownouts.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
3	2	5	5	Feels very safe with CCTV and gated entrance right along Masipit road.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
4	2	6	4	Booked for my sister attending MinSU Calapan—clean rooms and organized house rules.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
5	3	6	5	Best value bedspacer near MinSU Victoria! Free purified drinking water saves us so much every week.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
6	3	8	4	Breezy hallways and spacious study desks for thesis nights.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
7	5	8	5	Easy commute along Nautical Highway and clean privacy curtains in shared rooms.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
8	5	6	4	Host Claire keeps the kitchen spotless and utilities transparent.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
9	4	7	5	Solar backup kept lights and Wi-Fi working smoothly during windy evenings near Poblacion Pier.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
10	6	7	5	Great community vibe and super easy ride north to Calapan City.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
11	8	8	5	Solid lockable cabinets and 5 minutes from Roxas port and market.	2026-12-14 12:03:52	2026-12-14 12:03:52	published	\N	\N	\N
\.


--
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.roles (id, slug, name, description, created_at, updated_at) FROM stdin;
1	tenant	Tenant / Room Seeker	Search Mindoro boarding houses, apply for rooms/bedspaces, view contracts, and track rent invoices & payments.	2026-12-14 12:03:52	2026-12-14 12:03:52
2	owner	Boarding House Owner	Manage boarding houses, rooms, bedspaces, applications, tenants, contracts, invoices, payments, expenses, and maintenance.	2026-12-14 12:03:52	2026-12-14 12:03:52
3	admin	System Administrator	Verify owners, approve/reject boarding house listings, monitor rentals/payments, moderate reviews, and resolve tickets.	2026-12-14 12:03:52	2026-12-14 12:03:52
4	super_admin	Super Administrator	Full platform governance including administrator accounts, roles & permissions, system settings, and audit logs.	2026-12-14 12:03:52	2026-12-14 12:03:52
\.


--
-- Data for Name: roommates; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.roommates (id, property_id, name, status, created_at, updated_at) FROM stdin;
1	2	Bea Navarro (BSEd Senior)	Active	2026-12-14 12:03:52	2026-12-14 12:03:52
2	2	Tricia Sy (Junior Accountant)	Active	2026-12-14 12:03:52	2026-12-14 12:03:52
3	5	Kevin Ong (Nursing Student)	Active	2026-12-14 12:03:52	2026-12-14 12:03:52
4	5	Paolo Ramos (Bank Trainee)	Active	2026-12-14 12:03:52	2026-12-14 12:03:52
5	6	Hannah Yu (Public School Teacher)	Active	2026-12-14 12:03:52	2026-12-14 12:03:52
6	6	Andre Lim (Agricultural Tech.)	Active	2026-12-14 12:03:52	2026-12-14 12:03:52
\.


--
-- Data for Name: rooms; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rooms (id, property_id, room_number, room_type, capacity, monthly_rate, deposit_amount, advance_amount, status, floor_label, description, created_at, updated_at) FROM stdin;
1	1	Room 101	private_room	1	4750.00	4750.00	4750.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:53	2026-12-14 12:03:53
2	1	Room 102	shared_room	4	3800.00	3800.00	3800.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:53	2026-12-14 12:03:53
3	1	Room 201	bedspace_room	2	4180.00	3800.00	4180.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:53	2026-12-14 12:03:53
4	2	Room 101	private_room	1	3125.00	3125.00	3125.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:53	2026-12-14 12:03:53
5	2	Room 102	shared_room	4	2500.00	2500.00	2500.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:53	2026-12-14 12:03:53
6	2	Room 201	bedspace_room	2	2750.00	2500.00	2750.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:53	2026-12-14 12:03:53
7	3	Room 101	private_room	1	2375.00	2375.00	2375.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:53	2026-12-14 12:03:53
8	3	Room 102	shared_room	4	1900.00	1900.00	1900.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:53	2026-12-14 12:03:53
9	3	Room 201	bedspace_room	2	2090.00	1900.00	2090.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:53	2026-12-14 12:03:53
10	4	Room 101	private_room	1	6000.00	6000.00	6000.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
11	4	Room 102	shared_room	4	4800.00	4800.00	4800.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
12	4	Room 201	bedspace_room	2	5280.00	4800.00	5280.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
13	5	Room 101	private_room	1	3500.00	3500.00	3500.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
14	5	Room 102	shared_room	4	2800.00	2800.00	2800.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
15	5	Room 201	bedspace_room	2	3080.00	2800.00	3080.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
16	6	Room 101	private_room	1	3000.00	3000.00	3000.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
17	6	Room 102	shared_room	4	2400.00	2400.00	2400.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
18	6	Room 201	bedspace_room	2	2640.00	2400.00	2640.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
19	7	Room 101	private_room	1	4000.00	4000.00	4000.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
20	7	Room 102	shared_room	4	3200.00	3200.00	3200.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
21	7	Room 201	bedspace_room	2	3520.00	3200.00	3520.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
22	8	Room 101	private_room	1	2750.00	2750.00	2750.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
23	8	Room 102	shared_room	4	2200.00	2200.00	2200.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
24	8	Room 201	bedspace_room	2	2420.00	2200.00	2420.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
25	9	Room 101	private_room	1	2500.00	2500.00	2500.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
26	9	Room 102	shared_room	4	2000.00	2000.00	2000.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
27	9	Room 201	bedspace_room	2	2200.00	2000.00	2200.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
28	10	Room 101	private_room	1	3250.00	3250.00	3250.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
29	10	Room 102	shared_room	4	2600.00	2600.00	2600.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
30	10	Room 201	bedspace_room	2	2860.00	2600.00	2860.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
31	11	Room 101	private_room	1	5625.00	5625.00	5625.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
32	11	Room 102	shared_room	4	4500.00	4500.00	4500.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
33	11	Room 201	bedspace_room	2	4950.00	4500.00	4950.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
34	12	Room 101	private_room	1	2750.00	2750.00	2750.00	available	Ground Floor	Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.	2026-12-14 12:03:54	2026-12-14 12:03:54
35	12	Room 102	shared_room	4	2200.00	2200.00	2200.00	available	Second Floor	Well-ventilated 4-bed boarding room with individual steel lockers and outlets.	2026-12-14 12:03:54	2026-12-14 12:03:54
36	12	Room 201	bedspace_room	2	2420.00	2200.00	2420.00	available	Second Floor	Twin-sharing room ideal for classmates or co-workers.	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Data for Name: support_tickets; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.support_tickets (id, ticket_number, user_id, property_id, assigned_to, category, subject, description, priority, status, resolution_notes, resolved_at, created_at, updated_at) FROM stdin;
1	TKT-202612-0001	8	3	1	general	Clarification on move-in deposit receipt format	Would like to verify how advance & security deposit receipts appear in Tenant Billing History.	low	open	\N	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: system_settings; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.system_settings (id, key, value, "group", updated_by, created_at, updated_at) FROM stdin;
1	platform_name	QuickStay	branding	9	2026-12-14 12:03:53	2026-12-14 12:03:53
2	platform_tagline	Mindoro Boarding House Rental & Management Platform	branding	9	2026-12-14 12:03:53	2026-12-14 12:03:53
3	support_email	hello@quickstay.ph	contact	9	2026-12-14 12:03:53	2026-12-14 12:03:53
4	support_phone	+63 43 288 4500	contact	9	2026-12-14 12:03:53	2026-12-14 12:03:53
5	reservation_hold_hours	48	rentals	9	2026-12-14 12:03:53	2026-12-14 12:03:53
6	default_due_day	5	billing	9	2026-12-14 12:03:53	2026-12-14 12:03:53
7	late_fee_percent	5	billing	9	2026-12-14 12:03:53	2026-12-14 12:03:53
8	require_owner_verification_before_publish	1	moderation	9	2026-12-14 12:03:53	2026-12-14 12:03:53
\.


--
-- Data for Name: tenants; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.tenants (id, user_id, property_id, owner_id, room_id, bedspace_id, status, move_in_date, expected_move_out_date, actual_move_out_date, emergency_contact, school_or_workplace, notes, created_at, updated_at) FROM stdin;
1	5	2	2	5	9	active	2026-11-01	2027-09-30	\N	Mrs. Elena Mendoza (+63 917 889 4401)	Divine Word College of Calapan	Prompt payer, keeps study corner neat.	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Data for Name: user_roles; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.user_roles (id, user_id, role_id, assigned_by, created_at, updated_at) FROM stdin;
1	1	3	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
2	2	2	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
3	3	2	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
4	4	2	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
5	5	1	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
6	6	1	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
7	7	1	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
8	8	1	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
9	9	4	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
10	10	2	\N	2026-12-14 12:03:53	2026-12-14 12:03:53
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, is_verified, phone, valid_id, address, veriff_session_id, profile_photo, avatar, contact_number, bio, account_status, suspended_at, suspended_reason, emergency_contact, school_or_workplace) FROM stdin;
1	Elena Vance	admin@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	admin	t	+63 917 555 0100	\N	Brgy. Camilmil, Calapan City, Oriental Mindoro	\N	\N	\N	+63 917 555 0100	QuickStay Administrator & Mindoro Host Verification Lead.	active	\N	\N	\N	\N
2	Marco Santos	owner@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	owner	t	+63 917 812 4401	\N	Brgy. Ibaba East, Calapan City, Oriental Mindoro	\N	\N	\N	+63 917 812 4401	Accredited boarding house operator in Calapan City and Naujan serving college students and provincial government staff.	active	\N	\N	\N	\N
3	Claire Mendoza	claire.owner@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	owner	t	+63 918 643 2219	\N	Brgy. Poblacion, Victoria, Oriental Mindoro	\N	\N	\N	+63 918 643 2219	Student boarding house host near MinSU Main Campus in Victoria and Socorro.	active	\N	\N	\N	\N
4	Rafael Cruz	rafael.owner@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	owner	f	+63 922 709 8832	\N	Zone II, Pinamalayan, Oriental Mindoro	\N	\N	\N	+63 922 709 8832	Southern Oriental Mindoro boarding house host with stays across Pinamalayan, Roxas, and Bongabong.	active	\N	\N	\N	\N
5	Sophia Reyes	renter@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	renter	t	+63 917 320 9912	\N	Brgy. Lalud, Calapan City, Oriental Mindoro	\N	\N	\N	+63 917 320 9912	Board reviewee looking for a quiet, bright single boarding room near downtown Calapan.	active	\N	\N	\N	\N
6	Miguel Tan	miguel.renter@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	renter	t	+63 919 441 7765	\N	Poblacion, Victoria, Oriental Mindoro	\N	\N	\N	+63 919 441 7765	Agriculture engineering student searching for affordable bedspacer rooms near MinSU Victoria.	active	\N	\N	\N	\N
7	Camille Lim	camille.renter@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	renter	t	+63 917 654 1180	\N	Brgy. Poblacion, Puerto Galera, Oriental Mindoro	\N	\N	\N	+63 917 654 1180	Hospitality specialist needing a clean studio boarding stay near Sabang and Poblacion.	active	\N	\N	\N	\N
8	Joshua Villanueva	joshua.renter@example.com	2026-12-14 12:03:52	$2y$10$1MheW71ww/eGoQypT1Wbje9/e1Gbj4dWQQQGMD0JYk7sgqHskMNOK	\N	2026-12-14 12:03:52	2026-12-14 12:03:52	renter	t	+63 927 890 3314	\N	Bagumbayan, Roxas, Oriental Mindoro	\N	\N	\N	+63 927 890 3314	Maritime cadet looking for safe male-only boarding quarters near Roxas port.	active	\N	\N	\N	\N
9	Platform Super Admin	superadmin@quickstay.ph	2026-12-14 12:03:53	$2y$10$2MSjPH0Bc9153wwho5ULIujh/XJ25tPcwFF3R17NLcV7vwXAqyJ5O	\N	2026-12-14 12:03:53	2026-12-14 12:03:53	super_admin	t	+63 43 288 4500	\N	Brgy. Camilmil, Calapan City, Oriental Mindoro	\N	\N	\N	+63 43 288 4500	QuickStay Super Administrator overseeing Oriental & Occidental Mindoro governance.	active	\N	\N	\N	\N
10	Elena Magsaysay	owner.occidental@quickstay.ph	2026-12-14 12:03:53	$2y$10$2f8Q9Nu9oDOX/Iui3jOcGujJjFj7KCQnOC3UfE/RhxgOApFq3tVuW	\N	2026-12-14 12:03:53	2026-12-14 12:03:53	owner	t	+63 918 552 3341	\N	Brgy. Pag-Asa, San Jose, Occidental Mindoro	\N	\N	\N	+63 918 552 3341	Accredited boarding house operator near OMSC San Jose & Mamburao provincial capitol.	active	\N	\N	\N	\N
\.


--
-- Data for Name: verification_documents; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.verification_documents (id, owner_verification_id, user_id, document_type, file_path, original_name, status, notes, created_at, updated_at) FROM stdin;
1	1	2	government_id	/images/hero-luxury-stay.png	owner_gov_id.png	approved	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
2	2	3	government_id	/images/hero-luxury-stay.png	owner_gov_id.png	approved	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
3	3	10	government_id	/images/hero-luxury-stay.png	owner_gov_id.png	approved	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
4	4	4	government_id	/images/hero-luxury-stay.png	owner_gov_id.png	pending	\N	2026-12-14 12:03:54	2026-12-14 12:03:54
\.


--
-- Name: amenities_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.amenities_id_seq', 12, true);


--
-- Name: audit_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.audit_logs_id_seq', 1, true);


--
-- Name: bedspaces_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.bedspaces_id_seq', 84, true);


--
-- Name: conversations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.conversations_id_seq', 1, true);


--
-- Name: expenses_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.expenses_id_seq', 2, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: favorites_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.favorites_id_seq', 1, false);


--
-- Name: house_amenities_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.house_amenities_id_seq', 33, true);


--
-- Name: house_rules_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.house_rules_id_seq', 36, true);


--
-- Name: inquiries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.inquiries_id_seq', 4, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: locations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.locations_id_seq', 34, true);


--
-- Name: maintenance_requests_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.maintenance_requests_id_seq', 1, true);


--
-- Name: messages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.messages_id_seq', 7, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 21, true);


--
-- Name: notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.notifications_id_seq', 3, true);


--
-- Name: owner_verifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.owner_verifications_id_seq', 4, true);


--
-- Name: payment_events_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.payment_events_id_seq', 1, true);


--
-- Name: payments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.payments_id_seq', 1, true);


--
-- Name: permissions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.permissions_id_seq', 19, true);


--
-- Name: properties_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.properties_id_seq', 12, true);


--
-- Name: property_feedback_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.property_feedback_id_seq', 11, true);


--
-- Name: property_images_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.property_images_id_seq', 17, true);


--
-- Name: rent_invoices_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.rent_invoices_id_seq', 2, true);


--
-- Name: rental_applications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.rental_applications_id_seq', 3, true);


--
-- Name: rental_contracts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.rental_contracts_id_seq', 1, true);


--
-- Name: reservations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.reservations_id_seq', 1, true);


--
-- Name: reviews_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.reviews_id_seq', 11, true);


--
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.roles_id_seq', 4, true);


--
-- Name: roommates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.roommates_id_seq', 6, true);


--
-- Name: rooms_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.rooms_id_seq', 36, true);


--
-- Name: support_tickets_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.support_tickets_id_seq', 1, true);


--
-- Name: system_settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.system_settings_id_seq', 8, true);


--
-- Name: tenants_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.tenants_id_seq', 1, true);


--
-- Name: user_roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.user_roles_id_seq', 10, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 10, true);


--
-- Name: verification_documents_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.verification_documents_id_seq', 4, true);


--
-- Name: amenities amenities_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.amenities
    ADD CONSTRAINT amenities_pkey PRIMARY KEY (id);


--
-- Name: amenities amenities_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.amenities
    ADD CONSTRAINT amenities_slug_unique UNIQUE (slug);


--
-- Name: audit_logs audit_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.audit_logs
    ADD CONSTRAINT audit_logs_pkey PRIMARY KEY (id);


--
-- Name: bedspaces bedspaces_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bedspaces
    ADD CONSTRAINT bedspaces_pkey PRIMARY KEY (id);


--
-- Name: bedspaces bedspaces_room_id_bed_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bedspaces
    ADD CONSTRAINT bedspaces_room_id_bed_code_unique UNIQUE (room_id, bed_code);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: conversations conversations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.conversations
    ADD CONSTRAINT conversations_pkey PRIMARY KEY (id);


--
-- Name: conversations conversations_property_id_tenant_id_owner_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.conversations
    ADD CONSTRAINT conversations_property_id_tenant_id_owner_id_unique UNIQUE (property_id, tenant_id, owner_id);


--
-- Name: expenses expenses_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expenses
    ADD CONSTRAINT expenses_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: favorites favorites_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.favorites
    ADD CONSTRAINT favorites_pkey PRIMARY KEY (id);


--
-- Name: favorites favorites_user_id_property_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.favorites
    ADD CONSTRAINT favorites_user_id_property_id_unique UNIQUE (user_id, property_id);


--
-- Name: house_amenities house_amenities_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_amenities
    ADD CONSTRAINT house_amenities_pkey PRIMARY KEY (id);


--
-- Name: house_amenities house_amenities_property_id_amenity_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_amenities
    ADD CONSTRAINT house_amenities_property_id_amenity_id_unique UNIQUE (property_id, amenity_id);


--
-- Name: house_rules house_rules_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_rules
    ADD CONSTRAINT house_rules_pkey PRIMARY KEY (id);


--
-- Name: inquiries inquiries_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: locations locations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.locations
    ADD CONSTRAINT locations_pkey PRIMARY KEY (id);


--
-- Name: maintenance_requests maintenance_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests
    ADD CONSTRAINT maintenance_requests_pkey PRIMARY KEY (id);


--
-- Name: messages messages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notifications notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_pkey PRIMARY KEY (id);


--
-- Name: owner_verifications owner_verifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.owner_verifications
    ADD CONSTRAINT owner_verifications_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: payment_events payment_events_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_events
    ADD CONSTRAINT payment_events_pkey PRIMARY KEY (id);


--
-- Name: payments payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_pkey PRIMARY KEY (id);


--
-- Name: payments payments_receipt_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_receipt_number_unique UNIQUE (receipt_number);


--
-- Name: permission_role permission_role_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permission_role
    ADD CONSTRAINT permission_role_pkey PRIMARY KEY (role_id, permission_id);


--
-- Name: permissions permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_pkey PRIMARY KEY (id);


--
-- Name: permissions permissions_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_slug_unique UNIQUE (slug);


--
-- Name: properties properties_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.properties
    ADD CONSTRAINT properties_pkey PRIMARY KEY (id);


--
-- Name: property_feedback property_feedback_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_feedback
    ADD CONSTRAINT property_feedback_pkey PRIMARY KEY (id);


--
-- Name: property_images property_images_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_images
    ADD CONSTRAINT property_images_pkey PRIMARY KEY (id);


--
-- Name: rent_invoices rent_invoices_invoice_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_invoice_number_unique UNIQUE (invoice_number);


--
-- Name: rent_invoices rent_invoices_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_pkey PRIMARY KEY (id);


--
-- Name: rental_applications rental_applications_application_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_application_number_unique UNIQUE (application_number);


--
-- Name: rental_applications rental_applications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_pkey PRIMARY KEY (id);


--
-- Name: rental_contracts rental_contracts_contract_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_contract_number_unique UNIQUE (contract_number);


--
-- Name: rental_contracts rental_contracts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_pkey PRIMARY KEY (id);


--
-- Name: reservations reservations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_pkey PRIMARY KEY (id);


--
-- Name: reservations reservations_reservation_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_reservation_code_unique UNIQUE (reservation_code);


--
-- Name: reviews reviews_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews
    ADD CONSTRAINT reviews_pkey PRIMARY KEY (id);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- Name: roles roles_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_slug_unique UNIQUE (slug);


--
-- Name: roommates roommates_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roommates
    ADD CONSTRAINT roommates_pkey PRIMARY KEY (id);


--
-- Name: rooms rooms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rooms
    ADD CONSTRAINT rooms_pkey PRIMARY KEY (id);


--
-- Name: rooms rooms_property_id_room_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rooms
    ADD CONSTRAINT rooms_property_id_room_number_unique UNIQUE (property_id, room_number);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: support_tickets support_tickets_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.support_tickets
    ADD CONSTRAINT support_tickets_pkey PRIMARY KEY (id);


--
-- Name: support_tickets support_tickets_ticket_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.support_tickets
    ADD CONSTRAINT support_tickets_ticket_number_unique UNIQUE (ticket_number);


--
-- Name: system_settings system_settings_key_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.system_settings
    ADD CONSTRAINT system_settings_key_unique UNIQUE (key);


--
-- Name: system_settings system_settings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.system_settings
    ADD CONSTRAINT system_settings_pkey PRIMARY KEY (id);


--
-- Name: tenants tenants_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants
    ADD CONSTRAINT tenants_pkey PRIMARY KEY (id);


--
-- Name: user_roles user_roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_pkey PRIMARY KEY (id);


--
-- Name: user_roles user_roles_user_id_role_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_user_id_role_id_unique UNIQUE (user_id, role_id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: verification_documents verification_documents_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.verification_documents
    ADD CONSTRAINT verification_documents_pkey PRIMARY KEY (id);


--
-- Name: audit_logs_action_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX audit_logs_action_index ON public.audit_logs USING btree (action);


--
-- Name: audit_logs_entity_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX audit_logs_entity_id_index ON public.audit_logs USING btree (entity_id);


--
-- Name: audit_logs_entity_type_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX audit_logs_entity_type_index ON public.audit_logs USING btree (entity_type);


--
-- Name: bedspaces_active_tenant_unique; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX bedspaces_active_tenant_unique ON public.bedspaces USING btree (active_tenant_id) WHERE (active_tenant_id IS NOT NULL);


--
-- Name: bedspaces_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX bedspaces_status_index ON public.bedspaces USING btree (status);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: locations_barangay_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX locations_barangay_index ON public.locations USING btree (barangay);


--
-- Name: locations_municipality_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX locations_municipality_index ON public.locations USING btree (municipality);


--
-- Name: locations_province_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX locations_province_index ON public.locations USING btree (province);


--
-- Name: maintenance_requests_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX maintenance_requests_status_index ON public.maintenance_requests USING btree (status);


--
-- Name: notifications_is_read_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX notifications_is_read_index ON public.notifications USING btree (is_read);


--
-- Name: notifications_user_id_is_read_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX notifications_user_id_is_read_index ON public.notifications USING btree (user_id, is_read);


--
-- Name: owner_verifications_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX owner_verifications_status_index ON public.owner_verifications USING btree (status);


--
-- Name: payments_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_status_index ON public.payments USING btree (status);


--
-- Name: properties_barangay_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX properties_barangay_index ON public.properties USING btree (barangay);


--
-- Name: properties_province_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX properties_province_index ON public.properties USING btree (province);


--
-- Name: properties_publication_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX properties_publication_status_index ON public.properties USING btree (publication_status);


--
-- Name: rent_invoices_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rent_invoices_status_index ON public.rent_invoices USING btree (status);


--
-- Name: rental_applications_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rental_applications_status_index ON public.rental_applications USING btree (status);


--
-- Name: rental_contracts_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rental_contracts_status_index ON public.rental_contracts USING btree (status);


--
-- Name: reservations_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX reservations_status_index ON public.reservations USING btree (status);


--
-- Name: reviews_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX reviews_status_index ON public.reviews USING btree (status);


--
-- Name: rooms_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rooms_status_index ON public.rooms USING btree (status);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: support_tickets_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX support_tickets_status_index ON public.support_tickets USING btree (status);


--
-- Name: tenants_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX tenants_status_index ON public.tenants USING btree (status);


--
-- Name: users_account_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX users_account_status_index ON public.users USING btree (account_status);


--
-- Name: audit_logs audit_logs_actor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.audit_logs
    ADD CONSTRAINT audit_logs_actor_id_foreign FOREIGN KEY (actor_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: bedspaces bedspaces_active_tenant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bedspaces
    ADD CONSTRAINT bedspaces_active_tenant_id_foreign FOREIGN KEY (active_tenant_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: bedspaces bedspaces_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bedspaces
    ADD CONSTRAINT bedspaces_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: bedspaces bedspaces_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bedspaces
    ADD CONSTRAINT bedspaces_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE CASCADE;


--
-- Name: conversations conversations_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.conversations
    ADD CONSTRAINT conversations_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: conversations conversations_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.conversations
    ADD CONSTRAINT conversations_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE SET NULL;


--
-- Name: conversations conversations_tenant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.conversations
    ADD CONSTRAINT conversations_tenant_id_foreign FOREIGN KEY (tenant_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: expenses expenses_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expenses
    ADD CONSTRAINT expenses_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: expenses expenses_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expenses
    ADD CONSTRAINT expenses_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: favorites favorites_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.favorites
    ADD CONSTRAINT favorites_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: favorites favorites_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.favorites
    ADD CONSTRAINT favorites_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: house_amenities house_amenities_amenity_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_amenities
    ADD CONSTRAINT house_amenities_amenity_id_foreign FOREIGN KEY (amenity_id) REFERENCES public.amenities(id) ON DELETE CASCADE;


--
-- Name: house_amenities house_amenities_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_amenities
    ADD CONSTRAINT house_amenities_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: house_rules house_rules_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.house_rules
    ADD CONSTRAINT house_rules_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: inquiries inquiries_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: inquiries inquiries_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: maintenance_requests maintenance_requests_bedspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests
    ADD CONSTRAINT maintenance_requests_bedspace_id_foreign FOREIGN KEY (bedspace_id) REFERENCES public.bedspaces(id) ON DELETE SET NULL;


--
-- Name: maintenance_requests maintenance_requests_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests
    ADD CONSTRAINT maintenance_requests_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: maintenance_requests maintenance_requests_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests
    ADD CONSTRAINT maintenance_requests_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: maintenance_requests maintenance_requests_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests
    ADD CONSTRAINT maintenance_requests_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE SET NULL;


--
-- Name: maintenance_requests maintenance_requests_tenant_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.maintenance_requests
    ADD CONSTRAINT maintenance_requests_tenant_user_id_foreign FOREIGN KEY (tenant_user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: messages messages_conversation_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_conversation_id_foreign FOREIGN KEY (conversation_id) REFERENCES public.conversations(id) ON DELETE SET NULL;


--
-- Name: messages messages_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: messages messages_receiver_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_receiver_id_foreign FOREIGN KEY (receiver_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: messages messages_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: notifications notifications_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: owner_verifications owner_verifications_reviewed_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.owner_verifications
    ADD CONSTRAINT owner_verifications_reviewed_by_foreign FOREIGN KEY (reviewed_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: owner_verifications owner_verifications_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.owner_verifications
    ADD CONSTRAINT owner_verifications_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: payment_events payment_events_actor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_events
    ADD CONSTRAINT payment_events_actor_id_foreign FOREIGN KEY (actor_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: payment_events payment_events_payment_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_events
    ADD CONSTRAINT payment_events_payment_id_foreign FOREIGN KEY (payment_id) REFERENCES public.payments(id) ON DELETE CASCADE;


--
-- Name: payments payments_contract_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_contract_id_foreign FOREIGN KEY (contract_id) REFERENCES public.rental_contracts(id) ON DELETE SET NULL;


--
-- Name: payments payments_invoice_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_invoice_id_foreign FOREIGN KEY (invoice_id) REFERENCES public.rent_invoices(id) ON DELETE SET NULL;


--
-- Name: payments payments_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: payments payments_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: payments payments_reservation_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_reservation_id_foreign FOREIGN KEY (reservation_id) REFERENCES public.reservations(id) ON DELETE SET NULL;


--
-- Name: payments payments_tenant_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_tenant_user_id_foreign FOREIGN KEY (tenant_user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: payments payments_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: permission_role permission_role_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permission_role
    ADD CONSTRAINT permission_role_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: permission_role permission_role_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permission_role
    ADD CONSTRAINT permission_role_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: properties properties_approved_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.properties
    ADD CONSTRAINT properties_approved_by_foreign FOREIGN KEY (approved_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: properties properties_location_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.properties
    ADD CONSTRAINT properties_location_id_foreign FOREIGN KEY (location_id) REFERENCES public.locations(id) ON DELETE SET NULL;


--
-- Name: properties properties_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.properties
    ADD CONSTRAINT properties_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: properties properties_renter_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.properties
    ADD CONSTRAINT properties_renter_id_foreign FOREIGN KEY (renter_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: property_feedback property_feedback_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_feedback
    ADD CONSTRAINT property_feedback_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: property_feedback property_feedback_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_feedback
    ADD CONSTRAINT property_feedback_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: property_images property_images_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.property_images
    ADD CONSTRAINT property_images_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: rent_invoices rent_invoices_bedspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_bedspace_id_foreign FOREIGN KEY (bedspace_id) REFERENCES public.bedspaces(id) ON DELETE SET NULL;


--
-- Name: rent_invoices rent_invoices_contract_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_contract_id_foreign FOREIGN KEY (contract_id) REFERENCES public.rental_contracts(id) ON DELETE SET NULL;


--
-- Name: rent_invoices rent_invoices_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: rent_invoices rent_invoices_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: rent_invoices rent_invoices_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE SET NULL;


--
-- Name: rent_invoices rent_invoices_tenant_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rent_invoices
    ADD CONSTRAINT rent_invoices_tenant_user_id_foreign FOREIGN KEY (tenant_user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: rental_applications rental_applications_bedspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_bedspace_id_foreign FOREIGN KEY (bedspace_id) REFERENCES public.bedspaces(id) ON DELETE SET NULL;


--
-- Name: rental_applications rental_applications_inquiry_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_inquiry_id_foreign FOREIGN KEY (inquiry_id) REFERENCES public.inquiries(id) ON DELETE SET NULL;


--
-- Name: rental_applications rental_applications_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: rental_applications rental_applications_reviewed_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_reviewed_by_foreign FOREIGN KEY (reviewed_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: rental_applications rental_applications_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE SET NULL;


--
-- Name: rental_applications rental_applications_tenant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_applications
    ADD CONSTRAINT rental_applications_tenant_id_foreign FOREIGN KEY (tenant_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: rental_contracts rental_contracts_application_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_application_id_foreign FOREIGN KEY (application_id) REFERENCES public.rental_applications(id) ON DELETE SET NULL;


--
-- Name: rental_contracts rental_contracts_bedspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_bedspace_id_foreign FOREIGN KEY (bedspace_id) REFERENCES public.bedspaces(id) ON DELETE SET NULL;


--
-- Name: rental_contracts rental_contracts_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: rental_contracts rental_contracts_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: rental_contracts rental_contracts_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE CASCADE;


--
-- Name: rental_contracts rental_contracts_tenant_record_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_tenant_record_id_foreign FOREIGN KEY (tenant_record_id) REFERENCES public.tenants(id) ON DELETE SET NULL;


--
-- Name: rental_contracts rental_contracts_tenant_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_contracts
    ADD CONSTRAINT rental_contracts_tenant_user_id_foreign FOREIGN KEY (tenant_user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: reservations reservations_application_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_application_id_foreign FOREIGN KEY (application_id) REFERENCES public.rental_applications(id) ON DELETE SET NULL;


--
-- Name: reservations reservations_bedspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_bedspace_id_foreign FOREIGN KEY (bedspace_id) REFERENCES public.bedspaces(id) ON DELETE SET NULL;


--
-- Name: reservations reservations_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: reservations reservations_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE CASCADE;


--
-- Name: reservations reservations_tenant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_tenant_id_foreign FOREIGN KEY (tenant_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: reviews reviews_contract_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews
    ADD CONSTRAINT reviews_contract_id_foreign FOREIGN KEY (contract_id) REFERENCES public.rental_contracts(id) ON DELETE SET NULL;


--
-- Name: reviews reviews_moderated_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews
    ADD CONSTRAINT reviews_moderated_by_foreign FOREIGN KEY (moderated_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: reviews reviews_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews
    ADD CONSTRAINT reviews_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: reviews reviews_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews
    ADD CONSTRAINT reviews_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: roommates roommates_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roommates
    ADD CONSTRAINT roommates_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: rooms rooms_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rooms
    ADD CONSTRAINT rooms_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: support_tickets support_tickets_assigned_to_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.support_tickets
    ADD CONSTRAINT support_tickets_assigned_to_foreign FOREIGN KEY (assigned_to) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: support_tickets support_tickets_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.support_tickets
    ADD CONSTRAINT support_tickets_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE SET NULL;


--
-- Name: support_tickets support_tickets_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.support_tickets
    ADD CONSTRAINT support_tickets_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: system_settings system_settings_updated_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.system_settings
    ADD CONSTRAINT system_settings_updated_by_foreign FOREIGN KEY (updated_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: tenants tenants_bedspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants
    ADD CONSTRAINT tenants_bedspace_id_foreign FOREIGN KEY (bedspace_id) REFERENCES public.bedspaces(id) ON DELETE SET NULL;


--
-- Name: tenants tenants_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants
    ADD CONSTRAINT tenants_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: tenants tenants_property_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants
    ADD CONSTRAINT tenants_property_id_foreign FOREIGN KEY (property_id) REFERENCES public.properties(id) ON DELETE CASCADE;


--
-- Name: tenants tenants_room_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants
    ADD CONSTRAINT tenants_room_id_foreign FOREIGN KEY (room_id) REFERENCES public.rooms(id) ON DELETE SET NULL;


--
-- Name: tenants tenants_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tenants
    ADD CONSTRAINT tenants_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_roles user_roles_assigned_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_assigned_by_foreign FOREIGN KEY (assigned_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: user_roles user_roles_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: user_roles user_roles_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: verification_documents verification_documents_owner_verification_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.verification_documents
    ADD CONSTRAINT verification_documents_owner_verification_id_foreign FOREIGN KEY (owner_verification_id) REFERENCES public.owner_verifications(id) ON DELETE CASCADE;


--
-- Name: verification_documents verification_documents_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.verification_documents
    ADD CONSTRAINT verification_documents_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--


