--
-- PostgreSQL database dump
--

\restrict 6W42fJhVQuIVYJ3VH69jnydYPmYnUW18XICNb3pf3S4EAnuAXVmghymnPAHoIAD

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-04 21:09:42

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 5 (class 2615 OID 2200)
-- Name: public; Type: SCHEMA; Schema: -; Owner: pg_database_owner
--

CREATE SCHEMA public;


ALTER SCHEMA public OWNER TO pg_database_owner;

--
-- TOC entry 5152 (class 0 OID 0)
-- Dependencies: 5
-- Name: SCHEMA public; Type: COMMENT; Schema: -; Owner: pg_database_owner
--

COMMENT ON SCHEMA public IS 'standard public schema';


--
-- TOC entry 890 (class 1247 OID 17294)
-- Name: jadwal_hari_enum; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public.jadwal_hari_enum AS ENUM (
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu'
);


ALTER TYPE public.jadwal_hari_enum OWNER TO postgres;

--
-- TOC entry 884 (class 1247 OID 17276)
-- Name: status_aktif_enum; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public.status_aktif_enum AS ENUM (
    'Pending',
    'Aktif',
    'Selesai',
    'Non-Aktif'
);


ALTER TYPE public.status_aktif_enum OWNER TO postgres;

--
-- TOC entry 893 (class 1247 OID 17308)
-- Name: status_kehadiran_enum; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public.status_kehadiran_enum AS ENUM (
    'Hadir',
    'Izin',
    'Sakit',
    'Alpha'
);


ALTER TYPE public.status_kehadiran_enum OWNER TO postgres;

--
-- TOC entry 887 (class 1247 OID 17286)
-- Name: status_verifikasi_enum; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public.status_verifikasi_enum AS ENUM (
    'Menunggu',
    'Terverifikasi',
    'Ditolak'
);


ALTER TYPE public.status_verifikasi_enum OWNER TO postgres;

--
-- TOC entry 242 (class 1255 OID 16494)
-- Name: log_employee_delete(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.log_employee_delete() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    INSERT INTO "TransactionLog"
    (
        "TableName",
        "Action",
        "Timestamp"
    )
    VALUES
    (
        'Employee',
        'DELETE',
        CURRENT_TIMESTAMP
    );

    RETURN OLD;
END;
$$;


ALTER FUNCTION public.log_employee_delete() OWNER TO postgres;

--
-- TOC entry 243 (class 1255 OID 16522)
-- Name: log_employee_update(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.log_employee_update() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    INSERT INTO "EmployeeLog" ("EmployeeID","OldSalary","NewSalary","Timestamp")
    VALUES (NEW."SSN", OLD."Salary", NEW."Salary", CURRENT_TIMESTAMP);
    RETURN NEW;
END;
$$;


ALTER FUNCTION public.log_employee_update() OWNER TO postgres;

--
-- TOC entry 240 (class 1255 OID 16496)
-- Name: prod_new(integer); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.prod_new(num integer) RETURNS TABLE("SSN" character, "FName" character varying, "LName" character varying, "DNum" integer)
    LANGUAGE sql
    AS $$
    SELECT e."SSN", e."FName", e."LName", e."DNum"
    FROM "Employee" AS e
    WHERE e."DNum" = num;
$$;


ALTER FUNCTION public.prod_new(num integer) OWNER TO postgres;

--
-- TOC entry 241 (class 1255 OID 16497)
-- Name: sp_employee(integer); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.sp_employee(num integer) RETURNS TABLE("SSN" character, "FName" character varying, "LName" character varying, "DNum" integer)
    LANGUAGE plpgsql
    AS $$
BEGIN
    RETURN QUERY
    SELECT
        e."SSN",
        e."FName",
        e."LName",
        e."DNum"
    FROM "Employee" e
    WHERE e."DNum" = num;
END;
$$;


ALTER FUNCTION public.sp_employee(num integer) OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 239 (class 1259 OID 17490)
-- Name: evaluasi_modul; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.evaluasi_modul (
    id_siswa character varying(10) NOT NULL,
    kode_modul character varying(10) NOT NULL,
    tanggal_evaluasi date NOT NULL,
    skor_nilai numeric(5,2) NOT NULL,
    CONSTRAINT chk_skor_nilai CHECK (((skor_nilai >= (0)::numeric) AND (skor_nilai <= (100)::numeric)))
);


ALTER TABLE public.evaluasi_modul OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 17427)
-- Name: kelas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kelas (
    id_kelas character varying(10) NOT NULL,
    id_pengajar character varying(10) NOT NULL,
    nama_kelas character varying(50) NOT NULL,
    jadwal_hari public.jadwal_hari_enum NOT NULL,
    jam_mulai time without time zone NOT NULL
);


ALTER TABLE public.kelas OWNER TO postgres;

--
-- TOC entry 238 (class 1259 OID 17482)
-- Name: modul_matematika; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.modul_matematika (
    kode_modul character varying(10) NOT NULL,
    judul_modul character varying(100) NOT NULL,
    topik_materi character varying(150) NOT NULL
);


ALTER TABLE public.modul_matematika OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 17375)
-- Name: paket_belajar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.paket_belajar (
    id_paket character varying(10) NOT NULL,
    nama_paket character varying(100) NOT NULL,
    harga_paket numeric(12,2) NOT NULL,
    jumlah_pertemuan smallint NOT NULL,
    tingkat_kelas smallint NOT NULL,
    CONSTRAINT chk_harga_paket CHECK ((harga_paket >= (0)::numeric)),
    CONSTRAINT chk_jml_pertemuan CHECK ((jumlah_pertemuan > 0)),
    CONSTRAINT chk_tingkat_paket CHECK (((tingkat_kelas >= 1) AND (tingkat_kelas <= 6)))
);


ALTER TABLE public.paket_belajar OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 17410)
-- Name: pembayaran; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pembayaran (
    id_pembayaran character varying(12) NOT NULL,
    id_pendaftaran character varying(12) NOT NULL,
    tanggal_bayar date NOT NULL,
    jumlah_bayar numeric(12,2) NOT NULL,
    status_verifikasi public.status_verifikasi_enum DEFAULT 'Menunggu'::public.status_verifikasi_enum NOT NULL,
    CONSTRAINT chk_jumlah_bayar CHECK ((jumlah_bayar > (0)::numeric))
);


ALTER TABLE public.pembayaran OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 17388)
-- Name: pendaftaran; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pendaftaran (
    id_pendaftaran character varying(12) NOT NULL,
    id_siswa character varying(10) NOT NULL,
    id_paket character varying(10) NOT NULL,
    tanggal_daftar date DEFAULT CURRENT_DATE NOT NULL,
    status_aktif public.status_aktif_enum DEFAULT 'Pending'::public.status_aktif_enum NOT NULL
);


ALTER TABLE public.pendaftaran OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 17341)
-- Name: pengajar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengajar (
    id_pengajar character varying(10) NOT NULL,
    nama_pengajar character varying(100) NOT NULL,
    no_hp_pengajar character varying(15) NOT NULL
);


ALTER TABLE public.pengajar OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 17362)
-- Name: pengajar_honorer; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengajar_honorer (
    id_pengajar character varying(10) NOT NULL,
    honor_per_jam numeric(10,2) NOT NULL,
    CONSTRAINT chk_honor_jam CHECK ((honor_per_jam >= (0)::numeric))
);


ALTER TABLE public.pengajar_honorer OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 17349)
-- Name: pengajar_tetap; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengajar_tetap (
    id_pengajar character varying(10) NOT NULL,
    gaji_pokok numeric(12,2) NOT NULL,
    CONSTRAINT chk_gaji_pokok CHECK ((gaji_pokok >= (0)::numeric))
);


ALTER TABLE public.pengajar_tetap OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 17444)
-- Name: presensi_siswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.presensi_siswa (
    id_kelas character varying(10) NOT NULL,
    id_siswa character varying(10) NOT NULL,
    tanggal_pertemuan date NOT NULL,
    status_kehadiran public.status_kehadiran_enum NOT NULL
);


ALTER TABLE public.presensi_siswa OWNER TO postgres;

--
-- TOC entry 237 (class 1259 OID 17463)
-- Name: progres_siswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.progres_siswa (
    id_kelas character varying(10) NOT NULL,
    id_siswa character varying(10) NOT NULL,
    catatan_progres text
);


ALTER TABLE public.progres_siswa OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 17319)
-- Name: siswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.siswa (
    id_siswa character varying(10) NOT NULL,
    nama_siswa character varying(100) NOT NULL,
    kelas_siswa smallint NOT NULL,
    CONSTRAINT chk_kelas_siswa CHECK (((kelas_siswa >= 1) AND (kelas_siswa <= 6)))
);


ALTER TABLE public.siswa OWNER TO postgres;

--
-- TOC entry 228 (class 1259 OID 17328)
-- Name: wali_siswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.wali_siswa (
    id_wali character varying(10) NOT NULL,
    id_siswa character varying(10) NOT NULL,
    no_hp_wali character varying(15) NOT NULL
);


ALTER TABLE public.wali_siswa OWNER TO postgres;

--
-- TOC entry 5146 (class 0 OID 17490)
-- Dependencies: 239
-- Data for Name: evaluasi_modul; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.evaluasi_modul (id_siswa, kode_modul, tanggal_evaluasi, skor_nilai) FROM stdin;
SIS001	MOD-SD4-01	2026-08-24	88.50
SIS002	MOD-SD5-01	2026-08-26	94.00
SIS003	MOD-SD3-01	2026-08-25	82.00
SIS004	MOD-SD6-01	2026-08-28	91.50
SIS006	MOD-SD2-01	2026-08-29	96.00
\.


--
-- TOC entry 5142 (class 0 OID 17427)
-- Dependencies: 235
-- Data for Name: kelas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.kelas (id_kelas, id_pengajar, nama_kelas, jadwal_hari, jam_mulai) FROM stdin;
KLS001	PGJ001	Kelas SD 4 - A	Senin	15:30:00
KLS002	PGJ003	Kelas SD 5 - Olimpiade	Rabu	16:00:00
KLS003	PGJ006	Kelas SD 3 - B	Selasa	15:00:00
KLS004	PGJ002	Kelas SD 6 - Intensif	Jumat	16:00:00
KLS005	PGJ007	Kelas SD 2 - Ceria	Sabtu	09:00:00
\.


--
-- TOC entry 5145 (class 0 OID 17482)
-- Dependencies: 238
-- Data for Name: modul_matematika; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.modul_matematika (kode_modul, judul_modul, topik_materi) FROM stdin;
MOD-SD2-01	Aritmatika Dasar 2	Penjumlahan dan Pengurangan Ratusan
MOD-SD3-01	Perkalian & Pembagian 3	Operasi Hitung Campuran Bilangan Cacah
MOD-SD4-01	Pecahan & Desimal 4	Pecahan Senilai, Persen, dan Desimal
MOD-SD5-01	Geometri & Rasio 5	Kecepatan, Debit, dan Skala Perbandingan
MOD-SD6-01	Bangun Ruang & Statistika 6	Volume Gabungan dan Pengolahan Data
\.


--
-- TOC entry 5139 (class 0 OID 17375)
-- Dependencies: 232
-- Data for Name: paket_belajar; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.paket_belajar (id_paket, nama_paket, harga_paket, jumlah_pertemuan, tingkat_kelas) FROM stdin;
PKT001	Paket Berhitung Ceria SD 2	450000.00	8	2
PKT002	Paket Dasar Logika SD 3	500000.00	8	3
PKT003	Paket Reguler Matematika SD 4	550000.00	8	4
PKT004	Paket Intensif Olimpiade SD 5	750000.00	12	5
PKT005	Paket Sukses Ujian Akhir SD 6	850000.00	12	6
\.


--
-- TOC entry 5141 (class 0 OID 17410)
-- Dependencies: 234
-- Data for Name: pembayaran; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pembayaran (id_pembayaran, id_pendaftaran, tanggal_bayar, jumlah_bayar, status_verifikasi) FROM stdin;
PAY2026001	REG2026001	2026-08-01	550000.00	Terverifikasi
PAY2026002	REG2026002	2026-08-02	400000.00	Terverifikasi
PAY2026003	REG2026002	2026-08-15	350000.00	Terverifikasi
PAY2026004	REG2026003	2026-08-03	500000.00	Terverifikasi
PAY2026005	REG2026004	2026-08-05	850000.00	Terverifikasi
PAY2026006	REG2026005	2026-08-06	250000.00	Menunggu
\.


--
-- TOC entry 5140 (class 0 OID 17388)
-- Dependencies: 233
-- Data for Name: pendaftaran; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pendaftaran (id_pendaftaran, id_siswa, id_paket, tanggal_daftar, status_aktif) FROM stdin;
REG2026001	SIS001	PKT003	2026-08-01	Aktif
REG2026002	SIS002	PKT004	2026-08-02	Aktif
REG2026003	SIS003	PKT002	2026-08-03	Aktif
REG2026004	SIS004	PKT005	2026-08-05	Aktif
REG2026005	SIS005	PKT003	2026-08-06	Pending
REG2026006	SIS006	PKT001	2026-08-07	Aktif
\.


--
-- TOC entry 5136 (class 0 OID 17341)
-- Dependencies: 229
-- Data for Name: pengajar; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pengajar (id_pengajar, nama_pengajar, no_hp_pengajar) FROM stdin;
PGJ001	Siti Aminah, S.Pd.	081111222301
PGJ002	Budi Santoso, S.Si.	081111222302
PGJ003	Dewi Lestari, M.Pd.	081111222303
PGJ004	Hendra Kusuma, S.Pd.	081111222304
PGJ005	Rina Marlina, S.Mat.	081111222305
PGJ006	Fajar Ramadhan	082222333406
PGJ007	Anisa Rahmawati	082222333407
PGJ008	Dimas Prayoga	082222333408
PGJ009	Putri Indah Sari	082222333409
PGJ010	Rizky Maulana	082222333410
\.


--
-- TOC entry 5138 (class 0 OID 17362)
-- Dependencies: 231
-- Data for Name: pengajar_honorer; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pengajar_honorer (id_pengajar, honor_per_jam) FROM stdin;
PGJ006	75000.00
PGJ007	80000.00
PGJ008	70000.00
PGJ009	75000.00
PGJ010	85000.00
\.


--
-- TOC entry 5137 (class 0 OID 17349)
-- Dependencies: 230
-- Data for Name: pengajar_tetap; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pengajar_tetap (id_pengajar, gaji_pokok) FROM stdin;
PGJ001	4500000.00
PGJ002	4200000.00
PGJ003	5000000.00
PGJ004	4300000.00
PGJ005	4400000.00
\.


--
-- TOC entry 5143 (class 0 OID 17444)
-- Dependencies: 236
-- Data for Name: presensi_siswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.presensi_siswa (id_kelas, id_siswa, tanggal_pertemuan, status_kehadiran) FROM stdin;
KLS001	SIS001	2026-08-10	Hadir
KLS001	SIS001	2026-08-17	Hadir
KLS001	SIS005	2026-08-10	Izin
KLS002	SIS002	2026-08-12	Hadir
KLS003	SIS003	2026-08-11	Hadir
KLS004	SIS004	2026-08-14	Hadir
\.


--
-- TOC entry 5144 (class 0 OID 17463)
-- Dependencies: 237
-- Data for Name: progres_siswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.progres_siswa (id_kelas, id_siswa, catatan_progres) FROM stdin;
KLS001	SIS001	Sangat cepat memahami operasi pecahan senilai, perlu latihan soal cerita.
KLS001	SIS005	Masih perlu pendampingan pada pembagian bersusun.
KLS002	SIS002	Mampu menyelesaikan soal pola bilangan tingkat lanjut dengan baik.
KLS003	SIS003	Perkalian dasar 1-10 sudah hafal di luar kepala.
KLS004	SIS004	Penguasaan konsep luas dan volume bangun ruang sangat memuaskan.
\.


--
-- TOC entry 5134 (class 0 OID 17319)
-- Dependencies: 227
-- Data for Name: siswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.siswa (id_siswa, nama_siswa, kelas_siswa) FROM stdin;
SIS001	Rafi Ahmad Pratama	4
SIS002	Nabila Putri Zahra	5
SIS003	Kenzo Alvaro Wijaya	3
SIS004	Aisyah Humaira	6
SIS005	Bima Sakti Nugroho	4
SIS006	Clarissa Evelyn Tan	2
\.


--
-- TOC entry 5135 (class 0 OID 17328)
-- Dependencies: 228
-- Data for Name: wali_siswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.wali_siswa (id_wali, id_siswa, no_hp_wali) FROM stdin;
WAL001	SIS001	081234567801
WAL002	SIS001	081234567802
WAL003	SIS002	081345678903
WAL004	SIS003	085678901204
WAL005	SIS004	087890123405
WAL006	SIS005	081901234506
\.


--
-- TOC entry 4973 (class 2606 OID 17499)
-- Name: evaluasi_modul evaluasi_modul_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.evaluasi_modul
    ADD CONSTRAINT evaluasi_modul_pkey PRIMARY KEY (id_siswa, kode_modul);


--
-- TOC entry 4963 (class 2606 OID 17436)
-- Name: kelas kelas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kelas
    ADD CONSTRAINT kelas_pkey PRIMARY KEY (id_kelas);


--
-- TOC entry 4971 (class 2606 OID 17489)
-- Name: modul_matematika modul_matematika_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.modul_matematika
    ADD CONSTRAINT modul_matematika_pkey PRIMARY KEY (kode_modul);


--
-- TOC entry 4957 (class 2606 OID 17387)
-- Name: paket_belajar paket_belajar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paket_belajar
    ADD CONSTRAINT paket_belajar_pkey PRIMARY KEY (id_paket);


--
-- TOC entry 4961 (class 2606 OID 17421)
-- Name: pembayaran pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pkey PRIMARY KEY (id_pembayaran);


--
-- TOC entry 4959 (class 2606 OID 17399)
-- Name: pendaftaran pendaftaran_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pendaftaran
    ADD CONSTRAINT pendaftaran_pkey PRIMARY KEY (id_pendaftaran);


--
-- TOC entry 4955 (class 2606 OID 17369)
-- Name: pengajar_honorer pengajar_honorer_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajar_honorer
    ADD CONSTRAINT pengajar_honorer_pkey PRIMARY KEY (id_pengajar);


--
-- TOC entry 4951 (class 2606 OID 17348)
-- Name: pengajar pengajar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajar
    ADD CONSTRAINT pengajar_pkey PRIMARY KEY (id_pengajar);


--
-- TOC entry 4953 (class 2606 OID 17356)
-- Name: pengajar_tetap pengajar_tetap_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajar_tetap
    ADD CONSTRAINT pengajar_tetap_pkey PRIMARY KEY (id_pengajar);


--
-- TOC entry 4967 (class 2606 OID 17452)
-- Name: presensi_siswa presensi_siswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.presensi_siswa
    ADD CONSTRAINT presensi_siswa_pkey PRIMARY KEY (id_kelas, id_siswa, tanggal_pertemuan);


--
-- TOC entry 4969 (class 2606 OID 17471)
-- Name: progres_siswa progres_siswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.progres_siswa
    ADD CONSTRAINT progres_siswa_pkey PRIMARY KEY (id_kelas, id_siswa);


--
-- TOC entry 4947 (class 2606 OID 17327)
-- Name: siswa siswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.siswa
    ADD CONSTRAINT siswa_pkey PRIMARY KEY (id_siswa);


--
-- TOC entry 4965 (class 2606 OID 17438)
-- Name: kelas uq_jadwal_pengajar; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kelas
    ADD CONSTRAINT uq_jadwal_pengajar UNIQUE (id_pengajar, jadwal_hari, jam_mulai);


--
-- TOC entry 4949 (class 2606 OID 17335)
-- Name: wali_siswa wali_siswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.wali_siswa
    ADD CONSTRAINT wali_siswa_pkey PRIMARY KEY (id_wali);


--
-- TOC entry 4979 (class 2606 OID 17422)
-- Name: pembayaran fk_bayar_daftar; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT fk_bayar_daftar FOREIGN KEY (id_pendaftaran) REFERENCES public.pendaftaran(id_pendaftaran) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4977 (class 2606 OID 17405)
-- Name: pendaftaran fk_daftar_paket; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pendaftaran
    ADD CONSTRAINT fk_daftar_paket FOREIGN KEY (id_paket) REFERENCES public.paket_belajar(id_paket) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4978 (class 2606 OID 17400)
-- Name: pendaftaran fk_daftar_siswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pendaftaran
    ADD CONSTRAINT fk_daftar_siswa FOREIGN KEY (id_siswa) REFERENCES public.siswa(id_siswa) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4985 (class 2606 OID 17505)
-- Name: evaluasi_modul fk_eval_modul; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.evaluasi_modul
    ADD CONSTRAINT fk_eval_modul FOREIGN KEY (kode_modul) REFERENCES public.modul_matematika(kode_modul) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4986 (class 2606 OID 17500)
-- Name: evaluasi_modul fk_eval_siswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.evaluasi_modul
    ADD CONSTRAINT fk_eval_siswa FOREIGN KEY (id_siswa) REFERENCES public.siswa(id_siswa) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4980 (class 2606 OID 17439)
-- Name: kelas fk_kelas_pengajar; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kelas
    ADD CONSTRAINT fk_kelas_pengajar FOREIGN KEY (id_pengajar) REFERENCES public.pengajar(id_pengajar) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4976 (class 2606 OID 17370)
-- Name: pengajar_honorer fk_pengajar_honorer; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajar_honorer
    ADD CONSTRAINT fk_pengajar_honorer FOREIGN KEY (id_pengajar) REFERENCES public.pengajar(id_pengajar) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4975 (class 2606 OID 17357)
-- Name: pengajar_tetap fk_pengajar_tetap; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajar_tetap
    ADD CONSTRAINT fk_pengajar_tetap FOREIGN KEY (id_pengajar) REFERENCES public.pengajar(id_pengajar) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4981 (class 2606 OID 17453)
-- Name: presensi_siswa fk_presensi_kelas; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.presensi_siswa
    ADD CONSTRAINT fk_presensi_kelas FOREIGN KEY (id_kelas) REFERENCES public.kelas(id_kelas) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4982 (class 2606 OID 17458)
-- Name: presensi_siswa fk_presensi_siswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.presensi_siswa
    ADD CONSTRAINT fk_presensi_siswa FOREIGN KEY (id_siswa) REFERENCES public.siswa(id_siswa) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4983 (class 2606 OID 17472)
-- Name: progres_siswa fk_progres_kelas; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.progres_siswa
    ADD CONSTRAINT fk_progres_kelas FOREIGN KEY (id_kelas) REFERENCES public.kelas(id_kelas) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4984 (class 2606 OID 17477)
-- Name: progres_siswa fk_progres_siswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.progres_siswa
    ADD CONSTRAINT fk_progres_siswa FOREIGN KEY (id_siswa) REFERENCES public.siswa(id_siswa) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4974 (class 2606 OID 17336)
-- Name: wali_siswa fk_wali_siswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.wali_siswa
    ADD CONSTRAINT fk_wali_siswa FOREIGN KEY (id_siswa) REFERENCES public.siswa(id_siswa) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 5153 (class 0 OID 0)
-- Dependencies: 5
-- Name: SCHEMA public; Type: ACL; Schema: -; Owner: pg_database_owner
--

GRANT ALL ON SCHEMA public TO postgres;


-- Completed on 2026-12-04 21:09:42

--
-- PostgreSQL database dump complete
--

\unrestrict 6W42fJhVQuIVYJ3VH69jnydYPmYnUW18XICNb3pf3S4EAnuAXVmghymnPAHoIAD

