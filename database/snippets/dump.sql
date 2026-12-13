--
-- PostgreSQL database dump
--

\restrict tomyvhZ54oeZbEuF4iOUEaILZszgpdXge96DNz6zK63eXljDM5Y0huFZ8sOumMi

-- Dumped from database version 17.5 (Homebrew)
-- Dumped by pg_dump version 17.12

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
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

SET SESSION AUTHORIZATION DEFAULT;

ALTER TABLE public.categories DISABLE TRIGGER ALL;

INSERT INTO public.categories VALUES (1, NULL, 'TWK', '1', 'Tes Wawasan Kebangsaan', 1, 0, '/1/', true, 65, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (2, NULL, 'TIU', '2', 'Tes Intelegensia Umum', 2, 0, '/2/', true, 80, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (3, NULL, 'TKP', '3', 'Tes Karakteristik Pribadi', 3, 0, '/3/', true, 166, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (4, 2, 'TIU-VER', '2.1', 'Tes Verbal', 1, 1, '/2/4/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (5, 2, 'TIU-ANG', '2.2', 'Tes Angka', 2, 1, '/2/5/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (6, 2, 'TIU-LOG', '2.3', 'Tes Logika', 3, 1, '/2/6/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (7, 2, 'TIU-SPA', '2.4', 'Tes Spasial', 4, 1, '/2/7/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (8, 4, 'TIU-VER-SIN', '2.1.1', 'Tes Sinonim', 1, 2, '/2/4/8/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (9, 4, 'TIU-VER-ANT', '2.1.2', 'Tes Antonim', 2, 2, '/2/4/9/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (10, 4, 'TIU-VER-PH1', '2.1.3', 'Tes Padanan Hubungan 1', 3, 2, '/2/4/10/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (11, 4, 'TIU-VER-PH2', '2.1.4', 'Tes Padanan Hubungan 2', 4, 2, '/2/4/11/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (12, 4, 'TIU-VER-PGK', '2.1.5', 'Tes Pengelompokan Kata', 5, 2, '/2/4/12/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (13, 5, 'TIU-ANG-ARI', '2.2.1', 'Tes Aritmetik', 1, 2, '/2/5/13/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (14, 5, 'TIU-ANG-SRA', '2.2.2', 'Tes Seri Angka', 2, 2, '/2/5/14/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (15, 5, 'TIU-ANG-SRH', '2.2.3', 'Tes Seri Huruf', 3, 2, '/2/5/15/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (16, 5, 'TIU-ANG-LGA', '2.2.4', 'Tes Logika Angka', 4, 2, '/2/5/16/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (17, 5, 'TIU-ANG-ACE', '2.2.5', 'Tes Angka Dalam Cerita', 5, 2, '/2/5/17/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (18, 6, 'TIU-LOG-UMU', '2.3.1', 'Tes Logika Umum', 1, 2, '/2/6/18/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (19, 6, 'TIU-LOG-APK', '2.3.2', 'Tes Logika Analisa Pernyataan dan Kesimpulan', 2, 2, '/2/6/19/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (20, 6, 'TIU-LOG-CER', '2.3.3', 'Tes Logika Cerita', 3, 2, '/2/6/20/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (21, 6, 'TIU-LOG-DIA', '2.3.4', 'Tes Logika Diagram', 4, 2, '/2/6/21/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (22, 7, 'TIU-SPA-PHG', '2.4.1', 'Tes Padanan Hubungan Gambar', 1, 2, '/2/7/22/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (23, 7, 'TIU-SPA-SRG', '2.4.2', 'Tes Seri Gambar', 2, 2, '/2/7/23/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (24, 7, 'TIU-SPA-PGG', '2.4.3', 'Tes Pengelompokan Gambar', 3, 2, '/2/7/24/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (25, 7, 'TIU-SPA-BYC', '2.4.4', 'Tes Bayangan Cermin', 4, 2, '/2/7/25/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.categories VALUES (26, 7, 'TIU-SPA-PTG', '2.4.5', 'Tes Identifikasi Potongan Gambar', 5, 2, '/2/7/26/', false, NULL, NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');


ALTER TABLE public.categories ENABLE TRIGGER ALL;

--
-- Data for Name: stimuli; Type: TABLE DATA; Schema: public; Owner: postgres
--

ALTER TABLE public.stimuli DISABLE TRIGGER ALL;

INSERT INTO public.stimuli VALUES (1, 'DEMO-STIM-001', 'Empat pegawai dan empat loket', 'Empat pegawai (Ana, Budi, Citra, Dedi) menempati loket bernomor 1 sampai 4, satu orang per loket. Aturannya: (1) Ana berada di loket dengan nomor lebih kecil daripada Budi; (2) Citra berada di loket 1; (3) Dedi tidak berada di loket yang bersebelahan dengan Citra.', 'text', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');


ALTER TABLE public.stimuli ENABLE TRIGGER ALL;

--
-- Data for Name: questions; Type: TABLE DATA; Schema: public; Owner: postgres
--

ALTER TABLE public.questions DISABLE TRIGGER ALL;

INSERT INTO public.questions VALUES (1, 'SIM1-TWK-PIL-01', 1, 1, NULL, 'Sikap saling bertukar pikiran dan mengutamakan mufakat sebelum mengambil keputusan bersama merupakan pengamalan nilai Pancasila pada sila ...', 'text', NULL, 'Musyawarah untuk mufakat termasuk nilai sila keempat.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (2, 'SIM1-TWK-PIL-02', 1, 1, NULL, 'Rumusan Pancasila yang sah dan berlaku sebagai dasar negara Indonesia terdapat dalam ...', 'text', NULL, 'Rumusan resmi Pancasila tercantum pada alinea keempat Pembukaan UUD NRI Tahun 1945.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (3, 'SIM1-TWK-PIL-03', 1, 1, NULL, 'Pancasila disebut sebagai ideologi terbuka. Pernyataan yang paling tepat menggambarkan hal tersebut adalah ...', 'text', NULL, 'Ideologi terbuka: nilai dasar tetap, penjabaran (nilai instrumental) dapat berkembang sesuai zaman.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (4, 'SIM1-TWK-PIL-04', 1, 1, NULL, 'Menurut UUD NRI Tahun 1945, kedaulatan berada di tangan rakyat dan dilaksanakan menurut ...', 'text', NULL, 'Pasal 1 ayat (2) UUD NRI Tahun 1945.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (5, 'SIM1-TWK-PIL-05', 1, 1, NULL, 'Perubahan UUD 1945 pada masa Reformasi dilakukan secara bertahap pada kurun 1999-2002 sebanyak ... kali.', 'text', NULL, 'UUD 1945 diubah empat kali: 1999, 2000, 2001, dan 2002.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (6, 'SIM1-TWK-PIL-06', 1, 1, NULL, 'Lembaga negara yang berwenang menguji undang-undang terhadap UUD NRI Tahun 1945 adalah ...', 'text', NULL, 'Pengujian undang-undang terhadap UUD menjadi kewenangan Mahkamah Konstitusi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (7, 'SIM1-TWK-PIL-07', 1, 1, NULL, 'Menurut Pasal 1 ayat (1) UUD NRI Tahun 1945, Negara Indonesia ialah negara kesatuan yang berbentuk ...', 'text', NULL, 'Pasal 1 ayat (1): Negara Indonesia ialah Negara Kesatuan yang berbentuk Republik.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (8, 'SIM1-TWK-PIL-08', 1, 1, NULL, 'Pelaksanaan otonomi daerah dalam kerangka Negara Kesatuan Republik Indonesia tidak boleh berujung pada ...', 'text', NULL, 'Otonomi daerah adalah pelimpahan kewenangan, bukan pemisahan wilayah dari NKRI.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (9, 'SIM1-TWK-PIL-09', 1, 1, NULL, 'Semboyan Bhinneka Tunggal Ika pada lambang negara Garuda Pancasila dikutip dari kitab ...', 'text', NULL, 'Semboyan tersebut berasal dari kitab Sutasoma karya Mpu Tantular.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (10, 'SIM1-TWK-NAS-01', 1, 1, NULL, 'Berdirinya organisasi Budi Utomo pada 20 Mei 1908 dipandang sebagai tonggak ...', 'text', NULL, 'Budi Utomo menjadi tonggak awal kebangkitan nasional.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (11, 'SIM1-TWK-NAS-02', 1, 1, NULL, 'Proklamasi Kemerdekaan Indonesia dibacakan pada 17 Agustus 1945 di ...', 'text', NULL, 'Proklamasi dibacakan di kediaman Ir. Soekarno, Jalan Pegangsaan Timur 56, Jakarta.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (12, 'SIM1-TWK-NAS-03', 1, 1, NULL, 'Sikap yang paling mencerminkan nasionalisme di bidang ekonomi adalah ...', 'text', NULL, 'Mendukung produk dalam negeri yang berkualitas dan UMKM memperkuat kemandirian ekonomi bangsa.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (13, 'SIM1-TWK-NAS-04', 1, 1, NULL, 'Di era globalisasi, sikap yang paling tepat untuk menjaga nasionalisme adalah ...', 'text', NULL, 'Nasionalisme di era global menuntut sikap selektif terhadap pengaruh asing sambil melestarikan budaya sendiri.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (14, 'SIM1-TWK-NAS-05', 1, 1, NULL, 'Pertempuran di Surabaya pada 10 November 1945 diperingati setiap tahun sebagai ...', 'text', NULL, 'Tanggal 10 November ditetapkan sebagai Hari Pahlawan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (15, 'SIM1-TWK-INT-01', 1, 1, NULL, 'Seorang ASN dikatakan berintegritas apabila ...', 'text', NULL, 'Integritas adalah kesesuaian antara pikiran, perkataan, dan perbuatan berdasarkan nilai kejujuran dan aturan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (16, 'SIM1-TWK-INT-02', 1, 1, NULL, 'Seorang pejabat pengadaan menerima bingkisan berharga dari rekanan menjelang penetapan pemenang lelang. Tindakan yang tepat adalah ...', 'text', NULL, 'Pemberian yang berhubungan dengan jabatan harus ditolak atau dilaporkan sebagai gratifikasi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (17, 'SIM1-TWK-INT-03', 1, 1, NULL, 'Pegawai negeri wajib melaporkan gratifikasi yang berhubungan dengan jabatannya kepada ...', 'text', NULL, 'Laporan gratifikasi disampaikan kepada Komisi Pemberantasan Korupsi (KPK).', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (18, 'SIM1-TWK-INT-04', 1, 1, NULL, 'Benturan kepentingan (conflict of interest) dalam penyelenggaraan tugas terjadi ketika ...', 'text', NULL, 'Benturan kepentingan muncul saat kepentingan pribadi atau keluarga memengaruhi tugas jabatan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (19, 'SIM1-TWK-INT-05', 1, 1, NULL, 'Capaian target kinerja unit Anda hanya 80 persen. Sikap berintegritas dalam menyusun laporan kinerja adalah ...', 'text', NULL, 'Integritas menuntut pelaporan yang jujur disertai analisis penyebab dan rencana perbaikan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (20, 'SIM1-TWK-BEL-01', 1, 1, NULL, 'Hak dan kewajiban setiap warga negara untuk ikut serta dalam upaya pembelaan negara diatur dalam UUD NRI Tahun 1945 Pasal ...', 'text', NULL, 'Pasal 27 ayat (3): setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (21, 'SIM1-TWK-BEL-02', 1, 1, NULL, 'Contoh bela negara nonmiliter yang dapat dilakukan ASN dalam tugas sehari-hari adalah ...', 'text', NULL, 'Bela negara tidak selalu bersifat militer; menjalankan tugas dengan jujur, disiplin, dan profesional adalah bentuk nyata.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (22, 'SIM1-TWK-BEL-03', 1, 1, NULL, 'Hari Bela Negara diperingati setiap 19 Desember dengan mengacu pada peristiwa ...', 'text', NULL, 'Tanggal 19 Desember mengacu pada Agresi Militer Belanda II (1948) dan pembentukan Pemerintah Darurat Republik Indonesia.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (23, 'SIM1-TWK-BEL-04', 1, 1, NULL, 'Salah satu ancaman nonmiliter terhadap persatuan bangsa di era digital adalah ...', 'text', NULL, 'Hoaks dan ujaran kebencian dapat memecah belah masyarakat tanpa senjata.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (24, 'SIM1-TWK-BEL-05', 1, 1, NULL, 'Sistem pertahanan semesta yang dianut Indonesia berarti ...', 'text', NULL, 'Pertahanan semesta melibatkan seluruh warga negara, wilayah, dan sumber daya nasional.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (25, 'SIM1-TWK-BHS-01', 1, 1, NULL, 'Kelompok kata yang semuanya berbentuk baku adalah ...', 'text', NULL, 'Bentuk baku: aktivitas, analisis, apotek.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (26, 'SIM1-TWK-BHS-02', 1, 1, NULL, 'Kalimat efektif di antara kalimat berikut adalah ...', 'text', NULL, 'Kata para sudah menyatakan jamak, sehingga pengulangan peserta-peserta menjadi mubazir.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (27, 'SIM1-TWK-BHS-03', 1, 1, NULL, 'Penulisan kata depan dan awalan yang tepat terdapat pada kalimat ...', 'text', NULL, 'Di sebagai awalan ditulis serangkai (diletakkan); sebagai kata depan ditulis terpisah (di atas).', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (54, 'SIM1-TIU-ANG-CER-01', 5, 2, NULL, 'Sebuah mobil menempuh 180 km dalam 2,5 jam. Dengan kecepatan yang sama, jarak yang ditempuh dalam 4 jam adalah ... km.', 'text', NULL, 'Kecepatan = 180 : 2,5 = 72 km/jam. Jarak 4 jam = 72 x 4 = 288 km.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (28, 'SIM1-TWK-BHS-04', 1, 1, NULL, 'Bacalah paragraf berikut.
Digitalisasi layanan publik memangkas waktu antre dan biaya perjalanan warga. Namun, layanan daring hanya bermanfaat jika jaringan internet merata dan warga memahami cara memakainya. Karena itu, pembangunan aplikasi perlu dibarengi perluasan jaringan dan pelatihan literasi digital.

Gagasan utama paragraf tersebut adalah ...', 'text', NULL, 'Inti paragraf: digitalisasi layanan perlu didukung jaringan merata dan literasi digital agar bermanfaat.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (29, 'SIM1-TWK-BHS-05', 1, 1, NULL, 'Makna kata mitigasi dalam kalimat "Pemerintah daerah menyusun rencana mitigasi bencana banjir" adalah ...', 'text', NULL, 'Mitigasi berarti tindakan mengurangi risiko dan dampak bencana.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (30, 'SIM1-TWK-BHS-06', 1, 1, NULL, 'Penggunaan tanda koma yang tepat terdapat pada kalimat ...', 'text', NULL, 'Anak kalimat yang mendahului induk kalimat dipisahkan dengan koma.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (31, 'SIM1-TIU-VER-SIL-01', 4, 2, NULL, 'Semua pegawai di kantor itu mengikuti pelatihan.
Sebagian pegawai di kantor itu adalah perempuan.

Kesimpulan yang pasti benar adalah ...', 'text', NULL, 'Pegawai perempuan adalah bagian dari pegawai kantor, sehingga sebagian perempuan mengikuti pelatihan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (32, 'SIM1-TIU-VER-SIL-02', 4, 2, NULL, 'Jika hujan deras, maka jalan tergenang.
Jalan tidak tergenang.

Kesimpulan yang tepat adalah ...', 'text', NULL, 'Modus tollens: tidak q, maka tidak p.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (33, 'SIM1-TIU-VER-SIL-03', 4, 2, NULL, 'Semua dokumen rahasia disimpan di lemari A.
Dokumen X tidak disimpan di lemari A.

Kesimpulan yang tepat adalah ...', 'text', NULL, 'Karena semua dokumen rahasia ada di lemari A, dokumen yang tidak di lemari A pasti bukan dokumen rahasia.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (34, 'SIM1-TIU-VER-SIL-04', 4, 2, NULL, 'Tidak ada pegawai magang yang boleh mengakses ruang server.
Sebagian peserta pelatihan adalah pegawai magang.

Kesimpulan yang pasti benar adalah ...', 'text', NULL, 'Peserta pelatihan yang berstatus magang tidak boleh mengakses ruang server.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (35, 'SIM1-TIU-VER-IND-01', 4, 2, NULL, 'Pada lima kelurahan yang membuka loket layanan keliling, waktu tunggu pengurusan dokumen turun rata-rata 30 persen. Kesimpulan induktif yang paling kuat adalah ...', 'text', NULL, 'Generalisasi induktif yang kuat memakai kata kemungkinan dan terbatas pada kondisi serupa.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (36, 'SIM1-TIU-VER-IND-02', 4, 2, NULL, 'Toko A dan Toko B berada di dekat kampus, menjual alat tulis, dan ramai pada awal semester. Toko C juga berada di dekat kampus dan menjual alat tulis. Kesimpulan induktif yang paling kuat adalah ...', 'text', NULL, 'Berdasarkan kesamaan ciri, Toko C kemungkinan ramai pada awal semester, tanpa kepastian.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (37, 'SIM1-TIU-VER-IND-03', 4, 2, NULL, 'Dari 100 warga yang dipilih secara acak di satu kecamatan, 82 orang menyatakan puas dengan layanan akta kelahiran. Kesimpulan induktif yang paling tepat adalah ...', 'text', NULL, 'Sampel acak yang besar mendukung kesimpulan bahwa sebagian besar warga kecamatan kemungkinan puas.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (38, 'SIM1-TIU-VER-ANL-01', 4, 2, NULL, 'Lima orang mengantre: Ari, Bima, Cici, Dian, dan Eko.
- Dian berada paling depan.
- Ari berada di depan Bima.
- Cici tepat di belakang Bima.
- Eko berada di belakang Cici.

Siapa yang berada pada urutan ketiga?', 'text', NULL, 'Urutannya: Dian, Ari, Bima, Cici, Eko. Urutan ketiga adalah Bima.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (39, 'SIM1-TIU-VER-ANL-02', 4, 2, NULL, 'Tiga petugas (Rudi, Sinta, dan Tono) piket pada hari Senin sampai Rabu, satu orang per hari.
- Rudi tidak piket pada hari Senin.
- Sinta piket tepat sehari sebelum Tono.

Rudi piket pada hari ...', 'text', NULL, 'Sinta-Tono harus berurutan; jika Sinta Selasa dan Tono Rabu, Rudi Senin (dilarang). Maka Sinta Senin, Tono Selasa, Rudi Rabu.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (40, 'SIM1-TIU-VER-ANL-03', 4, 2, NULL, 'Ruang rapat hanya boleh dipakai jika (1) sudah dipesan dan (2) disetujui sekretaris.
- Tim A sudah memesan, tetapi belum disetujui.
- Tim B disetujui, tetapi belum memesan.
- Tim C sudah memesan dan disetujui.

Tim yang boleh memakai ruang rapat adalah ...', 'text', NULL, 'Kedua syarat harus terpenuhi; hanya Tim C yang memenuhi keduanya.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (41, 'SIM1-TIU-ANG-BER-01', 5, 2, NULL, '15% dari 2.400 ditambah 25% dari 160 adalah ...', 'text', NULL, '15% x 2.400 = 360; 25% x 160 = 40; jumlah = 400.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (42, 'SIM1-TIU-ANG-BER-02', 5, 2, NULL, 'Hasil dari (3/4 + 5/6) x 12 adalah ...', 'text', NULL, '3/4 + 5/6 = 9/12 + 10/12 = 19/12; 19/12 x 12 = 19.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (43, 'SIM1-TIU-ANG-BER-03', 5, 2, NULL, 'Hasil dari 1,25 x 3,2 - 0,5 x 4 adalah ...', 'text', NULL, '1,25 x 3,2 = 4; 0,5 x 4 = 2; selisihnya 2.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (44, 'SIM1-TIU-ANG-BER-04', 5, 2, NULL, 'Hasil dari akar 225 + 2 pangkat 3 - 4 pangkat 2 adalah ...', 'text', NULL, 'Akar 225 = 15; 2^3 = 8; 4^2 = 16; 15 + 8 - 16 = 7.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (45, 'SIM1-TIU-ANG-BER-05', 5, 2, NULL, 'Hasil dari 7 + 3 x (12 - 4) : 2 adalah ...', 'text', NULL, 'Kerjakan kurung dahulu: 12 - 4 = 8; 3 x 8 : 2 = 12; 7 + 12 = 19.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (46, 'SIM1-TIU-ANG-DER-01', 5, 2, NULL, 'Lanjutan deret 3, 7, 15, 31, 63, ... adalah ...', 'text', NULL, 'Pola: dikali 2 lalu ditambah 1. 63 x 2 + 1 = 127.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (47, 'SIM1-TIU-ANG-DER-02', 5, 2, NULL, 'Lanjutan deret 2, 3, 5, 8, 12, 17, ... adalah ...', 'text', NULL, 'Selisihnya +1, +2, +3, +4, +5, sehingga berikutnya +6: 17 + 6 = 23.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (48, 'SIM1-TIU-ANG-DER-03', 5, 2, NULL, 'Lanjutan deret 4, 10, 8, 20, 12, 30, 16, ... adalah ...', 'text', NULL, 'Dua pola berselang-seling: 4, 8, 12, 16 (+4) dan 10, 20, 30, 40 (+10). Berikutnya 40.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (49, 'SIM1-TIU-ANG-DER-04', 5, 2, NULL, 'Lanjutan deret 2, 6, 12, 20, 30, 42, ... adalah ...', 'text', NULL, 'Suku ke-n = n x (n + 1). Suku ke-7 = 7 x 8 = 56.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (50, 'SIM1-TIU-ANG-PKU-01', 5, 2, NULL, 'P = 40% dari 250
Q = 25% dari 400

Hubungan antara P dan Q adalah ...', 'text', NULL, 'P = 100 dan Q = 100, sehingga P = Q.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (51, 'SIM1-TIU-ANG-PKU-02', 5, 2, NULL, 'P = 3/7
Q = 5/12

Hubungan antara P dan Q adalah ...', 'text', NULL, 'Samakan penyebut 84: P = 36/84 dan Q = 35/84, sehingga P > Q.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (52, 'SIM1-TIU-ANG-PKU-03', 5, 2, NULL, 'x adalah bilangan bulat positif.
P = x kuadrat
Q = x

Hubungan antara P dan Q adalah ...', 'text', NULL, 'Jika x = 1 maka P = Q; jika x = 2 maka P > Q. Hubungan tidak tetap.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (53, 'SIM1-TIU-ANG-PKU-04', 5, 2, NULL, 'P = 0,3 x 0,4
Q = 0,3 + 0,4

Hubungan antara P dan Q adalah ...', 'text', NULL, 'P = 0,12 dan Q = 0,7, sehingga P < Q.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (55, 'SIM1-TIU-ANG-CER-02', 5, 2, NULL, 'Ani dapat menyelesaikan suatu pekerjaan dalam 12 hari, sedangkan Budi dalam 6 hari. Jika keduanya bekerja bersama, pekerjaan itu selesai dalam ... hari.', 'text', NULL, '1/12 + 1/6 = 3/12 = 1/4 pekerjaan per hari, sehingga selesai dalam 4 hari.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (56, 'SIM1-TIU-ANG-CER-03', 5, 2, NULL, 'Umur ayah sekarang 4 kali umur anaknya. Lima tahun lagi, umur ayah menjadi 3 kali umur anaknya. Umur anak sekarang adalah ... tahun.', 'text', NULL, 'Misal anak x, ayah 4x. 4x + 5 = 3(x + 5) sehingga x = 10.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (57, 'SIM1-TIU-ANG-CER-04', 5, 2, NULL, 'Harga sebuah tas Rp250.000 didiskon 20%. Harga setelah diskon kemudian dikenai pajak 10%. Harga yang harus dibayar adalah ...', 'text', NULL, '250.000 x 0,8 = 200.000; 200.000 x 1,1 = 220.000.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (58, 'SIM1-TIU-ANG-CER-05', 5, 2, NULL, 'Perbandingan uang Dina dan Eri adalah 3 : 5. Jika jumlah uang mereka Rp1.200.000, selisih uang mereka adalah ...', 'text', NULL, 'Total 8 bagian: 1 bagian = 150.000. Selisih 2 bagian = 300.000.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (59, 'SIM1-TIU-SPA-FIG-01', 7, 2, NULL, 'Perhatikan rangkaian berikut.
↑  →  ↓  ←  ↑  →  ...

Simbol berikutnya adalah ...', 'text', NULL, 'Panah berputar 90 derajat searah jarum jam pada tiap langkah; setelah ↑ → adalah ↓.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (60, 'SIM1-TIU-SPA-FIG-02', 7, 2, NULL, 'Perhatikan rangkaian berikut.
○●    ○●●    ○●●●    ○●●●●    ...

Pola berikutnya adalah ...', 'text', NULL, 'Setiap langkah menambah satu bulatan hitam; berikutnya lima bulatan hitam.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (61, 'SIM1-TIU-SPA-FIG-03', 7, 2, NULL, 'Analogi gambar:
▲  :  △  =  ■  :  ...', 'text', NULL, 'Bentuk terisi berubah menjadi bentuk garis tepi: ▲ menjadi △, maka ■ menjadi □.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (62, 'SIM1-TIU-SPA-FIG-04', 7, 2, NULL, 'Analogi gambar:
↑  :  ↓  =  →  :  ...', 'text', NULL, 'Panah diputar 180 derajat: ↑ menjadi ↓, maka → menjadi ←.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (63, 'SIM1-TIU-SPA-FIG-05', 7, 2, NULL, 'Perhatikan matriks berikut.
Baris 1:  ●    ●●    ●●●
Baris 2:  ■    ■■    ■■■
Baris 3:  ▲    ▲▲    ?

Isi tanda tanya adalah ...', 'text', NULL, 'Tiap baris bertambah satu simbol dari kiri ke kanan: 1, 2, 3. Maka baris 3 berisi ▲▲▲.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (64, 'SIM1-TIU-SPA-FIG-06', 7, 2, NULL, 'Perhatikan matriks berikut.
Baris 1:  ↑   →   ↓
Baris 2:  →   ↓   ←
Baris 3:  ↓   ←   ?

Isi tanda tanya adalah ...', 'text', NULL, 'Setiap baris berputar 90 derajat searah jarum jam ke kanan, dan baris berikutnya dimulai satu putaran lebih jauh. Setelah ← adalah ↑.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (65, 'SIM1-TIU-SPA-FIG-07', 7, 2, NULL, 'Perhatikan rangkaian berikut.
■   □   ■■   □□   ■■■   □□□   ...

Pola berikutnya adalah ...', 'text', NULL, 'Bentuk terisi dan kosong bergantian dengan jumlah bertambah satu tiap dua langkah. Setelah □□□ adalah ■■■■.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (66, 'SIM1-TKP-PP-01', 3, 3, NULL, 'Anda petugas loket. Seorang pemohon marah karena berkasnya ditolak akibat kurang satu dokumen. Sikap Anda adalah ...', 'text', NULL, 'Respons terbaik tetap tenang, menjelaskan, dan membantu pemohon menyelesaikan masalahnya.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (67, 'SIM1-TKP-PP-02', 3, 3, NULL, 'Antrean di loket sedang panjang ketika seorang lansia datang tanpa pendamping. Tindakan Anda adalah ...', 'text', NULL, 'Layanan prioritas bagi kelompok rentan perlu diberikan dengan tetap menjaga pengertian pemohon lain.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (68, 'SIM1-TKP-PP-03', 3, 3, NULL, 'Sistem layanan daring kantor Anda sedang gangguan, sementara beberapa warga sudah datang untuk mengurus dokumen. Tindakan Anda adalah ...', 'text', NULL, 'Warga perlu mendapat informasi jelas dan kepastian tindak lanjut selama sistem bermasalah.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (69, 'SIM1-TKP-PP-04', 3, 3, NULL, 'Seorang warga mengunggah keluhan layanan instansi Anda di media sosial, dan sebagian informasinya kurang tepat. Tindakan Anda adalah ...', 'text', NULL, 'Tanggapan yang sopan, berbasis data, dan mengarahkan ke kanal resmi menjaga kepercayaan publik.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (70, 'SIM1-TKP-PP-05', 3, 3, NULL, 'Lima menit sebelum jam pelayanan berakhir, seorang warga datang meminta layanan yang membutuhkan sekitar 20 menit. Tindakan Anda adalah ...', 'text', NULL, 'Orientasi pada pelayanan berarti menuntaskan kebutuhan warga dengan tetap menjaga akuntabilitas kepada atasan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (71, 'SIM1-TKP-PP-06', 3, 3, NULL, 'Anda menemukan prosedur layanan yang mengharuskan warga mengisi data yang sama pada tiga formulir. Tindakan Anda adalah ...', 'text', NULL, 'Perbaikan layanan disalurkan melalui usulan tertulis yang konstruktif, tanpa melampaui kewenangan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (72, 'SIM1-TKP-PP-07', 3, 3, NULL, 'Seorang warga menanyakan layanan yang bukan wewenang unit Anda. Tindakan Anda adalah ...', 'text', NULL, 'Pelayan publik yang baik memastikan warga sampai pada unit yang tepat, bukan sekadar menolak.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (73, 'SIM1-TKP-PP-08', 3, 3, NULL, 'Seorang pemohon menawarkan uang agar berkasnya diproses lebih cepat. Tindakan Anda adalah ...', 'text', NULL, 'Menolak dengan sopan sambil menjelaskan alur resmi menunjukkan integritas dan pelayanan yang baik.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (74, 'SIM1-TKP-PP-09', 3, 3, NULL, 'Hasil survei kepuasan masyarakat menunjukkan nilai rendah pada aspek kecepatan layanan unit Anda. Tindakan Anda adalah ...', 'text', NULL, 'Perbaikan berkelanjutan dimulai dari analisis penyebab dan rencana perbaikan yang terukur.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (75, 'SIM1-TKP-PP-10', 3, 3, NULL, 'Seorang warga penyandang tuna rungu datang mengurus dokumen tanpa pendamping. Tindakan Anda adalah ...', 'text', NULL, 'Pelayanan inklusif menyesuaikan cara komunikasi dan memastikan informasi dipahami.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (76, 'SIM1-TKP-JK-01', 3, 3, NULL, 'Proyek Anda membutuhkan data dari unit lain yang lambat merespons, sementara tenggat semakin dekat. Tindakan Anda adalah ...', 'text', NULL, 'Kolaborasi aktif dan eskalasi yang tepat lebih efektif daripada menunggu atau menyalahkan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (77, 'SIM1-TKP-JK-02', 3, 3, NULL, 'Dalam rapat koordinasi antarinstansi, dua pihak berbeda pendapat dan suasana mulai tegang. Tindakan Anda adalah ...', 'text', NULL, 'Menengahi dengan fokus pada tujuan bersama menjaga kolaborasi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (78, 'SIM1-TKP-JK-03', 3, 3, NULL, 'Anda baru dipindahkan ke unit kerja baru. Sikap Anda adalah ...', 'text', NULL, 'Berinisiatif membangun hubungan kerja mempercepat adaptasi dan kontribusi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (79, 'SIM1-TKP-JK-04', 3, 3, NULL, 'Vendor mitra kantor Anda terlambat menyerahkan hasil pekerjaan yang dibutuhkan tim. Tindakan Anda adalah ...', 'text', NULL, 'Komunikasi langsung untuk memahami kendala dan menyusun jadwal bersama menjaga hubungan kerja sama.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (80, 'SIM1-TKP-JK-05', 3, 3, NULL, 'Rekan dari unit lain meminta bantuan Anda untuk pekerjaan yang di luar tugas pokok Anda. Tindakan Anda adalah ...', 'text', NULL, 'Membantu dengan tetap menjaga tanggung jawab sendiri dan transparan kepada atasan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (81, 'SIM1-TKP-JK-06', 3, 3, NULL, 'Anggota tim Anda berselisih tentang pembagian tugas dan pekerjaan terhambat. Tindakan Anda adalah ...', 'text', NULL, 'Penyelesaian konflik yang adil melibatkan pemetaan beban, kompetensi, dan kesepakatan bersama.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (82, 'SIM1-TKP-JK-07', 3, 3, NULL, 'Anda diminta mewakili instansi dalam forum bersama masyarakat dan organisasi mitra. Tindakan Anda adalah ...', 'text', NULL, 'Forum bersama dimanfaatkan untuk mendengar, mencatat, dan menindaklanjuti masukan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (83, 'SIM1-TKP-SB-01', 3, 3, NULL, 'Rekan baru dari daerah lain sering salah paham dengan candaan khas daerah Anda. Sikap Anda adalah ...', 'text', NULL, 'Saling menghargai latar belakang budaya dan menyesuaikan diri menciptakan lingkungan kerja yang nyaman.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (84, 'SIM1-TKP-SB-02', 3, 3, NULL, 'Kegiatan kantor dijadwalkan bertepatan dengan hari besar keagamaan yang dirayakan sebagian rekan. Tindakan Anda adalah ...', 'text', NULL, 'Menghargai perbedaan keyakinan berarti mencari jadwal yang memungkinkan semua ikut serta.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (85, 'SIM1-TKP-SB-03', 3, 3, NULL, 'Dalam rapat, seorang rekan menyampaikan pendapat dengan logat daerah yang kental sehingga sulit dipahami. Tindakan Anda adalah ...', 'text', NULL, 'Menyimak dan mengklarifikasi dengan sopan menunjukkan penghargaan terhadap keragaman.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (86, 'SIM1-TKP-SB-04', 3, 3, NULL, 'Tetangga Anda mengadakan upacara adat yang belum Anda kenal dan mengundang Anda. Sikap Anda adalah ...', 'text', NULL, 'Menghormati tradisi dan belajar dengan santun memperkuat kerukunan sosial.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (87, 'SIM1-TKP-SB-05', 3, 3, NULL, 'Di grup percakapan kantor, seorang rekan mengirim candaan yang merendahkan suku tertentu dan beberapa orang ikut tertawa. Tindakan Anda adalah ...', 'text', NULL, 'Menegur dengan santun dan mengajak menjaga etika melindungi keharmonisan tanpa mempermalukan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (88, 'SIM1-TKP-SB-06', 3, 3, NULL, 'Rekan kerja Anda memiliki keterbatasan fisik dan sering tertinggal dalam kegiatan lapangan tim. Tindakan Anda adalah ...', 'text', NULL, 'Inklusi berarti menyesuaikan kegiatan agar semua anggota tim dapat berkontribusi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (89, 'SIM1-TKP-SB-07', 3, 3, NULL, 'Kerja bakti di lingkungan tempat tinggal Anda dijadwalkan bersamaan dengan jadwal olahraga rutin Anda. Tindakan Anda adalah ...', 'text', NULL, 'Partisipasi dalam kegiatan sosial lingkungan menunjukkan kepedulian dan kebersamaan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (90, 'SIM1-TKP-TIK-01', 3, 3, NULL, 'Kantor Anda memperkenalkan aplikasi presensi baru, dan beberapa rekan kesulitan menggunakannya. Sikap Anda adalah ...', 'text', NULL, 'Adaptif berarti mau belajar dan membantu rekan memanfaatkan teknologi baru.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (91, 'SIM1-TKP-TIK-02', 3, 3, NULL, 'Anda menerima pesan berantai tentang kebijakan baru instansi, tetapi sumbernya tidak jelas. Tindakan Anda adalah ...', 'text', NULL, 'Verifikasi ke sumber resmi dan tidak menyebarkan informasi yang belum terbukti mencegah hoaks.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (92, 'SIM1-TKP-TIK-03', 3, 3, NULL, 'Anda diminta mengirim dokumen berisi data pribadi warga lewat aplikasi pesan pribadi karena dianggap lebih cepat. Tindakan Anda adalah ...', 'text', NULL, 'Data pribadi warga harus dilindungi dengan kanal resmi yang aman.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (93, 'SIM1-TKP-TIK-04', 3, 3, NULL, 'Saat Anda cuti, rekan meminta kata sandi akun dinas Anda untuk menyelesaikan tugas mendesak. Tindakan Anda adalah ...', 'text', NULL, 'Kata sandi bersifat pribadi; akses pengganti harus melalui pendelegasian resmi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (94, 'SIM1-TKP-TIK-05', 3, 3, NULL, 'Instansi Anda mendorong pemanfaatan kecerdasan buatan untuk membantu menyusun draf dokumen. Sikap Anda adalah ...', 'text', NULL, 'Teknologi dimanfaatkan secara bijak: diverifikasi, menjaga kerahasiaan, dan tetap bertanggung jawab.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (95, 'SIM1-TKP-TIK-06', 3, 3, NULL, 'Aplikasi layanan publik di instansi Anda sering mengalami error saat dipakai warga. Tindakan Anda adalah ...', 'text', NULL, 'Pelaporan yang terdokumentasi mempercepat perbaikan, disertai solusi sementara bagi pengguna.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (96, 'SIM1-TKP-TIK-07', 3, 3, NULL, 'Anda menyelenggarakan seminar daring, dan sebagian peserta lansia belum terbiasa memakai aplikasi pertemuan daring. Tindakan Anda adalah ...', 'text', NULL, 'Penyelenggara yang baik memastikan semua peserta dapat mengakses, termasuk yang kurang familiar dengan teknologi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (97, 'SIM1-TKP-PRO-01', 3, 3, NULL, 'Anda ditugaskan pekerjaan di bidang yang belum Anda kuasai dengan tenggat satu minggu. Tindakan Anda adalah ...', 'text', NULL, 'Profesional berarti belajar aktif, meminta masukan, dan menyampaikan perkembangan secara terbuka.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (98, 'SIM1-TKP-PRO-02', 3, 3, NULL, 'Anda menemukan kesalahan data pada laporan yang sudah dikirim kepada atasan. Tindakan Anda adalah ...', 'text', NULL, 'Akuntabel: mengakui kesalahan, memperbaiki, dan memperbaiki prosesnya agar tidak terulang.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (99, 'SIM1-TKP-PRO-03', 3, 3, NULL, 'Atasan memberi perintah yang menurut Anda berpotensi melanggar peraturan. Tindakan Anda adalah ...', 'text', NULL, 'Profesional menyampaikan keberatan secara santun berdasarkan aturan dan menawarkan alternatif.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (100, 'SIM1-TKP-PRO-04', 3, 3, NULL, 'Pekerjaan Anda selesai lebih awal, sementara rekan satu tim sedang kewalahan. Tindakan Anda adalah ...', 'text', NULL, 'Kolaboratif dan terarah: membantu rekan sambil berkoordinasi soal prioritas.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (101, 'SIM1-TKP-PRO-05', 3, 3, NULL, 'Atasan mengkritik hasil kerja Anda di depan tim. Sikap Anda adalah ...', 'text', NULL, 'Menerima kritik secara dewasa dan menindaklanjutinya adalah ciri profesional.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (102, 'SIM1-TKP-PRO-06', 3, 3, NULL, 'Tersedia pelatihan peningkatan kompetensi yang sebagian waktunya di luar jam kerja. Tindakan Anda adalah ...', 'text', NULL, 'Meningkatkan kompetensi dan berbagi ilmu menunjukkan komitmen terhadap organisasi.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (103, 'SIM1-TKP-PRO-07', 3, 3, NULL, 'Anda memiliki dua tugas penting dengan tenggat yang sama hari ini. Tindakan Anda adalah ...', 'text', NULL, 'Menentukan prioritas dan mengomunikasikannya adalah praktik kerja profesional.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (104, 'SIM1-TKP-PRO-08', 3, 3, NULL, 'Anda tidak sengaja menyebabkan kerusakan pada inventaris kantor. Tindakan Anda adalah ...', 'text', NULL, 'Tanggung jawab dan kejujuran: melapor, memperbaiki, dan mencegah terulang.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (105, 'SIM1-TKP-AR-01', 3, 3, NULL, 'Rekan kerja Anda sering membagikan konten yang menyudutkan kelompok tertentu dan menolak dasar negara. Tindakan Anda adalah ...', 'text', NULL, 'Pendekatan persuasif dan fakta didahulukan; jalur resmi ditempuh bila perilaku berlanjut.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (106, 'SIM1-TKP-AR-02', 3, 3, NULL, 'Anda diundang ke kelompok diskusi yang materinya mengajak menolak Pancasila dan membenci kelompok lain. Tindakan Anda adalah ...', 'text', NULL, 'Menolak ajakan yang bertentangan dengan ideologi bangsa dan melaporkan bila mengandung ajakan kekerasan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (107, 'SIM1-TKP-AR-03', 3, 3, NULL, 'Dalam diskusi kantor tentang isu sensitif, seorang rekan bersikeras pendapatnya paling benar dan mulai emosi. Tindakan Anda adalah ...', 'text', NULL, 'Menjaga diskusi tetap sehat dan menghormati perbedaan pendapat.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (108, 'SIM1-TKP-AR-04', 3, 3, NULL, 'Anda melihat poster ajakan kekerasan terhadap kelompok tertentu di lingkungan RT Anda. Tindakan Anda adalah ...', 'text', NULL, 'Melaporkan kepada pihak berwenang dan menjaga kerukunan warga lebih tepat daripada menyebarkan atau membiarkan.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (109, 'SIM1-TKP-AR-05', 3, 3, NULL, 'Seorang kerabat dekat mulai mengajak Anda mendukung aksi pemaksaan kehendak terhadap pihak yang berbeda keyakinan. Tindakan Anda adalah ...', 'text', NULL, 'Menolak tegas pemaksaan kehendak, mengajak dialog damai, dan melibatkan pihak yang tepat bila perlu.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (110, 'SIM1-TKP-AR-06', 3, 3, NULL, 'Seorang kolega di kantor Anda yang berkeyakinan minoritas mengalami ejekan dari beberapa pegawai lain. Tindakan Anda adalah ...', 'text', NULL, 'Melindungi kolega dan menegakkan sikap toleransi, serta menggunakan jalur resmi bila perlu.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (111, 'DEMO-TWK-001', 1, 1, NULL, 'Sumpah Pemuda diikrarkan pada tanggal ...', 'text', NULL, 'Sumpah Pemuda diikrarkan pada 28 Oktober 1928 dalam Kongres Pemuda II.', 'easy', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (112, 'DEMO-TKP-001', 3, 3, NULL, 'Rekan sekantor meminta bantuan mengerjakan laporannya, sedangkan Anda sendiri sedang mengejar tenggat yang sama hari ini. Sikap Anda adalah ...', 'text', NULL, 'Soal TKP tidak punya satu jawaban benar; opsi dinilai 1-5 berdasarkan ketepatan sikap.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (113, 'DEMO-VER-001', 8, 2, NULL, 'Sinonim dari kata MUTAKHIR adalah ...', 'text', NULL, 'Mutakhir berarti terbaru atau paling baru.', 'easy', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (114, 'DEMO-VER-002', 9, 2, NULL, 'Antonim dari kata TRANSPARAN adalah ...', 'text', NULL, 'Transparan berarti tembus pandang; lawannya adalah buram.', 'easy', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (115, 'DEMO-ANG-001', 13, 2, NULL, '12,5% dari 480 adalah ...', 'text', NULL, '12,5% = 1/8. 480 : 8 = 60.', 'easy', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (116, 'DEMO-ANG-002', 14, 2, NULL, 'Seri angka: 2, 6, 18, 54, ... Angka selanjutnya adalah ...', 'text', NULL, 'Setiap angka dikalikan 3. 54 x 3 = 162.', 'easy', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (117, 'DEMO-LOG-001', 20, 2, 1, 'Siapa yang pasti berada di loket 2?', 'text', NULL, 'Citra di loket 1, sehingga Dedi tidak boleh di loket 2. Sisa loket 2 hanya bisa diisi Ana (karena Ana harus lebih kecil dari Budi).', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (118, 'DEMO-LOG-002', 20, 2, 1, 'Jika Dedi berada di loket 3, Budi berada di loket ...', 'text', NULL, 'Ana di loket 2 dan Dedi di loket 3, maka Budi di loket 4.', 'medium', 'published', NULL, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (119, 'DEMO-SPA-001', 23, 2, NULL, 'Perhatikan seri gambar pada soal. Pilih gambar selanjutnya.', 'text', 'images/DEMO-SPA-001_q.png', 'Contoh soal gambar: seluruh soal dan opsi ada di satu gambar.', 'medium', 'needs_review', 'File gambar contoh belum ada; ganti path atau hapus soal ini.', '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.questions VALUES (120, 'SIM2-TWK-PIL-01', 1, 1, NULL, 'Sidang pertama BPUPKI yang membahas rumusan dasar negara berlangsung pada tanggal ...', 'text', NULL, 'FUNDAMENTAL:
BPUPKI (Dokuritsu Junbi Cosakai) bersidang dua kali. Sidang I (29 Mei - 1 Juni 1945) membahas dasar negara: Mr. Muhammad Yamin berpidato 29 Mei, Mr. Soepomo 31 Mei, dan Ir. Soekarno 1 Juni (memperkenalkan istilah Pancasila). Sidang II (10 - 17 Juli 1945) membahas rancangan UUD, bentuk negara, dan wilayah. Di antara kedua sidang, Panitia Sembilan menghasilkan Piagam Jakarta (22 Juni 1945). PPKI dibentuk 7 Agustus 1945 dan mengesahkan UUD pada 18 Agustus 1945.

CARA CEPAT:
Hafalkan garis waktu: 29/5 - 1/6 (Sidang I, DASAR negara) -> 22/6 (Piagam Jakarta) -> 10-17/7 (Sidang II, UUD) -> 7/8 (PPKI dibentuk) -> 18/8 (UUD disahkan). Kata kunci “dasar negara” selalu = Sidang I BPUPKI.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (121, 'SIM2-TWK-PIL-02', 1, 1, NULL, 'Perubahan rumusan sila pertama Piagam Jakarta menjadi “Ketuhanan Yang Maha Esa” dalam sidang PPKI 18 Agustus 1945 menunjukkan sikap para pendiri bangsa yang ...', 'text', NULL, 'FUNDAMENTAL:
Rumusan sila pertama dalam Piagam Jakarta memuat tujuh kata tentang kewajiban menjalankan syariat bagi pemeluknya. Menjelang sidang PPKI, Mohammad Hatta menerima keberatan dari wakil masyarakat Indonesia bagian timur. Setelah berdiskusi dengan tokoh-tokoh Islam, tujuh kata tersebut dihapus demi menjaga keutuhan bangsa yang majemuk. Ini bukan penolakan terhadap agama, karena nilai ketuhanan tetap menjadi sila pertama.

CARA CEPAT:
Soal sejarah perumusan Pancasila yang menanyakan “sikap” atau “nilai” hampir selalu dijawab dengan persatuan, toleransi, atau kebesaran jiwa. Coret opsi yang bernada negatif (menolak, tekanan asing, menunda).', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (122, 'SIM2-TWK-PIL-03', 1, 1, NULL, 'Ketentuan bahwa segala warga negara bersamaan kedudukannya di dalam hukum dan pemerintahan serta wajib menjunjung hukum dan pemerintahan itu tanpa kecuali tercantum dalam UUD NRI Tahun 1945 ...', 'text', NULL, 'FUNDAMENTAL:
Pasal 27 ayat (1) mengatur kesamaan kedudukan di dalam hukum dan pemerintahan. Pembanding: Pasal 27 ayat (2) hak atas pekerjaan dan penghidupan layak, Pasal 27 ayat (3) hak dan kewajiban bela negara, Pasal 28A hak untuk hidup, Pasal 29 ayat (2) kemerdekaan memeluk agama, Pasal 30 ayat (1) hak dan kewajiban dalam usaha pertahanan dan keamanan, Pasal 31 ayat (1) hak mendapat pendidikan.

CARA CEPAT:
Jembatan keledai nomor pasal: 27 = Kesetaraan, Kerja, Bela negara | 28 = HAM | 29 = Agama | 30 = Hankam | 31 = Pendidikan | 32 = Kebudayaan | 33 = Ekonomi | 34 = Fakir miskin dan kesejahteraan sosial. Frasa “bersamaan kedudukannya di dalam hukum” langsung arahkan ke 27 ayat (1).', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (157, 'SIM2-TWK-BHS-06', 1, 1, NULL, 'Makna kata proaktif dalam kalimat “Petugas diharapkan proaktif menjemput keluhan warga di lapangan” adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menurut KBBI, proaktif berarti lebih aktif atau bersifat mengambil inisiatif lebih dahulu. Dalam konteks kalimat, petugas diharapkan mendatangi dan menangkap keluhan warga tanpa menunggu warga datang. Lawan maknanya adalah reaktif atau pasif.

CARA CEPAT:
Gunakan konteks kalimat: kata “menjemput” menunjukkan tindakan mendahului. Pilih opsi yang sejalan dengan konteks dan coret opsi yang bermakna menunggu atau pasif.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (123, 'SIM2-TWK-PIL-04', 1, 1, NULL, 'Menurut Pasal 33 ayat (3) UUD NRI Tahun 1945, bumi dan air dan kekayaan alam yang terkandung di dalamnya dikuasai oleh negara dan dipergunakan untuk ...', 'text', NULL, 'FUNDAMENTAL:
Pasal 33 adalah pasal perekonomian nasional. Ayat (1): perekonomian disusun sebagai usaha bersama berdasar asas kekeluargaan. Ayat (2): cabang produksi yang penting dan menguasai hajat hidup orang banyak dikuasai negara. Ayat (3): bumi, air, dan kekayaan alam dikuasai negara untuk sebesar-besar kemakmuran rakyat. Ayat (4): perekonomian diselenggarakan berdasar demokrasi ekonomi. “Dikuasai negara” berarti negara mengatur, mengurus, mengelola, dan mengawasi, bukan memiliki untuk kepentingan aparatnya.

CARA CEPAT:
Penerima manfaat dalam pasal ekonomi UUD selalu “rakyat” secara keseluruhan. Opsi yang menyempitkan penerima manfaat (pemerintah, daerah tertentu, investor) bisa langsung dicoret.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (124, 'SIM2-TWK-PIL-05', 1, 1, NULL, 'Masa jabatan Presiden dan Wakil Presiden selama lima tahun dan sesudahnya dapat dipilih kembali dalam jabatan yang sama hanya untuk satu kali masa jabatan diatur dalam UUD NRI Tahun 1945 ...', 'text', NULL, 'FUNDAMENTAL:
Bab III UUD NRI Tahun 1945 (Kekuasaan Pemerintahan Negara): Pasal 4 ayat (1) Presiden memegang kekuasaan pemerintahan; Pasal 6A pemilihan Presiden dan Wakil Presiden secara langsung; Pasal 7 masa jabatan dan pembatasannya (hasil Perubahan Pertama 1999); Pasal 7A dan 7B pemberhentian; Pasal 8 penggantian bila Presiden mangkat, berhenti, diberhentikan, atau tidak dapat melakukan kewajiban; Pasal 9 sumpah atau janji jabatan.

CARA CEPAT:
Urutkan seperti alur hidup jabatan: 4 berkuasa -> 6 syarat -> 6A dipilih -> 7 berapa lama menjabat -> 7A/7B diberhentikan -> 8 diganti -> 9 bersumpah (sumpah ada di 9 walau terjadi di awal). Ingat “6A Antre memilih, 7 berapa tahun”.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (125, 'SIM2-TWK-PIL-06', 1, 1, NULL, 'Lembaga negara yang berwenang mengubah dan menetapkan Undang-Undang Dasar adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pasal 3 ayat (1) UUD NRI Tahun 1945: MPR berwenang mengubah dan menetapkan UUD. Tata caranya diatur Pasal 37: usul perubahan diajukan sekurang-kurangnya 1/3 jumlah anggota MPR, sidang dihadiri sekurang-kurangnya 2/3 anggota, dan putusan disetujui sekurang-kurangnya 50% ditambah satu anggota dari seluruh anggota MPR. Khusus bentuk Negara Kesatuan Republik Indonesia tidak dapat dilakukan perubahan (Pasal 37 ayat (5)).

CARA CEPAT:
Peta kewenangan cepat: UUD -> MPR | Undang-undang -> DPR bersama Presiden | Uji UU terhadap UUD -> MK | Uji peraturan di bawah UU terhadap UU -> MA. Angka Pasal 37 berurutan naik: 1/3 usul, 2/3 hadir, 50%+1 setuju.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (126, 'SIM2-TWK-PIL-07', 1, 1, NULL, 'Urutan jenis dan hierarki peraturan perundang-undangan yang benar menurut Undang-Undang Nomor 12 Tahun 2011 adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pasal 7 ayat (1) UU Nomor 12 Tahun 2011 (yang telah diubah dengan UU 15/2019 dan UU 13/2022, tanpa mengubah susunan hierarki) menetapkan urutan: UUD NRI 1945, Ketetapan MPR, UU/Perppu, Peraturan Pemerintah, Peraturan Presiden, Perda Provinsi, Perda Kabupaten/Kota. Peraturan yang lebih rendah tidak boleh bertentangan dengan yang lebih tinggi. Pancasila sendiri adalah sumber segala sumber hukum negara (Pasal 2), sehingga tidak masuk dalam daftar hierarki.

CARA CEPAT:
Jembatan keledai: “U-TAP-U-P-P-Prov-Kab” (UUD, TAP, UU, PP, Perpres, Prov, Kab). Pada soal seperti ini cukup cek tiga titik rawan: posisi TAP MPR (urutan 2), PP sebelum Perpres, dan Provinsi sebelum Kabupaten/Kota.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (127, 'SIM2-TWK-PIL-08', 1, 1, NULL, 'Pancasila dijadikan pedoman oleh masyarakat Indonesia dalam bersikap dan bertingkah laku sehari-hari. Pernyataan tersebut menunjukkan kedudukan Pancasila sebagai ...', 'text', NULL, 'FUNDAMENTAL:
Kedudukan Pancasila dibedakan dari fungsinya. Sebagai dasar negara (philosophische grondslag), Pancasila menjadi landasan penyelenggaraan negara dan pembentukan hukum. Sebagai pandangan hidup (weltanschauung), Pancasila menjadi pedoman sikap dan perilaku warga dalam kehidupan sehari-hari. Sebagai perjanjian luhur, Pancasila adalah kesepakatan para pendiri bangsa. Pancasila adalah ideologi terbuka, bukan tertutup.

CARA CEPAT:
Lihat subjek dan konteks kalimat: “negara, hukum, pemerintahan, peraturan” -> dasar negara; “masyarakat, sehari-hari, perilaku, sikap” -> pandangan hidup; “kesepakatan pendiri bangsa” -> perjanjian luhur.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (128, 'SIM2-TWK-PIL-09', 1, 1, NULL, 'Penyerahan urusan pemerintahan oleh pemerintah pusat kepada daerah otonom berdasarkan asas otonomi disebut ...', 'text', NULL, 'FUNDAMENTAL:
Menurut UU Nomor 23 Tahun 2014 tentang Pemerintahan Daerah: desentralisasi adalah penyerahan urusan pemerintahan oleh pemerintah pusat kepada daerah otonom berdasarkan asas otonomi. Dekonsentrasi adalah pelimpahan sebagian urusan yang menjadi kewenangan pemerintah pusat kepada gubernur sebagai wakil pemerintah pusat, kepada instansi vertikal, atau kepada gubernur dan bupati/wali kota sebagai penanggung jawab urusan pemerintahan umum. Tugas pembantuan adalah penugasan dari pemerintah pusat kepada daerah untuk melaksanakan sebagian urusan yang menjadi kewenangan pusat.

CARA CEPAT:
Bedakan dari kata kerjanya: DISERAHKAN -> desentralisasi (jadi milik daerah); DILIMPAHKAN ke wakil pusat -> dekonsentrasi; DITUGASKAN, kewenangan tetap milik pusat -> tugas pembantuan.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (129, 'SIM2-TWK-PIL-10', 1, 1, NULL, 'Ketentuan bahwa lambang negara ialah Garuda Pancasila dengan semboyan Bhinneka Tunggal Ika tercantum dalam UUD NRI Tahun 1945 ...', 'text', NULL, 'FUNDAMENTAL:
Bab XV UUD NRI Tahun 1945 mengatur atribut negara: Pasal 35 bendera Sang Merah Putih, Pasal 36 bahasa negara (bahasa Indonesia), Pasal 36A lambang negara Garuda Pancasila dengan semboyan Bhinneka Tunggal Ika, Pasal 36B lagu kebangsaan Indonesia Raya, dan Pasal 36C yang menyatakan ketentuan lebih lanjut diatur dengan undang-undang. Undang-undang pelaksananya adalah UU Nomor 24 Tahun 2009.

CARA CEPAT:
Urutan atribut: Bendera - Bahasa - Lambang - Lagu - (aturan lanjut). Pasangkan huruf: 35 Bendera, 36 Bahasa, 36A lAmbang, 36B lagu (Bernyanyi), 36C Cukup diatur UU.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (130, 'SIM2-TWK-PIL-11', 1, 1, NULL, 'Konsep negara kepulauan yang memandang laut sebagai pemersatu wilayah Indonesia pertama kali dicetuskan melalui ...', 'text', NULL, 'FUNDAMENTAL:
Sebelum 1957 berlaku aturan kolonial TZMKO 1939 yang menetapkan laut teritorial 3 mil dari garis pantai tiap pulau, sehingga ada laut bebas di antara pulau-pulau Indonesia. Deklarasi Djuanda (13 Desember 1957) menyatakan bahwa perairan di sekitar, di antara, dan yang menghubungkan pulau-pulau Indonesia adalah bagian wilayah NKRI. Konsep ini kemudian diakui dunia melalui UNCLOS 1982 yang diratifikasi dengan UU Nomor 17 Tahun 1985. Tanggal 13 Desember diperingati sebagai Hari Nusantara.

CARA CEPAT:
Garis waktu tiga titik: 1939 (aturan kolonial, 3 mil) -> 1957 (Djuanda, gagasan pertama) -> 1982 (UNCLOS, pengakuan internasional). Kata “pertama kali dicetuskan” = Djuanda; “diakui dunia” = UNCLOS.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (188, 'SIM2-TIU-ANG-PKU-02', 5, 2, NULL, 'P = akar kuadrat 0,49 + 0,3
Q = 0,9 pangkat 2 + 0,2

Hubungan antara P dan Q adalah ...', 'text', NULL, 'FUNDAMENTAL:
Akar kuadrat 0,49 = 0,7, sehingga P = 0,7 + 0,3 = 1,0. Sedangkan 0,9^2 = 0,81, sehingga Q = 0,81 + 0,2 = 1,01. Karena 1,00 < 1,01 maka P < Q.

CARA CEPAT:
Bandingkan dengan patokan 1: P tepat 1,0, sedangkan Q = 0,81 + 0,2 sedikit di atas 1. Pada soal yang hasilnya dekat, hitung kedua sisi sampai dua angka desimal sebelum menentukan tanda.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (131, 'SIM2-TWK-PIL-12', 1, 1, NULL, 'Perilaku berikut yang mencerminkan pengamalan sila kedua Pancasila adalah ...', 'text', NULL, 'FUNDAMENTAL:
Sila kedua (Kemanusiaan yang adil dan beradab) menekankan pengakuan persamaan derajat, hak, dan kewajiban asasi; saling mencintai; tenggang rasa; serta gemar melakukan kegiatan kemanusiaan. Menolong korban bencana tanpa diskriminasi adalah wujud langsung nilai kemanusiaan. Opsi lain masing-masing mencerminkan sila keempat (musyawarah), sila ketiga (cinta tanah air/persatuan), sila pertama (ibadah), dan sila kelima (kerja keras, hidup hemat).

CARA CEPAT:
Peta kata kunci sila: Tuhan/ibadah/toleransi beragama -> 1 | manusia/menolong/HAM/tanpa membedakan -> 2 | bangsa/persatuan/cinta tanah air/produk dalam negeri -> 3 | musyawarah/rapat/mufakat/wakil -> 4 | adil/gotong royong/hemat/kerja keras/hak milik -> 5.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (132, 'SIM2-TWK-NAS-01', 1, 1, NULL, 'Ikrar Sumpah Pemuda pada 28 Oktober 1928 dihasilkan dalam ...', 'text', NULL, 'FUNDAMENTAL:
Kongres Pemuda I (1926) belum menghasilkan kesepakatan, antara lain soal bahasa persatuan. Kongres Pemuda II (27 - 28 Oktober 1928) di Batavia menghasilkan ikrar: bertumpah darah yang satu (tanah air Indonesia), berbangsa yang satu (bangsa Indonesia), dan menjunjung bahasa persatuan (bahasa Indonesia). Pada kongres ini W.R. Supratman memperdengarkan lagu Indonesia Raya secara instrumental.

CARA CEPAT:
Pola angka “28-10-28” (tanggal 28, tahun ‘28) cocok dengan Kongres II. Kongres I (1926) = belum sepakat; Kongres II (1928) = ikrar.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (133, 'SIM2-TWK-NAS-02', 1, 1, NULL, 'Nilai Sumpah Pemuda yang paling relevan diterapkan seorang ASN dalam melayani masyarakat saat ini adalah ...', 'text', NULL, 'FUNDAMENTAL:
Inti Sumpah Pemuda adalah persatuan di atas keberagaman: satu tanah air, satu bangsa, dan bahasa persatuan, tanpa menghapus identitas daerah. Bagi ASN, nilai ini diwujudkan dengan pelayanan yang setara bagi semua warga. Menjunjung bahasa persatuan bukan berarti melarang bahasa daerah; bahasa daerah tetap dilindungi (Pasal 32 ayat (2) UUD NRI Tahun 1945) dan dapat membantu komunikasi pelayanan.

CARA CEPAT:
Untuk soal nilai sejarah yang ditarik ke masa kini, pilih opsi yang inklusif dan berorientasi pelayanan. Opsi yang memuat “memprioritaskan kelompok sendiri” atau larangan mutlak hampir selalu salah.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (134, 'SIM2-TWK-NAS-03', 1, 1, NULL, 'Golongan muda membawa Soekarno dan Hatta ke Rengasdengklok pada 16 Agustus 1945 dengan tujuan ...', 'text', NULL, 'FUNDAMENTAL:
Setelah Jepang menyerah kepada Sekutu (15 Agustus 1945), golongan muda (antara lain Sukarni, Wikana, Chaerul Saleh) mendesak proklamasi segera, sedangkan golongan tua ingin menunggu prosedur PPKI. Untuk menghindarkan Soekarno-Hatta dari pengaruh Jepang, mereka dibawa ke Rengasdengklok. Setelah Ahmad Soebardjo menjamin proklamasi dilaksanakan, rombongan kembali ke Jakarta dan naskah dirumuskan di rumah Laksamana Maeda (Jl. Imam Bonjol No. 1) pada dini hari 17 Agustus.

CARA CEPAT:
Pasangkan tempat dengan kata kerja: Rengasdengklok = MENGAMANKAN; rumah Maeda = MERUMUSKAN; Pegangsaan Timur 56 = MEMBACAKAN. Opsi yang menukar tempat dan kegiatan langsung salah.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (135, 'SIM2-TWK-NAS-04', 1, 1, NULL, 'Tokoh yang mengetik naskah proklamasi kemerdekaan Indonesia adalah ...', 'text', NULL, 'FUNDAMENTAL:
Naskah proklamasi ditulis tangan oleh Soekarno dengan masukan Hatta dan Ahmad Soebardjo. Sukarni mengusulkan agar naskah ditandatangani Soekarno-Hatta atas nama bangsa Indonesia. Sayuti Melik mengetik naskah tersebut dengan beberapa perubahan redaksional. B.M. Diah dikenal sebagai wartawan yang menyimpan naskah tulisan tangan. Latief Hendraningrat dan Suhud adalah pengibar bendera Merah Putih saat proklamasi.

CARA CEPAT:
Hafalkan per peran: perumus (Soekarno, Hatta, Soebardjo) | pengusul tanda tangan (Sukarni) | pengetik (Sayuti Melik) | penyimpan naskah asli (B.M. Diah) | pengibar bendera (Latief, Suhud) | penjahit bendera (Fatmawati).', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (136, 'SIM2-TWK-NAS-05', 1, 1, NULL, 'Sebuah tarian tradisional Indonesia diklaim sebagai budaya negara lain di media sosial. Sikap nasionalisme yang paling tepat adalah ...', 'text', NULL, 'FUNDAMENTAL:
Nasionalisme yang sehat diwujudkan dengan tindakan konstruktif, misalnya inventarisasi budaya, pendaftaran warisan budaya takbenda (nasional maupun UNESCO), dan pelestarian aktif. Reaksi menghina atau memboikot secara emosional mengarah pada chauvinisme dan justru merusak citra bangsa. Bersikap acuh juga bukan wujud cinta tanah air.

CARA CEPAT:
Pada soal nasionalisme bersituasi, cari opsi yang (1) konstruktif, (2) melalui jalur resmi, dan (3) berbasis data. Opsi emosional (hinaan, boikot massal) dan opsi apatis sama-sama salah.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (137, 'SIM2-TWK-NAS-06', 1, 1, NULL, 'Paham yang mengagungkan bangsa sendiri secara berlebihan dan merendahkan bangsa lain disebut ...', 'text', NULL, 'FUNDAMENTAL:
Chauvinisme adalah nasionalisme sempit yang memuja bangsa sendiri secara berlebihan dan memandang rendah bangsa lain. Kosmopolitanisme memandang diri sebagai warga dunia sehingga mengabaikan identitas bangsa. Primordialisme adalah keterikatan berlebihan pada ikatan asal seperti suku, daerah, atau kekerabatan. Etnosentrisme adalah menilai budaya lain dengan ukuran budaya sendiri. Patriotisme adalah sikap rela berkorban demi bangsa dan negara, bernilai positif.

CARA CEPAT:
Bedakan dari skalanya: BANGSA vs bangsa lain -> chauvinisme; SUKU/DAERAH asal -> primordialisme; BUDAYA sebagai tolok ukur -> etnosentrisme; DUNIA -> kosmopolitanisme. Patriotisme selalu positif, jadi tidak mungkin menjawab definisi negatif.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (138, 'SIM2-TWK-NAS-07', 1, 1, NULL, 'Berdasarkan hasil Konferensi Meja Bundar tahun 1949, Belanda menyerahkan kedaulatan kepada ...', 'text', NULL, 'FUNDAMENTAL:
KMB berlangsung di Den Haag pada 23 Agustus - 2 November 1949. Hasilnya, Belanda menyerahkan kedaulatan kepada Republik Indonesia Serikat (RIS) pada 27 Desember 1949, sedangkan masalah Irian Barat ditunda. RIS terdiri atas negara-negara bagian, salah satunya Republik Indonesia. Bentuk serikat tidak bertahan lama; pada 17 Agustus 1950 Indonesia kembali menjadi negara kesatuan.

CARA CEPAT:
Ingat rantai: KMB -> RIS (27 Desember 1949) -> NKRI kembali (17 Agustus 1950). Jika soal menyebut “KMB” dan “penyerahan kedaulatan”, jawabannya RIS, bukan RI.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (139, 'SIM2-TWK-INT-01', 1, 1, NULL, 'Menurut Undang-Undang Pemberantasan Tindak Pidana Korupsi, penerima gratifikasi wajib melaporkannya kepada KPK paling lambat ... sejak gratifikasi diterima.', 'text', NULL, 'FUNDAMENTAL:
Pasal 12C UU Nomor 31 Tahun 1999 jo. UU Nomor 20 Tahun 2001: gratifikasi tidak dianggap suap bila dilaporkan kepada KPK paling lambat 30 hari kerja sejak diterima. Setelah laporan masuk, KPK menetapkan status gratifikasi (milik negara atau milik penerima). Di lingkungan instansi, laporan juga dapat disampaikan melalui Unit Pengendalian Gratifikasi (UPG) yang meneruskannya ke KPK sesuai ketentuan Peraturan KPK.

CARA CEPAT:
Kunci angka: “Gratifikasi = 30 hari KERJA” (bukan kalender). Opsi yang memakai “hari kalender” bisa langsung dicoret.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (140, 'SIM2-TWK-INT-02', 1, 1, NULL, 'Berikut ini yang BUKAN termasuk sembilan nilai dasar antikorupsi adalah ...', 'text', NULL, 'FUNDAMENTAL:
Sembilan nilai antikorupsi yang dirumuskan KPK adalah: jujur, peduli, mandiri, disiplin, tanggung jawab, kerja keras, sederhana, berani, dan adil. Nilai-nilai ini dikelompokkan menjadi inti (jujur, disiplin, tanggung jawab), sikap (adil, berani, peduli), dan etos kerja (kerja keras, sederhana, mandiri). Kompetitif tidak termasuk dalam daftar tersebut.

CARA CEPAT:
Gunakan jembatan keledai “JUPE MANDI TANGKER SEBADIL”: JUjur, PEduli, MANDIri, DIsiplin, TANGgung jawab, KERja keras, SEderhana, BErani, ADIL. Opsi yang tidak muncul dalam singkatan itu adalah jawabannya.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (141, 'SIM2-TWK-INT-03', 1, 1, NULL, 'Perilaku ASN yang melaksanakan tugas dengan jujur, bertanggung jawab, cermat, dan disiplin, serta menggunakan barang milik negara secara bertanggung jawab, efektif, dan efisien merupakan panduan perilaku nilai ...', 'text', NULL, 'FUNDAMENTAL:
Nilai dasar ASN BerAKHLAK: Berorientasi Pelayanan, Akuntabel, Kompeten, Harmonis, Loyal, Adaptif, dan Kolaboratif. Panduan perilaku Akuntabel: jujur, bertanggung jawab, cermat, disiplin, berintegritas tinggi; menggunakan kekayaan dan barang milik negara secara bertanggung jawab, efektif, dan efisien; tidak menyalahgunakan kewenangan jabatan. Loyal terkait kesetiaan pada Pancasila, UUD, NKRI, dan menjaga rahasia jabatan; Kompeten terkait peningkatan kompetensi; Harmonis terkait menghargai keberagaman; Adaptif terkait inovasi dan kemampuan menyesuaikan diri.

CARA CEPAT:
Pasangkan kata kunci: barang milik negara / tidak menyalahgunakan wewenang -> Akuntabel | rahasia jabatan / setia NKRI -> Loyal | belajar / kinerja terbaik -> Kompeten | menghargai perbedaan / suasana kerja kondusif -> Harmonis | inovasi / perubahan -> Adaptif | kerja sama / sinergi -> Kolaboratif.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (142, 'SIM2-TWK-INT-04', 1, 1, NULL, 'Seorang ASN mengetahui rekannya memanipulasi data kehadiran untuk memperoleh tunjangan. Tindakan paling tepat sesuai prinsip integritas adalah ...', 'text', NULL, 'FUNDAMENTAL:
Integritas berarti konsisten antara nilai, ucapan, dan tindakan, termasuk berani mencegah pelanggaran. Instansi pemerintah menyediakan whistleblowing system yang menjamin kerahasiaan identitas pelapor. Melapor lewat jalur resmi dengan bukti memungkinkan proses pemeriksaan yang adil. Mengumbar di media sosial atau bergosip dapat melanggar asas praduga tak bersalah, sedangkan meminta imbalan justru menjadi pelanggaran baru.

CARA CEPAT:
Pola jawaban integritas: TIDAK diam + LEWAT jalur resmi + ADA bukti. Coret opsi yang diam, main hakim sendiri di publik, atau memanfaatkan situasi.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (143, 'SIM2-TWK-INT-05', 1, 1, NULL, 'Laporan Harta Kekayaan Penyelenggara Negara (LHKPN) wajib disampaikan kepada ...', 'text', NULL, 'FUNDAMENTAL:
Kewajiban melaporkan harta kekayaan penyelenggara negara bersumber dari UU Nomor 28 Tahun 1999 dan pengelolaannya dilakukan KPK. Pembanding: BPK memeriksa pengelolaan dan tanggung jawab keuangan negara; PPATK menganalisis transaksi keuangan mencurigakan dan pencucian uang; Ombudsman mengawasi maladministrasi pelayanan publik; BPKP adalah aparat pengawasan intern pemerintah di bidang keuangan dan pembangunan.

CARA CEPAT:
Peta lembaga: HARTA pejabat -> KPK | TRANSAKSI mencurigakan -> PPATK | AUDIT keuangan negara -> BPK | PELAYANAN publik -> Ombudsman | pengawasan INTERN -> BPKP/Inspektorat.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (144, 'SIM2-TWK-INT-06', 1, 1, NULL, 'Seorang pejabat menempatkan keponakannya pada jabatan strategis tanpa melalui seleksi sesuai ketentuan. Perbuatan tersebut termasuk ...', 'text', NULL, 'FUNDAMENTAL:
UU Nomor 28 Tahun 1999 membedakan KKN. Nepotisme: perbuatan penyelenggara negara secara melawan hukum yang menguntungkan kepentingan keluarga atau kroninya di atas kepentingan masyarakat, bangsa, dan negara. Kolusi: permufakatan atau kerja sama secara melawan hukum antarpenyelenggara negara atau dengan pihak lain yang merugikan orang lain, masyarakat, atau negara. Korupsi (termasuk penggelapan dan suap) berkaitan dengan merugikan keuangan negara atau menyalahgunakan wewenang demi keuntungan. Gratifikasi adalah pemberian dalam arti luas, sedangkan pungli adalah pungutan tanpa dasar aturan.

CARA CEPAT:
Kata kunci cepat: KELUARGA/kroni -> nepotisme | KONGKALIKONG/persekongkolan -> kolusi | UANG negara/memperkaya diri -> korupsi | HADIAH -> gratifikasi | BIAYA tanpa aturan -> pungli.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (145, 'SIM2-TWK-INT-07', 1, 1, NULL, 'Atasan meminta Anda menambahkan nama peserta fiktif dalam surat pertanggungjawaban (SPJ) kegiatan agar sisa anggaran dapat dicairkan. Sikap berintegritas yang tepat adalah ...', 'text', NULL, 'FUNDAMENTAL:
SPJ dengan peserta fiktif adalah pemalsuan dokumen yang merugikan keuangan negara dan termasuk tindak pidana korupsi. Perintah atasan yang melanggar hukum tidak wajib dan tidak boleh dilaksanakan; pelaksananya tetap dapat dimintai pertanggungjawaban. Integritas menuntut penolakan yang tegas tetapi santun, disertai penjelasan dan, bila perlu, laporan melalui saluran resmi seperti inspektorat atau whistleblowing system.

CARA CEPAT:
Soal perintah atasan yang melanggar aturan selalu dijawab: TOLAK + JELASKAN + LAPOR jika berlanjut. Alasan “demi kantor” atau “tanggung jawab atasan” tidak pernah membenarkan pelanggaran.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (146, 'SIM2-TWK-BEL-01', 1, 1, NULL, 'Berikut yang BUKAN termasuk nilai dasar bela negara menurut Undang-Undang Nomor 23 Tahun 2019 adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pasal 7 ayat (3) UU Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara menyebut lima nilai dasar bela negara: cinta tanah air; sadar berbangsa dan bernegara; setia pada Pancasila sebagai ideologi negara; rela berkorban untuk bangsa dan negara; serta memiliki kemampuan awal bela negara. Bela negara dapat dilakukan secara militer maupun nonmiliter, sehingga tidak identik dengan kewajiban dinas militer.

CARA CEPAT:
Hafalkan singkatan “CiSaSeReKa”: Cinta tanah air, Sadar berbangsa, Setia Pancasila, Rela berkorban, Kemampuan awal. Opsi yang bernuansa militer wajib langsung dicurigai sebagai jawaban soal BUKAN.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (147, 'SIM2-TWK-BEL-02', 1, 1, NULL, 'Dalam menghadapi ancaman militer, Tentara Nasional Indonesia berkedudukan sebagai ...', 'text', NULL, 'FUNDAMENTAL:
UU Nomor 3 Tahun 2002 tentang Pertahanan Negara Pasal 7 ayat (2): dalam menghadapi ancaman militer, TNI menjadi komponen utama yang didukung oleh komponen cadangan dan komponen pendukung. Pasal 7 ayat (3): dalam menghadapi ancaman nonmiliter, lembaga pemerintah di luar bidang pertahanan menjadi unsur utama sesuai bentuk dan sifat ancaman, didukung unsur lain dari kekuatan bangsa.

CARA CEPAT:
Rumus dua baris: Ancaman MILITER -> TNI komponen UTAMA + cadangan + pendukung. Ancaman NONMILITER -> lembaga pemerintah sipil terkait sebagai unsur UTAMA + unsur lain kekuatan bangsa.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (189, 'SIM2-TIU-ANG-PKU-03', 5, 2, NULL, 'x memenuhi persamaan x kuadrat dikurangi 5x ditambah 6 sama dengan 0.
P = x
Q = 2

Hubungan antara P dan Q adalah ...', 'text', NULL, 'FUNDAMENTAL:
Faktorkan: x^2 - 5x + 6 = (x - 2)(x - 3) = 0, sehingga x = 2 atau x = 3. Jika x = 2 maka P = Q. Jika x = 3 maka P > Q. Karena hubungan P dan Q berbeda untuk nilai x yang berbeda, hubungannya tidak dapat ditentukan.

CARA CEPAT:
Jika variabel punya lebih dari satu nilai yang mungkin, uji semua nilai. Begitu dua nilai memberi hubungan yang berbeda (satu sama, satu lebih besar), langsung pilih “tidak dapat ditentukan”.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (148, 'SIM2-TWK-BEL-03', 1, 1, NULL, 'Menurut Pasal 30 ayat (2) UUD NRI Tahun 1945, dalam sistem pertahanan dan keamanan rakyat semesta, kedudukan TNI dan Polri serta rakyat secara berturut-turut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pasal 30 ayat (2): usaha pertahanan dan keamanan negara dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta oleh TNI dan Polri sebagai kekuatan utama, dan rakyat sebagai kekuatan pendukung. Ayat (3) mengatur tugas TNI (mempertahankan, melindungi, memelihara keutuhan dan kedaulatan negara), sedangkan ayat (4) mengatur tugas Polri (menjaga keamanan dan ketertiban masyarakat, melindungi, mengayomi, melayani, dan menegakkan hukum).

CARA CEPAT:
Ingat urutan kalimatnya: “TNI-Polri UTAMA, rakyat PENDUKUNG”. Jika urutannya terbalik atau memakai istilah “cadangan”, itu pengecoh.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (149, 'SIM2-TWK-BEL-04', 1, 1, NULL, 'Keikutsertaan warga negara menjadi anggota Komponen Cadangan menurut Undang-Undang Nomor 23 Tahun 2019 bersifat ...', 'text', NULL, 'FUNDAMENTAL:
UU Nomor 23 Tahun 2019 menempatkan pendaftaran Komponen Cadangan dari unsur warga negara sebagai hak yang dijalankan secara sukarela. Tahapannya meliputi pendaftaran, seleksi, pelatihan dasar kemiliteran, dan penetapan. Bela negara secara umum adalah hak dan kewajiban warga (Pasal 27 ayat (3) UUD), tetapi bentuk keikutsertaannya beragam dan tidak harus melalui Komponen Cadangan.

CARA CEPAT:
Untuk soal Komcad, pegang kata “SUKARELA”. Opsi yang memakai kata “wajib bagi seluruh ...” atau “penunjukan langsung” adalah pengecoh.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (150, 'SIM2-TWK-BEL-05', 1, 1, NULL, 'Banjir besar melanda wilayah kerja seorang ASN. Wujud bela negara nonmiliter yang paling tepat dilakukan ASN tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Bela negara nonmiliter mencakup pengabdian sesuai profesi. Dalam bencana, negara membutuhkan pelayanan publik yang tetap berjalan (data warga, kesehatan, logistik) dan koordinasi yang baik. Penanggulangan bencana adalah tanggung jawab bersama; TNI berperan membantu, bukan satu-satunya pelaksana. Menyebarkan informasi tanpa verifikasi justru dapat menimbulkan kepanikan.

CARA CEPAT:
Rumus bela negara nonmiliter bagi ASN: “mengabdi sesuai profesi”. Pilih opsi yang memadukan tetap menjalankan tugas + membantu sesuai kewenangan.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (151, 'SIM2-TWK-BEL-06', 1, 1, NULL, 'Contoh sikap rela berkorban untuk bangsa dan negara dalam kehidupan seorang ASN adalah ...', 'text', NULL, 'FUNDAMENTAL:
Rela berkorban adalah salah satu nilai dasar bela negara, yaitu kesediaan mengorbankan waktu, tenaga, pikiran, atau kepentingan pribadi demi kepentingan bangsa. ASN terikat ketentuan bersedia ditempatkan di seluruh wilayah NKRI. Bertugas di daerah terpencil, perbatasan, atau tertinggal merupakan pengorbanan nyata untuk pemerataan pelayanan.

CARA CEPAT:
Pada soal nilai bela negara, cari opsi yang memuat pengorbanan kepentingan pribadi demi kepentingan umum; opsi lain yang menonjolkan kenyamanan pribadi pasti salah.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (152, 'SIM2-TWK-BHS-01', 1, 1, NULL, 'Penggunaan huruf kapital yang tepat sesuai EYD terdapat pada kalimat ...', 'text', NULL, 'FUNDAMENTAL:
Huruf kapital dipakai sebagai huruf pertama unsur nama jabatan yang diikuti nama orang, nama instansi, atau nama tempat (Gubernur Jawa Tengah). Kesalahan lain: “danau Toba” seharusnya “Danau Toba” karena danau menjadi bagian nama geografi; “islam” seharusnya “Islam” (nama agama); “hari Kemerdekaan” seharusnya “Hari Kemerdekaan” (nama hari besar/peringatan); “Buku” di tengah kalimat bukan nama diri sehingga ditulis kecil.

CARA CEPAT:
Cek urutan cepat: (1) nama agama, kitab suci, Tuhan -> kapital; (2) nama geografi lengkap (Danau, Gunung, Selat + nama) -> kapital; (3) nama hari besar -> kapital semua unsur; (4) jabatan + nama orang/instansi/tempat -> kapital; (5) kata benda umum di tengah kalimat -> kecil.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (153, 'SIM2-TWK-BHS-02', 1, 1, NULL, 'Kelompok kata berimbuhan berikut yang semuanya baku adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kaidah peluluhan: fonem awal k, p, s, t pada kata dasar luluh bila mendapat awalan me- atau pe- (kecuali bila diikuti konsonan lain, seperti memproduksi atau mentransfer). Kata dasar “pengaruh” berawal p sehingga menjadi memengaruhi. Kata dasar “ubah” sehingga bentuknya mengubah (merubah keliru karena kata dasarnya bukan rubah). Bentuk baku kata dasarnya adalah “sontek” sehingga menjadi menyontek.

CARA CEPAT:
Ingat “KPST luluh”. Lalu periksa kata dasar asli: ubah (bukan rubah), sontek (bukan contek). Cara cepat: cari satu kata yang pasti salah di tiap opsi untuk mencoret opsi tersebut, lalu sisakan opsi yang bersih.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (154, 'SIM2-TWK-BHS-03', 1, 1, NULL, 'Pembangunan jalan desa telah rampung bulan lalu. ..., petani kini dapat mengangkut hasil panen ke pasar dalam waktu lebih singkat.

Konjungsi antarkalimat yang tepat untuk melengkapi bagian rumpang tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kalimat pertama berisi sebab (jalan desa selesai dibangun), kalimat kedua berisi akibat (waktu angkut hasil panen lebih singkat). Hubungan sebab-akibat antarkalimat dinyatakan dengan konjungsi seperti oleh karena itu, oleh sebab itu, dengan demikian, atau akibatnya. Meskipun demikian menyatakan pertentangan, sebaliknya menyatakan kebalikan, sebelum itu menyatakan urutan waktu, dan bahkan menyatakan penguatan.

CARA CEPAT:
Langkah 3 detik: tentukan relasi kalimat 1 -> kalimat 2 (sebab-akibat, pertentangan, penambahan, waktu). Lalu pilih konjungsi dengan relasi yang sama. Di sini kalimat 2 adalah DAMPAK kalimat 1 -> konjungsi akibat.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (155, 'SIM2-TWK-BHS-04', 1, 1, NULL, 'Bacalah paragraf berikut.

Sampah plastik sekali pakai membutuhkan waktu ratusan tahun untuk terurai. Sampah tersebut menyumbat saluran air dan memicu banjir di permukiman. Serpihan plastik juga mencemari laut dan termakan oleh ikan yang kemudian dikonsumsi manusia. Oleh karena itu, pengurangan plastik sekali pakai perlu dilakukan mulai dari rumah tangga.

Gagasan utama paragraf tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Paragraf ini berpola induktif: kalimat-kalimat awal menyajikan fakta pendukung (lama terurai, banjir, pencemaran laut), lalu kalimat terakhir yang diawali “oleh karena itu” menjadi kalimat utama sekaligus simpulan. Gagasan utama harus mencakup seluruh isi paragraf, bukan hanya salah satu detail pendukung.

CARA CEPAT:
Cari kata penanda simpulan (oleh karena itu, jadi, dengan demikian, maka). Kalimat yang diawali penanda tersebut biasanya kalimat utama. Opsi yang hanya memuat satu detail pendukung pasti bukan gagasan utama.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (156, 'SIM2-TWK-BHS-05', 1, 1, NULL, 'Kalimat berikut yang mengandung pemborosan kata (pleonasme) adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pleonasme adalah pemakaian kata yang berlebihan karena maknanya sudah terkandung dalam kata lain. “Para” sudah bermakna jamak sehingga tidak perlu diikuti kata ulang “peserta-peserta”. “Naik” sudah mengandung makna ke atas sehingga “naik ke atas” berlebihan. Kalimat efektif cukup menggunakan salah satu penanda jamak dan menghilangkan kata yang mubazir.

CARA CEPAT:
Hafalkan pasangan pleonasme yang sering keluar: para + kata ulang, naik ke atas, turun ke bawah, mundur ke belakang, agar supaya, demi untuk, sangat ... sekali, banyak + kata ulang, saling + kata ulang. Begitu menemukan salah satunya, opsi itulah jawabannya.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (158, 'SIM2-TWK-BHS-07', 1, 1, NULL, 'Penulisan bilangan yang tepat sesuai EYD terdapat pada kalimat ...', 'text', NULL, 'FUNDAMENTAL:
Kaidah EYD: (1) bilangan di awal kalimat ditulis dengan huruf; bila perlu, susunan kalimat diubah. (2) Bilangan yang dapat dinyatakan dengan satu atau dua kata ditulis dengan huruf (tiga, dua). (3) Bilangan yang memerlukan lebih dari dua kata ditulis dengan angka (257), kecuali di awal kalimat. Karena itu, “3 orang” dan “2 buah” seharusnya ditulis dengan huruf, sedangkan “dua ratus lima puluh tujuh” lebih tepat ditulis 257.

CARA CEPAT:
Tiga cek cepat: awal kalimat -> huruf; 1-2 kata -> huruf; lebih dari 2 kata -> angka. Opsi yang lolos ketiga cek itulah jawabannya.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (159, 'SIM2-TWK-BHS-08', 1, 1, NULL, 'Bacalah paragraf berikut.

Di Desa Sukamaju, kelompok tani mulai memakai aplikasi pencatat jadwal tanam. Petani menerima pengingat kapan harus memupuk dan menyiram. Dalam dua musim, rata-rata hasil panen meningkat, sedangkan penggunaan pupuk justru berkurang karena pemupukan lebih tepat waktu.

Simpulan yang paling tepat berdasarkan paragraf tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Simpulan yang tepat harus (1) didukung seluruh isi paragraf, (2) tidak menambah informasi baru, dan (3) tidak menggeneralisasi berlebihan. Paragraf menyebut hasil panen naik dan pupuk berkurang setelah memakai aplikasi pengingat. Opsi tentang semua desa terlalu luas, opsi tentang penambahan pupuk bertentangan dengan teks, dan opsi tentang penyuluh tidak dibahas sama sekali.

CARA CEPAT:
Coret opsi yang mengandung kata mutlak (semua, wajib, tidak lagi, hanya) dan opsi yang bertentangan dengan data teks. Biasanya tersisa satu opsi yang merangkum hubungan sebab-akibat utama paragraf.', 'medium', 'published', NULL, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.questions VALUES (160, 'SIM2-TIU-VER-SIL-01', 4, 2, NULL, 'Hari ini Rina berangkat ke kantor naik kereta atau naik bus.
Rina tidak naik kereta.

Kesimpulan yang pasti benar adalah ...', 'text', NULL, 'FUNDAMENTAL:
Ini silogisme disjungtif (modus tollendo ponens): p atau q; bukan p; maka q. Premis pertama membatasi kemungkinan hanya dua (kereta atau bus). Karena kemungkinan kereta dicoret oleh premis kedua, sisa kemungkinan yang pasti adalah bus. Kesimpulan lain menambah informasi baru (berjalan kaki) atau bertentangan dengan premis.

CARA CEPAT:
Coret satu pilihan yang ditiadakan, sisanya otomatis benar. Kata kunci: “A atau B” + “bukan A” = “B”. Waspadai opsi yang menambah kemungkinan baru yang tidak ada di premis.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (161, 'SIM2-TIU-VER-SIL-02', 4, 2, NULL, 'Jika anggaran disetujui, maka proyek dimulai.
Jika proyek dimulai, maka tenaga kerja direkrut.

Kesimpulan yang pasti benar adalah ...', 'text', NULL, 'FUNDAMENTAL:
Ini silogisme hipotetis: p -> q dan q -> r menghasilkan p -> r. Opsi pertama adalah konvers (r -> p), opsi kedua adalah invers (bukan p -> bukan r); keduanya tidak otomatis benar. Dua opsi terakhir menyatakan fakta tunggal padahal premisnya hanya berbentuk “jika-maka”, sehingga tidak ada yang menyatakan anggaran benar-benar disetujui.

CARA CEPAT:
Pola rantai: sambungkan ujung ke ujung, yaitu awal premis 1 -> akhir premis 2. Jawaban yang membalik arah (konvers) atau meniadakan kedua sisi (invers) adalah jebakan klasik. Hanya kontraposisi yang setara dengan pernyataan awal.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (162, 'SIM2-TIU-VER-SIL-03', 4, 2, NULL, 'Tidak ada pegawai yang terlambat yang mendapat tunjangan penuh.
Semua pegawai bagian keuangan mendapat tunjangan penuh.

Kesimpulan yang pasti benar adalah ...', 'text', NULL, 'FUNDAMENTAL:
Gambarkan diagram Venn: lingkaran “terlambat” dan lingkaran “tunjangan penuh” saling terpisah (premis 1). Lingkaran “bagian keuangan” berada seluruhnya di dalam “tunjangan penuh” (premis 2). Karena “tunjangan penuh” tidak beririsan dengan “terlambat”, “bagian keuangan” pun tidak beririsan dengan “terlambat”. Maka tidak ada pegawai bagian keuangan yang terlambat.

CARA CEPAT:
Rumus: SEMUA B di dalam A, dan A terpisah dari C -> B terpisah dari C. Jika premis berbentuk “tidak ada”, kesimpulan sah biasanya juga berbentuk “tidak ada”. Opsi yang mengubah premis negatif menjadi “sebagian/semua ... terlambat” salah.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (163, 'SIM2-TIU-VER-SIL-04', 4, 2, NULL, 'Sebagian pegawai gemar membaca.
Sebagian pegawai gemar berolahraga.

Kesimpulan yang tepat adalah ...', 'text', NULL, 'FUNDAMENTAL:
Dua premis yang sama-sama berbentuk “sebagian” (partikular) tidak menghasilkan kesimpulan yang pasti. Kelompok pembaca dan kelompok olahragawan bisa beririsan, bisa juga terpisah, karena premis tidak menjelaskan hubungan keduanya. Aturan umum silogisme: dua premis partikular tidak sah, dan dua premis negatif juga tidak sah.

CARA CEPAT:
Cek jenis premis dahulu: jika keduanya “sebagian” atau keduanya “tidak ada”, jawabannya hampir selalu “tidak dapat ditarik kesimpulan”. Ini menghemat waktu karena tidak perlu menggambar diagram.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (164, 'SIM2-TIU-VER-SIL-05', 4, 2, NULL, 'Ingkaran (negasi) dari pernyataan “Jika jalan licin, maka pengendara berhati-hati” adalah ...', 'text', NULL, 'FUNDAMENTAL:
Ingkaran implikasi: ~(p -> q) setara dengan p dan ~q. Pernyataan “jika licin maka hati-hati” hanya salah bila jalan licin tetapi pengendara tidak berhati-hati. Opsi “jika tidak berhati-hati, maka jalan tidak licin” adalah kontraposisi, yaitu setara dengan pernyataan awal, bukan ingkarannya. Opsi pertama adalah invers, dan opsi dengan “atau” salah karena ingkaran implikasi memakai “dan”.

CARA CEPAT:
Hafalan satu baris: ingkaran “jika p maka q” = “p dan tidak q” (premis tetap, konsekuen dibalik, kata hubung jadi DAN). Ingkaran “semua” = “ada yang tidak”; ingkaran “ada” = “tidak ada/semua tidak”.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (165, 'SIM2-TIU-VER-IND-01', 4, 2, NULL, 'Setelah sistem tilang elektronik diterapkan di Kota Arga, jumlah pelanggaran lampu merah turun 40 persen dalam enam bulan, padahal jumlah kendaraan relatif tetap.

Kesimpulan induktif yang paling kuat adalah ...', 'text', NULL, 'FUNDAMENTAL:
Penalaran induktif menarik kesimpulan umum dari data khusus, sehingga sifatnya kemungkinan, bukan kepastian. Data hanya berasal dari satu kota, satu jenis pelanggaran, dan enam bulan. Kesimpulan yang kuat tetap terbatas pada lingkup data dan memakai kata hati-hati seperti “kemungkinan” atau “cenderung”. Opsi yang memakai kata mutlak atau melompat ke wilayah/jenis pelanggaran lain melampaui data.

CARA CEPAT:
Pilih opsi yang (1) sesuai ruang lingkup data (kota yang sama, indikator yang sama) dan (2) memakai kata berderajat (kemungkinan, cenderung, dapat). Coret opsi bermuatan pasti, seluruh, semua, sama sekali.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (190, 'SIM2-TIU-ANG-PKU-04', 5, 2, NULL, 'Sebuah kendaraan menempuh jarak yang sama pada perjalanan pergi dan pulang. Kecepatan pergi 60 km/jam dan kecepatan pulang 40 km/jam.
P = kecepatan rata-rata seluruh perjalanan
Q = 50 km/jam

Hubungan antara P dan Q adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kecepatan rata-rata = total jarak : total waktu. Misal jarak satu arah 120 km. Waktu pergi 120 : 60 = 2 jam, waktu pulang 120 : 40 = 3 jam. Total jarak 240 km, total waktu 5 jam, sehingga P = 48 km/jam. Karena 48 < 50, maka P < Q.

CARA CEPAT:
Untuk jarak sama, kecepatan rata-rata = 2ab / (a + b) = 2 x 60 x 40 / 100 = 48. Ingat: rata-rata kecepatan pada jarak yang sama selalu lebih kecil dari rata-rata hitung biasa (50), sehingga P < Q tanpa perlu menghitung.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (166, 'SIM2-TIU-VER-IND-02', 4, 2, NULL, 'Argumen: Program sarapan bergizi di Sekolah X meningkatkan nilai siswa, karena rata-rata nilai ujian naik setelah program berjalan satu semester.

Pernyataan yang paling memperlemah argumen tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Argumen ini menyimpulkan hubungan sebab-akibat (sarapan -> nilai naik) dari urutan waktu. Argumen sebab-akibat paling mudah dilemahkan dengan menunjukkan faktor lain yang berubah bersamaan (variabel pengganggu). Pergantian kurikulum dan tambahan jam belajar dapat menjelaskan kenaikan nilai tanpa melibatkan sarapan. Opsi lain tidak mengganggu hubungan sebab-akibat; opsi tentang partisipasi justru sedikit memperkuat.

CARA CEPAT:
Soal “memperlemah”: cari alternatif penyebab lain atau bukti bahwa hubungan terbalik/kebetulan. Soal “memperkuat”: cari kelompok pembanding atau bukti mekanisme. Opsi tentang kesukaan, biaya, atau lokasi biasanya pengecoh netral.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (167, 'SIM2-TIU-ANG-BER-02', 5, 2, NULL, 'Hasil dari 999 x 25 adalah ...', 'text', NULL, 'FUNDAMENTAL:
999 x 25 = (1.000 - 1) x 25 = 25.000 - 25 = 24.975.

CARA CEPAT:
Bilangan dekat 1.000, 100, atau 10 diubah menjadi (basis - selisih). Cek cepat angka satuan: 9 x 5 = 45, satuannya 5, cocok dengan 24.975. Opsi 25.025 adalah jebakan dari 1.001 x 25.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (168, 'SIM2-TIU-VER-IND-03', 4, 2, NULL, 'Argumen: Pemasangan lampu jalan tenaga surya di Desa Mekar menurunkan angka pencurian pada malam hari, karena jumlah kasus turun setelah lampu dipasang.

Pernyataan yang paling memperkuat argumen tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Argumen sebab-akibat diperkuat dengan kelompok pembanding (kontrol). Jika desa serupa yang tidak memasang lampu tidak mengalami penurunan, maka faktor lain yang berlaku umum (misalnya peningkatan patroli seluruh kecamatan) makin kecil kemungkinannya, dan lampu menjadi penjelasan yang lebih kuat. Opsi lainnya tidak berhubungan langsung dengan hubungan lampu-pencurian malam hari.

CARA CEPAT:
Kata kunci memperkuat sebab-akibat: kelompok pembanding yang serupa tanpa perlakuan, tanpa perubahan hasil. Perhatikan juga kesesuaian waktu (malam hari) dan jenis kejadian (pencurian).', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (169, 'SIM2-TIU-VER-IND-04', 4, 2, NULL, 'Kantor Dinas Z memindahkan seluruh arsip surat dari lemari fisik ke sistem digital, sehingga pencarian dokumen akan menjadi lebih cepat.

Asumsi yang mendasari kesimpulan tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Asumsi adalah premis tersirat yang harus benar agar kesimpulan berlaku. Kesimpulannya “pencarian lebih cepat”, sehingga asumsi yang diperlukan adalah bahwa sistem digital memang lebih cepat dibanding arsip fisik. Opsi tentang preferensi, biaya, pemusnahan, dan instansi lain tidak diperlukan untuk menjamin kecepatan pencarian.

CARA CEPAT:
Uji negasi: negasikan opsi; jika kesimpulan runtuh, itu asumsinya. Jika sistem digital TIDAK lebih cepat, kesimpulan batal. Jika pegawai tidak menyukai dokumen digital, kesimpulan tentang kecepatan tetap bisa benar.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (170, 'SIM2-TIU-VER-ANL-01', 4, 2, NULL, 'Lima pegawai (Dewi, Edo, Fina, Gani, dan Hana) duduk berjajar pada kursi bernomor 1 sampai 5 dari kiri ke kanan. Diketahui:
- Dewi duduk tepat di sebelah kiri Edo.
- Fina tidak duduk di kursi paling kiri maupun paling kanan.
- Gani duduk di kursi paling kanan.
- Hana tidak duduk bersebelahan dengan Fina.

Pegawai yang duduk di kursi nomor 3 (tengah) adalah ...', 'text', NULL, 'FUNDAMENTAL:
Gani menempati kursi 5. Perlakukan “Dewi-Edo” sebagai satu blok dua kursi berurutan. Kursi 1-4 diisi blok, Fina, dan Hana. Uji posisi blok: (1-2) -> Fina dan Hana di kursi 3 dan 4 yang bersebelahan, melanggar syarat; (3-4) -> Fina dan Hana di kursi 1 dan 2 bersebelahan, juga melanggar; (2-3) -> Fina dan Hana di kursi 1 dan 4, Fina tidak boleh di kursi 1 sehingga Fina di kursi 4 dan Hana di kursi 1, tidak bersebelahan. Susunan akhir: Hana, Dewi, Edo, Fina, Gani. Maka kursi 3 ditempati Edo.

CARA CEPAT:
Mulai dari syarat paling pasti (Gani di kursi 5), jadikan pasangan yang berurutan satu blok, lalu uji tiga posisi blok. Syarat negatif (“tidak bersebelahan”, “tidak di ujung”) paling efektif dipakai untuk menggugurkan kasus.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (171, 'SIM2-TIU-VER-ANL-02', 4, 2, NULL, 'Lima peserta (Arif, Budi, Candra, Dina, dan Eka) mengikuti tes. Diketahui:
- Candra memperoleh nilai lebih tinggi daripada Dina.
- Dina memperoleh nilai lebih tinggi daripada Arif.
- Budi memperoleh nilai lebih tinggi daripada Eka, tetapi lebih rendah daripada Arif.

Peserta dengan nilai tertinggi ketiga adalah ...', 'text', NULL, 'FUNDAMENTAL:
Susun rantai pertidaksamaan: Candra > Dina > Arif (dari premis 1 dan 2), lalu Arif > Budi > Eka (dari premis 3). Gabungan: Candra > Dina > Arif > Budi > Eka. Urutan ketiga dari atas adalah Arif.

CARA CEPAT:
Tulis dalam satu garis memakai tanda “>” lalu sambungkan rantai yang berbagi satu nama (Arif menjadi penghubung). Setelah tersusun, hitung posisi dari atas atau bawah sesuai pertanyaan.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (172, 'SIM2-TIU-VER-ANL-03', 4, 2, NULL, 'Empat pelatihan (Excel, Public Speaking, Manajemen, dan Etika) diadakan pada hari Senin sampai Kamis, satu pelatihan per hari. Diketahui:
- Public Speaking diadakan sebelum Excel.
- Etika diadakan tepat sehari setelah Public Speaking.
- Manajemen tidak diadakan pada hari Senin dan Kamis.

Pelatihan Excel diadakan pada hari ...', 'text', NULL, 'FUNDAMENTAL:
Manajemen hanya mungkin pada Selasa atau Rabu. Public Speaking (P) dan Etika (E) berurutan, E tepat setelah P. Uji P = Senin: E = Selasa, Manajemen = Rabu, Excel = Kamis (P sebelum Excel terpenuhi). Uji P = Selasa: E = Rabu, sehingga Manajemen tidak punya hari (Selasa dan Rabu terisi). Uji P = Rabu: E = Kamis, Manajemen = Selasa, Excel = Senin, melanggar syarat P sebelum Excel. Satu-satunya susunan: P Senin, E Selasa, M Rabu, X Kamis.

CARA CEPAT:
Mulai dari syarat yang paling membatasi (Manajemen hanya Selasa/Rabu) dan blok yang berurutan (P lalu E). Uji tiap posisi P dari yang paling awal; biasanya hanya satu yang lolos.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (173, 'SIM2-TIU-VER-ANL-04', 4, 2, NULL, 'Enam pegawai (Lia, Mira, Nando, Oki, Putri, dan Rian) dibagi menjadi dua tim beranggotakan tiga orang. Diketahui:
- Lia dan Mira tidak berada dalam satu tim.
- Nando dan Oki berada dalam satu tim.
- Putri tidak satu tim dengan Nando.
- Rian satu tim dengan Lia.

Anggota satu tim dengan Mira adalah ...', 'text', NULL, 'FUNDAMENTAL:
Tim yang berisi Nando dan Oki butuh satu anggota lagi. Putri tidak boleh ikut karena tidak satu tim dengan Nando, sehingga Putri berada di tim lain. Calon anggota ketiga: Lia, Mira, atau Rian. Jika Lia, maka Rian harus ikut sehingga tim menjadi empat orang, tidak mungkin. Jika Rian, Lia harus ikut, juga tidak mungkin. Maka anggota ketiga adalah Mira. Tim lainnya adalah Lia, Putri, dan Rian (Lia dan Mira terpisah, Lia bersama Rian). Mira satu tim dengan Nando dan Oki.

CARA CEPAT:
Mulai dari pasangan yang pasti (Nando-Oki), tentukan siapa yang pasti tidak ikut (Putri), lalu uji calon anggota ketiga dengan syarat pasangan (Lia-Rian harus bersama, sehingga satu tim tidak muat tiga orang plus pasangan).', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (174, 'SIM2-TIU-VER-ANL-05', 4, 2, NULL, 'Satu dari tiga staf (Arman, Bela, dan Candra) melakukan kesalahan input data. Masing-masing memberi pernyataan:
- Arman: “Bela yang salah input.”
- Bela: “Saya tidak salah input.”
- Candra: “Bukan Arman yang salah input.”

Diketahui hanya satu pernyataan yang benar. Staf yang salah input adalah ...', 'text', NULL, 'FUNDAMENTAL:
Uji tiap kemungkinan pelaku. Jika Arman pelaku: pernyataan Arman salah, Bela benar, Candra salah, jadi tepat satu benar (cocok). Jika Bela pelaku: Arman benar, Bela salah, Candra benar, sehingga dua benar (tidak cocok). Jika Candra pelaku: Arman salah, Bela benar, Candra benar, sehingga dua benar (tidak cocok). Hanya skenario Arman yang menghasilkan tepat satu pernyataan benar.

CARA CEPAT:
Buat tabel mini: kemungkinan pelaku x nilai benar/salah tiap pernyataan, lalu hitung jumlah benar. Pilih skenario yang jumlahnya persis sama dengan yang diketahui soal.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (175, 'SIM2-TIU-ANG-BER-01', 5, 2, NULL, 'Hasil dari 0,125 x 64 + 3/8 x 48 adalah ...', 'text', NULL, 'FUNDAMENTAL:
0,125 x 64 = 8. Sedangkan 3/8 x 48 = 3 x 6 = 18. Jumlahnya 8 + 18 = 26.

CARA CEPAT:
Hafal pecahan desimal populer: 0,125 = 1/8; 0,25 = 1/4; 0,375 = 3/8; 0,625 = 5/8. Maka 0,125 x 64 = 64 : 8 = 8 dan 3/8 x 48 = 18. Tidak perlu mengalikan desimal secara manual.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (176, 'SIM2-TIU-ANG-BER-03', 5, 2, NULL, 'Hasil dari 67 pangkat 2 dikurangi 33 pangkat 2 adalah ...', 'text', NULL, 'FUNDAMENTAL:
Gunakan selisih kuadrat: a^2 - b^2 = (a - b)(a + b). Maka 67^2 - 33^2 = (67 - 33)(67 + 33) = 34 x 100 = 3.400.

CARA CEPAT:
Begitu melihat “kuadrat dikurangi kuadrat”, langsung ubah ke (a - b)(a + b). Menghitung 67^2 = 4.489 dan 33^2 = 1.089 memang bisa, tetapi lebih lama dan rawan salah hitung.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (177, 'SIM2-TIU-ANG-BER-04', 5, 2, NULL, 'Hasil dari akar kuadrat 0,0144 ditambah akar pangkat tiga 0,027 adalah ...', 'text', NULL, 'FUNDAMENTAL:
Akar kuadrat 0,0144 = 0,12 karena 0,12 x 0,12 = 0,0144. Akar pangkat tiga 0,027 = 0,3 karena 0,3 x 0,3 x 0,3 = 0,027. Jumlahnya 0,12 + 0,3 = 0,42.

CARA CEPAT:
Hitung seolah bilangan bulat dahulu: akar 144 = 12 dan akar pangkat tiga 27 = 3. Lalu tempatkan koma: akar kuadrat membagi jumlah angka di belakang koma dua (4 angka -> 2 angka), akar pangkat tiga membaginya tiga (3 angka -> 1 angka). Hasil 0,12 dan 0,3.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (178, 'SIM2-TIU-ANG-BER-05', 5, 2, NULL, 'Hasil dari 35% x 180 + 1,5 x 24 - 2/5 x 75 adalah ...', 'text', NULL, 'FUNDAMENTAL:
35% x 180 = 63. 1,5 x 24 = 36. 2/5 x 75 = 30. Jadi 63 + 36 - 30 = 69.

CARA CEPAT:
Pecah 35% = 30% + 5%: 30% x 180 = 54 dan 5% x 180 = 9, hasil 63. Untuk 2/5 x 75, bagi dahulu 75 : 5 = 15 lalu x 2 = 30. Gabung: 63 + 36 = 99, 99 - 30 = 69.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (179, 'SIM2-TIU-ANG-BER-06', 5, 2, NULL, 'Hasil dari (2 pangkat 10 dikurangi 2 pangkat 8) dibagi 2 pangkat 6 adalah ...', 'text', NULL, 'FUNDAMENTAL:
Hitung langsung: 2^10 = 1.024 dan 2^8 = 256, selisihnya 768. Lalu 768 : 64 = 12.

CARA CEPAT:
Faktorkan pangkat terkecil: 2^10 - 2^8 = 2^8 (2^2 - 1) = 2^8 x 3. Dibagi 2^6 menjadi 2^2 x 3 = 4 x 3 = 12. Teknik ini menghindari angka besar dan sangat membantu saat pangkatnya besar.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (180, 'SIM2-TIU-ANG-BER-07', 5, 2, NULL, 'Hasil dari 12,5% dari 4.800 ditambah 37,5% dari 320 adalah ...', 'text', NULL, 'FUNDAMENTAL:
12,5% x 4.800 = 600 dan 37,5% x 320 = 120. Jumlahnya 600 + 120 = 720.

CARA CEPAT:
Ubah persen populer ke pecahan: 12,5% = 1/8 dan 37,5% = 3/8. Maka 4.800 : 8 = 600 dan 320 : 8 x 3 = 40 x 3 = 120. Hafalkan: 12,5% = 1/8; 25% = 1/4; 37,5% = 3/8; 62,5% = 5/8; 87,5% = 7/8.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (181, 'SIM2-TIU-ANG-DER-01', 5, 2, NULL, 'Lanjutan deret 2, 5, 11, 23, 47, ... adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pola: suku berikutnya = suku sebelumnya x 2 + 1. Cek: 2 x 2 + 1 = 5; 5 x 2 + 1 = 11; 11 x 2 + 1 = 23; 23 x 2 + 1 = 47; maka 47 x 2 + 1 = 95.

CARA CEPAT:
Jika selisih antar suku membesar dua kali lipat (3, 6, 12, 24), polanya kelipatan 2 ditambah konstan. Selisih: 3, 6, 12, 24 -> berikutnya 48, sehingga 47 + 48 = 95.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (182, 'SIM2-TIU-ANG-DER-02', 5, 2, NULL, 'Lanjutan deret 3, 8, 6, 12, 12, 16, 24, ... adalah ...', 'text', NULL, 'FUNDAMENTAL:
Deret ini tersusun dari dua pola bergantian. Suku ke-1, 3, 5, 7: 3, 6, 12, 24 (dikali 2). Suku ke-2, 4, 6, 8: 8, 12, 16, ... (ditambah 4). Suku ke-8 adalah 16 + 4 = 20.

CARA CEPAT:
Jika deret naik-turun atau tidak beraturan, pisahkan suku ganjil dan suku genap. Hitung nomor urut suku yang ditanya (di sini suku ke-8 = genap) lalu lanjutkan hanya pola genap.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (183, 'SIM2-TIU-ANG-DER-03', 5, 2, NULL, 'Lanjutan deret 1, 3, 7, 13, 21, 31, ... adalah ...', 'text', NULL, 'FUNDAMENTAL:
Selisih antar suku: 2, 4, 6, 8, 10. Selisih ini sendiri bertambah 2 setiap langkah, sehingga selisih berikutnya 12. Suku berikutnya = 31 + 12 = 43.

CARA CEPAT:
Selalu cek selisih tingkat 1. Jika selisih membentuk pola (2, 4, 6, ...), lanjutkan pola selisihnya lalu tambahkan ke suku terakhir. Bentuk umum deret ini n^2 - n + 1, sehingga suku ke-7 = 49 - 7 + 1 = 43.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (184, 'SIM2-TIU-ANG-DER-04', 5, 2, NULL, 'Lanjutan deret 1, 4, 5, 9, 14, 23, ... adalah ...', 'text', NULL, 'FUNDAMENTAL:
Setiap suku merupakan jumlah dua suku sebelumnya (pola Fibonacci): 1 + 4 = 5; 4 + 5 = 9; 5 + 9 = 14; 9 + 14 = 23. Maka suku berikutnya 14 + 23 = 37.

CARA CEPAT:
Jika deret naik mulus tetapi selisihnya tidak beraturan, cek apakah suku ketiga = suku pertama + suku kedua. Selisihnya sendiri (3, 1, 4, 5, 9) juga membentuk deret serupa; ini ciri deret jumlah dua suku.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (185, 'SIM2-TIU-ANG-DER-05', 5, 2, NULL, 'Lanjutan deret huruf A, C, F, J, O, ... adalah ...', 'text', NULL, 'FUNDAMENTAL:
Ubah huruf ke nomor urut abjad: A = 1, C = 3, F = 6, J = 10, O = 15. Selisihnya 2, 3, 4, 5, sehingga selisih berikutnya 6. Nomor berikutnya 15 + 6 = 21, yaitu huruf U.

CARA CEPAT:
Hafalkan kelipatan 5 sebagai patokan abjad: E = 5, J = 10, O = 15, T = 20, Y = 25. Dari O (15) geser enam huruf: P, Q, R, S, T, U.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (186, 'SIM2-TIU-ANG-DER-06', 5, 2, NULL, 'Lanjutan deret 2, 10, 30, 68, 130, ... adalah ...', 'text', NULL, 'FUNDAMENTAL:
Selisih tingkat 1: 8, 20, 38, 62. Selisih tingkat 2: 12, 18, 24 (bertambah 6). Selisih tingkat 3 konstan 6, sehingga selisih tingkat 2 berikutnya 30. Selisih tingkat 1 berikutnya 62 + 30 = 92. Suku berikutnya 130 + 92 = 222.

CARA CEPAT:
Perhatikan bilangan pangkat tiga: 1, 8, 27, 64, 125 ditambah 1, 2, 3, 4, 5 menghasilkan 2, 10, 30, 68, 130. Maka suku ke-6 = 6^3 + 6 = 216 + 6 = 222. Jika selisih tingkat 3 konstan, rumusnya pangkat tiga.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (187, 'SIM2-TIU-ANG-PKU-01', 5, 2, NULL, 'P = 2/3 dari 3/4 dari 120
Q = 3/5 dari 5/6 dari 120

Hubungan antara P dan Q adalah ...', 'text', NULL, 'FUNDAMENTAL:
Hitung P: 2/3 x 3/4 = 6/12 = 1/2, sehingga P = 1/2 x 120 = 60. Hitung Q: 3/5 x 5/6 = 15/30 = 1/2, sehingga Q = 1/2 x 120 = 60. P = Q.

CARA CEPAT:
Tidak perlu menghitung 120. Cukup kalikan pecahannya: keduanya menghasilkan 1/2, dan bilangan yang dikalikan sama (120). Jika faktor pengali sama, bandingkan pecahannya saja.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (191, 'SIM2-TIU-ANG-PKU-05', 5, 2, NULL, 'P = banyak faktor positif dari 36
Q = banyak bilangan prima antara 10 dan 30

Hubungan antara P dan Q adalah ...', 'text', NULL, 'FUNDAMENTAL:
Faktor positif 36: 1, 2, 3, 4, 6, 9, 12, 18, 36 sehingga P = 9. Bilangan prima antara 10 dan 30: 11, 13, 17, 19, 23, 29 sehingga Q = 6. Karena 9 > 6 maka P > Q.

CARA CEPAT:
Banyak faktor dihitung cepat dari faktorisasi prima: 36 = 2^2 x 3^2, jadi banyak faktor = (2 + 1)(2 + 1) = 9. Hafalkan prima di bawah 30: 2, 3, 5, 7, 11, 13, 17, 19, 23, 29.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (192, 'SIM2-TIU-ANG-PKU-06', 5, 2, NULL, 'x adalah bilangan bulat positif.
P = (x + 1) pangkat 2
Q = x pangkat 2 + 2x

Hubungan antara P dan Q adalah ...', 'text', NULL, 'FUNDAMENTAL:
Jabarkan P: (x + 1)^2 = x^2 + 2x + 1. Sedangkan Q = x^2 + 2x. Selisih P - Q = 1 untuk semua x, sehingga P selalu lebih besar daripada Q.

CARA CEPAT:
Jika kedua sisi dapat dijabarkan, cari selisihnya (P - Q) secara aljabar, bukan menguji satu per satu. Selisih konstan positif -> P selalu lebih besar. Uji x = 1 sebagai pengecekan cepat: P = 4 dan Q = 3.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (193, 'SIM2-TIU-ANG-CER-01', 5, 2, NULL, 'Sebuah proyek direncanakan selesai oleh 12 pekerja dalam 20 hari. Setelah berjalan 8 hari, proyek berhenti 4 hari karena hujan. Agar proyek tetap selesai tepat waktu, tambahan pekerja yang diperlukan adalah ... orang.', 'text', NULL, 'FUNDAMENTAL:
Total pekerjaan = 12 pekerja x 20 hari = 240 pekerja-hari. Sudah dikerjakan 12 x 8 = 96 pekerja-hari, sisa 144 pekerja-hari. Waktu yang tersisa agar tepat waktu = 20 - 8 - 4 = 8 hari. Pekerja yang dibutuhkan = 144 : 8 = 18 orang. Tambahan = 18 - 12 = 6 orang.

CARA CEPAT:
Gunakan satuan “pekerja-hari”. Sisa pekerjaan = 12 pekerja x 12 hari (sisa hari rencana) = 144. Bagi dengan hari yang benar-benar tersisa (8). Perhatikan jebakan: hari berhenti harus dikurangkan dari waktu tersisa.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (194, 'SIM2-TIU-ANG-CER-02', 5, 2, NULL, 'Seorang pedagang membeli 50 kg beras seharga Rp12.000 per kg. Sebanyak 40 kg dijual Rp14.000 per kg dan sisanya dijual Rp11.000 per kg. Keuntungan pedagang tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Modal = 50 x 12.000 = Rp600.000. Hasil penjualan = 40 x 14.000 + 10 x 11.000 = 560.000 + 110.000 = Rp670.000. Keuntungan = 670.000 - 600.000 = Rp70.000.

CARA CEPAT:
Hitung selisih per kg: 40 kg untung Rp2.000 per kg = +80.000; 10 kg rugi Rp1.000 per kg = -10.000. Total = 80.000 - 10.000 = Rp70.000. Cara ini menghindari angka besar.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (195, 'SIM2-TIU-ANG-CER-03', 5, 2, NULL, 'Rata-rata nilai 30 siswa adalah 72. Setelah 2 siswa baru bergabung, rata-rata nilai menjadi 73. Rata-rata nilai kedua siswa baru tersebut adalah ...', 'text', NULL, 'FUNDAMENTAL:
Jumlah nilai awal = 30 x 72 = 2.160. Jumlah nilai setelah bergabung = 32 x 73 = 2.336. Jumlah nilai dua siswa baru = 2.336 - 2.160 = 176. Rata-rata keduanya = 176 : 2 = 88.

CARA CEPAT:
Rumus kenaikan rata-rata: rata-rata anggota baru = rata-rata baru + (banyak anggota lama x kenaikan) / banyak anggota baru = 73 + (30 x 1) / 2 = 73 + 15 = 88.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (196, 'SIM2-TIU-ANG-CER-04', 5, 2, NULL, 'Jarak kota A dan kota B adalah 230 km. Sebuah mobil berangkat dari A menuju B pukul 07.00 dengan kecepatan 60 km/jam. Mobil lain berangkat dari B menuju A pukul 07.30 dengan kecepatan 40 km/jam. Kedua mobil berpapasan pada pukul ...', 'text', NULL, 'FUNDAMENTAL:
Dalam 30 menit pertama, mobil dari A sudah menempuh 60 x 0,5 = 30 km. Sisa jarak = 230 - 30 = 200 km. Kecepatan gabungan saat berlawanan arah = 60 + 40 = 100 km/jam. Waktu berpapasan = 200 : 100 = 2 jam setelah 07.30, yaitu pukul 09.30.

CARA CEPAT:
Untuk dua kendaraan berlawanan arah: waktu bertemu = jarak : (v1 + v2). Selalu kurangi dulu jarak yang sudah ditempuh oleh kendaraan yang berangkat lebih awal, lalu hitung waktu dari keberangkatan kendaraan yang terakhir.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (197, 'SIM2-TIU-ANG-CER-05', 5, 2, NULL, 'Sebuah kotak berisi 5 bola merah, 3 bola biru, dan 2 bola hijau. Dua bola diambil sekaligus secara acak. Peluang terambil keduanya merah adalah ...', 'text', NULL, 'FUNDAMENTAL:
Banyak cara memilih 2 bola dari 10 bola = C(10,2) = (10 x 9)/2 = 45. Banyak cara memilih 2 bola merah dari 5 = C(5,2) = (5 x 4)/2 = 10. Peluang = 10/45 = 2/9.

CARA CEPAT:
Cara cepat bertahap: peluang bola pertama merah 5/10, bola kedua merah 4/9. Hasil kali = (5 x 4)/(10 x 9) = 20/90 = 2/9. Untuk pengambilan sekaligus, hasilnya sama dengan pengambilan berurutan tanpa pengembalian.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (198, 'SIM2-TIU-ANG-CER-06', 5, 2, NULL, 'Dina menabung Rp2.000.000 di bank dengan bunga tunggal 6% per tahun. Setelah 8 bulan, saldo tabungan Dina (sebelum pajak dan biaya) adalah ...', 'text', NULL, 'FUNDAMENTAL:
Bunga tunggal = modal x suku bunga x lama (dalam tahun). Lama = 8/12 tahun. Bunga = 2.000.000 x 6% x 8/12 = 120.000 x 8/12 = 80.000. Saldo = 2.000.000 + 80.000 = Rp2.080.000.

CARA CEPAT:
Bunga setahun = Rp120.000, sehingga bunga per bulan = Rp10.000. Untuk 8 bulan = Rp80.000. Pecah bunga per bulan lebih cepat daripada mengalikan pecahan 8/12.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (199, 'SIM2-TIU-ANG-CER-07', 5, 2, NULL, 'Dari 7 calon, akan dipilih seorang ketua, seorang sekretaris, dan seorang bendahara untuk sebuah panitia. Banyak susunan pengurus yang mungkin adalah ...', 'text', NULL, 'FUNDAMENTAL:
Jabatan berbeda sehingga urutan diperhatikan (permutasi). Ketua dipilih dari 7 calon, sekretaris dari 6 calon tersisa, bendahara dari 5 calon tersisa. Banyak susunan = 7 x 6 x 5 = 210.

CARA CEPAT:
Tanya diri sendiri: apakah urutan/jabatan penting? Jika ya, kalikan menurun (n x (n-1) x ...). Jika tidak (hanya memilih 3 orang tanpa jabatan), bagi 3! = 6 sehingga menjadi 35, yang menjadi pengecoh di opsi.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (200, 'SIM2-TIU-ANG-CER-08', 5, 2, NULL, 'Dari 40 pegawai, sebanyak 25 orang menyukai teh, 20 orang menyukai kopi, dan 8 orang menyukai keduanya. Banyak pegawai yang tidak menyukai teh maupun kopi adalah ...', 'text', NULL, 'FUNDAMENTAL:
Gunakan rumus himpunan: n(Teh atau Kopi) = n(Teh) + n(Kopi) - n(keduanya) = 25 + 20 - 8 = 37. Pegawai yang tidak menyukai keduanya = 40 - 37 = 3.

CARA CEPAT:
Hati-hati jebakan: 25 + 20 = 45 melebihi 40, itulah tanda ada irisan yang dihitung dua kali. Irisan 8 harus dikurangkan sekali. Hasilnya 37 pegawai menyukai minimal satu minuman.', 'medium', 'published', NULL, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (201, 'SIM2-TIU-SPA-FIG-01', 7, 2, NULL, 'Perhatikan rangkaian berikut.
◐   ◓   ◑   ◒   ◐   ◓   ...

Simbol berikutnya adalah ...', 'text', NULL, 'FUNDAMENTAL:
Bagian yang berwarna hitam berpindah searah jarum jam setiap langkah: kiri (◐), atas (◓), kanan (◑), bawah (◒). Pola berulang setiap empat simbol. Setelah ◓ (atas) berikutnya adalah kanan, yaitu ◑.

CARA CEPAT:
Untuk pola yang berulang, hitung panjang siklusnya (4). Tentukan posisi saat ini dalam siklus lalu geser satu langkah. Abaikan opsi yang tidak pernah muncul dalam siklus (●).', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (202, 'SIM2-TIU-SPA-FIG-02', 7, 2, NULL, 'Perhatikan rangkaian berikut.
●   ○○   ●●●   ○○○○   ...

Pola berikutnya adalah ...', 'text', NULL, 'FUNDAMENTAL:
Ada dua pola sekaligus. Jumlah simbol bertambah satu setiap langkah: 1, 2, 3, 4, sehingga berikutnya 5. Warna bergantian terisi dan kosong: ●, ○, ●, ○, sehingga berikutnya terisi (●). Jadi pola berikutnya ●●●●●.

CARA CEPAT:
Pecah soal figural menjadi atribut terpisah: jumlah, warna, posisi, bentuk. Cek tiap atribut satu per satu lalu gabungkan. Opsi yang salah biasanya hanya salah satu atribut.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (203, 'SIM2-TIU-SPA-FIG-03', 7, 2, NULL, 'Perhatikan rangkaian berikut.
↑   ↗   →   ↘   ↓   ...

Simbol berikutnya adalah ...', 'text', NULL, 'FUNDAMENTAL:
Setiap langkah anak panah berputar 45 derajat searah jarum jam: atas, kanan atas, kanan, kanan bawah, bawah. Setelah bawah (↓) berikutnya kiri bawah (↙).

CARA CEPAT:
Hafalkan urutan 8 arah searah jarum jam: ↑ ↗ → ↘ ↓ ↙ ← ↖. Cari posisi simbol terakhir dalam urutan ini lalu geser satu langkah sesuai pola.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (204, 'SIM2-TIU-SPA-FIG-04', 7, 2, NULL, 'Perhatikan rangkaian berikut (tanda ■ menunjukkan posisi kotak terisi).
[■□□□□]   [□□■□□]   [□□□□■]   [□■□□□]   ...

Pola berikutnya adalah ...', 'text', NULL, 'FUNDAMENTAL:
Nomori posisi kotak 1 sampai 5. Posisi kotak terisi berurutan: 1, 3, 5, 2. Setiap langkah bergeser dua posisi ke kanan, dan jika melewati posisi 5 kembali berputar dari posisi 1 (5 + 2 = 7 -> 2). Berikutnya 2 + 2 = 4, yaitu [□□□■□].

CARA CEPAT:
Tulis posisi sebagai angka dan cari selisihnya (+2). Untuk pola melingkar, kurangi dengan banyak posisi (5) jika hasil melebihi batas.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (205, 'SIM2-TIU-SPA-FIG-05', 7, 2, NULL, 'Analogi gambar:
△  :  ▷  =  ▽  :  ...', 'text', NULL, 'FUNDAMENTAL:
Segitiga yang menghadap atas (△) menjadi menghadap kanan (▷), artinya diputar 90 derajat searah jarum jam. Terapkan aturan yang sama pada ▽ (menghadap bawah): diputar 90 derajat searah jarum jam menjadi menghadap kiri, yaitu ◁.

CARA CEPAT:
Tentukan transformasi pada pasangan pertama (rotasi, pencerminan, pengisian warna), lalu terapkan persis ke pasangan kedua. Bedakan rotasi 90 derajat dan pencerminan agar tidak tertukar.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (206, 'SIM2-TIU-SPA-FIG-06', 7, 2, NULL, 'Analogi gambar:
●○○  :  ○○●  =  ■□□□  :  ...', 'text', NULL, 'FUNDAMENTAL:
Pasangan pertama: urutan simbol dibalik dari kiri ke kanan (pencerminan horizontal). ●○○ menjadi ○○●. Terapkan pada ■□□□: dibalik menjadi □□□■.

CARA CEPAT:
Cek posisi simbol yang unik (satu-satunya yang berbeda): di pasangan pertama ● pindah dari paling kiri ke paling kanan, maka pada pasangan kedua ■ pindah dari paling kiri ke paling kanan.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (207, 'SIM2-TIU-SPA-FIG-07', 7, 2, NULL, 'Empat dari lima pasangan simbol berikut memiliki pola yang sama. Pasangan simbol yang berbeda pola adalah ...', 'text', NULL, 'FUNDAMENTAL:
Empat pasangan lain terdiri atas dua anak panah dengan arah yang berlawanan (180 derajat): ↑↓, ←→, ↗↙, ↖↘. Pasangan ↑→ memiliki arah yang saling tegak lurus (90 derajat), sehingga berbeda pola.

CARA CEPAT:
Soal ketidaksamaan: temukan aturan yang berlaku pada mayoritas opsi, lalu cari yang melanggar. Fokus pada relasi dalam pasangan (berlawanan, sejajar, tegak lurus), bukan pada simbol individu.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (208, 'SIM2-TIU-SPA-FIG-08', 7, 2, NULL, 'Empat dari lima pasangan simbol berikut memiliki pola yang sama. Pasangan simbol yang berbeda pola adalah ...', 'text', NULL, 'FUNDAMENTAL:
Empat pasangan lain berpola “bentuk yang sama, yang pertama kosong dan yang kedua terisi”. Pasangan ◇◇ terdiri atas dua bentuk kosong sehingga tidak mengikuti aturan tersebut.

CARA CEPAT:
Periksa atribut warna/isi lebih dahulu karena paling mudah dibandingkan. Jika semua opsi lain berpola kosong-terisi, opsi dengan kosong-kosong atau terisi-terisi adalah jawabannya.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (209, 'SIM2-TIU-SPA-FIG-09', 7, 2, NULL, 'Perhatikan matriks berikut.
Baris 1:  ○   □   △
Baris 2:  □   △   ○
Baris 3:  △   ○   ?

Isi tanda tanya adalah ...', 'text', NULL, 'FUNDAMENTAL:
Setiap bentuk (○, □, △) muncul tepat satu kali pada tiap baris dan tiap kolom (pola kotak Latin). Baris 3 sudah memuat △ dan ○, sehingga bentuk yang kurang adalah □. Cek kolom 3: △, ○, dan □ tepat satu kali masing-masing.

CARA CEPAT:
Pada matriks bentuk, cek dua arah sekaligus: baris dan kolom. Bentuk yang belum muncul pada baris tersebut sekaligus belum muncul pada kolom tersebut adalah jawabannya.', 'medium', 'published', 'Versi simbol teks; ganti dengan gambar jika diperlukan.', '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.questions VALUES (210, 'SIM2-TKP-PP-01', 3, 3, NULL, 'Anda petugas loket perizinan. Seorang pemohon datang membawa berkas lengkap, tetapi sistem pencetakan izin sedang rusak dan baru pulih sekitar dua jam lagi. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pelayanan publik yang baik berorientasi pada kebutuhan warga dan menyelesaikan masalah. Skor 5: menjelaskan, memberi solusi (kontak, pengantaran), dan menindaklanjuti kerusakan. Skor 4: menjelaskan dan meminta menunggu, belum ada tindak lanjut. Skor 3: menunda tanpa kepastian. Skor 2: lepas tanggung jawab. Skor 1: abai sama sekali.

CARA CEPAT:
Pola TKP pelayanan publik: skor tertinggi = empati + solusi konkret + tindak lanjut. Jawaban yang hanya menjelaskan tanpa solusi bernilai menengah; jawaban menolak, menyalahkan unit lain, atau mengabaikan bernilai terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (211, 'SIM2-TKP-PP-02', 3, 3, NULL, 'Seorang ibu membawa balita dan terlihat kelelahan saat mengantre di loket yang panjang. Anda petugas yang sedang bertugas di dekat antrean. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Asas pelayanan publik mencakup kesamaan hak dan perlakuan khusus bagi kelompok rentan (ibu hamil, lansia, balita, penyandang disabilitas). Skor 5 memberikan prioritas sekaligus menjaga hubungan baik dengan pengantre lain. Skor 4 membantu tetapi pasif. Skor 3 netral. Skor 2 menyuruh kembali. Skor 1 mengabaikan.

CARA CEPAT:
Kelompok rentan hampir selalu mendapat prioritas dalam jawaban TKP. Cari opsi yang aktif membantu dan tetap adil kepada pihak lain (meminta pengertian dengan sopan).', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (212, 'SIM2-TKP-PP-03', 3, 3, NULL, 'Seorang warga mengeluh bahwa nomor antrean daringnya tidak terbaca di mesin pemindai loket. Antrean di belakangnya mulai panjang. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Skor 5 memadukan solusi segera untuk warga (verifikasi manual) dan perbaikan sistemik (melaporkan kendala). Skor 4 masih membantu tetapi membuat warga mengulang proses. Skor 3 mengalihkan ke pihak lain. Skor 2 membebankan masalah kepada warga. Skor 1 menyalahkan warga.

CARA CEPAT:
Skor 5 pada TKP layanan selalu mencakup dua hal: menyelesaikan masalah warga SAAT ITU dan mencegah masalah serupa (lapor/perbaiki). Opsi yang menyalahkan warga adalah skor terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (213, 'SIM2-TKP-PP-04', 3, 3, NULL, 'Anda menerima keluhan melalui pesan WhatsApp dinas dari warga di luar jam kerja mengenai layanan yang tertunda. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Respons cepat dan jelas meningkatkan kepercayaan publik, walau penanganan tuntas tetap mengikuti jam kerja. Skor 5: merespons, meminta data, memberi kepastian waktu. Skor 4: menunggu tetapi menindaklanjuti. Skor 3: hanya meneruskan. Skor 2: mengabaikan. Skor 1: memblokir warga.

CARA CEPAT:
Pada TKP layanan, “komunikasi proaktif” (menjawab, memberi estimasi waktu) lebih tinggi nilainya daripada hanya meneruskan atau menunda. Tindakan memutus akses warga adalah yang terburuk.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (214, 'SIM2-TKP-PP-05', 3, 3, NULL, 'Dalam survei kepuasan, warga banyak mengeluhkan ruang tunggu kantor Anda panas dan tidak nyaman. Anda bukan pengelola fasilitas. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Perbaikan layanan dimulai dari data dan usulan yang dapat ditindaklanjuti. Skor 5: inisiatif, berbasis data, melalui jalur yang benar. Skor 4: melapor tanpa usulan. Skor 3: membicarakan tanpa tindak lanjut. Skor 2: pasif menunggu. Skor 1: meremehkan keluhan.

CARA CEPAT:
Hierarki nilai: usulan tertulis berbasis data > lapor lisan > mengobrol > pasif > meremehkan. Jika Anda bukan pihak berwenang, jalur yang benar adalah mengusulkan, bukan memperbaiki sendiri atau diam.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (215, 'SIM2-TKP-PP-06', 3, 3, NULL, 'Seorang warga lanjut usia kesulitan mengisi formulir karena tulisan kecil dan ia tidak membawa kacamata. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Membantu secara aktif sambil tetap menjaga keabsahan data adalah ciri pelayanan prima. Skor 5 membantu penuh, tetapi tanda tangan dan verifikasi tetap oleh warga. Skor 4 membantu sebagian. Skor 3 mengalihkan. Skor 2 menunda. Skor 1 mengisi sendiri tanpa konfirmasi, berisiko data salah.

CARA CEPAT:
Hindari ekstrem: terlalu pasif (menyuruh kembali) maupun melampaui batas (mengisi tanpa konfirmasi). Skor tertinggi biasanya jalan tengah: membantu aktif dan tetap menjaga akurasi dan hak warga.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (216, 'SIM2-TKP-PP-07', 3, 3, NULL, 'Seorang warga menanyakan perkembangan berkasnya yang sudah dua minggu belum selesai, padahal standar layanan menyebut maksimal sepuluh hari kerja. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Standar pelayanan adalah janji kepada publik; bila terlewat, instansi perlu bertanggung jawab. Skor 5 memeriksa, menjelaskan, meminta maaf, memberi kepastian, dan memprioritaskan. Skor 4 memeriksa dan menyampaikan. Skor 3 menjawab umum. Skor 2 menunda. Skor 1 menormalisasi keterlambatan.

CARA CEPAT:
Kata kunci skor tinggi pada TKP keluhan: memeriksa, menjelaskan, meminta maaf, memberi kepastian, memprioritaskan. Opsi yang menormalisasi pelanggaran standar atau menyuruh warga menunggu tanpa kepastian bernilai rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (217, 'SIM2-TKP-PP-08', 3, 3, NULL, 'Seorang pemohon mengaku buru-buru dan menawarkan “uang rokok” agar berkasnya didahulukan. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menerima atau meminta imbalan di luar ketentuan adalah gratifikasi atau pungutan liar. Skor 5 menolak dengan edukasi, memberi alternatif resmi, dan melapor bila perlu. Skor 4 menolak tegas dengan penjelasan. Skor 3 menolak tanpa penjelasan. Skor 2 menerima sebagian. Skor 1 menerima.

CARA CEPAT:
Pada tawaran uang, pilihan paling aman: tolak tegas + edukasi + alternatif resmi/lapor. Opsi apa pun yang menerima, sekecil apa pun, nilainya paling rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (218, 'SIM2-TKP-PP-09', 3, 3, NULL, 'Anda diminta menyusun pengumuman layanan baru. Sebagian warga di wilayah Anda belum memiliki akses internet. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pelayanan publik harus inklusif dan menjangkau seluruh warga. Skor 5: kanal beragam, termasuk jalur nondigital, dengan bahasa mudah dipahami. Skor 4: beberapa kanal. Skor 3: digital saja. Skor 2: terbatas pada kelompok tertentu. Skor 1: menunda sehingga layanan tidak diketahui warga.

CARA CEPAT:
Pola inklusivitas: semakin luas dan beragam jangkauan kanal informasi, semakin tinggi skor. Hindari opsi yang menyempitkan penerima informasi atau menunda tanpa alasan kuat.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (219, 'SIM2-TKP-PP-10', 3, 3, NULL, 'Seorang warga penyandang disabilitas netra datang sendirian ke kantor Anda untuk mengurus dokumen. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Prinsip aksesibilitas menuntut pelayanan yang ramah disabilitas tanpa merendahkan. Skor 5: proaktif mengantar, menjelaskan, membacakan, dan memastikan pemahaman. Skor 4: membantu sebatas arahan. Skor 3: menyuruh membawa pendamping. Skor 2: pasif menunggu. Skor 1: mengarahkan ke layanan yang bisa tidak ramah disabilitas.

CARA CEPAT:
Soal disabilitas: pilih opsi yang proaktif dan menghormati kemandirian (mengantar, menjelaskan, memastikan paham). Opsi yang menyuruh pulang, menunggu diminta, atau memaksa jalur lain bernilai rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (220, 'SIM2-TKP-PP-11', 3, 3, NULL, 'Atasan Anda memberi target penyelesaian layanan lebih cepat, tetapi tim sering menerima berkas yang belum lengkap sehingga proses tertunda. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Akar masalah adalah ketidakjelasan informasi persyaratan. Skor 5 menyelesaikan akar masalah secara sistemik. Skor 4 memperbaiki pemeriksaan tetapi tidak mencegah masalah. Skor 3 menolak tanpa penjelasan. Skor 2 menyalahkan warga. Skor 1 melanggar prosedur demi target.

CARA CEPAT:
Pilih tindakan yang menyelesaikan akar masalah (informasi jelas, pencegahan), bukan sekadar gejala. Mengorbankan prosedur demi target adalah jawaban terburuk.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (221, 'SIM2-TKP-PP-12', 3, 3, NULL, 'Seorang warga memberi hadiah makanan kecil sebagai ucapan terima kasih setelah Anda membantu mengurus dokumennya sesuai prosedur. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pemberian kepada penyelenggara negara yang berkaitan dengan jabatan berpotensi gratifikasi, apa pun nilainya. Skor 5 menolak dengan santun dan melapor bila tidak dapat ditolak. Skor 4 menolak. Skor 3 dan 2 menerima dengan alasan keliru. Skor 1 memanfaatkan jabatan untuk meminta.

CARA CEPAT:
Aturan gratifikasi: tolak, jika tidak bisa tolak maka laporkan. Alasan “nilainya kecil” atau “dibagikan ke rekan” tidak menghapus kewajiban pelaporan.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (222, 'SIM2-TKP-JK-01', 3, 3, NULL, 'Rekan dari unit lain berjanji mengirim data pada Senin, tetapi hingga Rabu belum ada kabar, sementara laporan Anda jatuh tempo Kamis. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Jejaring kerja yang baik membangun komunikasi langsung, kolaboratif, dan antisipatif. Skor 5 komunikasi aktif, memahami kendala, dan menyiapkan rencana B. Skor 4 menghubungi tetapi tanpa solusi. Skor 3 langsung mengeskalasi. Skor 2 pasif. Skor 1 mengabaikan data sehingga laporan tidak akurat.

CARA CEPAT:
Urutan wajar: komunikasi langsung dahulu, baru eskalasi bila perlu. Skor tertinggi umumnya yang paling kolaboratif dan menyiapkan rencana cadangan.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (223, 'SIM2-TKP-JK-02', 3, 3, NULL, 'Dua rekan satu tim berselisih tentang cara kerja dan keduanya mulai tidak saling menyapa, sehingga pekerjaan terhambat. Anda bukan atasan mereka. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menjadi penengah dengan netral membantu menjaga kerja sama tim. Skor 5 memfasilitasi dialog dan melibatkan atasan sebagai langkah lanjut. Skor 4 sebatas menasihati satu pihak. Skor 3 langsung mengeskalasi. Skor 2 abai. Skor 1 memperburuk situasi dengan gosip.

CARA CEPAT:
Pada konflik antarrekan, pilih opsi netral dan konstruktif (mediasi, dialog), bukan memihak, abai, atau menyebarkan.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (224, 'SIM2-TKP-JK-03', 3, 3, NULL, 'Anda baru bergabung sebagai tim proyek lintas instansi dan belum mengenal siapa pun. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Jejaring kerja dibangun dengan inisiatif membangun hubungan dan memahami peran. Skor 5 proaktif memperkenalkan diri, mempelajari peran, dan menyumbangkan keahlian. Skor 4 memperkenalkan diri saja. Skor 3 pasif. Skor 2 hanya jalur vertikal. Skor 1 menutup diri.

CARA CEPAT:
Kata kunci skor tinggi: inisiatif, kolaborasi, berbagi keahlian, memahami peran. Skor terendah biasanya menutup diri atau bekerja sendiri.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (225, 'SIM2-TKP-JK-04', 3, 3, NULL, 'Mitra dari lembaga swasta meminta data internal instansi Anda untuk kepentingan proyek bersama, tetapi sebagian data bersifat rahasia. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kerja sama dengan pihak eksternal harus tetap menjaga kerahasiaan dan prosedur. Skor 5: transparan soal batas, melalui jalur resmi, dan tetap membantu. Skor 4: membagikan yang aman tanpa komunikasi jelas. Skor 3: mencari informasi informal. Skor 2: menolak total. Skor 1: membocorkan data rahasia.

CARA CEPAT:
Cari keseimbangan: tetap kolaboratif dan tetap patuh aturan. Menolak total (terlalu kaku) dan membuka total (melanggar aturan) sama-sama bernilai rendah, dengan membuka total yang terburuk.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (226, 'SIM2-TKP-JK-05', 3, 3, NULL, 'Dalam rapat lintas unit, usulan Anda ditolak mayoritas peserta. Anda yakin usulan tersebut lebih efisien. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kerja sama tim membutuhkan sikap menghargai keputusan bersama sekaligus tetap konstruktif. Skor 5 menerima, belajar dari masukan, dan memperbaiki usulan. Skor 4 menerima dan melaksanakan. Skor 3 mencari jalan pintas ke atasan. Skor 2 melanggar keputusan. Skor 1 menarik diri.

CARA CEPAT:
Pola: patuh pada keputusan kolektif + terus berkontribusi secara konstruktif. Opsi yang menyabotase keputusan atau menarik diri bernilai paling rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (227, 'SIM2-TKP-JK-06', 3, 3, NULL, 'Anda menjadi koordinator kegiatan dan seorang anggota tim sering terlambat menyerahkan tugas. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kepemimpinan koordinatif menyelesaikan masalah kinerja secara personal dan suportif sebelum mengeskalasi. Skor 5 dialog personal dan solusi. Skor 4 mengingatkan secara umum. Skor 3 mengambil alih tanpa komunikasi. Skor 2 langsung mengeskalasi. Skor 1 abai.

CARA CEPAT:
Urutan penanganan masalah rekan: bicara langsung -> dukung dengan solusi -> sepakati tenggat -> baru eskalasi. Opsi yang melewati tahap bicara langsung bernilai lebih rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (228, 'SIM2-TKP-JK-07', 3, 3, NULL, 'Anda diminta bekerja sama dengan komunitas warga untuk sosialisasi program, tetapi sebagian tokoh komunitas awalnya skeptis terhadap program tersebut. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Membangun kepercayaan dengan pemangku kepentingan membutuhkan mendengar, menjelaskan, dan melibatkan. Skor 5 mencakup ketiganya. Skor 4 menjelaskan saja. Skor 3 memakai tekanan pihak berwenang. Skor 2 mengabaikan. Skor 1 menghindar.

CARA CEPAT:
Pada soal pemangku kepentingan yang skeptis, urutan nilai: mendengar + melibatkan > menjelaskan > menekan > mengabaikan > menghindar.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (229, 'SIM2-TKP-JK-08', 3, 3, NULL, 'Rekan Anda meminta Anda menggantikan perannya dalam rapat penting karena ia berhalangan mendadak, padahal Anda belum menguasai materinya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Saling mendukung dalam tim penting, selama dilakukan dengan persiapan yang memadai. Skor 5 bersedia membantu dan mempersiapkan diri dengan baik. Skor 4 bersedia tetapi persiapan kurang. Skor 3 menolak tetapi memberi alternatif. Skor 2 menolak tanpa solusi. Skor 1 tidak bertanggung jawab karena ingkar janji.

CARA CEPAT:
Prioritas TKP: bersedia membantu + bertanggung jawab. Menolak dengan alternatif lebih baik daripada menolak mentah-mentah; ingkar setelah menyanggupi adalah yang terburuk.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (230, 'SIM2-TKP-JK-09', 3, 3, NULL, 'Anda mewakili instansi dalam forum koordinasi dan seorang peserta dari instansi lain menyampaikan kritik tajam terhadap kinerja instansi Anda. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Sikap profesional di forum antarinstansi: tenang, terbuka pada kritik, meluruskan fakta, dan menindaklanjuti. Skor 5 mencakup semuanya. Skor 4 mencatat tanpa menanggapi. Skor 3 defensif. Skor 2 membungkam. Skor 1 menyerang balik.

CARA CEPAT:
Menghadapi kritik: dengarkan, terima, klarifikasi dengan data, tindak lanjuti. Opsi defensif atau menyerang balik berada di bagian bawah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (231, 'SIM2-TKP-SB-01', 3, 3, NULL, 'Anda ditugaskan di daerah yang adat dan bahasanya berbeda dari daerah asal Anda. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kepekaan sosial budaya adalah kemampuan menghargai dan beradaptasi dengan perbedaan. Skor 5 aktif belajar dan berbaur. Skor 4 menyesuaikan seperlunya. Skor 3 pasif. Skor 2 kaku. Skor 1 merendahkan.

CARA CEPAT:
Kata kunci skor tinggi: mempelajari, berbaur, menghargai, menyesuaikan. Skor terendah biasanya sikap mengeluh atau merendahkan budaya lain.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (232, 'SIM2-TKP-SB-02', 3, 3, NULL, 'Rapat kantor dijadwalkan pada jam ibadah salah satu rekan Anda yang berbeda agama. Anda adalah panitia. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Toleransi beragama berarti memfasilitasi pelaksanaan ibadah. Skor 5 mengubah jadwal dan mengomunikasikannya. Skor 4 meminta penyesuaian dari rekan, kurang tepat tetapi masih komunikatif. Skor 3 membiarkan. Skor 2 menyuruh menyusul. Skor 1 menolak tanpa kompromi.

CARA CEPAT:
Pada soal ibadah, pilih opsi yang menghormati dan memfasilitasi (mengubah jadwal) daripada membebankan penyesuaian kepada pihak yang beribadah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (233, 'SIM2-TKP-SB-03', 3, 3, NULL, 'Seorang rekan baru yang berasal dari daerah lain tampak canggung dan selalu makan siang sendirian. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Inklusivitas di tempat kerja berarti proaktif merangkul anggota baru. Skor 5 mengajak dan menghubungkan dengan lingkaran sosial. Skor 4 mengajak sesekali. Skor 3 menunggu. Skor 2 abai. Skor 1 membicarakan di belakang.

CARA CEPAT:
Kata kunci: merangkul, memperkenalkan, mengajak. Opsi yang bergosip bernilai terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (234, 'SIM2-TKP-SB-10', 3, 3, NULL, 'Di lingkungan kantor, sebagian rekan memakai bahasa daerah saat berbincang santai sehingga Anda yang berasal dari daerah lain merasa tidak diikutsertakan. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Bahasa daerah adalah kekayaan budaya yang dilindungi; kesalahpahaman dapat diatasi dengan komunikasi terbuka. Skor 5: ingin terlibat, bertanya, dan belajar. Skor 4: meminta bahasa Indonesia secara sopan, wajar tetapi kurang apresiatif. Skor 3: menghindar. Skor 2: melarang. Skor 1: menuduh tanpa bukti.

CARA CEPAT:
Respons terbaik terhadap perbedaan budaya adalah rasa ingin tahu dan belajar, bukan melarang atau menuduh.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (235, 'SIM2-TKP-SB-04', 3, 3, NULL, 'Tetangga Anda memiliki tradisi ritual khas yang belum Anda pahami dan sebagian warga mencibirnya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Toleransi budaya bukan hanya tidak mencibir, tetapi juga aktif membangun saling pengertian. Skor 5 menghormati, belajar, dan mengingatkan dengan santun. Skor 4 menghormati secara pasif. Skor 3 netral. Skor 2 ikut-ikutan. Skor 1 mempermasalahkan tradisi tanpa dasar.

CARA CEPAT:
Hierarki toleransi: aktif memahami dan menengahi > menghormati pasif > netral > ikut arus > menyalahkan pihak yang berbeda.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (236, 'SIM2-TKP-SB-05', 3, 3, NULL, 'Seorang rekan membagikan meme bernuansa SARA di grup kantor dan beberapa rekan tertawa. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Konten SARA berpotensi memecah belah dan melanggar etika ASN. Skor 5 menegur secara tepat dan menyiapkan eskalasi. Skor 4 menegur di grup (efektif tetapi kurang bijak karena mempermalukan). Skor 3 pasif. Skor 2 mendukung. Skor 1 menyebarluaskan.

CARA CEPAT:
Menegur secara pribadi (menjaga martabat pelaku) lalu eskalasi bila berulang biasanya skor tertinggi; pasif atau ikut menyebarkan selalu di bawah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (237, 'SIM2-TKP-SB-06', 3, 3, NULL, 'Kantor Anda mengadakan acara bersama pada hari raya keagamaan yang dirayakan sebagian kecil pegawai. Sebagian besar pegawai tidak merayakannya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menghargai kelompok minoritas dalam perayaan keagamaan adalah wujud toleransi. Skor 5 aktif mendukung dan membantu. Skor 4 menghargai. Skor 3 abai. Skor 2 memaksa. Skor 1 menyindir.

CARA CEPAT:
Pada soal minoritas, nilai tertinggi diberikan kepada tindakan yang melindungi dan membantu hak kelompok minoritas, bukan hanya mengikuti suara mayoritas.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (238, 'SIM2-TKP-SB-07', 3, 3, NULL, 'Warga di lingkungan Anda berselisih karena perbedaan tata cara perayaan hari besar. Anda dipercaya warga sebagai penengah. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menjadi penengah menuntut netralitas dan musyawarah. Skor 5 memfasilitasi dialog dengan tokoh. Skor 4 mendengar lalu memutuskan sendiri (kurang partisipatif). Skor 3 condong pada mayoritas. Skor 2 menyerahkan tanpa upaya. Skor 1 menghindar.

CARA CEPAT:
Dalam penyelesaian konflik sosial: musyawarah dan melibatkan tokoh > keputusan sepihak > berpihak pada mayoritas > melempar masalah > menghindar.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (239, 'SIM2-TKP-SB-08', 3, 3, NULL, 'Anda memimpin tim yang anggotanya berasal dari beragam suku dan agama. Dalam penugasan, Anda perlu menentukan penanggung jawab kegiatan. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Prinsip meritokrasi dan keadilan dalam manajemen ASN. Skor 5 menggabungkan kompetensi dan keadilan kesempatan. Skor 4 kompetensi saja. Skor 3 kedekatan pribadi. Skor 2 kesamaan suku. Skor 1 pertimbangan mayoritas yang diskriminatif.

CARA CEPAT:
Dasar penilaian jabatan: kompetensi dan kinerja, bukan suku, agama, kedekatan, atau jumlah. Tambahan nilai bila mempertimbangkan pemerataan kesempatan.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (240, 'SIM2-TKP-SB-09', 3, 3, NULL, 'Seorang rekan sering menggunakan istilah yang merendahkan terhadap penyandang disabilitas sebagai candaan. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menghargai martabat penyandang disabilitas sejalan dengan prinsip kemanusiaan. Skor 5 menegur, mengedukasi, dan menyiapkan eskalasi. Skor 4 menegur. Skor 3 menasihati sekilas. Skor 2 mendukung perilaku. Skor 1 menghindar tanpa menyelesaikan masalah.

CARA CEPAT:
Skor 5 pada tindakan koreksi: tegur santun + edukasi + eskalasi bila berulang. Sikap diam, ikut-ikutan, atau menghindar bernilai rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (241, 'SIM2-TKP-TIK-01', 3, 3, NULL, 'Instansi Anda meluncurkan sistem persuratan digital baru. Sebagian rekan senior enggan memakainya dan tetap mengirim surat manual. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Adaptasi teknologi dipercepat oleh pendampingan dan komunikasi manfaat, bukan paksaan. Skor 5 proaktif membantu dan menunjukkan nilai guna. Skor 4 membantu secara pasif. Skor 3 menyerahkan kepada kebijakan atasan. Skor 2 membiarkan. Skor 1 merendahkan.

CARA CEPAT:
Pada soal resistensi terhadap teknologi, pilih opsi yang membantu, mendampingi, dan menunjukkan manfaat. Opsi mengejek atau membiarkan paling rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (242, 'SIM2-TKP-TIK-02', 3, 3, NULL, 'Anda menerima email yang meminta Anda mengklik tautan untuk “memperbarui akun dinas” dengan alamat pengirim yang tampak janggal. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Email tersebut ciri phishing. Skor 5 menghindari, melaporkan, dan melindungi rekan lain. Skor 4 menghindari tanpa melapor. Skor 3 berinteraksi dengan pengirim yang tidak dikenal. Skor 2 mengklik tautan. Skor 1 menyebarkan email berbahaya ke banyak orang.

CARA CEPAT:
Aturan keamanan siber: jangan klik, jangan balas, laporkan, dan edukasi. Menyebarkan tautan mencurigakan, meski niatnya waspada, bernilai paling rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (243, 'SIM2-TKP-TIK-03', 3, 3, NULL, 'Anda perlu mengirim data kependudukan sejumlah warga kepada unit lain dan tersedia dua cara: aplikasi pesan pribadi yang cepat, atau sistem resmi instansi yang prosesnya lebih lama. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Data pribadi warga harus dilindungi sesuai UU Pelindungan Data Pribadi dan kebijakan instansi. Skor 5 memakai sistem resmi dan mengelola ekspektasi unit penerima. Skor 4 memakai sistem resmi. Skor 3 memakai saluran tidak resmi dengan pengamanan parsial. Skor 2 mengutamakan kecepatan. Skor 1 menyimpan data di ruang pribadi tanpa kendali.

CARA CEPAT:
Prinsip TIK pada data sensitif: saluran resmi lebih utama daripada kecepatan. Opsi dengan penyimpanan atau aplikasi pribadi bernilai rendah; semakin tidak terkendali, semakin rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (244, 'SIM2-TKP-TIK-04', 3, 3, NULL, 'Anda menemukan satu berita yang menyebar luas di media sosial tentang kebijakan instansi Anda, tetapi isinya tidak sesuai dengan kebijakan sebenarnya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
ASN berperan menjaga ruang digital yang sehat dan menangkal hoaks. Skor 5 memverifikasi dan melapor agar instansi mengklarifikasi secara resmi. Skor 4 mengoreksi sendiri tanpa jalur resmi. Skor 3 pasif. Skor 2 dan 1 turut menyebarkan informasi yang tidak benar.

CARA CEPAT:
Alur menangani hoaks: verifikasi -> laporkan ke humas/kanal resmi -> jangan menyebarkan. Opsi yang ikut membagikan selalu rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (245, 'SIM2-TKP-TIK-05', 3, 3, NULL, 'Instansi Anda mengizinkan penggunaan alat bantu kecerdasan buatan untuk menyusun draf dokumen. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pemanfaatan AI harus bertanggung jawab: melindungi data, memverifikasi hasil, dan tetap akuntabel. Skor 5 mencakup ketiganya. Skor 4 memanfaatkan dengan verifikasi terbatas. Skor 3 pasif. Skor 2 menerima tanpa verifikasi. Skor 1 membahayakan kerahasiaan data.

CARA CEPAT:
Ingat tiga syarat AI di pemerintahan: jaga kerahasiaan data, verifikasi keluaran, bertanggung jawab. Opsi yang menyerahkan data rahasia ke alat eksternal adalah yang terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (246, 'SIM2-TKP-TIK-06', 3, 3, NULL, 'Aplikasi layanan publik di instansi Anda sering lambat saat jam sibuk, dan warga mengeluh. Anda bukan tim pengembang. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Peran semua pegawai adalah memberi data dan solusi, bukan hanya mengeluh. Skor 5 mengumpulkan data, melapor, memberi solusi sementara, dan membantu warga. Skor 4 meneruskan keluhan. Skor 3 menenangkan warga tanpa tindakan. Skor 2 mengalihkan warga tanpa memperbaiki. Skor 1 menyalahkan.

CARA CEPAT:
Pola nilai: data + laporan + solusi sementara > sekadar meneruskan > menenangkan > mengalihkan > menyalahkan.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (247, 'SIM2-TKP-TIK-07', 3, 3, NULL, 'Anda mengikuti rapat daring dan seorang peserta lansia kesulitan menyalakan mikrofon dan kamera. Rapat sudah dimulai. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Inklusi digital berarti membantu pengguna yang kurang familier tanpa mengorbankan kelancaran kegiatan. Skor 5 membantu tanpa mengganggu seluruh peserta. Skor 4 mengalihkan kepada panitia. Skor 3 memberi solusi alternatif seadanya. Skor 2 abai. Skor 1 menghentikan rapat secara berlebihan.

CARA CEPAT:
Cari solusi yang membantu individu dan tetap menjaga kepentingan banyak peserta (tidak menghentikan rapat, tidak mengabaikan).', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (248, 'SIM2-TKP-TIK-08', 3, 3, NULL, 'Rekan Anda meminjam laptop dinas Anda dan meminta Anda memberitahu kata sandinya karena mendesak. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kata sandi dan perangkat dinas bersifat pribadi dan bertanggung jawab pada pemiliknya. Skor 5 menolak berbagi, memberi alternatif aman, dan tetap membantu. Skor 4 menolak. Skor 3 berbagi lalu mengubah, mengandung risiko. Skor 2 berbagi karena percaya. Skor 1 menyimpan kata sandi di tempat terbuka.

CARA CEPAT:
Kredensial tidak dibagikan. Skor 5 adalah menolak + memberi solusi aman. Opsi yang menyimpan kata sandi di tempat terbuka lebih buruk daripada sekadar membaginya.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (249, 'SIM2-TKP-PRO-01', 3, 3, NULL, 'Atasan memberi Anda tugas baru yang membutuhkan keterampilan analisis data yang belum Anda kuasai, dengan tenggat dua minggu. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Profesionalisme mencakup kemauan belajar, bertanggung jawab, dan komunikasi progres. Skor 5 belajar, meminta bimbingan, bertahap, dan melapor. Skor 4 belajar mandiri. Skor 3 mengerjakan seadanya. Skor 2 menghindar. Skor 1 menolak.

CARA CEPAT:
Respons terbaik terhadap tugas baru: belajar + bertanya + lapor kemajuan. Menolak atau melimpahkan ke orang lain adalah skor rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (250, 'SIM2-TKP-PRO-02', 3, 3, NULL, 'Setelah laporan Anda dikirim, Anda menyadari ada angka yang salah dan atasan akan memakainya dalam rapat besok pagi. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Akuntabilitas berarti mengakui kesalahan, memperbaikinya segera, dan mencegah pengulangan. Skor 5 mencakup ketiganya. Skor 4 memperbaiki tanpa transparansi. Skor 3 menunda. Skor 2 menutupi. Skor 1 menyalahkan pihak lain.

CARA CEPAT:
Pola kesalahan kerja: akui cepat -> perbaiki -> cegah. Menutupi atau menyalahkan pihak lain selalu berada di bawah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (251, 'SIM2-TKP-PRO-03', 3, 3, NULL, 'Atasan Anda meminta agar pengadaan alat kantor diberikan kepada rekanan tertentu tanpa melalui prosedur yang seharusnya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Kepatuhan pada hukum lebih tinggi daripada perintah atasan yang melanggar. Skor 5 menolak, menawarkan solusi sesuai aturan, dan siap melapor. Skor 4 menolak dengan penjelasan. Skor 3 mengalihkan. Skor 2 patuh pada pelanggaran. Skor 1 ikut mengambil keuntungan.

CARA CEPAT:
Jika perintah atasan melanggar aturan: tolak sopan + beri jalan sesuai aturan + lapor bila dipaksa. Mengikuti demi menghindari konflik tidak pernah bernilai tinggi.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (252, 'SIM2-TKP-PRO-04', 3, 3, NULL, 'Tugas Anda telah selesai lebih awal, sementara rekan satu unit tampak kewalahan menyelesaikan laporan tahunan. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Profesionalisme mencakup kolaborasi dan kepedulian terhadap target tim. Skor 5 menawarkan bantuan dengan koordinasi yang baik. Skor 4 menawarkan bantuan. Skor 3 menunggu. Skor 2 sibuk dengan hal lain yang tidak penting. Skor 1 tidak peduli.

CARA CEPAT:
Kalimat kunci: “menawarkan bantuan + berkoordinasi”. Menunggu diminta lebih rendah daripada inisiatif menawarkan.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (253, 'SIM2-TKP-PRO-05', 3, 3, NULL, 'Atasan mengkritik hasil kerja Anda secara tajam dalam rapat tim. Anda merasa kritik tersebut sebagian tidak tepat. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menyikapi kritik membutuhkan ketenangan dan komunikasi yang tepat. Skor 5 mendengarkan, berterima kasih, dan mengklarifikasi di waktu yang tepat. Skor 4 menerima dan memperbaiki. Skor 3 membela diri di depan umum. Skor 2 memendam. Skor 1 menggosipkan atasan.

CARA CEPAT:
Kritik di depan umum: tenang, terima, lalu klarifikasi secara pribadi. Reaksi emosional atau bergosip bernilai rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (254, 'SIM2-TKP-PRO-06', 3, 3, NULL, 'Instansi membuka pelatihan peningkatan kompetensi yang sebagian sesinya berlangsung di akhir pekan. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pengembangan kompetensi adalah bagian dari profesionalisme ASN (nilai Kompeten pada BerAKHLAK). Skor 5 mengikuti penuh dan menularkan ilmu. Skor 4 mengikuti penuh. Skor 3 mengikuti sebagian. Skor 2 menunda. Skor 1 menolak karena kenyamanan.

CARA CEPAT:
Peningkatan kompetensi + berbagi pengetahuan adalah kombinasi skor tertinggi. Alasan kenyamanan pribadi adalah skor terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (255, 'SIM2-TKP-PRO-07', 3, 3, NULL, 'Pagi ini Anda memiliki dua tugas penting yang tenggatnya sama: laporan untuk pimpinan dan jawaban atas permohonan informasi warga yang batas waktunya hari ini. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Manajemen prioritas melibatkan perencanaan, komunikasi, dan pendelegasian. Skor 5 sistematis dan kolaboratif. Skor 4 memprioritaskan berdasarkan kemudahan. Skor 3 multitasking tanpa rencana. Skor 2 mengabaikan hak warga. Skor 1 pasif.

CARA CEPAT:
Pada dua tugas mendesak: prioritaskan dengan kriteria jelas + komunikasikan + minta bantuan jika perlu. Hindari opsi yang menunda atau mengorbankan hak warga.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (256, 'SIM2-TKP-PRO-08', 3, 3, NULL, 'Anda tidak sengaja merusak peralatan kantor yang digunakan bersama dan tidak ada yang mengetahuinya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Integritas dan akuntabilitas diuji ketika tidak ada yang melihat. Skor 5 jujur, transparan, dan bertanggung jawab. Skor 4 melapor. Skor 3 memperbaiki diam-diam. Skor 2 menyembunyikan. Skor 1 menuduh orang lain.

CARA CEPAT:
Kejujuran menjadi pembeda: melapor > menutupi > menuduh orang lain. Menuduh pihak lain adalah skor paling rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (257, 'SIM2-TKP-PRO-09', 3, 3, NULL, 'Anda mendapat tawaran bekerja paruh waktu di perusahaan swasta pada akhir pekan, dan salah satu klien perusahaan itu adalah rekanan instansi Anda. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Benturan kepentingan dan rangkap jabatan diatur dalam kode etik ASN. Skor 5 mengantisipasi benturan kepentingan dan berkonsultasi/menolak. Skor 4 menolak dengan alasan umum. Skor 3 menerima dengan pembatasan sepihak. Skor 2 menyembunyikan. Skor 1 menyalahgunakan informasi jabatan.

CARA CEPAT:
Soal benturan kepentingan: hindari, atau transparan dan konsultasikan. Menyembunyikan dan memanfaatkan informasi jabatan adalah skor terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (258, 'SIM2-TKP-PRO-10', 3, 3, NULL, 'Anda dipercaya menangani dokumen kebijakan yang belum diumumkan, lalu seorang teman bertanya isinya karena ingin menyiapkan bisnis. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Menjaga rahasia jabatan adalah kewajiban ASN. Skor 5 menolak dengan penjelasan dan alternatif resmi. Skor 4 menolak. Skor 3 memberi petunjuk, tetap berisiko. Skor 2 membocorkan karena kedekatan. Skor 1 memperjualbelikan informasi.

CARA CEPAT:
Rahasia jabatan tidak boleh bocor kepada siapa pun, termasuk teman dekat. Semakin besar motif pribadi, semakin rendah skor.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (259, 'SIM2-TKP-AR-01', 3, 3, NULL, 'Anda menemukan rekan sekantor sering membagikan ujaran kebencian terhadap kelompok tertentu di media sosial pribadinya dan menyebut dirinya ASN. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
ASN wajib menjaga etika bermedia sosial dan tidak menyebarkan ujaran kebencian. Skor 5 mengingatkan dan melapor bila perlu. Skor 4 mengingatkan. Skor 3 mempermalukan di grup kantor, tidak tepat prosedur. Skor 2 abai. Skor 1 mendukung ujaran kebencian.

CARA CEPAT:
Urutan tindakan: tegur pribadi -> lapor bila berlanjut. Mempermalukan di publik tidak ideal; mendukung ujaran kebencian adalah yang terburuk.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (260, 'SIM2-TKP-AR-02', 3, 3, NULL, 'Seorang teman mengajak Anda mengikuti pengajian tertutup yang materinya menyebut pemerintah sebagai thaghut dan mengajak menolak Pancasila. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Paham radikal yang menolak dasar negara bertentangan dengan kewajiban ASN. Skor 5 menolak, edukasi, dan melaporkan. Skor 4 menolak dan menjauh. Skor 3 mencari tahu sendiri, berisiko. Skor 2 menolak tanpa sikap jelas. Skor 1 ikut serta.

CARA CEPAT:
Pada ajakan radikal: tolak tegas + jelaskan sikap + lapor. Ikut demi pertemanan adalah skor terendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (261, 'SIM2-TKP-AR-03', 3, 3, NULL, 'Dalam rapat kantor, dua rekan berdebat panas tentang isu politik dan salah satunya mulai menghina pendukung kelompok lain. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
ASN wajib netral dan menjaga kerukunan di lingkungan kerja. Skor 5 menengahi dengan menekankan netralitas dan menghormati perbedaan. Skor 4 menenangkan suasana. Skor 3 mengeluarkan peserta tanpa solusi. Skor 2 abai. Skor 1 memperkeruh.

CARA CEPAT:
Mediasi yang menekankan nilai (netralitas, saling menghormati) lebih tinggi daripada sekadar meredam atau mengeluarkan orang.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (262, 'SIM2-TKP-AR-04', 3, 3, NULL, 'Anda menemukan stiker dan selebaran yang menyerukan kebencian terhadap suatu kelompok agama di dekat tempat tinggal Anda. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Ujaran kebencian di ruang publik dapat memicu konflik sosial. Skor 5 mendokumentasikan dan melapor ke pihak berwenang. Skor 4 melapor ke pengurus lingkungan. Skor 3 menyebarkan di media sosial, berpotensi memperluas konten kebencian. Skor 2 abai. Skor 1 ikut menyebarkan.

CARA CEPAT:
Jangan memperluas penyebaran konten kebencian, bahkan dengan niat memperingatkan. Dokumentasi + lapor ke pihak berwenang adalah langkah paling tepat.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (263, 'SIM2-TKP-AR-05', 3, 3, NULL, 'Seorang kerabat dekat mengajak Anda bergabung dalam kelompok yang menganggap hanya golongannya yang benar dan mengancam golongan lain. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Penolakan terhadap paham intoleran harus tegas, tetapi pendekatan dialog menjaga hubungan keluarga dan dapat menyadarkan. Skor 5 tegas, dialogis, dan melibatkan pihak yang tepat. Skor 4 tegas tetapi menjauh. Skor 3 ambigu. Skor 2 berkompromi. Skor 1 bergabung.

CARA CEPAT:
Skor tertinggi: tegas menolak + membuka dialog + melibatkan pihak yang tepat. Menghindari tanpa menyatakan sikap atau bergabung karena sungkan adalah skor rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (264, 'SIM2-TKP-AR-06', 3, 3, NULL, 'Seorang kolega berkeyakinan minoritas diejek oleh beberapa pegawai karena cara berpakaiannya. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Melindungi kelompok minoritas dari perundungan adalah bagian dari sikap anti-intoleransi. Skor 5 menegur, mendampingi, dan siap melapor. Skor 4 menegur. Skor 3 mendampingi saja. Skor 2 menyuruh korban mengalah. Skor 1 ikut menjadi pelaku.

CARA CEPAT:
Kombinasi tindakan (tegur + dukung korban + lapor) memperoleh skor tertinggi. Meminta korban mengalah menyalahkan korban dan bernilai rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.questions VALUES (265, 'SIM2-TKP-AR-07', 3, 3, NULL, 'Anda diminta menjadi narasumber dalam sosialisasi bahaya radikalisme kepada pemuda di desa. Tindakan Anda adalah ...', 'text', NULL, 'FUNDAMENTAL:
Pencegahan radikalisme efektif melalui edukasi yang persuasif dan melibatkan tokoh setempat. Skor 5 persiapan matang dan partisipatif. Skor 4 persiapan baik. Skor 3 persiapan minim. Skor 2 mengalihkan tugas. Skor 1 menolak.

CARA CEPAT:
Peran edukasi: persiapan baik + libatkan tokoh + dialog. Menolak tugas edukasi bernilai paling rendah.', 'medium', 'published', NULL, '2026-12-12 08:27:21', '2026-12-12 08:27:21');


ALTER TABLE public.questions ENABLE TRIGGER ALL;

--
-- Data for Name: question_options; Type: TABLE DATA; Schema: public; Owner: postgres
--

ALTER TABLE public.question_options DISABLE TRIGGER ALL;

INSERT INTO public.question_options VALUES (1, 1, 'A', 'Ketuhanan Yang Maha Esa', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (2, 1, 'B', 'Kemanusiaan yang adil dan beradab', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (3, 1, 'C', 'Persatuan Indonesia', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (4, 1, 'D', 'Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (5, 1, 'E', 'Keadilan sosial bagi seluruh rakyat Indonesia', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (6, 2, 'A', 'Piagam Jakarta tanggal 22 Juni 1945', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (7, 2, 'B', 'Pidato Ir. Soekarno tanggal 1 Juni 1945', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (8, 2, 'C', 'Pasal 1 ayat (1) UUD NRI Tahun 1945', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (9, 2, 'D', 'Pembukaan UUD NRI Tahun 1945 alinea keempat', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (10, 2, 'E', 'Penjelasan Pasal 36 UUD NRI Tahun 1945', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (11, 3, 'A', 'Nilai dasarnya dapat diganti mengikuti pergantian pemerintah', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (12, 3, 'B', 'Penafsirannya boleh ditentukan sepihak oleh kelompok tertentu', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (13, 3, 'C', 'Nilai dasarnya tetap, sedangkan penjabarannya dapat berkembang sesuai tantangan zaman', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (14, 3, 'D', 'Menolak seluruh pengaruh budaya asing', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (15, 3, 'E', 'Hanya mengikat penyelenggara negara', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (16, 4, 'A', 'keputusan Presiden', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (17, 4, 'B', 'Undang-Undang Dasar', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (18, 4, 'C', 'ketetapan Dewan Perwakilan Rakyat', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (19, 4, 'D', 'kebijakan kepala daerah', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (20, 4, 'E', 'putusan Mahkamah Agung', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (21, 5, 'A', 'tiga', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (22, 5, 'B', 'dua', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (23, 5, 'C', 'empat', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (24, 5, 'D', 'lima', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (25, 5, 'E', 'satu', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (26, 6, 'A', 'Mahkamah Agung', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (27, 6, 'B', 'Komisi Yudisial', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (28, 6, 'C', 'Dewan Perwakilan Rakyat', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (29, 6, 'D', 'Mahkamah Konstitusi', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (30, 6, 'E', 'Dewan Perwakilan Daerah', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (31, 7, 'A', 'republik', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (32, 7, 'B', 'federasi', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (33, 7, 'C', 'kerajaan konstitusional', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (34, 7, 'D', 'persemakmuran', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (35, 7, 'E', 'serikat', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (36, 8, 'A', 'peningkatan kualitas pelayanan publik', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (37, 8, 'B', 'pemisahan daerah dari wilayah NKRI', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (38, 8, 'C', 'pelimpahan sebagian kewenangan ke daerah', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (39, 8, 'D', 'partisipasi masyarakat dalam pembangunan', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (40, 8, 'E', 'pemerataan hasil pembangunan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (41, 9, 'A', 'Negarakertagama', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (42, 9, 'B', 'Pararaton', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (43, 9, 'C', 'Arjunawiwaha', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (44, 9, 'D', 'Sutasoma', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (45, 9, 'E', 'Bharatayuddha', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (46, 10, 'A', 'awal kebangkitan nasional', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (47, 10, 'B', 'proklamasi kemerdekaan', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (48, 10, 'C', 'persatuan pemuda Indonesia', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (49, 10, 'D', 'penyusunan dasar negara', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (50, 10, 'E', 'pembentukan angkatan bersenjata', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (51, 11, 'A', 'Lapangan Ikada', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (52, 11, 'B', 'Rengasdengklok', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (53, 11, 'C', 'Gedung Agung Yogyakarta', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (54, 11, 'D', 'Jalan Pegangsaan Timur 56 Jakarta', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (55, 11, 'E', 'Gedung Volksraad', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (56, 12, 'A', 'membeli barang hanya karena bermerek luar negeri', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (57, 12, 'B', 'menolak seluruh bentuk kerja sama internasional', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (58, 12, 'C', 'menggunakan produk dalam negeri yang berkualitas dan mendukung UMKM', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (59, 12, 'D', 'menimbun barang agar harga naik', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (60, 12, 'E', 'memindahkan seluruh modal usaha ke luar negeri', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (61, 13, 'A', 'menerima semua budaya asing tanpa seleksi', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (62, 13, 'B', 'menutup diri dari seluruh pengaruh luar', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (63, 13, 'C', 'meninggalkan budaya daerah yang dianggap kuno', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (64, 13, 'D', 'hanya mengikuti tren dari luar negeri', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (65, 13, 'E', 'menyeleksi pengaruh asing, mengambil yang positif, dan tetap melestarikan budaya sendiri', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (66, 14, 'A', 'Hari Kebangkitan Nasional', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (67, 14, 'B', 'Hari Sumpah Pemuda', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (68, 14, 'C', 'Hari Kesaktian Pancasila', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (69, 14, 'D', 'Hari Pahlawan', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (70, 14, 'E', 'Hari Bela Negara', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (71, 15, 'A', 'taat aturan hanya ketika diawasi atasan', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (72, 15, 'B', 'perkataan, sikap, dan tindakannya konsisten sesuai nilai kejujuran dan aturan', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (73, 15, 'C', 'selalu menuruti perintah atasan tanpa pertimbangan', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (74, 15, 'D', 'mengutamakan kepentingan kelompoknya', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (75, 15, 'E', 'menyembunyikan kesalahan demi nama baik instansi', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (76, 16, 'A', 'menerima karena hanya tanda terima kasih', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (77, 16, 'B', 'menerima dan menyimpannya sampai lelang selesai', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (78, 16, 'C', 'menolak dan melaporkannya sesuai ketentuan gratifikasi', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (79, 16, 'D', 'membagikannya kepada rekan satu tim', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (80, 16, 'E', 'menerima asalkan tidak memengaruhi keputusan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (81, 17, 'A', 'Badan Pemeriksa Keuangan', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (82, 17, 'B', 'Ombudsman Republik Indonesia', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (83, 17, 'C', 'Komisi Pemberantasan Korupsi', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (84, 17, 'D', 'Badan Pengawasan Keuangan dan Pembangunan', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (85, 17, 'E', 'Komisi Nasional Hak Asasi Manusia', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (86, 18, 'A', 'pegawai berbeda pendapat dengan atasan', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (87, 18, 'B', 'kepentingan pribadi atau keluarga memengaruhi pelaksanaan tugas dan jabatan', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (88, 18, 'C', 'dua unit kerja berbagi ruang rapat', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (89, 18, 'D', 'pegawai menerima gaji sesuai ketentuan', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (90, 18, 'E', 'pegawai mengikuti pelatihan di luar kantor', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (91, 19, 'A', 'menaikkan angka capaian agar target terlihat tercapai', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (92, 19, 'B', 'menghilangkan bagian yang tidak tercapai dari laporan', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (93, 19, 'C', 'menyalahkan unit lain dalam laporan', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (94, 19, 'D', 'melaporkan capaian apa adanya disertai penyebab dan rencana perbaikan', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (95, 19, 'E', 'menunda pelaporan sampai kinerja membaik', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (96, 20, 'A', '27 ayat (3)', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (97, 20, 'B', '28A', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (98, 20, 'C', '29 ayat (1)', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (99, 20, 'D', '31 ayat (1)', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (100, 20, 'E', '33 ayat (1)', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (101, 21, 'A', 'mengikuti latihan perang setiap bulan', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (102, 21, 'B', 'menolak seluruh perubahan kebijakan', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (103, 21, 'C', 'melaksanakan tugas pelayanan dengan jujur, disiplin, dan profesional', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (104, 21, 'D', 'menghindari kerja sama dengan masyarakat', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (105, 21, 'E', 'mengangkat senjata saat terjadi konflik antarwarga', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (106, 22, 'A', 'Perjanjian Linggarjati', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (107, 22, 'B', 'Konferensi Meja Bundar', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (108, 22, 'C', 'Serangan Umum 1 Maret', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (109, 22, 'D', 'Agresi Militer Belanda II dan pembentukan Pemerintah Darurat Republik Indonesia', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (110, 22, 'E', 'Peristiwa Rengasdengklok', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (111, 23, 'A', 'penyebaran hoaks dan ujaran kebencian di media sosial', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (112, 23, 'B', 'bertambahnya jumlah pengguna internet', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (113, 23, 'C', 'pengembangan layanan pemerintah berbasis aplikasi', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (114, 23, 'D', 'meningkatnya literasi digital warga', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (115, 23, 'E', 'kerja sama teknologi antarnegara', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (116, 24, 'A', 'pertahanan hanya menjadi tugas TNI', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (117, 24, 'B', 'melibatkan seluruh warga negara, wilayah, dan sumber daya nasional secara terpadu', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (118, 24, 'C', 'bertumpu pada bantuan negara sahabat', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (119, 24, 'D', 'hanya dilakukan di wilayah perbatasan', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (120, 24, 'E', 'hanya aktif ketika perang berlangsung', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (121, 25, 'A', 'aktifitas, analisa, apotik', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (122, 25, 'B', 'aktivitas, analisis, apotek', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (123, 25, 'C', 'aktifitas, analisis, apotik', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (124, 25, 'D', 'aktivitas, analisa, apotek', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (125, 25, 'E', 'aktifitas, analisis, apotek', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (126, 26, 'A', 'Para peserta-peserta rapat telah hadir di ruangan.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (127, 26, 'B', 'Banyak para peserta rapat telah hadir.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (128, 26, 'C', 'Para peserta rapat telah hadir di ruangan.', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (129, 26, 'D', 'Peserta-peserta para rapat telah hadir.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (130, 26, 'E', 'Para hadirin-hadirin peserta rapat telah datang.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (131, 27, 'A', 'Buku itu di letakkan diatas meja.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (132, 27, 'B', 'Buku itu diletakkan di atas meja.', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (133, 27, 'C', 'Buku itu di letakkan di atas meja.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (134, 27, 'D', 'Buku itu diletakkan diatas meja.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (135, 27, 'E', 'Buku itu diletakan di atas meja.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (136, 28, 'A', 'Layanan daring selalu lebih murah daripada layanan tatap muka.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (137, 28, 'B', 'Warga enggan memakai aplikasi layanan publik.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (138, 28, 'C', 'Digitalisasi layanan publik perlu didukung jaringan yang merata dan literasi digital agar bermanfaat.', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (139, 28, 'D', 'Biaya perjalanan warga adalah masalah utama pelayanan publik.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (140, 28, 'E', 'Pembangunan aplikasi sebaiknya dihentikan sementara.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (141, 29, 'A', 'pemulihan setelah bencana', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (142, 29, 'B', 'peringatan dini kepada warga', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (143, 29, 'C', 'upaya mengurangi risiko dan dampak bencana', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (144, 29, 'D', 'penetapan status darurat', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (145, 29, 'E', 'pengumpulan bantuan logistik', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (146, 30, 'A', 'Karena hujan deras, pertandingan ditunda.', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (147, 30, 'B', 'Karena hujan deras pertandingan, ditunda.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (148, 30, 'C', 'Karena, hujan deras pertandingan ditunda.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (149, 30, 'D', 'Karena hujan, deras pertandingan ditunda.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (150, 30, 'E', 'Karena hujan deras pertandingan ditunda,.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (151, 31, 'A', 'Semua perempuan mengikuti pelatihan.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (152, 31, 'B', 'Tidak ada perempuan yang mengikuti pelatihan.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (153, 31, 'C', 'Sebagian perempuan mengikuti pelatihan.', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (154, 31, 'D', 'Semua yang mengikuti pelatihan adalah perempuan.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (155, 31, 'E', 'Semua pegawai tidak mengikuti pelatihan.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (156, 32, 'A', 'Hujan deras.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (157, 32, 'B', 'Mungkin hujan deras.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (158, 32, 'C', 'Jalan akan kering besok.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (159, 32, 'D', 'Tidak hujan deras.', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (160, 32, 'E', 'Tidak dapat disimpulkan.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (161, 33, 'A', 'Dokumen X adalah dokumen rahasia.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (162, 33, 'B', 'Mungkin dokumen X rahasia.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (163, 33, 'C', 'Lemari A kosong.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (164, 33, 'D', 'Semua dokumen di lemari A adalah dokumen rahasia.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (165, 33, 'E', 'Dokumen X bukan dokumen rahasia.', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (166, 34, 'A', 'Semua peserta pelatihan boleh mengakses ruang server.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (167, 34, 'B', 'Sebagian peserta pelatihan tidak boleh mengakses ruang server.', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (168, 34, 'C', 'Semua peserta pelatihan tidak boleh mengakses ruang server.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (169, 34, 'D', 'Tidak ada peserta pelatihan yang berstatus magang.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (170, 34, 'E', 'Sebagian pegawai magang boleh mengakses ruang server.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (171, 35, 'A', 'Loket keliling kemungkinan dapat mengurangi waktu tunggu pengurusan dokumen di kelurahan lain yang kondisinya serupa.', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (172, 35, 'B', 'Semua layanan keliling pasti menurunkan waktu tunggu di mana pun.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (173, 35, 'C', 'Waktu tunggu turun semata karena petugas menjadi lebih rajin.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (174, 35, 'D', 'Loket keliling tidak berguna di tingkat kecamatan.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (175, 35, 'E', 'Waktu tunggu tidak berkaitan dengan keberadaan loket.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (176, 36, 'A', 'Toko C pasti ramai sepanjang tahun.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (177, 36, 'B', 'Toko C tidak mungkin ramai pada awal semester.', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (178, 36, 'C', 'Toko C pasti lebih ramai daripada Toko A dan Toko B.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (179, 36, 'D', 'Toko C kemungkinan ramai pada awal semester.', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (180, 36, 'E', 'Toko A dan Toko B ramai karena harganya murah.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (181, 37, 'A', 'Semua warga kecamatan itu puas dengan layanan akta kelahiran.', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (182, 37, 'B', 'Sebagian besar warga kecamatan itu kemungkinan puas dengan layanan akta kelahiran.', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (183, 37, 'C', 'Hanya 18 warga di seluruh kecamatan yang tidak puas.', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (184, 37, 'D', 'Seluruh kecamatan di kota itu pasti puas.', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (185, 37, 'E', 'Layanan akta kelahiran tidak perlu dievaluasi.', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (186, 38, 'A', 'Ari', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (187, 38, 'B', 'Bima', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (188, 38, 'C', 'Cici', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (189, 38, 'D', 'Dian', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (190, 38, 'E', 'Eko', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (191, 39, 'A', 'Senin', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (192, 39, 'B', 'Selasa', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (193, 39, 'C', 'Rabu', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (194, 39, 'D', 'Kamis', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (195, 39, 'E', 'Tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (196, 40, 'A', 'Tim A saja', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (197, 40, 'B', 'Tim B saja', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (198, 40, 'C', 'Tim A dan Tim B', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (199, 40, 'D', 'Tim C saja', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (200, 40, 'E', 'Ketiga tim', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (201, 41, 'A', '360', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (202, 41, 'B', '400', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (203, 41, 'C', '420', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (204, 41, 'D', '440', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (205, 41, 'E', '380', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (206, 42, 'A', '17', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (207, 42, 'B', '18', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (208, 42, 'C', '20', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (209, 42, 'D', '19', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (210, 42, 'E', '21', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (211, 43, 'A', '1,5', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (212, 43, 'B', '2,5', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (213, 43, 'C', '2', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (214, 43, 'D', '3', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (215, 43, 'E', '3,5', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (216, 44, 'A', '6', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (217, 44, 'B', '8', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (218, 44, 'C', '9', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (219, 44, 'D', '10', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (220, 44, 'E', '7', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (221, 45, 'A', '17', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (222, 45, 'B', '19', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (223, 45, 'C', '21', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (224, 45, 'D', '23', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (225, 45, 'E', '40', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (226, 46, 'A', '95', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (227, 46, 'B', '111', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (228, 46, 'C', '125', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (229, 46, 'D', '127', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (230, 46, 'E', '129', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (231, 47, 'A', '22', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (232, 47, 'B', '24', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (233, 47, 'C', '25', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (234, 47, 'D', '26', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (235, 47, 'E', '23', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (236, 48, 'A', '36', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (237, 48, 'B', '40', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (238, 48, 'C', '38', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (239, 48, 'D', '42', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (240, 48, 'E', '45', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (241, 49, 'A', '54', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (242, 49, 'B', '56', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (243, 49, 'C', '58', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (244, 49, 'D', '60', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (245, 49, 'E', '52', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (246, 50, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (247, 50, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (248, 50, 'C', 'P = Q', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (249, 50, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (250, 50, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (251, 51, 'A', 'P > Q', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (252, 51, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (253, 51, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (254, 51, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (255, 51, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (256, 52, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (257, 52, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (258, 52, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (259, 52, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (260, 52, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (261, 53, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (262, 53, 'B', 'P < Q', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (263, 53, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (264, 53, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (265, 53, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (266, 54, 'A', '270', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (267, 54, 'B', '280', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (268, 54, 'C', '296', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (269, 54, 'D', '288', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (270, 54, 'E', '300', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (271, 55, 'A', '3', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (272, 55, 'B', '4', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (273, 55, 'C', '5', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (274, 55, 'D', '6', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (275, 55, 'E', '9', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (276, 56, 'A', '8', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (277, 56, 'B', '9', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (278, 56, 'C', '11', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (279, 56, 'D', '12', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (280, 56, 'E', '10', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (281, 57, 'A', 'Rp215.000', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (282, 57, 'B', 'Rp225.000', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (283, 57, 'C', 'Rp220.000', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (284, 57, 'D', 'Rp230.000', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (285, 57, 'E', 'Rp240.000', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (286, 58, 'A', 'Rp200.000', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (287, 58, 'B', 'Rp250.000', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (288, 58, 'C', 'Rp350.000', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (289, 58, 'D', 'Rp300.000', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (290, 58, 'E', 'Rp400.000', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (291, 59, 'A', '↑', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (292, 59, 'B', '→', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (293, 59, 'C', '↓', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (294, 59, 'D', '←', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (295, 59, 'E', '↗', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (296, 60, 'A', '○●●●●', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (297, 60, 'B', '○●●●●●', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (298, 60, 'C', '○○●●●●●', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (299, 60, 'D', '●●●●●', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (300, 60, 'E', '○●●●●●●', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (301, 61, 'A', '■', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (302, 61, 'B', '●', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (303, 61, 'C', '□', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (304, 61, 'D', '◇', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (305, 61, 'E', '▲', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (306, 62, 'A', '↑', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (307, 62, 'B', '↓', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (308, 62, 'C', '→', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (309, 62, 'D', '↗', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (310, 62, 'E', '←', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (311, 63, 'A', '▲', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (312, 63, 'B', '▲▲', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (313, 63, 'C', '▲▲▲▲', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (314, 63, 'D', '■■■', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (315, 63, 'E', '▲▲▲', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (316, 64, 'A', '↑', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (317, 64, 'B', '→', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (318, 64, 'C', '↓', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (319, 64, 'D', '←', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (320, 64, 'E', '○', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (321, 65, 'A', '□□□□', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (322, 65, 'B', '■■■', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (323, 65, 'C', '■■■■■', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (324, 65, 'D', '■■■■', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (325, 65, 'E', '□□□', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (326, 66, 'A', 'Membalas dengan nada tinggi agar pemohon memahami aturan', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (327, 66, 'B', 'Menjelaskan kekurangan berkas dan memberikan daftar dokumen tertulis, lalu mempersilakan kembali setelah lengkap', NULL, 4, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (328, 66, 'C', 'Menjelaskan dengan tenang kekurangannya, membantu menunjukkan cara dan tempat melengkapi berkas, serta menginformasikan alternatif pengurusan daring', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (329, 66, 'D', 'Meminta pemohon menemui atasan tanpa penjelasan', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (330, 66, 'E', 'Menjelaskan aturan secara singkat lalu mempersilakan pemohon pulang', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (331, 67, 'A', 'Mengabaikan karena sedang sibuk', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (332, 67, 'B', 'Meminta lansia mengambil nomor antrean dan menunggu seperti pemohon lain', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (333, 67, 'C', 'Meminta anggota keluarga mewakili lansia tersebut', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (334, 67, 'D', 'Mengarahkan lansia ke loket prioritas bila tersedia', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (335, 67, 'E', 'Mendahulukan lansia dan menjelaskan alasannya dengan sopan kepada pemohon lain', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (336, 68, 'A', 'Menyuruh warga bersabar tanpa penjelasan', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (337, 68, 'B', 'Menginformasikan gangguan, mencatat data warga untuk diproses begitu sistem pulih, dan memberi perkiraan waktu', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (338, 68, 'C', 'Mengatakan bahwa itu urusan tim IT', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (339, 68, 'D', 'Menyarankan warga kembali besok', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (340, 68, 'E', 'Melayani secara manual sesuai prosedur darurat bila tersedia', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (341, 69, 'A', 'Menghapus komentar tersebut', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (342, 69, 'B', 'Membiarkan karena informasinya tidak tepat', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (343, 69, 'C', 'Meneruskan ke unit terkait agar diberi tanggapan resmi', NULL, 4, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (344, 69, 'D', 'Menyampaikan kepada atasan saja', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (345, 69, 'E', 'Merespons dengan sopan, mengklarifikasi informasi dengan data, dan mengajak warga menyampaikan detail lewat kanal resmi', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (346, 70, 'A', 'Menolak karena sudah mendekati jam pulang', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (347, 70, 'B', 'Meminta warga kembali besok', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (348, 70, 'C', 'Melayani sebagian dan menjadwalkan sisanya besok', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (349, 70, 'D', 'Melayani sampai tuntas dan melaporkan kepada atasan bahwa pelayanan melewati jam kerja', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (350, 70, 'E', 'Meminta rekan yang masih bertugas untuk melayani', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (351, 71, 'A', 'Mengubah prosedur sendiri agar lebih sederhana', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (352, 71, 'B', 'Mengeluh kepada warga bahwa prosedur memang merepotkan', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (353, 71, 'C', 'Mengusulkan penyederhanaan secara tertulis kepada atasan disertai contoh format', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (354, 71, 'D', 'Tetap menjalankan prosedur sambil membantu warga mengisi formulir', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (355, 71, 'E', 'Menyampaikan secara lisan kepada rekan kerja', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (356, 72, 'A', 'Menyebutkan nama unit dan lokasinya', NULL, 4, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (357, 72, 'B', 'Menjelaskan unit yang berwenang, lokasinya, dan mengantarkan atau menghubungkan warga ke unit tersebut', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (358, 72, 'C', 'Mengatakan itu bukan wewenang Anda tanpa petunjuk lain', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (359, 72, 'D', 'Menjawab seadanya berdasarkan perkiraan', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (360, 72, 'E', 'Meminta warga mencari tahu sendiri', NULL, 1, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (361, 73, 'A', 'Menerima uang itu dan memberi tahu atasan', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (362, 73, 'B', 'Menerima karena pemohon memaksa', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (363, 73, 'C', 'Menolak dengan sopan, menjelaskan alur dan waktu pemrosesan normal, serta melaporkan bila pemohon memaksa', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (364, 73, 'D', 'Menolak tanpa penjelasan', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (365, 73, 'E', 'Menolak dan meminta pemohon mengantre', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (366, 74, 'A', 'Menganalisis penyebab bersama tim dan mengusulkan perbaikan alur dengan target waktu layanan', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (367, 74, 'B', 'Meminta rekan bekerja lebih cepat', NULL, 3, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (368, 74, 'C', 'Menunggu arahan atasan', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (369, 74, 'D', 'Menganggap responden tidak memahami beban kerja', NULL, 1, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (370, 74, 'E', 'Mencatat keluhan dan menyampaikannya dalam rapat evaluasi', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (371, 75, 'A', 'Berbicara lebih keras dan lambat', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (372, 75, 'B', 'Meminta warga menuliskan sendiri semua keperluannya tanpa dibantu', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (373, 75, 'C', 'Meminta pendampingan dari keluarga', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (374, 75, 'D', 'Berkomunikasi dengan tulisan atau isyarat sederhana, memastikan informasi dipahami, dan menyiapkan pendamping bahasa isyarat untuk layanan berikutnya', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (375, 75, 'E', 'Meminta rekan yang lebih terbiasa untuk menangani', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (376, 76, 'A', 'Mengerjakan dengan data seadanya', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (377, 76, 'B', 'Menunda proyek sampai data diterima', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (378, 76, 'C', 'Menghubungi unit tersebut, menjelaskan kebutuhan dan tenggat, menawarkan bantuan format data, dan berkoordinasi lewat atasan bila tetap macet', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (379, 76, 'D', 'Mengirim pengingat tertulis secara berkala', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (445, 89, 'E', 'Ikut sebentar lalu pulang', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (380, 76, 'E', 'Langsung melapor kepada atasan tanpa menghubungi unit tersebut', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (381, 77, 'A', 'Mengusulkan pemungutan suara saat itu juga', NULL, 3, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (382, 77, 'B', 'Mendukung pihak yang lebih berpengaruh', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (383, 77, 'C', 'Diam menunggu pimpinan rapat', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (384, 77, 'D', 'Merangkum poin kesamaan dan menawarkan opsi kompromi berdasarkan tujuan bersama', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (385, 77, 'E', 'Mengusulkan rapat lanjutan dengan data pendukung', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (386, 78, 'A', 'Fokus pada pekerjaan sendiri', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (387, 78, 'B', 'Berinisiatif berkenalan, memetakan tugas tiap orang, dan menawarkan bantuan', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (388, 78, 'C', 'Menunggu diperkenalkan oleh atasan', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (389, 78, 'D', 'Meminta rekan senior menjelaskan prosedur dan menjalin komunikasi rutin', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (390, 78, 'E', 'Bergaul hanya dengan kelompok yang paling akrab', NULL, 1, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (391, 79, 'A', 'Mengganti vendor tanpa pembahasan', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (392, 79, 'B', 'Menyalahkan vendor di forum rapat', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (393, 79, 'C', 'Melapor kepada atasan lalu menunggu keputusan', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (394, 79, 'D', 'Mengirim pengingat resmi melalui surat', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (395, 79, 'E', 'Menghubungi vendor, memahami kendala, menyusun jadwal baru bersama, dan menginformasikannya kepada tim', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (396, 80, 'A', 'Membantu dengan syarat imbalan', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (397, 80, 'B', 'Menolak karena bukan tugas Anda', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (398, 80, 'C', 'Membantu tanpa memberi tahu atasan', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (399, 80, 'D', 'Membantu sejauh kapasitas setelah memastikan tugas sendiri aman dan menginformasikan atasan', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (400, 80, 'E', 'Menyarankan permintaan resmi lewat atasan sambil memberi informasi awal', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (401, 81, 'A', 'Membiarkan sampai ada yang mengalah', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (402, 81, 'B', 'Mengambil tugas lebih banyak agar cepat selesai', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (403, 81, 'C', 'Menyerahkan pembagian sepenuhnya kepada atasan', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (404, 81, 'D', 'Mengusulkan rotasi tugas yang adil', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (405, 81, 'E', 'Mengajak diskusi, memetakan beban kerja, membagi sesuai kompetensi, dan memastikan semua sepakat', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (406, 82, 'A', 'Menyampaikan kebijakan lalu langsung pulang', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (407, 82, 'B', 'Menghindari pertanyaan yang sulit', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (408, 82, 'C', 'Meminta atasan saja yang hadir', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (409, 82, 'D', 'Menyiapkan data, mendengarkan masukan, mencatat tindak lanjut, dan mengomunikasikan hasilnya setelah forum', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (410, 82, 'E', 'Menyiapkan data dan menjawab pertanyaan peserta', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (411, 83, 'A', 'Menertawakan salah pahamnya', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (412, 83, 'B', 'Mengabaikan', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (413, 83, 'C', 'Meminta rekan itu belajar memahami budaya setempat', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (414, 83, 'D', 'Menjelaskan dengan ramah dan menyesuaikan candaan agar nyaman bagi semua', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (415, 83, 'E', 'Menjelaskan lalu menghindari bercanda di depan rekan itu', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (416, 84, 'A', 'Memaksa semua rekan tetap hadir', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (417, 84, 'B', 'Mengabaikan keberatan rekan', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (418, 84, 'C', 'Mengusulkan penjadwalan ulang agar semua dapat hadir', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (419, 84, 'D', 'Tetap dijadwalkan, yang berkenan silakan ikut', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (420, 84, 'E', 'Menanyakan lebih dahulu kepada seluruh rekan jadwal yang memungkinkan', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (421, 85, 'A', 'Menirukan logatnya', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (422, 85, 'B', 'Menyimak, mengklarifikasi dengan sopan, dan mencatat poin pentingnya', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (423, 85, 'C', 'Meminta rekan lain menerjemahkan', NULL, 4, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (424, 85, 'D', 'Meminta rekan itu memakai bahasa baku dengan tegas', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (425, 85, 'E', 'Mengabaikan pendapatnya', NULL, 2, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (426, 86, 'A', 'Mengkritik acara itu sebagai tidak perlu', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (427, 86, 'B', 'Menghindar dengan alasan sibuk', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (428, 86, 'C', 'Datang, menghormati, dan bertanya dengan santun tentang maknanya', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (429, 86, 'D', 'Hanya memberikan ucapan', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (430, 86, 'E', 'Datang sebentar sebagai bentuk penghormatan', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (431, 87, 'A', 'Ikut tertawa', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (432, 87, 'B', 'Mengingatkan pengirim dengan sopan secara pribadi, lalu mengajak seluruh anggota grup menjaga etika bila perlu', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (433, 87, 'C', 'Meninggalkan grup', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (434, 87, 'D', 'Mengingatkan pengirim secara pribadi', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (435, 87, 'E', 'Mendiamkannya', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (436, 88, 'A', 'Meminta rekan itu keluar dari tim lapangan', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (437, 88, 'B', 'Membiarkan tanpa menyesuaikan apa pun', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (438, 88, 'C', 'Mengusulkan agar selalu ditugaskan di kantor', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (439, 88, 'D', 'Menanyakan kebutuhannya, lalu membantu', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (440, 88, 'E', 'Menyesuaikan rencana kegiatan agar dapat diikuti dan melibatkan sesuai perannya', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (441, 89, 'A', 'Menyindir bahwa kegiatan itu membuang waktu', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (442, 89, 'B', 'Tidak ikut', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (443, 89, 'C', 'Ikut kerja bakti lalu berolahraga sesudahnya', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (444, 89, 'D', 'Menitipkan sumbangan', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (446, 90, 'A', 'Menolak karena lebih suka cara lama', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (447, 90, 'B', 'Tetap presensi manual', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (448, 90, 'C', 'Menunggu rekan yang mahir', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (449, 90, 'D', 'Mempelajari panduan, mencoba langsung, lalu membantu rekan yang kesulitan', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (450, 90, 'E', 'Mengikuti pelatihan dan bertanya jika bingung', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (451, 91, 'A', 'Meneruskan agar orang lain waspada', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (452, 91, 'B', 'Meneruskan dengan catatan belum tentu benar', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (453, 91, 'C', 'Menanyakan kepada rekan', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (454, 91, 'D', 'Memeriksa ke sumber resmi lalu menyimpannya sendiri', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (455, 91, 'E', 'Memeriksa ke sumber resmi, tidak menyebarkan bila belum terbukti, dan mengingatkan pengirim', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (456, 92, 'A', 'Mengirim lewat aplikasi pesan pribadi', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (457, 92, 'B', 'Mengirim lalu menghapus pesan', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (458, 92, 'C', 'Menolak, mengusulkan kanal resmi yang aman, dan menjelaskan risikonya', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (459, 92, 'D', 'Mengirim setelah menyamarkan sebagian data', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (460, 92, 'E', 'Meminta persetujuan atasan terlebih dahulu', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (461, 93, 'A', 'Memberikan lalu mengganti kata sandi setelahnya', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (462, 93, 'B', 'Memberikan dengan syarat hanya dipakai sekali', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (463, 93, 'C', 'Menyelesaikan tugas itu sendiri dari jarak jauh', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (464, 93, 'D', 'Menyarankan rekan meminta akses resmi lewat atasan', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (465, 93, 'E', 'Tidak memberikan dan mengajukan pendelegasian akses resmi kepada atasan atau unit TI', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (466, 94, 'A', 'Menghindarinya sepenuhnya', NULL, 3, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (467, 94, 'B', 'Menggunakannya tanpa memeriksa hasilnya', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (468, 94, 'C', 'Memasukkan data internal rahasia agar hasil lebih akurat', NULL, 1, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (469, 94, 'D', 'Menggunakannya untuk draf lalu memeriksa sekilas', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (470, 94, 'E', 'Menggunakannya sebagai alat bantu, memverifikasi fakta, menjaga kerahasiaan data, dan bertanggung jawab atas hasil akhir', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (471, 95, 'A', 'Mengeluh di media sosial', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (472, 95, 'B', 'Menyarankan pengguna mencoba lagi nanti', NULL, 3, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (473, 95, 'C', 'Mendokumentasikan error, melaporkannya ke tim TI beserta langkah kejadiannya, dan memberi solusi sementara', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (474, 95, 'D', 'Mengabaikan karena bukan tugas Anda', NULL, 1, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (475, 95, 'E', 'Melaporkan ke tim TI tanpa rincian', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (476, 96, 'A', 'Membatalkan peserta yang kesulitan', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (477, 96, 'B', 'Membiarkan peserta menyesuaikan diri sendiri', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (478, 96, 'C', 'Menyarankan hadir secara luring bila tersedia', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (479, 96, 'D', 'Menyediakan panduan singkat, sesi uji coba sebelum acara, dan pendamping teknis', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (480, 96, 'E', 'Mengirim tautan beserta panduan', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (481, 97, 'A', 'Mengerjakan seadanya', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (482, 97, 'B', 'Meminta tugas diberikan kepada rekan lain', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (483, 97, 'C', 'Meminta perpanjangan tenggat langsung', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (484, 97, 'D', 'Mempelajari sendiri sampai selesai', NULL, 4, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (485, 97, 'E', 'Mempelajari materi, bertanya kepada yang ahli, menyusun jadwal kerja, dan melaporkan perkembangan', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (486, 98, 'A', 'Memberi tahu atasan dan meminta arahan perbaikan', NULL, 4, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (487, 98, 'B', 'Menunggu sampai ada yang menyadari', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (488, 98, 'C', 'Segera memberi tahu atasan, memperbaiki laporan, dan memperketat validasi data berikutnya', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (489, 98, 'D', 'Menyalahkan sumber data', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (490, 98, 'E', 'Memperbaiki lalu mengirim ulang tanpa menjelaskan', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (491, 99, 'A', 'Menyampaikan dengan sopan dasar aturan yang berlaku dan menawarkan alternatif yang sesuai', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (492, 99, 'B', 'Melaksanakan karena itu perintah atasan', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (493, 99, 'C', 'Menolak dengan keras di depan rekan', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (494, 99, 'D', 'Melaksanakan sambil mencatat', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (495, 99, 'E', 'Meminta petunjuk tertulis terlebih dahulu', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (496, 100, 'A', 'Menghabiskan waktu di media sosial', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (497, 100, 'B', 'Memulai tugas berikutnya tanpa berkoordinasi', NULL, 3, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (498, 100, 'C', 'Menawarkan bantuan kepada rekan', NULL, 4, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (499, 100, 'D', 'Beristirahat sampai ada tugas baru', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (500, 100, 'E', 'Menawarkan bantuan dan meminta arahan atasan soal prioritas', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (501, 101, 'A', 'Mendengarkan, meminta contoh perbaikan, lalu merevisi dan menindaklanjuti', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (502, 101, 'B', 'Membahasnya dengan rekan untuk mencari dukungan', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (503, 101, 'C', 'Merasa tidak dihargai dan menunda revisi', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (504, 101, 'D', 'Menjelaskan alasan Anda lalu merevisi', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (505, 101, 'E', 'Mendengarkan lalu merevisi', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (506, 102, 'A', 'Mendaftar dan mengikuti pelatihan', NULL, 4, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (507, 102, 'B', 'Menolak karena sebagian di luar jam kerja', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (508, 102, 'C', 'Mendaftar jika ada kompensasi', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (509, 102, 'D', 'Mendaftar, mengatur ulang tugas agar tidak terbengkalai, dan membagikan ilmunya kepada tim', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (510, 102, 'E', 'Menyerahkan kepada rekan yang lebih berminat', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (511, 103, 'A', 'Mengerjakan yang paling mudah lebih dahulu', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (512, 103, 'B', 'Mengerjakan salah satu dan mengabaikan yang lain', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (513, 103, 'C', 'Mengerjakan keduanya sekaligus', NULL, 3, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (514, 103, 'D', 'Memetakan prioritas, mengomunikasikan kepada atasan, lalu mengerjakan sesuai urutan', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (515, 103, 'E', 'Meminta rekan membantu mengerjakan salah satu tugas', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (516, 104, 'A', 'Membiarkan tanpa melapor', NULL, 2, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (517, 104, 'B', 'Menyalahkan kondisi barang yang sudah tua', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (518, 104, 'C', 'Melapor segera, bertanggung jawab memperbaiki atau menggantinya, dan mencegah terulang', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (519, 104, 'D', 'Memperbaiki sendiri secara diam-diam', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (520, 104, 'E', 'Melapor lalu menunggu keputusan', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (521, 105, 'A', 'Mengingatkan secara pribadi dengan santun, mengajak berdiskusi berdasarkan fakta, dan melapor melalui jalur resmi bila berlanjut', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (522, 105, 'B', 'Mengabaikan karena bukan urusan Anda', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (523, 105, 'C', 'Mengingatkan secara pribadi', NULL, 4, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (524, 105, 'D', 'Menyindir di grup', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (525, 105, 'E', 'Melaporkan langsung tanpa mengingatkan terlebih dahulu', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (526, 106, 'A', 'Hadir dan ikut menyebarkan materinya', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (527, 106, 'B', 'Hadir sekali untuk menilai lalu pergi', NULL, 3, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (528, 106, 'C', 'Menolak undangan dengan sopan', NULL, 4, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (529, 106, 'D', 'Hadir karena sungkan', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (530, 106, 'E', 'Tidak hadir, menjelaskan alasan dengan baik, dan melaporkan kepada pihak berwenang jika ada ajakan kekerasan', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (531, 107, 'A', 'Ikut berdebat dengan emosi', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (532, 107, 'B', 'Meninggalkan ruangan', NULL, 2, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (533, 107, 'C', 'Menenangkan suasana, mengajak berpegang pada fakta, dan saling menghormati perbedaan pendapat', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (534, 107, 'D', 'Mengalihkan topik pembicaraan', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (535, 107, 'E', 'Mengusulkan diskusi dilanjutkan dengan moderator', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (536, 108, 'A', 'Membiarkan karena bukan urusan Anda', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (537, 108, 'B', 'Memotret sebagai bukti lalu melapor kepada pengurus RT', NULL, 4, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (538, 108, 'C', 'Melapor kepada pengurus RT dan aparat, serta mengajak warga menjaga kerukunan', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (539, 108, 'D', 'Mengunggah ke media sosial dengan komentar menyudutkan', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (540, 108, 'E', 'Memberi tahu pengurus RT secara lisan', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (541, 109, 'A', 'Ikut agar hubungan keluarga tidak rusak', NULL, 1, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (542, 109, 'B', 'Menolak dan menjelaskan konsekuensi hukumnya', NULL, 4, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (543, 109, 'C', 'Mendengarkan terus tanpa menyatakan sikap', NULL, 2, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (544, 109, 'D', 'Menolak lalu menjauh', NULL, 3, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (545, 109, 'E', 'Menolak tegas, mengajak berdialog secara damai, dan melibatkan tokoh atau pihak berwenang bila perlu', NULL, 5, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (546, 110, 'A', 'Menegur ejekan, mendampingi kolega, dan melapor kepada atasan atau unit etik jika berlanjut', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (547, 110, 'B', 'Diam saja', NULL, 1, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (548, 110, 'C', 'Mendampingi kolega tersebut', NULL, 4, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (549, 110, 'D', 'Menyuruh kolega mengabaikan ejekan', NULL, 2, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (550, 110, 'E', 'Menegur singkat pelaku', NULL, 3, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (551, 111, 'A', '17 Agustus 1945', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (552, 111, 'B', '20 Mei 1908', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (553, 111, 'C', '28 Oktober 1928', NULL, 5, 'Tanggal ikrar Kongres Pemuda II.', 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (554, 111, 'D', '1 Juni 1945', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (555, 111, 'E', '10 November 1945', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (556, 113, 'A', 'Kuno', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (557, 113, 'B', 'Terbaru', NULL, 5, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (558, 113, 'C', 'Rumit', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (559, 113, 'D', 'Sederhana', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (560, 113, 'E', 'Terkenal', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (561, 114, 'A', 'Jernih', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (562, 114, 'B', 'Bening', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (563, 114, 'C', 'Buram', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (564, 114, 'D', 'Terang', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (565, 114, 'E', 'Tipis', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (566, 115, 'A', '50', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (567, 115, 'B', '55', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (568, 115, 'C', '60', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (569, 115, 'D', '65', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (570, 115, 'E', '70', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (571, 116, 'A', '108', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (572, 116, 'B', '144', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (573, 116, 'C', '156', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (574, 116, 'D', '162', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (575, 116, 'E', '172', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (576, 117, 'A', 'Ana', NULL, 5, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (577, 117, 'B', 'Budi', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (578, 117, 'C', 'Citra', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (579, 117, 'D', 'Dedi', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (580, 117, 'E', 'Tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (581, 118, 'A', 'Loket 1', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (582, 118, 'B', 'Loket 2', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (583, 118, 'C', 'Loket 3', NULL, 0, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (584, 118, 'D', 'Loket 4', NULL, 5, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (585, 118, 'E', 'Tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (863, 173, 'C', 'Putri dan Rian', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (586, 112, 'A', 'Menolak karena Anda juga sedang sibuk.', NULL, 2, 'Jujur, tetapi tidak menawarkan jalan keluar bagi rekan.', 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (587, 112, 'B', 'Membantu sekarang dan mengabaikan tenggat Anda sendiri.', NULL, 3, 'Peduli rekan, tetapi mengorbankan tanggung jawab sendiri.', 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (588, 112, 'C', 'Menyelesaikan tugas Anda dulu, lalu menawarkan bantuan setelah selesai dan menyampaikan waktunya kepada rekan.', NULL, 5, 'Menjaga tanggung jawab sendiri sambil tetap membantu secara terencana.', 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (589, 112, 'D', 'Menyarankan rekan meminta bantuan orang lain.', NULL, 1, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (590, 112, 'E', 'Membantu sebagian kecil saja agar rekan tidak tersinggung.', NULL, 4, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (591, 119, 'A', 'A', NULL, 0, NULL, 1, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (592, 119, 'B', 'B', NULL, 0, NULL, 2, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (593, 119, 'C', 'C', NULL, 5, NULL, 3, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (594, 119, 'D', 'D', NULL, 0, NULL, 4, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (595, 119, 'E', 'E', NULL, 0, NULL, 5, '2026-12-10 19:00:30', '2026-12-10 19:00:30');
INSERT INTO public.question_options VALUES (596, 120, 'A', '10 - 17 Juli 1945', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (597, 120, 'B', '18 Agustus 1945', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (598, 120, 'C', '29 Mei - 1 Juni 1945', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (599, 120, 'D', '7 Agustus 1945', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (600, 120, 'E', '22 Juni 1945', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (601, 121, 'A', 'mengikuti tekanan pemerintah pendudukan Jepang', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (602, 121, 'B', 'menunda pembahasan dasar negara hingga pemilu', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (603, 121, 'C', 'menyerahkan rumusan dasar negara kepada pihak asing', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (604, 121, 'D', 'menolak peran agama dalam kehidupan bernegara', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (605, 121, 'E', 'mengutamakan persatuan bangsa di atas kepentingan golongan', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (606, 122, 'A', 'Pasal 28A', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (607, 122, 'B', 'Pasal 27 ayat (1)', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (608, 122, 'C', 'Pasal 29 ayat (2)', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (609, 122, 'D', 'Pasal 31 ayat (1)', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (610, 122, 'E', 'Pasal 30 ayat (1)', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (611, 123, 'A', 'sebesar-besar kemakmuran rakyat', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (612, 123, 'B', 'menambah pendapatan pemerintah pusat', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (613, 123, 'C', 'cadangan kekayaan negara di masa depan', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (614, 123, 'D', 'kepentingan investor yang ditunjuk negara', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (615, 123, 'E', 'kemakmuran daerah penghasil saja', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (616, 124, 'A', 'Pasal 8', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (617, 124, 'B', 'Pasal 4 ayat (1)', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (618, 124, 'C', 'Pasal 6A', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (619, 124, 'D', 'Pasal 7', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (620, 124, 'E', 'Pasal 9', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (621, 125, 'A', 'Dewan Perwakilan Rakyat', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (622, 125, 'B', 'Presiden bersama Dewan Perwakilan Rakyat', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (623, 125, 'C', 'Mahkamah Konstitusi', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (624, 125, 'D', 'Dewan Perwakilan Daerah', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (625, 125, 'E', 'Majelis Permusyawaratan Rakyat', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (626, 126, 'A', 'UUD NRI 1945 - Ketetapan MPR - UU/Perppu - Peraturan Pemerintah - Peraturan Presiden - Perda Kabupaten/Kota - Perda Provinsi', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (627, 126, 'B', 'UUD NRI 1945 - UU/Perppu - Ketetapan MPR - Peraturan Pemerintah - Peraturan Presiden - Perda Provinsi - Perda Kabupaten/Kota', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (628, 126, 'C', 'UUD NRI 1945 - Ketetapan MPR - UU/Perppu - Peraturan Presiden - Peraturan Pemerintah - Perda Provinsi - Perda Kabupaten/Kota', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (629, 126, 'D', 'UUD NRI 1945 - Ketetapan MPR - UU/Perppu - Peraturan Pemerintah - Peraturan Presiden - Perda Provinsi - Perda Kabupaten/Kota', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (630, 126, 'E', 'Ketetapan MPR - UUD NRI 1945 - UU/Perppu - Peraturan Pemerintah - Peraturan Presiden - Perda Provinsi - Perda Kabupaten/Kota', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (631, 127, 'A', 'sumber dari segala sumber hukum', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (632, 127, 'B', 'ideologi tertutup', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (633, 127, 'C', 'pandangan hidup bangsa', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (634, 127, 'D', 'perjanjian luhur bangsa', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (635, 127, 'E', 'dasar negara', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (636, 128, 'A', 'delegasi kewenangan teknis', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (637, 128, 'B', 'desentralisasi', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (638, 128, 'C', 'sentralisasi', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (639, 128, 'D', 'tugas pembantuan', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (640, 128, 'E', 'dekonsentrasi', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (641, 129, 'A', 'Pasal 36A', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (642, 129, 'B', 'Pasal 36C', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (643, 129, 'C', 'Pasal 36B', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (644, 129, 'D', 'Pasal 35', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (645, 129, 'E', 'Pasal 36', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (646, 130, 'A', 'Deklarasi Djuanda tahun 1957', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (647, 130, 'B', 'Konvensi Hukum Laut PBB (UNCLOS) tahun 1982', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (648, 130, 'C', 'Dekrit Presiden tahun 1959', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (649, 130, 'D', 'Territoriale Zee en Maritieme Kringen Ordonantie tahun 1939', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (650, 130, 'E', 'Konferensi Meja Bundar tahun 1949', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (651, 131, 'A', 'Bermusyawarah sebelum menetapkan ketua panitia kegiatan', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (652, 131, 'B', 'Menjalankan ibadah sesuai agama dan kepercayaan masing-masing', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (653, 131, 'C', 'Mengutamakan produk dalam negeri demi kemajuan bangsa', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (654, 131, 'D', 'Bekerja keras dan hidup hemat agar tidak membebani orang lain', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (655, 131, 'E', 'Menggalang bantuan bagi korban bencana tanpa membedakan suku dan agama', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (656, 132, 'A', 'Kongres Budi Utomo di Yogyakarta', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (657, 132, 'B', 'Konferensi Meja Bundar di Den Haag', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (658, 132, 'C', 'Sidang BPUPKI di Jakarta', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (659, 132, 'D', 'Kongres Pemuda II di Batavia', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (660, 132, 'E', 'Kongres Pemuda I di Batavia', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (661, 133, 'A', 'Menolak memakai bahasa daerah dalam keadaan apa pun', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (662, 133, 'B', 'Mewajibkan warga berbahasa Indonesia baku tanpa memberi bantuan penjelasan', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (663, 133, 'C', 'Melayani setiap warga secara adil tanpa membedakan asal daerah, suku, atau bahasa ibunya', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (664, 133, 'D', 'Memprioritaskan warga yang berasal dari daerah yang sama', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (665, 133, 'E', 'Membentuk kelompok kerja berdasarkan kesamaan suku', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (666, 134, 'A', 'merumuskan naskah proklamasi bersama Laksamana Maeda', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (667, 134, 'B', 'menjauhkan keduanya dari pengaruh Jepang agar proklamasi segera dilaksanakan', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (668, 134, 'C', 'menghadiri sidang PPKI yang pertama', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (669, 134, 'D', 'membacakan teks proklamasi di hadapan rakyat Karawang', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (670, 134, 'E', 'meminta persetujuan Jepang atas kemerdekaan Indonesia', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (671, 135, 'A', 'Latief Hendraningrat', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (672, 135, 'B', 'Sayuti Melik', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (673, 135, 'C', 'B.M. Diah', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (674, 135, 'D', 'Ahmad Soebardjo', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (675, 135, 'E', 'Sukarni', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (676, 136, 'A', 'Membanjiri akun negara tersebut dengan komentar bernada hinaan', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (677, 136, 'B', 'Menuntut pemutusan hubungan diplomatik secepatnya', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (678, 136, 'C', 'Mengajak warganet memboikot semua produk dari negara tersebut', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (679, 136, 'D', 'Membiarkan saja karena budaya bisa dimiliki siapa pun', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (680, 136, 'E', 'Mendokumentasikan, mendaftarkan, dan melestarikan tarian itu melalui jalur resmi sambil menyampaikan klarifikasi berbasis data', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (681, 137, 'A', 'kosmopolitanisme', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (682, 137, 'B', 'patriotisme', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (683, 137, 'C', 'primordialisme', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (684, 137, 'D', 'chauvinisme', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (685, 137, 'E', 'etnosentrisme', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (686, 138, 'A', 'Republik Indonesia Serikat', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (687, 138, 'B', 'Bijeenkomst voor Federaal Overleg', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (688, 138, 'C', 'Republik Indonesia yang beribu kota di Yogyakarta', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (689, 138, 'D', 'Negara Indonesia Timur', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (690, 138, 'E', 'Pemerintah Darurat Republik Indonesia', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (691, 139, 'A', '7 hari kerja', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (692, 139, 'B', '90 hari kalender', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (693, 139, 'C', '30 hari kerja', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (694, 139, 'D', '60 hari kerja', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (695, 139, 'E', '14 hari kalender', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (696, 140, 'A', 'kompetitif', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (697, 140, 'B', 'jujur', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (698, 140, 'C', 'sederhana', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (699, 140, 'D', 'berani', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (700, 140, 'E', 'adil', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (701, 141, 'A', 'Harmonis', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (702, 141, 'B', 'Loyal', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (703, 141, 'C', 'Akuntabel', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (704, 141, 'D', 'Kompeten', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (705, 141, 'E', 'Adaptif', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (706, 142, 'A', 'Menyebarkan cerita tersebut kepada rekan-rekan satu kantor', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (707, 142, 'B', 'Membiarkan karena bukan urusannya', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (708, 142, 'C', 'Meminta bagian dari tunjangan tersebut sebagai imbalan tutup mulut', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (709, 142, 'D', 'Mengunggah bukti kecurangan ke media sosial agar diketahui publik', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (710, 142, 'E', 'Melaporkan melalui saluran pengaduan resmi instansi (whistleblowing system) disertai bukti yang dimiliki', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (711, 143, 'A', 'Badan Pengawasan Keuangan dan Pembangunan', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (712, 143, 'B', 'Komisi Pemberantasan Korupsi', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (713, 143, 'C', 'Badan Pemeriksa Keuangan', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (714, 143, 'D', 'Ombudsman Republik Indonesia', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (715, 143, 'E', 'Pusat Pelaporan dan Analisis Transaksi Keuangan', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (716, 144, 'A', 'penggelapan', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (717, 144, 'B', 'kolusi', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (718, 144, 'C', 'pungutan liar', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (719, 144, 'D', 'nepotisme', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (720, 144, 'E', 'gratifikasi', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (721, 145, 'A', 'Mengikuti perintah karena itu tanggung jawab atasan', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (722, 145, 'B', 'Pura-pura setuju lalu tidak mengerjakannya tanpa penjelasan', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (723, 145, 'C', 'Meminta rekan lain mengerjakan SPJ tersebut', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (724, 145, 'D', 'Mengikuti perintah asalkan dana dipakai untuk kegiatan kantor', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (725, 145, 'E', 'Menolak dengan sopan, menjelaskan risiko hukumnya, dan melapor melalui jalur resmi bila tetap dipaksa', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (726, 146, 'A', 'rela berkorban untuk bangsa dan negara', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (727, 146, 'B', 'sadar berbangsa dan bernegara', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (728, 146, 'C', 'cinta tanah air', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (729, 146, 'D', 'wajib mengikuti dinas militer', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (730, 146, 'E', 'setia pada Pancasila sebagai ideologi negara', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (731, 147, 'A', 'unsur lain kekuatan bangsa', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (732, 147, 'B', 'komponen cadangan yang membantu kepolisian', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (733, 147, 'C', 'komponen utama yang didukung komponen cadangan dan komponen pendukung', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (734, 147, 'D', 'komponen pendukung bagi lembaga pemerintah sipil', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (735, 147, 'E', 'pelaksana tunggal tanpa dukungan komponen lain', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (736, 148, 'A', 'kekuatan pendukung dan kekuatan utama', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (737, 148, 'B', 'kekuatan utama dan kekuatan pendukung', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (738, 148, 'C', 'komponen cadangan dan komponen utama', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (739, 148, 'D', 'pelaksana teknis dan pengawas', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (740, 148, 'E', 'kekuatan inti dan kekuatan cadangan', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (741, 149, 'A', 'sukarela, melalui pendaftaran, seleksi, pelatihan dasar kemiliteran, dan penetapan', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (742, 149, 'B', 'terbatas hanya untuk purnawirawan TNI', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (743, 149, 'C', 'wajib bagi seluruh ASN', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (744, 149, 'D', 'wajib bagi seluruh warga negara berusia 18 tahun', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (745, 149, 'E', 'penunjukan langsung oleh Panglima TNI', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (746, 150, 'A', 'Mengunggah foto bencana sebanyak-banyaknya tanpa memverifikasi informasi', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (747, 150, 'B', 'Tetap menjalankan layanan publik darurat sambil membantu koordinasi bantuan sesuai tugasnya', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (748, 150, 'C', 'Menyerahkan seluruh penanganan kepada TNI', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (749, 150, 'D', 'Meninggalkan tugas karena kantor ikut terdampak', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (750, 150, 'E', 'Menunggu instruksi tertulis sebelum melakukan apa pun', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (751, 151, 'A', 'Menghindari tugas lapangan yang melelahkan', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (752, 151, 'B', 'Menolak mutasi karena jauh dari keluarga', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (753, 151, 'C', 'Hanya bekerja jika mendapat tambahan honor', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (754, 151, 'D', 'Mengutamakan urusan pribadi pada jam kerja', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (755, 151, 'E', 'Bersedia ditempatkan di daerah terpencil demi pemerataan layanan publik', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (756, 152, 'A', 'Ia lebih suka membaca Buku daripada menonton televisi.', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (757, 152, 'B', 'Pemeluk agama islam merayakan Idulfitri dengan bersilaturahmi.', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (758, 152, 'C', 'Rapat koordinasi dipimpin langsung oleh Gubernur Jawa Tengah.', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (759, 152, 'D', 'Kami berlibur ke danau Toba bersama keluarga.', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (760, 152, 'E', 'Seluruh pegawai mengikuti upacara hari Kemerdekaan.', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (761, 153, 'A', 'memengaruhi, mengubah, menyontek', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (762, 153, 'B', 'memengaruhi, mengubah, mencontek', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (763, 153, 'C', 'memengaruhi, merubah, menyontek', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (764, 153, 'D', 'mempengaruhi, mengubah, menyontek', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (765, 153, 'E', 'mempengaruhi, merubah, mencontek', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (766, 154, 'A', 'Sebelum itu', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (767, 154, 'B', 'Meskipun demikian', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (768, 154, 'C', 'Sebaliknya', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (769, 154, 'D', 'Oleh karena itu', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (770, 154, 'E', 'Bahkan', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (771, 155, 'A', 'Manusia mengonsumsi ikan yang tercemar plastik.', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (772, 155, 'B', 'Pengurangan plastik sekali pakai perlu dimulai dari rumah tangga karena dampaknya yang merugikan.', NULL, 5, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (773, 155, 'C', 'Ikan di laut banyak memakan serpihan plastik.', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (774, 155, 'D', 'Sampah plastik menyebabkan banjir di permukiman.', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (775, 155, 'E', 'Plastik membutuhkan waktu ratusan tahun untuk terurai.', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (776, 156, 'A', 'Peserta pelatihan diminta naik ke panggung.', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (777, 156, 'B', 'Para peserta pelatihan diminta naik ke panggung.', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (778, 156, 'C', 'Para peserta-peserta pelatihan diminta untuk naik ke atas panggung.', NULL, 5, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (779, 156, 'D', 'Semua peserta pelatihan diminta naik ke panggung.', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (780, 156, 'E', 'Seluruh peserta pelatihan dipersilakan naik ke panggung.', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (781, 157, 'A', 'menunggu laporan resmi sebelum bertindak', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (782, 157, 'B', 'bekerja hanya sesuai instruksi atasan', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (783, 157, 'C', 'bersikap reaktif terhadap kritik', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (784, 157, 'D', 'mendahulukan kepentingan pribadi', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (785, 157, 'E', 'bertindak lebih dahulu tanpa menunggu diminta', NULL, 5, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (786, 158, 'A', 'Lima belas orang pegawai mengikuti pelatihan kepemimpinan.', NULL, 5, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (787, 158, 'B', '15 orang pegawai mengikuti pelatihan kepemimpinan.', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (788, 158, 'C', 'Ia membeli 2 buah map untuk berkas lamaran.', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (789, 158, 'D', 'Pertemuan itu dihadiri 3 orang kepala dinas.', NULL, 0, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (790, 158, 'E', 'Kantor itu memiliki dua ratus lima puluh tujuh pegawai.', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (791, 159, 'A', 'Aplikasi pertanian hanya cocok untuk kelompok tani di desa.', NULL, 0, NULL, 1, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (792, 159, 'B', 'Petani Desa Sukamaju tidak lagi membutuhkan penyuluh pertanian.', NULL, 0, NULL, 2, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (793, 159, 'C', 'Hasil panen meningkat karena petani menambah jumlah pupuk.', NULL, 0, NULL, 3, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (864, 173, 'D', 'Lia dan Rian', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (794, 159, 'D', 'Pemanfaatan aplikasi pencatat jadwal tanam dapat membantu petani meningkatkan hasil panen sekaligus menghemat pupuk.', NULL, 5, NULL, 4, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (795, 159, 'E', 'Semua desa di Indonesia wajib memakai aplikasi pertanian.', NULL, 0, NULL, 5, '2026-12-12 08:27:09', '2026-12-12 08:27:09');
INSERT INTO public.question_options VALUES (796, 160, 'A', 'Rina tidak naik bus.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (797, 160, 'B', 'Rina naik kereta.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (798, 160, 'C', 'Rina naik bus.', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (799, 160, 'D', 'Rina berjalan kaki ke kantor.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (800, 160, 'E', 'Rina tidak berangkat ke kantor.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (801, 161, 'A', 'Anggaran disetujui.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (802, 161, 'B', 'Tenaga kerja direkrut.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (803, 161, 'C', 'Jika anggaran tidak disetujui, maka tenaga kerja tidak direkrut.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (804, 161, 'D', 'Jika tenaga kerja direkrut, maka anggaran disetujui.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (805, 161, 'E', 'Jika anggaran disetujui, maka tenaga kerja direkrut.', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (806, 162, 'A', 'Sebagian pegawai bagian keuangan terlambat.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (807, 162, 'B', 'Tidak ada pegawai bagian keuangan yang terlambat.', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (808, 162, 'C', 'Semua pegawai bagian keuangan terlambat.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (809, 162, 'D', 'Sebagian pegawai yang mendapat tunjangan penuh terlambat.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (810, 162, 'E', 'Semua pegawai yang tidak terlambat adalah pegawai bagian keuangan.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (811, 163, 'A', 'Semua pegawai gemar membaca atau berolahraga.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (812, 163, 'B', 'Tidak ada pegawai yang gemar membaca sekaligus berolahraga.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (813, 163, 'C', 'Pegawai yang gemar membaca pasti tidak gemar berolahraga.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (814, 163, 'D', 'Tidak dapat ditarik kesimpulan yang pasti.', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (815, 163, 'E', 'Sebagian pegawai gemar membaca sekaligus berolahraga.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (816, 164, 'A', 'Jalan licin dan pengendara tidak berhati-hati.', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (817, 164, 'B', 'Jika pengendara tidak berhati-hati, maka jalan tidak licin.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (818, 164, 'C', 'Jalan licin atau pengendara tidak berhati-hati.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (819, 164, 'D', 'Jalan tidak licin dan pengendara berhati-hati.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (820, 164, 'E', 'Jika jalan tidak licin, maka pengendara tidak berhati-hati.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (821, 165, 'A', 'Jumlah kendaraan di Kota Arga akan terus menurun.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (822, 165, 'B', 'Penurunan pelanggaran tersebut sama sekali tidak berkaitan dengan tilang elektronik.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (823, 165, 'C', 'Penerapan tilang elektronik kemungkinan berkontribusi menurunkan pelanggaran lampu merah di Kota Arga.', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (824, 165, 'D', 'Tilang elektronik pasti menghilangkan seluruh pelanggaran lalu lintas di semua kota.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (825, 165, 'E', 'Seluruh pengendara di Kota Arga kini patuh pada aturan lalu lintas.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (826, 166, 'A', 'Pada semester yang sama, Sekolah X juga mengganti kurikulum dan menambah jam belajar tambahan.', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (827, 166, 'B', 'Sekolah X terletak di daerah perkotaan.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (828, 166, 'C', 'Biaya program sarapan ditanggung pemerintah daerah.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (829, 166, 'D', 'Sebagian besar siswa mengikuti program sarapan.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (830, 166, 'E', 'Siswa menyukai menu sarapan yang disediakan.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (831, 167, 'A', '24.750', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (832, 167, 'B', '24.795', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (833, 167, 'C', '25.025', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (834, 167, 'D', '23.975', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (835, 167, 'E', '24.975', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (836, 168, 'A', 'Pencurian siang hari di Desa Mekar tetap rendah.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (837, 168, 'B', 'Di desa tetangga yang kondisinya serupa tetapi belum memasang lampu, angka pencurian malam hari tidak berubah pada periode yang sama.', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (838, 168, 'C', 'Desa Mekar berada di dataran tinggi.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (839, 168, 'D', 'Warga Desa Mekar senang dengan penerangan yang baru.', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (840, 168, 'E', 'Lampu tenaga surya lebih hemat biaya daripada lampu listrik biasa.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (841, 169, 'A', 'Arsip fisik akan segera dimusnahkan.', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (842, 169, 'B', 'Seluruh pegawai lebih menyukai dokumen digital.', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (843, 169, 'C', 'Instansi lain juga telah beralih ke sistem digital.', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (844, 169, 'D', 'Mencari dokumen di sistem digital lebih cepat daripada mencari dokumen di arsip fisik.', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (845, 169, 'E', 'Biaya sistem digital lebih murah daripada lemari arsip.', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (846, 170, 'A', 'Fina', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (847, 170, 'B', 'Hana', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (848, 170, 'C', 'Gani', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (849, 170, 'D', 'Dewi', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (850, 170, 'E', 'Edo', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (851, 171, 'A', 'Arif', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (852, 171, 'B', 'Candra', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (853, 171, 'C', 'Budi', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (854, 171, 'D', 'Eka', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (855, 171, 'E', 'Dina', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (856, 172, 'A', 'Selasa', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (857, 172, 'B', 'Rabu', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (858, 172, 'C', 'Tidak dapat ditentukan', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (859, 172, 'D', 'Kamis', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (860, 172, 'E', 'Senin', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (861, 173, 'A', 'Lia dan Putri', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (862, 173, 'B', 'Nando dan Oki', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (865, 173, 'E', 'Oki dan Putri', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (866, 174, 'A', 'Arman dan Bela', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (867, 174, 'B', 'Tidak dapat ditentukan', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (868, 174, 'C', 'Arman', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (869, 174, 'D', 'Candra', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (870, 174, 'E', 'Bela', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (871, 175, 'A', '24', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (872, 175, 'B', '28', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (873, 175, 'C', '20', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (874, 175, 'D', '30', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (875, 175, 'E', '26', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (876, 176, 'A', '3.300', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (877, 176, 'B', '3.600', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (878, 176, 'C', '3.040', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (879, 176, 'D', '3.400', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (880, 176, 'E', '4.000', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (881, 177, 'A', '0,42', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (882, 177, 'B', '0,15', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (883, 177, 'C', '0,39', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (884, 177, 'D', '1,2', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (885, 177, 'E', '0,52', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (886, 178, 'A', '63', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (887, 178, 'B', '69', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (888, 178, 'C', '66', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (889, 178, 'D', '72', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (890, 178, 'E', '81', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (891, 179, 'A', '16', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (892, 179, 'B', '8', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (893, 179, 'C', '12', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (894, 179, 'D', '10', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (895, 179, 'E', '24', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (896, 180, 'A', '720', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (897, 180, 'B', '690', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (898, 180, 'C', '840', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (899, 180, 'D', '750', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (900, 180, 'E', '700', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (901, 181, 'A', '99', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (902, 181, 'B', '91', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (903, 181, 'C', '96', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (904, 181, 'D', '93', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (905, 181, 'E', '95', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (906, 182, 'A', '28', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (907, 182, 'B', '32', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (908, 182, 'C', '20', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (909, 182, 'D', '22', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (910, 182, 'E', '18', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (911, 183, 'A', '47', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (912, 183, 'B', '43', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (913, 183, 'C', '45', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (914, 183, 'D', '41', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (915, 183, 'E', '42', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (916, 184, 'A', '36', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (917, 184, 'B', '39', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (918, 184, 'C', '35', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (919, 184, 'D', '37', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (920, 184, 'E', '38', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (921, 185, 'A', 'U', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (922, 185, 'B', 'X', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (923, 185, 'C', 'V', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (924, 185, 'D', 'W', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (925, 185, 'E', 'T', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (926, 186, 'A', '242', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (927, 186, 'B', '212', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (928, 186, 'C', '232', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (929, 186, 'D', '222', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (930, 186, 'E', '206', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (931, 187, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (932, 187, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (933, 187, 'C', 'P = Q', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (934, 187, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (935, 187, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (936, 188, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (937, 188, 'B', 'P < Q', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (938, 188, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (939, 188, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (940, 188, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (941, 189, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (942, 189, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (943, 189, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (944, 189, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (945, 189, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (946, 190, 'A', 'P > Q', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (947, 190, 'B', 'P < Q', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (948, 190, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (949, 190, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (950, 190, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (951, 191, 'A', 'P > Q', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (952, 191, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (953, 191, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (954, 191, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (955, 191, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (956, 192, 'A', 'P > Q', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (957, 192, 'B', 'P < Q', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (958, 192, 'C', 'P = Q', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (959, 192, 'D', 'P = 2Q', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (960, 192, 'E', 'Hubungan P dan Q tidak dapat ditentukan', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (961, 193, 'A', '9', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (962, 193, 'B', '6', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (963, 193, 'C', '4', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (964, 193, 'D', '8', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (965, 193, 'E', '5', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (966, 194, 'A', 'Rp110.000', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (967, 194, 'B', 'Rp50.000', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (968, 194, 'C', 'Rp90.000', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (969, 194, 'D', 'Rp60.000', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (970, 194, 'E', 'Rp70.000', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (971, 195, 'A', '90', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (972, 195, 'B', '80', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (973, 195, 'C', '88', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (974, 195, 'D', '86', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (975, 195, 'E', '84', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (976, 196, 'A', '10.30', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (977, 196, 'B', '09.15', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (978, 196, 'C', '10.00', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (979, 196, 'D', '09.00', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (980, 196, 'E', '09.30', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (981, 197, 'A', '1/4', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (982, 197, 'B', '1/5', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (983, 197, 'C', '1/3', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (984, 197, 'D', '2/9', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (985, 197, 'E', '4/9', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (986, 198, 'A', 'Rp2.240.000', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (987, 198, 'B', 'Rp2.120.000', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (988, 198, 'C', 'Rp2.080.000', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (989, 198, 'D', 'Rp2.060.000', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (990, 198, 'E', 'Rp2.480.000', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (991, 199, 'A', '105', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (992, 199, 'B', '210', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (993, 199, 'C', '343', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (994, 199, 'D', '35', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (995, 199, 'E', '420', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (996, 200, 'A', '3', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (997, 200, 'B', '2', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (998, 200, 'C', '0', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (999, 200, 'D', '8', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1000, 200, 'E', '5', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1001, 201, 'A', '◐', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1002, 201, 'B', '◒', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1003, 201, 'C', '●', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1004, 201, 'D', '◓', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1005, 201, 'E', '◑', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1006, 202, 'A', '●●●●●', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1007, 202, 'B', '●●●●', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1008, 202, 'C', '●●●●●●', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1009, 202, 'D', '○○○○○', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1010, 202, 'E', '○○○', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1011, 203, 'A', '↑', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1012, 203, 'B', '↙', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1013, 203, 'C', '↘', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1014, 203, 'D', '↖', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1015, 203, 'E', '←', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1016, 204, 'A', '[□■□□□]', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1017, 204, 'B', '[□□□□■]', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1018, 204, 'C', '[□□■□□]', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1019, 204, 'D', '[□□□■□]', NULL, 5, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1020, 204, 'E', '[■□□□□]', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1021, 205, 'A', '△', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1022, 205, 'B', '▷', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1023, 205, 'C', '◁', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1024, 205, 'D', '▲', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1025, 205, 'E', '▽', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1026, 206, 'A', '■□□□', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1027, 206, 'B', '□■□□', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1028, 206, 'C', '□□□■', NULL, 5, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1029, 206, 'D', '□□■□', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1030, 206, 'E', '■■□□', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1031, 207, 'A', '←→', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1032, 207, 'B', '↑→', NULL, 5, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1033, 207, 'C', '↗↙', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1034, 207, 'D', '↖↘', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1035, 207, 'E', '↑↓', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1036, 208, 'A', '◇◇', NULL, 5, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1037, 208, 'B', '△▲', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1038, 208, 'C', '☆★', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1039, 208, 'D', '□■', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1040, 208, 'E', '○●', NULL, 0, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1041, 209, 'A', '■', NULL, 0, NULL, 1, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1042, 209, 'B', '◇', NULL, 0, NULL, 2, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1043, 209, 'C', '○', NULL, 0, NULL, 3, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1044, 209, 'D', '△', NULL, 0, NULL, 4, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1045, 209, 'E', '□', NULL, 5, NULL, 5, '2026-12-12 08:27:16', '2026-12-12 08:27:16');
INSERT INTO public.question_options VALUES (1046, 210, 'A', 'Mengatakan bahwa gangguan sistem bukan tanggung jawab Anda', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1047, 210, 'B', 'Menyuruh pemohon pulang tanpa penjelasan', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1048, 210, 'C', 'Meminta pemohon menunggu dua jam dan menjelaskan bahwa sistem sedang rusak', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1049, 210, 'D', 'Meminta pemohon kembali besok tanpa mencatat kontak', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1050, 210, 'E', 'Menjelaskan kendala dengan sopan, mencatat kontak pemohon, menawarkan menunggu atau diantar izin yang sudah jadi begitu sistem pulih, serta melaporkan gangguan ke bagian teknis', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1051, 211, 'A', 'Meminta ibu kembali di hari lain', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1052, 211, 'B', 'Menyarankan ibu mengambil nomor antrean seperti biasa', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1053, 211, 'C', 'Membiarkan karena semua warga harus antre', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1054, 211, 'D', 'Mengarahkan ibu ke loket prioritas bila tersedia', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1055, 211, 'E', 'Mempersilakan ibu duduk, menawarkan prioritas layanan setelah meminta pengertian warga lain dengan sopan, lalu melayaninya dengan cepat', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1056, 212, 'A', 'Mencoba memindai ulang dan bila gagal meminta warga mengambil nomor antrean baru', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1057, 212, 'B', 'Meminta warga menyelesaikan masalah itu sendiri dahulu', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1058, 212, 'C', 'Menyatakan bahwa warga yang salah memakai aplikasi', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1059, 212, 'D', 'Melayani warga lebih dulu dengan memverifikasi data secara manual, lalu mencatat kendala tersebut dan melaporkannya agar mesin diperbaiki', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1060, 212, 'E', 'Meminta warga menghubungi pusat bantuan aplikasi', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1061, 213, 'A', 'Menunggu hingga jam kerja dan membalas sambil menindaklanjuti', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1062, 213, 'B', 'Membaca pesan lalu mengabaikannya karena sedang libur', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1063, 213, 'C', 'Meneruskan pesan ke kanal pengaduan resmi tanpa menjawab warga', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1064, 213, 'D', 'Memblokir nomor warga agar tidak mengganggu', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1065, 213, 'E', 'Membalas dengan sopan, meminta data pendukung, lalu menindaklanjuti pada hari kerja berikutnya sambil memberi estimasi waktu penyelesaian', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1066, 214, 'A', 'Menyampaikan keluhan tersebut kepada atasan secara lisan', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1067, 214, 'B', 'Membahas keluhan itu bersama rekan kerja saat istirahat', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1068, 214, 'C', 'Menyusun usulan perbaikan singkat (ventilasi, kursi, informasi antrean) beserta data keluhan, lalu menyampaikannya kepada atasan atau pengelola fasilitas', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1069, 214, 'D', 'Menunggu hingga pengelola fasilitas menyadarinya sendiri', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1070, 214, 'E', 'Menganggap keluhan itu berlebihan', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1071, 215, 'A', 'Mengisi seluruh formulir sendiri tanpa menanyakan jawaban warga', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1072, 215, 'B', 'Meminta warga mengajak anggota keluarga untuk mengisi', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1073, 215, 'C', 'Meminta warga datang kembali dengan membawa kacamata', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1074, 215, 'D', 'Membacakan isi formulir, membantu mengisi sesuai jawaban warga, lalu meminta warga memeriksa dan menandatangani sendiri', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1075, 215, 'E', 'Membantu membacakan formulir dan membiarkan warga mengisi pelan-pelan', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1076, 216, 'A', 'Memeriksa status berkas lalu menyampaikan hasilnya apa adanya', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1077, 216, 'B', 'Menjelaskan bahwa berkas sedang antre diproses tanpa memeriksa lebih lanjut', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1078, 216, 'C', 'Menyarankan warga bertanya kembali minggu depan', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1079, 216, 'D', 'Memeriksa status berkas, menjelaskan penyebab keterlambatan, meminta maaf, memberi kepastian waktu penyelesaian, dan memprioritaskan prosesnya', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1080, 216, 'E', 'Mengatakan keterlambatan itu hal biasa', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1081, 217, 'A', 'Menerima sebagian lalu memproses sesuai urutan', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1082, 217, 'B', 'Menolak dengan halus tanpa penjelasan', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1083, 217, 'C', 'Menolak tegas dan menjelaskan bahwa hal itu melanggar aturan', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1084, 217, 'D', 'Menolak tegas, menjelaskan bahwa layanan tidak dipungut biaya di luar ketentuan, dan menginformasikan jalur percepatan resmi bila tersedia, serta melapor ke atasan bila diperlukan', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1085, 217, 'E', 'Menerima karena pemohon yang menawarkan', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1086, 218, 'A', 'Menyebarkan melalui situs dan media sosial saja', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1087, 218, 'B', 'Menyebarkan hanya kepada warga yang sudah menjadi pengguna layanan', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1088, 218, 'C', 'Menyebarkan pengumuman melalui berbagai kanal (situs, media sosial, papan pengumuman, kelurahan, dan perangkat desa) dengan bahasa sederhana', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1089, 218, 'D', 'Menyebarkan melalui situs dan media sosial serta papan pengumuman kantor', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1090, 218, 'E', 'Menunda pengumuman hingga seluruh warga memiliki akses internet', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1091, 219, 'A', 'Menunggu hingga ia meminta bantuan', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1092, 219, 'B', 'Menyuruh ia mengurus melalui aplikasi daring', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1093, 219, 'C', 'Menunjukkan arah loket secara lisan dan membantu seperlunya', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1094, 219, 'D', 'Meminta ia kembali bersama pendamping', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1095, 219, 'E', 'Menyapa dan mengantarnya ke loket, menjelaskan prosedur secara lisan, membacakan dokumen, serta memastikan ia memahami sebelum menandatangani', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1096, 220, 'A', 'Memeriksa kelengkapan berkas secara lebih teliti di loket', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1097, 220, 'B', 'Menyusun daftar periksa persyaratan berkas yang jelas, memasangnya di loket dan situs, serta mengusulkan pemeriksaan awal sebelum berkas diterima', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1098, 220, 'C', 'Meminta warga lebih teliti menyiapkan berkas', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1099, 220, 'D', 'Menolak berkas yang kurang tanpa penjelasan tambahan', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1100, 220, 'E', 'Meluluskan berkas yang belum lengkap agar target tercapai', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1101, 221, 'A', 'Menolak dengan sopan dan menjelaskan bahwa pelayanan adalah tugas Anda, lalu menyampaikan ucapan terima kasih; bila sulit ditolak, melaporkannya ke unit pengendalian gratifikasi', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1102, 221, 'B', 'Menerima karena nilainya kecil', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1103, 221, 'C', 'Menerima lalu membagikannya kepada rekan kerja', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1104, 221, 'D', 'Meminta warga memberikan lebih sebagai tanda terima kasih', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1105, 221, 'E', 'Menolak dengan sopan tanpa penjelasan', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1106, 222, 'A', 'Menghubunginya dan menanyakan kapan data dapat dikirim', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1107, 222, 'B', 'Membuat laporan tanpa data tersebut', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1108, 222, 'C', 'Menunggu hingga ia mengirim', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1109, 222, 'D', 'Melaporkan keterlambatannya kepada atasan tanpa menghubunginya', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1110, 222, 'E', 'Menghubunginya langsung dengan santun, menjelaskan tenggat, menanyakan kendalanya, menawarkan bantuan, dan menyiapkan rencana cadangan bila data belum tiba', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1111, 223, 'A', 'Berbicara dengan salah satu rekan agar mengalah', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1112, 223, 'B', 'Mengajak keduanya berbicara terpisah lalu mempertemukan mereka untuk mencari kesepakatan, dan melibatkan atasan bila belum selesai', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1113, 223, 'C', 'Mengabaikan karena itu urusan pribadi mereka', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1114, 223, 'D', 'Menyebarkan cerita tersebut kepada rekan lain', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1115, 223, 'E', 'Menyampaikan masalah kepada atasan tanpa berbicara dengan mereka', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1116, 224, 'A', 'Hanya berkomunikasi dengan atasan', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1117, 224, 'B', 'Bekerja sendiri agar tidak merepotkan tim', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1118, 224, 'C', 'Memperkenalkan diri, mempelajari peran masing-masing anggota, menyampaikan keahlian yang dapat disumbangkan, dan menanyakan cara kerja tim', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1119, 224, 'D', 'Menunggu diajak berkenalan', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1120, 224, 'E', 'Memperkenalkan diri lalu bekerja sesuai tugas', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1121, 225, 'A', 'Menanyakan kepada rekan mana data yang aman dibagikan', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1122, 225, 'B', 'Menolak seluruh permintaan karena khawatir salah', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1123, 225, 'C', 'Membagikan seluruh data agar proyek lancar', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1124, 225, 'D', 'Membagikan data yang tidak rahasia saja tanpa menjelaskan alasan', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1125, 225, 'E', 'Menjelaskan batasan data yang dapat dibagikan, mengajukan permintaan resmi ke atasan, dan membagikan data yang diizinkan sesuai prosedur', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1126, 226, 'A', 'Menghormati keputusan, meminta masukan alasan penolakan, memperbaiki usulan dengan data tambahan, dan mengajukannya kembali pada kesempatan yang tepat', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1127, 226, 'B', 'Menerima keputusan rapat dan melaksanakannya dengan baik', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1128, 226, 'C', 'Tetap menjalankan usulan Anda secara diam-diam', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1129, 226, 'D', 'Berhenti terlibat dalam rapat berikutnya', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1130, 226, 'E', 'Meminta atasan mengubah keputusan', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1131, 227, 'A', 'Mengambil alih tugasnya tanpa memberi tahu', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1132, 227, 'B', 'Berbicara empat mata untuk mengetahui kendalanya, menawarkan dukungan atau penyesuaian tugas, serta menyepakati tenggat yang jelas', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1133, 227, 'C', 'Membiarkan karena akan selesai juga pada akhirnya', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1134, 227, 'D', 'Mengingatkan di grup tim agar semua disiplin', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1135, 227, 'E', 'Melaporkannya kepada atasan tanpa berbicara dengannya', NULL, 2, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1136, 228, 'A', 'Menghindari tokoh komunitas yang skeptis', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1137, 228, 'B', 'Menjelaskan manfaat program dengan data dan contoh nyata', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1138, 228, 'C', 'Melanjutkan program tanpa melibatkan mereka', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1139, 228, 'D', 'Meminta bantuan kepala desa agar menekan mereka', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1140, 228, 'E', 'Mendengarkan kekhawatiran mereka, menjelaskan manfaat program dengan data, melibatkan mereka dalam perencanaan, dan menindaklanjuti masukan', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1141, 229, 'A', 'Menyanggupi, meminta ringkasan materi dan catatan dari rekan tersebut, mempelajarinya, serta melaporkan hasil rapat kepadanya', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1142, 229, 'B', 'Menolak karena itu bukan tugas Anda', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1143, 229, 'C', 'Menyanggupi dan membaca materi seadanya sebelum rapat', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1144, 229, 'D', 'Menyanggupi tetapi tidak hadir', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1145, 229, 'E', 'Menolak dan menyarankan rekan lain yang lebih menguasai', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1146, 230, 'A', 'Membantah kritik tersebut dengan data tanpa menyimak seluruhnya', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1147, 230, 'B', 'Membalas kritik dengan menyoroti kekurangan instansi peserta tersebut', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1148, 230, 'C', 'Mendengarkan dengan tenang, berterima kasih atas masukan, menjelaskan fakta bila ada kesalahpahaman, dan berjanji menyampaikan kritik kepada pimpinan untuk ditindaklanjuti', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1149, 230, 'D', 'Meminta ketua forum menghentikan pembicaraan peserta itu', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1150, 230, 'E', 'Mendengarkan dan mencatat kritik tersebut untuk dilaporkan', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1151, 231, 'A', 'Menunggu warga yang mendekati Anda', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1152, 231, 'B', 'Mengeluh bahwa adat setempat merepotkan', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1153, 231, 'C', 'Mempelajari adat dan bahasa setempat, bergaul dengan warga, dan menyesuaikan cara berkomunikasi tanpa meninggalkan prinsip kerja', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1154, 231, 'D', 'Menyesuaikan diri seperlunya dengan adat setempat', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1155, 231, 'E', 'Tetap memakai kebiasaan daerah asal dalam semua hal', NULL, 2, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1156, 232, 'A', 'Menanyakan kepada rekan tersebut apakah bisa menyesuaikan waktu ibadahnya', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1157, 232, 'B', 'Menyatakan bahwa rapat tidak dapat diubah', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1158, 232, 'C', 'Mengusulkan perubahan jadwal agar tidak bertabrakan dengan waktu ibadah dan menginformasikannya kepada seluruh peserta', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1159, 232, 'D', 'Menyuruh rekan itu menyusul setelah ibadah tanpa penyesuaian', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1160, 232, 'E', 'Membiarkan jadwal dan mempersilakan rekan itu mengatur sendiri', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1161, 233, 'A', 'Mengajaknya makan siang bersama, memperkenalkannya pada rekan lain, dan mengajaknya dalam kegiatan tim', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1162, 233, 'B', 'Membicarakan kecanggungannya dengan rekan lain', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1163, 233, 'C', 'Mengajaknya makan siang sesekali', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1164, 233, 'D', 'Menganggap itu pilihan pribadinya', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1165, 233, 'E', 'Menunggu ia menyapa lebih dahulu', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1166, 234, 'A', 'Menyampaikan dengan santai bahwa Anda ingin ikut mengobrol, meminta penjelasan arti kata yang tidak dipahami, dan mulai belajar bahasa tersebut', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1167, 234, 'B', 'Meminta rekan memakai bahasa Indonesia saat ada Anda', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1168, 234, 'C', 'Melarang rekan memakai bahasa daerah di kantor', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1169, 234, 'D', 'Menjauh dan mengobrol dengan rekan lain', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1170, 234, 'E', 'Menuduh rekan sengaja mengucilkan Anda', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1171, 235, 'A', 'Menghormati tradisi tersebut, bertanya dengan sopan untuk memahami maknanya, dan mengingatkan warga yang mencibir agar saling menghargai', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1172, 235, 'B', 'Menghormati tradisi tersebut dan tidak ikut mencibir', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1173, 235, 'C', 'Ikut tertawa agar tidak dianggap berbeda', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1174, 235, 'D', 'Melaporkan tradisi tersebut kepada ketua RT sebagai gangguan', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1175, 235, 'E', 'Diam saja dan tidak ikut campur', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1176, 236, 'A', 'Membagikan kembali meme tersebut ke grup lain', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1177, 236, 'B', 'Tidak merespons tetapi tidak ikut tertawa', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1178, 236, 'C', 'Mengingatkan di grup agar tidak membagikan konten SARA', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1179, 236, 'D', 'Mengingatkan secara pribadi bahwa konten tersebut dapat menyinggung dan melanggar etika, serta meminta menghapusnya; bila berulang, melapor kepada atasan', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1180, 236, 'E', 'Ikut tertawa agar suasana tidak canggung', NULL, 2, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1181, 237, 'A', 'Memberikan ucapan dan menerima undangan bila diundang', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1182, 237, 'B', 'Menyindir rekan yang meminta cuti', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1183, 237, 'C', 'Memberikan ucapan, memahami bila rekan tersebut cuti atau ingin merayakan bersama keluarga, dan menawarkan membantu pekerjaan mereka agar acara tetap berjalan', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1184, 237, 'D', 'Mengatakan bahwa semua pegawai harus bekerja seperti biasa', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1185, 237, 'E', 'Menganggap tidak perlu karena hanya sedikit yang merayakan', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1186, 238, 'A', 'Menyerahkan masalah kepada aparat tanpa memfasilitasi dialog', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1187, 238, 'B', 'Mengundang perwakilan pihak berselisih, mendengarkan semua pendapat, mencari titik temu berdasarkan nilai kerukunan, dan melibatkan tokoh masyarakat', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1188, 238, 'C', 'Mendengarkan pihak yang paling banyak pendukungnya', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1189, 238, 'D', 'Menolak menjadi penengah agar tidak ikut terseret', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1190, 238, 'E', 'Mendengarkan kedua pihak lalu memutuskan yang menurut Anda benar', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1191, 239, 'A', 'Menunjuk anggota yang berasal dari suku yang sama dengan Anda', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1192, 239, 'B', 'Menunjuk anggota yang paling dekat dengan Anda', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1193, 239, 'C', 'Menunjuk berdasarkan kompetensi dan pengalaman, serta memastikan semua anggota mendapat kesempatan yang adil secara bergantian', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1194, 239, 'D', 'Menunjuk anggota dari kelompok mayoritas agar tidak ada penolakan', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1195, 239, 'E', 'Menunjuk berdasarkan kompetensi dan pengalaman saja', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1196, 240, 'A', 'Menghindari rekan tersebut', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1197, 240, 'B', 'Menasihati sekilas lalu membiarkan', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1198, 240, 'C', 'Menegur dengan sopan, menjelaskan dampaknya, dan mengajak menggunakan istilah yang menghormati; bila berulang, menyampaikan kepada atasan', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1199, 240, 'D', 'Menegur dengan sopan agar tidak mengulangi', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1200, 240, 'E', 'Ikut tertawa agar akrab', NULL, 2, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1201, 241, 'A', 'Menawarkan pendampingan singkat kepada rekan senior, membuat panduan langkah demi langkah, dan menunjukkan manfaat nyata sistem tersebut dalam pekerjaan mereka', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1202, 241, 'B', 'Meminta atasan mewajibkan rekan senior memakai sistem tersebut', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1203, 241, 'C', 'Mengejek rekan yang tidak mau beralih ke sistem digital', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1204, 241, 'D', 'Membiarkan mereka karena sudah terbiasa dengan cara lama', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1205, 241, 'E', 'Menunjukkan cara memakai sistem tersebut bila mereka bertanya', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1206, 242, 'A', 'Mengklik tautan untuk memastikan apakah benar', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1207, 242, 'B', 'Tidak mengklik tautan dan menghapus email tersebut', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1208, 242, 'C', 'Tidak mengklik tautan, melaporkan email tersebut ke tim keamanan informasi, dan mengingatkan rekan kerja agar waspada terhadap penipuan serupa', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1209, 242, 'D', 'Meneruskan email ke seluruh rekan agar mereka memeriksanya', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1210, 242, 'E', 'Membalas email dan menanyakan keaslian pengirim', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1211, 243, 'A', 'Mengirim melalui aplikasi pesan pribadi karena lebih cepat', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1212, 243, 'B', 'Menggunakan sistem resmi instansi walaupun lebih lama', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1213, 243, 'C', 'Mengirim melalui aplikasi pesan pribadi dengan berkas berkata sandi', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1214, 243, 'D', 'Menggunakan sistem resmi instansi dengan hak akses yang sesuai, dan memberi tahu unit penerima perkiraan waktu agar pekerjaan mereka tetap terencana', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1215, 243, 'E', 'Mengunggah ke penyimpanan daring pribadi lalu membagikan tautannya', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1216, 244, 'A', 'Tidak ikut menyebarkan tetapi juga tidak melakukan apa pun', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1217, 244, 'B', 'Membagikan berita tersebut disertai komentar pribadi', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1218, 244, 'C', 'Mengecek ke sumber resmi lalu menyampaikan koreksi di kolom komentar', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1219, 244, 'D', 'Mengecek ke sumber resmi lalu melaporkannya kepada unit humas agar diklarifikasi melalui kanal resmi, dan tidak ikut menyebarkannya', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1220, 244, 'E', 'Membagikan berita tersebut karena sudah banyak yang membagikan', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1221, 245, 'A', 'Menggunakannya hanya bila atasan meminta', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1222, 245, 'B', 'Memanfaatkannya untuk draf awal dan memeriksa hasilnya sekilas', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1223, 245, 'C', 'Menggunakan hasilnya apa adanya karena dianggap sudah benar', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1224, 245, 'D', 'Memanfaatkannya untuk draf awal tanpa memasukkan data rahasia atau pribadi, lalu memeriksa dan memperbaiki hasilnya sebelum digunakan serta tetap bertanggung jawab atas isi dokumen', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1225, 245, 'E', 'Memasukkan dokumen rahasia agar hasil lebih akurat', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1226, 246, 'A', 'Meminta warga bersabar tanpa tindak lanjut', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1227, 246, 'B', 'Mengumpulkan keluhan warga lalu meneruskannya kepada tim pengembang', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1228, 246, 'C', 'Menyarankan warga mengurus secara langsung ke kantor tanpa melapor', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1229, 246, 'D', 'Mengumpulkan data keluhan (waktu, jenis kendala), melaporkannya kepada tim pengembang dengan usulan solusi sementara, dan memberi informasi jam layanan yang lebih lancar kepada warga', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1230, 246, 'E', 'Menyalahkan tim pengembang di grup kantor', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1231, 247, 'A', 'Meminta panitia membantu peserta tersebut', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1232, 247, 'B', 'Membiarkan karena peserta harus belajar sendiri', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1233, 247, 'C', 'Membantu melalui pesan pribadi dengan panduan singkat atau meminta panitia membantu tanpa menghentikan rapat, lalu memastikan ia dapat mengikuti sampai selesai', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1234, 247, 'D', 'Menghentikan rapat sampai peserta tersebut dapat bergabung', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1235, 247, 'E', 'Menyarankan peserta tersebut mengikuti dari ponsel saja', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1236, 248, 'A', 'Menolak memberi kata sandi, menawarkan membuka akses dan mendampingi langsung penggunaannya atas persetujuan atasan, atau meminta ia memakai akun resmi miliknya', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1237, 248, 'B', 'Memberi kata sandi lalu mengubahnya setelah dipakai', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1238, 248, 'C', 'Menolak memberi kata sandi dan menyarankan memakai perangkat lain', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1239, 248, 'D', 'Memberi kata sandi karena percaya pada rekan tersebut', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1240, 248, 'E', 'Menyimpan kata sandi di kertas yang ditempel di laptop agar mudah dipinjam', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1241, 249, 'A', 'Mempelajari sendiri melalui kursus daring dan mengerjakan sesuai kemampuan', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1242, 249, 'B', 'Mengerjakan sebisanya agar tugas selesai pada tenggat', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1243, 249, 'C', 'Menyusun rencana belajar, meminta bimbingan rekan yang berpengalaman, mengerjakan tugas bertahap, dan melaporkan kemajuan kepada atasan secara berkala', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1244, 249, 'D', 'Mengatakan bahwa tugas tersebut bukan bidang Anda', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1245, 249, 'E', 'Meminta atasan memberikan tugas tersebut kepada orang lain', NULL, 2, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1246, 250, 'A', 'Segera menghubungi atasan, menjelaskan kesalahannya, mengirim laporan perbaikan, dan memeriksa ulang proses agar tidak terulang', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1247, 250, 'B', 'Mengirim laporan perbaikan tanpa menjelaskan kesalahan sebelumnya', NULL, 4, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1248, 250, 'C', 'Menunggu hingga rapat selesai lalu memperbaiki', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1249, 250, 'D', 'Berharap atasan tidak menyadari kesalahan tersebut', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1250, 250, 'E', 'Menyalahkan sumber data yang keliru', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1251, 251, 'A', 'Menjalankan perintah agar tidak berselisih dengan atasan', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1252, 251, 'B', 'Menjelaskan dengan sopan bahwa pengadaan harus mengikuti ketentuan, mengusulkan proses yang sesuai aturan, dan melapor melalui jalur resmi bila tetap dipaksa', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1253, 251, 'C', 'Menyarankan atasan menanyakan kepada bagian hukum', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1254, 251, 'D', 'Menjalankan perintah dan meminta bagian dari keuntungan rekanan', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1255, 251, 'E', 'Menjelaskan dengan sopan bahwa prosedur harus diikuti', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1256, 252, 'A', 'Menawarkan bantuan kepada rekan setelah berkoordinasi dengan atasan, dan membantu bagian yang paling membutuhkan sesuai kemampuan', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1257, 252, 'B', 'Menunggu rekan meminta bantuan', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1258, 252, 'C', 'Mengerjakan hal lain yang tidak mendesak', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1259, 252, 'D', 'Beristirahat karena tugas sendiri sudah selesai', NULL, 1, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1260, 252, 'E', 'Menawarkan bantuan kepada rekan tersebut', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1261, 253, 'A', 'Mendengarkan dan memperbaiki bagian yang memang perlu diperbaiki', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1262, 253, 'B', 'Membicarakan atasan dengan rekan setelah rapat', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1263, 253, 'C', 'Diam dan menyimpan kekesalan', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1264, 253, 'D', 'Menjelaskan pembelaan langsung di rapat', NULL, 3, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1265, 253, 'E', 'Mendengarkan hingga selesai, mengucapkan terima kasih, lalu meminta waktu berbicara secara pribadi untuk memperjelas bagian yang tidak sesuai dengan data pendukung', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1266, 254, 'A', 'Mendaftar dan mengikuti seluruh sesi pelatihan', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1267, 254, 'B', 'Tidak mendaftar karena mengganggu waktu istirahat', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1268, 254, 'C', 'Menunggu pelatihan lain yang jadwalnya lebih nyaman', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1324, 265, 'D', 'Menyiapkan materi dan menyampaikannya dengan jelas', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1269, 254, 'D', 'Mendaftar dan mengikuti seluruh sesi, mengatur ulang jadwal pribadi, lalu membagikan ilmu yang diperoleh kepada rekan di kantor', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1270, 254, 'E', 'Mengikuti sesi hari kerja saja', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1271, 255, 'A', 'Mengerjakan keduanya sekaligus tanpa perencanaan', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1272, 255, 'B', 'Menunda keduanya sambil menunggu arahan atasan', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1273, 255, 'C', 'Mengerjakan laporan pimpinan lebih dahulu lalu meminta perpanjangan kepada warga tanpa alasan', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1274, 255, 'D', 'Menyelesaikan tugas yang menurut Anda paling mudah lebih dahulu', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1275, 255, 'E', 'Menyusun prioritas berdasarkan batas waktu dan dampak, mengomunikasikan kepada atasan, meminta bantuan rekan untuk satu tugas bila perlu, dan menyelesaikan keduanya tepat waktu', NULL, 5, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1276, 256, 'A', 'Menuduh petugas kebersihan sebagai penyebabnya', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1277, 256, 'B', 'Segera melapor kepada atasan atau bagian perlengkapan, menjelaskan kronologinya, dan menawarkan ikut bertanggung jawab atas perbaikan', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1278, 256, 'C', 'Melapor kepada bagian perlengkapan', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1279, 256, 'D', 'Menyembunyikan kerusakan tersebut', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1280, 256, 'E', 'Memperbaiki sendiri tanpa memberi tahu siapa pun', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1281, 257, 'A', 'Menerima tetapi tidak menangani proyek rekanan tersebut', NULL, 3, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1282, 257, 'B', 'Menolak tawaran karena berpotensi menimbulkan benturan kepentingan, atau berkonsultasi dengan atasan dan unit kepatuhan sebelum mengambil keputusan', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1283, 257, 'C', 'Menerima dan memanfaatkan informasi instansi untuk membantu perusahaan', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1284, 257, 'D', 'Menerima dan merahasiakannya dari atasan', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1285, 257, 'E', 'Menolak tawaran karena fokus pada pekerjaan di instansi', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1286, 258, 'A', 'Memberi informasi karena teman dekat dan tidak akan menyebarkannya', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1287, 258, 'B', 'Menjual informasi tersebut kepada teman', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1288, 258, 'C', 'Memberi petunjuk umum tanpa menyebut isi dokumen', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1289, 258, 'D', 'Menolak memberi informasi, menjelaskan bahwa dokumen bersifat rahasia sampai diumumkan resmi, dan menyarankan teman memantau pengumuman resmi', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1290, 258, 'E', 'Menolak memberi informasi dengan alasan tidak bisa membahasnya', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1291, 259, 'A', 'Mengingatkan secara pribadi bahwa tindakan tersebut melanggar kode etik ASN dan nilai persatuan, serta melaporkannya kepada atasan atau unit etik bila tidak berubah', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1292, 259, 'B', 'Menyetujui unggahan tersebut dengan memberi tanda suka', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1293, 259, 'C', 'Mengingatkan secara pribadi agar menghapus unggahan', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1294, 259, 'D', 'Mengabaikan karena itu akun pribadinya', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1295, 259, 'E', 'Menyebarkan tangkapan layar unggahan tersebut di grup kantor', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1296, 260, 'A', 'Mengikuti kegiatan tersebut agar tidak dikucilkan', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1297, 260, 'B', 'Menghadiri sekali untuk mengetahui isinya', NULL, 3, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1298, 260, 'C', 'Menolak tetapi tidak menyampaikan alasan', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1299, 260, 'D', 'Menolak ajakan dengan tegas, menjelaskan alasan setia pada Pancasila, dan melaporkan kegiatan tersebut kepada pihak berwenang bila terindikasi menyebarkan paham radikal', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1300, 260, 'E', 'Menolak ajakan dengan tegas dan menjauh dari kelompok tersebut', NULL, 4, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1301, 261, 'A', 'Menengahi dengan tenang, mengingatkan bahwa perbedaan pilihan politik harus dihormati dan ASN harus netral, lalu mengembalikan rapat pada agenda', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1302, 261, 'B', 'Mendiamkan karena itu urusan mereka', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1303, 261, 'C', 'Ikut berdebat membela pihak yang menurut Anda benar', NULL, 1, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1304, 261, 'D', 'Menengahi dengan meminta keduanya menenangkan diri', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1305, 261, 'E', 'Meminta salah satu peserta keluar dari rapat', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1306, 262, 'A', 'Mendokumentasikan, melepas atau mengamankannya bila aman, dan melaporkannya kepada ketua RT/RW atau pihak kepolisian untuk ditindaklanjuti', NULL, 5, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1307, 262, 'B', 'Ikut menyebarkan selebaran tersebut', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1308, 262, 'C', 'Membiarkan karena tidak menyangkut diri sendiri', NULL, 2, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1309, 262, 'D', 'Melaporkan kepada ketua RT/RW', NULL, 4, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1310, 262, 'E', 'Memotretnya dan mengunggah ke media sosial untuk memberi peringatan', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1311, 263, 'A', 'Mengikuti satu pertemuan agar tidak menyinggung', NULL, 2, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1312, 263, 'B', 'Bergabung karena merasa tidak enak', NULL, 1, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1313, 263, 'C', 'Menolak dan menjaga jarak dari kerabat tersebut', NULL, 4, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1314, 263, 'D', 'Menolak dengan tegas, mengajak berdialog dengan damai untuk menunjukkan nilai kebinekaan, dan melibatkan keluarga atau tokoh masyarakat bila perlu', NULL, 5, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1315, 263, 'E', 'Mendengarkan tanpa menyatakan sikap', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1316, 264, 'A', 'Menegur pelaku dengan sopan agar berhenti', NULL, 4, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1317, 264, 'B', 'Menegur pelaku dengan sopan, mendampingi kolega, dan melaporkan kepada atasan atau unit etik bila ejekan berlanjut', NULL, 5, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1318, 264, 'C', 'Mendampingi kolega tetapi tidak menegur pelaku', NULL, 3, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1319, 264, 'D', 'Menyuruh kolega mengabaikan ejekan', NULL, 2, NULL, 4, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1320, 264, 'E', 'Ikut tertawa agar tidak dikucilkan', NULL, 1, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1321, 265, 'A', 'Menolak karena merasa topiknya sensitif', NULL, 1, NULL, 1, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1322, 265, 'B', 'Meminta pihak lain menggantikan Anda', NULL, 2, NULL, 2, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1323, 265, 'C', 'Menyiapkan materi berbasis data dan contoh nyata, menggunakan bahasa yang mudah dipahami, melibatkan tokoh agama dan tokoh pemuda, serta membuka sesi dialog', NULL, 5, NULL, 3, '2026-12-12 08:27:21', '2026-12-12 08:27:21');
INSERT INTO public.question_options VALUES (1325, 265, 'E', 'Menyampaikan seadanya karena waktu persiapan terbatas', NULL, 3, NULL, 5, '2026-12-12 08:27:21', '2026-12-12 08:27:21');


ALTER TABLE public.question_options ENABLE TRIGGER ALL;

--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.categories_id_seq', 26, true);


--
-- Name: question_options_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.question_options_id_seq', 1325, true);


--
-- Name: questions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.questions_id_seq', 265, true);


--
-- Name: stimuli_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.stimuli_id_seq', 1, true);


--
-- PostgreSQL database dump complete
--

\unrestrict tomyvhZ54oeZbEuF4iOUEaILZszgpdXge96DNz6zK63eXljDM5Y0huFZ8sOumMi

