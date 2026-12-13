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

ALTER TABLE IF EXISTS ONLY public.roommates DROP CONSTRAINT IF EXISTS roommates_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.property_images DROP CONSTRAINT IF EXISTS property_images_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.property_feedback DROP CONSTRAINT IF EXISTS property_feedback_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.property_feedback DROP CONSTRAINT IF EXISTS property_feedback_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_renter_id_foreign;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_receiver_id_foreign;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_property_id_foreign;
ALTER TABLE IF EXISTS ONLY public.inquiries DROP CONSTRAINT IF EXISTS inquiries_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.inquiries DROP CONSTRAINT IF EXISTS inquiries_property_id_foreign;
DROP INDEX IF EXISTS public.sessions_user_id_index;
DROP INDEX IF EXISTS public.sessions_last_activity_index;
DROP INDEX IF EXISTS public.jobs_queue_index;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_email_unique;
ALTER TABLE IF EXISTS ONLY public.sessions DROP CONSTRAINT IF EXISTS sessions_pkey;
ALTER TABLE IF EXISTS ONLY public.roommates DROP CONSTRAINT IF EXISTS roommates_pkey;
ALTER TABLE IF EXISTS ONLY public.reviews DROP CONSTRAINT IF EXISTS reviews_pkey;
ALTER TABLE IF EXISTS ONLY public.property_images DROP CONSTRAINT IF EXISTS property_images_pkey;
ALTER TABLE IF EXISTS ONLY public.property_feedback DROP CONSTRAINT IF EXISTS property_feedback_pkey;
ALTER TABLE IF EXISTS ONLY public.properties DROP CONSTRAINT IF EXISTS properties_pkey;
ALTER TABLE IF EXISTS ONLY public.password_reset_tokens DROP CONSTRAINT IF EXISTS password_reset_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.messages DROP CONSTRAINT IF EXISTS messages_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.inquiries DROP CONSTRAINT IF EXISTS inquiries_pkey;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS public.users ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.roommates ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.reviews ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.property_images ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.property_feedback ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.properties ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.messages ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.inquiries ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.users_id_seq;
DROP TABLE IF EXISTS public.users;
DROP TABLE IF EXISTS public.sessions;
DROP SEQUENCE IF EXISTS public.roommates_id_seq;
DROP TABLE IF EXISTS public.roommates;
DROP SEQUENCE IF EXISTS public.reviews_id_seq;
DROP TABLE IF EXISTS public.reviews;
DROP SEQUENCE IF EXISTS public.property_images_id_seq;
DROP TABLE IF EXISTS public.property_images;
DROP SEQUENCE IF EXISTS public.property_feedback_id_seq;
DROP TABLE IF EXISTS public.property_feedback;
DROP SEQUENCE IF EXISTS public.properties_id_seq;
DROP TABLE IF EXISTS public.properties;
DROP TABLE IF EXISTS public.password_reset_tokens;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP SEQUENCE IF EXISTS public.messages_id_seq;
DROP TABLE IF EXISTS public.messages;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP SEQUENCE IF EXISTS public.inquiries_id_seq;
DROP TABLE IF EXISTS public.inquiries;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
SET default_tablespace = '';

SET default_table_access_method = heap;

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
    updated_at timestamp(0) without time zone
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
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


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
    CONSTRAINT properties_status_check CHECK (((status)::text = ANY ((ARRAY['available'::character varying, 'full'::character varying, 'partial'::character varying])::text[])))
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
-- Name: reviews; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reviews (
    id bigint NOT NULL,
    property_id bigint NOT NULL,
    user_id bigint NOT NULL,
    rating smallint NOT NULL,
    comment text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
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
    bio text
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
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: inquiries id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries ALTER COLUMN id SET DEFAULT nextval('public.inquiries_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: messages id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.messages ALTER COLUMN id SET DEFAULT nextval('public.messages_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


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
-- Name: reviews id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews ALTER COLUMN id SET DEFAULT nextval('public.reviews_id_seq'::regclass);


--
-- Name: roommates id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roommates ALTER COLUMN id SET DEFAULT nextval('public.roommates_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: inquiries; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.inquiries VALUES (1, 1, 5, 'Hi Marco! Is this studio available for a 12-month lease starting January 5? Would love to schedule a viewing this Saturday.', 'responded', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.inquiries VALUES (2, 2, 7, 'Hello! Checking if the remaining private room includes a dedicated work desk and wardrobe.', 'read', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.inquiries VALUES (3, 3, 6, 'Good day Ms. Claire, can I visit the loft tomorrow afternoon around 3 PM? Bringing one roommate candidate.', 'new', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.inquiries VALUES (4, 4, 8, 'Hi! Are lower-bunk pods still available for the upcoming semester?', 'new', '2026-12-13 06:10:34', '2026-12-13 06:10:34');


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: messages; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.messages VALUES (1, 1, 5, 2, 'Hi Marco! I saw Uptown Parkview Sunlit Studio on QuickStay—is the 200Mbps fiber already active?', true, '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.messages VALUES (2, 1, 2, 5, 'Hi Sophia! Yes, fiber is installed and included in the monthly rate. Would you like to tour it this weekend?', true, '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.messages VALUES (3, 1, 5, 2, 'Saturday at 2:00 PM works great for me! Also, are utility meters separate?', true, '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.messages VALUES (4, 1, 2, 5, 'Perfect, I have penciled you in for Saturday 2 PM. Electricity and water are sub-metered at Meralco/Manila Water rates.', false, '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.messages VALUES (5, 2, 7, 2, 'Hi Marco, is the last Salcedo Co-Living room near the courtyard side?', false, '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.messages VALUES (6, 3, 6, 3, 'Hello Ms. Claire, is parking available for a bicycle at Katipunan Timber Mezzanine Loft?', true, '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.messages VALUES (7, 3, 3, 6, 'Hi Miguel! Yes, we have covered indoor bike racks by the ground-floor lobby with CCTV coverage.', false, '2026-12-13 06:10:34', '2026-12-13 06:10:34');


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.migrations VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO public.migrations VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO public.migrations VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO public.migrations VALUES (4, '2025_10_10_141316_add_role_to_users_table', 1);
INSERT INTO public.migrations VALUES (5, '2025_10_10_141418_create_properties_table', 1);
INSERT INTO public.migrations VALUES (6, '2025_10_10_141419_create_property_images_table', 1);
INSERT INTO public.migrations VALUES (7, '2025_10_10_141420_create_reviews_table', 1);
INSERT INTO public.migrations VALUES (8, '2025_10_10_141421_create_inquiries_table', 1);
INSERT INTO public.migrations VALUES (9, '2025_10_11_102348_add_image_url_to_properties_table', 1);
INSERT INTO public.migrations VALUES (10, '2025_10_11_105102_create_roommates_table', 1);
INSERT INTO public.migrations VALUES (11, '2025_10_11_133127_create_property_feedback_table', 1);
INSERT INTO public.migrations VALUES (12, '2025_10_12_023833_create_messages_table', 1);
INSERT INTO public.migrations VALUES (13, '2025_10_12_042934_add_is_read_to_messages_table', 1);
INSERT INTO public.migrations VALUES (14, '2025_10_19_020119_add_profile_photo_to_users_table', 1);
INSERT INTO public.migrations VALUES (15, '2025_10_19_031012_add_renter_id_to_properties_table', 1);
INSERT INTO public.migrations VALUES (16, '2026_12_13_000001_add_property_type_and_user_profile_fields', 1);


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: properties; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.properties VALUES (1, 2, 'Uptown Parkview Sunlit Studio', 'Corner studio flooded with morning light overlooking BGC greenery. Designed for remote workers and young professionals with an ergonomic oak desk, fiber broadband, inverter air conditioning, and keyless smart lock access.', '9th Ave cor. 36th St, Bonifacio Global City, Taguig', 18500.00, 2, 14.5567000, 121.0535000, '["Wi-Fi 200Mbps","Inverter AC","Work Desk","En-suite Bath","24\/7 Security","Kitchenette"]', 'available', true, 'Quiet hours after 10:30 PM. Visitors allowed until 9:00 PM with lobby ID log. Non-smoking unit.', 2, '2026-12-13 06:10:33', '2026-12-13 06:10:33', '/images/properties/studio-bgc.jpg', NULL, 'Studio', 'Taguig', true);
INSERT INTO public.properties VALUES (2, 2, 'Salcedo Botanical Co-Living Suite', 'Boutique co-living floor in the heart of Salcedo Village, two blocks from Ayala Triangle and the Saturday Weekend Market. Includes private lockable bedroom suites with shared designer kitchen and lounge.', '142 Leviste St, Salcedo Village, Makati City', 13500.00, 4, 14.5594000, 121.0226000, '["Wi-Fi 300Mbps","Weekly Housekeeping","Shared Chef Kitchen","Laundry Lounge","Air Conditioning","Biometric Entry"]', 'partial', true, 'Shared kitchen clean-as-you-go policy. Pets not allowed. Minimum 3-month stay.', 1, '2026-12-13 06:10:33', '2026-12-13 06:10:33', '/images/properties/coliving-makati.jpg', NULL, 'Co-Living Suite', 'Makati', true);
INSERT INTO public.properties VALUES (3, 3, 'Katipunan Timber Mezzanine Loft', 'Warm industrial-timber loft just a 4-minute walk to Ateneo and Katipunan LRT-2 station. Features an elevated sleeping mezzanine, full-width oak study station, and high natural daylight windows.', '28 Esteban Abada St, Loyola Heights, Quezon City', 11800.00, 2, 14.6391000, 121.0734000, '["Fiber Internet","Dedicated Study Nook","Air Conditioning","Bike Storage","CCTV","Water Included"]', 'available', true, 'Ideal for university students & grad researchers. Overnight guests require prior host notice.', 2, '2026-12-13 06:10:34', '2026-12-13 06:10:34', '/images/properties/loft-katipunan.jpg', NULL, 'Loft', 'Quezon City', true);
INSERT INTO public.properties VALUES (4, 3, 'Taft Scholars Private Pod Dormitory', 'Thoughtfully crafted shared pod dormitory steps from De La Salle University and LRT Vito Cruz. Each resident gets an oak sleeping cabin with blackout privacy curtains, personal task lamp, lockable under-bed drawer, and dedicated study booth.', '2415 Taft Avenue, Malate, Manila', 5800.00, 4, 14.5653000, 120.9938000, '["Private Curtain Pods","Individual Study Desk","Power & USB Outlets","24\/7 Guard","Wi-Fi 150Mbps","Pantry"]', 'partial', true, 'Strict study-friendly quiet hours 10 PM – 7 AM. Curfew exempt with RFID keycard.', 2, '2026-12-13 06:10:34', '2026-12-13 06:10:34', '/images/properties/dorm-taft.jpg', NULL, 'Dormitory', 'Manila', true);
INSERT INTO public.properties VALUES (5, 4, 'IT Park Courtyard Tropical Residence', 'Serene tropical-modern boarding residence tucked 5 minutes from Cebu IT Park. Surrounded by lush greenery, reflecting courtyard pool, timber louvers, and breezy private balconies.', '18 Salinas Drive, Lahug, Cebu City', 9800.00, 2, 10.3304000, 123.9061000, '["Courtyard Garden","Private Balcony","Wi-Fi 200Mbps","Air Conditioning","Backup Generator","Housekeeping"]', 'available', true, 'Eco-friendly quiet residence. Conserve AC when out. No loud parties.', 3, '2026-12-13 06:10:34', '2026-12-13 06:10:34', '/images/properties/villa-cebu.jpg', NULL, 'Private Room', 'Cebu City', true);
INSERT INTO public.properties VALUES (6, 2, 'Ortigas Marble Commons Co-Working Residence', 'Executive co-living residence built around a sun-filled double-height co-working kitchen and lounge. Currently at full occupancy; join the inquiry waitlist for next month openings.', 'Emerald Ave, Ortigas Center, Pasig City', 12900.00, 6, 14.5873000, 121.0617000, '["Co-Working Lounge","Dual-Fiber Redundancy","Espresso Bar","Gym Access","Air Conditioning","24\/7 Concierge"]', 'full', true, 'Co-working hall open 24/7 for residents. Conference calls in phone booths.', 0, '2026-12-13 06:10:34', '2026-12-13 06:10:34', '/images/properties/lounge-ortigas.jpg', NULL, 'Co-Living Suite', 'Pasig', false);
INSERT INTO public.properties VALUES (7, 3, 'Vertis Minimalist North Condo Suite', 'Calm, linen-toned condo apartment adjacent to Trinoma and MRT North Avenue. Features floor-to-ceiling balcony doors, custom oak cabinetry, and hotel-grade mattress.', 'North Ave, Bagong Pag-asa, Quezon City', 15500.00, 2, 14.6531000, 121.0345000, '["Balcony","Built-in Wardrobe","Wi-Fi 150Mbps","Swimming Pool","24\/7 Security","Washer & Dryer"]', 'available', true, 'Association dues included. 1-month advance, 1-month deposit.', 1, '2026-12-13 06:10:34', '2026-12-13 06:10:34', '/images/properties/condo-quezon.jpg', NULL, 'Apartment', 'Quezon City', false);
INSERT INTO public.properties VALUES (8, 4, 'Kapitolyo Sage Garden Balcony Suite', 'Newly renovated stone-and-sage studio with private kitchenette and plant-lined balcony in Kapitolyo food district, 8 minutes from BGC-Ortigas Link Bridge.', 'East Capitol Drive, Kapitolyo, Pasig City', 14200.00, 2, 14.5715000, 121.0598000, '["Private Balcony","Kitchenette","Wi-Fi 200Mbps","Pet Friendly (Small)","Air Conditioning","Smart Lock"]', 'available', false, 'Small indoor pets welcome upon registration. Keep balcony clean.', 2, '2026-12-13 06:10:34', '2026-12-13 06:10:34', '/images/properties/suite-pasig.jpg', NULL, 'Studio', 'Pasig', false);


--
-- Data for Name: property_feedback; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.property_feedback VALUES (1, 1, 5, 5, 'Morning light is incredible and the 200Mbps fiber handled all my video design critiques smoothly. Marco responds within minutes!', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (2, 1, 7, 5, 'Spotless unit, super quiet at night, and walking distance to High Street cafes.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (3, 2, 5, 5, 'Loved the weekly housekeeping and friendly housemates. Saturday Market is literally around the corner.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (4, 2, 6, 4, 'Great kitchen setup and strong Wi-Fi. Shared fridge fills up fast on weekends, otherwise top tier!', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (5, 3, 6, 5, 'The mezzanine gives so much separation between study and sleep space. Claire was super helpful during move-in.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (6, 3, 8, 4, 'Bright natural light and zero noise from Esteban Abada.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (7, 4, 8, 5, 'Best dorm setup on Taft—having real wood privacy curtains and individual desks makes board review effortless.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (8, 4, 6, 4, 'Clean restrooms and strict quiet hours actually respected by everyone.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (9, 5, 7, 5, 'Feels like a boutique resort while being 5 minutes away from IT Park offices. Backup generator worked great.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (10, 6, 7, 5, 'The co-working lounge saved me so many coffee shop trips.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_feedback VALUES (11, 7, 5, 4, 'Very peaceful balcony view and super convenient access to MRT North Ave.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');


--
-- Data for Name: property_images; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.property_images VALUES (1, 1, '/images/properties/studio-bgc.jpg', '2026-12-13 06:10:33', '2026-12-13 06:10:33');
INSERT INTO public.property_images VALUES (2, 1, '/images/properties/lounge-ortigas.jpg', '2026-12-13 06:10:33', '2026-12-13 06:10:33');
INSERT INTO public.property_images VALUES (3, 2, '/images/properties/coliving-makati.jpg', '2026-12-13 06:10:33', '2026-12-13 06:10:33');
INSERT INTO public.property_images VALUES (4, 2, '/images/properties/lounge-ortigas.jpg', '2026-12-13 06:10:33', '2026-12-13 06:10:33');
INSERT INTO public.property_images VALUES (5, 3, '/images/properties/loft-katipunan.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (6, 3, '/images/properties/condo-quezon.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (7, 4, '/images/properties/dorm-taft.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (8, 5, '/images/properties/villa-cebu.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (9, 5, '/images/properties/suite-pasig.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (10, 6, '/images/properties/lounge-ortigas.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (11, 6, '/images/properties/coliving-makati.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (12, 7, '/images/properties/condo-quezon.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.property_images VALUES (13, 8, '/images/properties/suite-pasig.jpg', '2026-12-13 06:10:34', '2026-12-13 06:10:34');


--
-- Data for Name: reviews; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.reviews VALUES (1, 1, 5, 5, 'Morning light is incredible and the 200Mbps fiber handled all my video design critiques smoothly. Marco responds within minutes!', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (2, 1, 7, 5, 'Spotless unit, super quiet at night, and walking distance to High Street cafes.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (3, 2, 5, 5, 'Loved the weekly housekeeping and friendly housemates. Saturday Market is literally around the corner.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (4, 2, 6, 4, 'Great kitchen setup and strong Wi-Fi. Shared fridge fills up fast on weekends, otherwise top tier!', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (5, 3, 6, 5, 'The mezzanine gives so much separation between study and sleep space. Claire was super helpful during move-in.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (6, 3, 8, 4, 'Bright natural light and zero noise from Esteban Abada.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (7, 4, 8, 5, 'Best dorm setup on Taft—having real wood privacy curtains and individual desks makes board review effortless.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (8, 4, 6, 4, 'Clean restrooms and strict quiet hours actually respected by everyone.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (9, 5, 7, 5, 'Feels like a boutique resort while being 5 minutes away from IT Park offices. Backup generator worked great.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (10, 6, 7, 5, 'The co-working lounge saved me so many coffee shop trips.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.reviews VALUES (11, 7, 5, 4, 'Very peaceful balcony view and super convenient access to MRT North Ave.', '2026-12-13 06:10:34', '2026-12-13 06:10:34');


--
-- Data for Name: roommates; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.roommates VALUES (1, 2, 'Bea Navarro (UX Researcher)', 'Active', '2026-12-13 06:10:33', '2026-12-13 06:10:33');
INSERT INTO public.roommates VALUES (2, 2, 'Carlo Medina (Product Manager)', 'Active', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.roommates VALUES (3, 2, 'Tricia Sy (CPA)', 'Active', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.roommates VALUES (4, 4, 'Kevin Ong (MedTech Senior)', 'Active', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.roommates VALUES (5, 4, 'Paolo Ramos (Civil Eng.)', 'Active', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.roommates VALUES (6, 6, 'Hannah Yu (Consultant)', 'Active', '2026-12-13 06:10:34', '2026-12-13 06:10:34');
INSERT INTO public.roommates VALUES (7, 6, 'Andre Lim (Data Analyst)', 'Active', '2026-12-13 06:10:34', '2026-12-13 06:10:34');


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.users VALUES (1, 'Elena Vance', 'admin@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'admin', true, '+63 917 555 0100', NULL, 'Ayala Triangle, Makati City', NULL, NULL, NULL, '+63 917 555 0100', 'QuickStay Platform Administrator & Trust Operations Lead.');
INSERT INTO public.users VALUES (2, 'Marco Santos', 'owner@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'owner', true, '+63 917 812 4401', NULL, 'Bonifacio Global City, Taguig', NULL, NULL, NULL, '+63 917 812 4401', 'Boutique urban residence host in BGC and Makati with 5+ years hosting young professionals.');
INSERT INTO public.users VALUES (3, 'Claire Mendoza', 'claire.owner@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'owner', true, '+63 918 643 2219', NULL, 'Katipunan Ave, Quezon City', NULL, NULL, NULL, '+63 918 643 2219', 'Student-friendly loft & study residence operator near Ateneo and UP Diliman.');
INSERT INTO public.users VALUES (4, 'Rafael Cruz', 'rafael.owner@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'owner', false, '+63 922 709 8832', NULL, 'Lahug, Cebu City', NULL, NULL, NULL, '+63 922 709 8832', 'Tropical courtyard boarding residences in Cebu IT Park and Pasig.');
INSERT INTO public.users VALUES (5, 'Sophia Reyes', 'renter@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'renter', true, '+63 917 320 9912', NULL, 'Salcedo Village, Makati', NULL, NULL, NULL, '+63 917 320 9912', 'Product designer looking for quiet, sunlit studios with reliable fiber internet.');
INSERT INTO public.users VALUES (6, 'Miguel Tan', 'miguel.renter@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'renter', true, '+63 919 441 7765', NULL, 'Loyola Heights, Quezon City', NULL, NULL, NULL, '+63 919 441 7765', 'Graduate architecture student seeking co-living spaces near Katipunan.');
INSERT INTO public.users VALUES (7, 'Camille Lim', 'camille.renter@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'renter', true, '+63 917 654 1180', NULL, 'Ortigas Center, Pasig', NULL, NULL, NULL, '+63 917 654 1180', 'Software engineer working hybrid in Ortigas & BGC.');
INSERT INTO public.users VALUES (8, 'Joshua Villanueva', 'joshua.renter@example.com', '2026-12-13 06:10:33', '$2y$10$SJfFGFBFsCCc4pNtdxJRhuHs0vQ.fZEbSoTC1mZLyTxWtwiy8dkiW', NULL, '2026-12-13 06:10:33', '2026-12-13 06:10:33', 'renter', true, '+63 927 890 3314', NULL, 'Malate, Manila', NULL, NULL, NULL, '+63 927 890 3314', 'Medical intern near Taft Avenue.');


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: inquiries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.inquiries_id_seq', 4, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: messages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.messages_id_seq', 7, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 16, true);


--
-- Name: properties_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.properties_id_seq', 8, true);


--
-- Name: property_feedback_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.property_feedback_id_seq', 11, true);


--
-- Name: property_images_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.property_images_id_seq', 13, true);


--
-- Name: reviews_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.reviews_id_seq', 11, true);


--
-- Name: roommates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.roommates_id_seq', 7, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 8, true);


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
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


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
-- Name: reviews reviews_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reviews
    ADD CONSTRAINT reviews_pkey PRIMARY KEY (id);


--
-- Name: roommates roommates_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roommates
    ADD CONSTRAINT roommates_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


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
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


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
-- PostgreSQL database dump complete
--



SET search_path TO public;
