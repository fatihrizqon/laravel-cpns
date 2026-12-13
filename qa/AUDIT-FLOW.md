# Audit alur Laravel CPNS

13 Desember 2026 · Fokus pada kegagalan alur, integritas nilai, dan batas akses.

## Cakupan dan bukti

- PHPUnit bawaan lulus 29 tes dengan 81 assertion pada PHP 8.5 dan SQLite in-memory. Cakupannya termasuk register, login, reset dan konfirmasi password, verifikasi email, profil, logout, serta ekspor dan impor soal.
- Pemeriksaan HTTP sementara memakai Laravel TestCase, RefreshDatabase dan akun factory tanpa role tambahan. Dari 17 halaman, 16 merespons 200 termasuk daftar modul dashboard, form tambah, form impor soal, notifikasi, profil, dan daftar ujian. Dashboard utama merespons 500. Pemeriksaan lain mengonfirmasi login akun berstatus 0 dan sisa data sesi logout.
- Pengujian tidak menjalankan JavaScript browser, PostgreSQL lokal, MySQL, worker antrean, pengiriman email asli, atau beban paralel. Temuan selain observasi di atas berasal dari penelusuran kode. Prioritas mengasumsikan peserta yang mendaftar sendiri tidak boleh mengelola data administratif.

## Alur normal

Registrasi → halaman login → autentikasi dengan username atau email → dashboard. Pengelola menyiapkan kategori, stimulus opsional, soal dan opsi, lalu mengisi bagian paket dan menerbitkannya. Peserta memilih paket di /exam, memulai atau melanjutkan ujian, menyimpan jawaban, menyelesaikan ujian, melihat hasil dan mengunduh laporan. Profil dan logout tersedia selama sesi aktif.

## P0 — Batas akses dan integritas hasil

1. **Akun tanpa role dapat membuka area pengelola.** Daftar pengguna dan form admin merespons 200. Di routes/web.php grup dashboard hanya memakai auth. Permission yang dibuat DatabaseSeeder belum diterapkan pada operasi pengguna, bank soal, impor, ekspor dan penerbitan paket. Operasi tulis dinilai dari kode. Terapkan policy per aksi, tetapkan hak peserta saat registrasi dan arahkan peserta ke /exam. Uji matriks tamu, peserta dan pengelola termasuk operasi tulis dan ekspor. Pertahankan pemeriksaan pemilik pada AttemptPolicy dan NotificationController.
2. **Lock tidak menghentikan akses.** Dashboard/UserController.php bagian lock mengubah status menjadi 0. Requests/Auth/LoginRequest.php baris 43–46 hanya memakai identitas dan password. Login status 0 berhasil pada tes sementara. Bootstrap juga belum memeriksa status sesi aktif. Tolak login nonaktif dan periksa ulang status pada request terautentikasi, termasuk remember me. Uji lock saat peserta sedang ujian dan tentukan cara menyelesaikan attempt yang tertinggal.
3. **Jawaban terakhir bisa hilang.** resources/views/exam/take.blade.php baris 81–97 dan 158. Timer langsung mengirim form meski antrean belum selesai. Submit manual menunggu antrean, tetapi catch menyerap kegagalan. Sukses berikutnya dapat menampilkan Tersimpan meski jawaban sebelumnya gagal. Simpan status per soal, ulangi perubahan yang belum dikonfirmasi, dan gunakan satu prosedur submit dengan batas waktu server. Uji dua perubahan cepat, koneksi putus lalu pulih, sesi habis, dan timer mencapai nol saat respons tertunda.
4. **Jawaban dan skor bisa berbeda.** AttemptService.php baris 121–170. Finalisasi mengunci attempt, tetapi saveAnswer membaca status dari objek sebelumnya dan menulis tanpa kunci yang sama. Penulisan terlambat bisa mengubah opsi sesudah nilai dihitung. Di dalam transaksi, kunci ulang attempt sebelum memeriksa status dan tenggat, lalu simpan jawaban. Uji dua koneksi PostgreSQL untuk memastikan jawaban sesudah penutupan ditolak dan skor cocok dengan opsi tersimpan.

## P1 — Proses yang dapat gagal atau menghasilkan data keliru

5. **Edit opsi berisiko 500 di PostgreSQL.** Dashboard/QuestionController.php baris 128–136 mengubah label sementara menjadi garis bawah diikuti ID. ID 10 menghasilkan _10 sepanjang tiga karakter, sedangkan migrasi create_question_options_table membatasi label dua karakter. Gunakan label sementara unik yang muat dan belum terpakai. Normalisasi huruf sebelum validasi distinct agar a dan A tidak bertabrakan. Uji simpan ulang tanpa perubahan, pertukaran label, dan ID dua digit pada PostgreSQL.
6. **Isi ujian dapat berubah setelah publikasi.** PackageService.php bagian eligible memeriksa status, jumlah opsi dan skor saat memilih soal. publishIssues hanya menghitung kelengkapan bagian. AttemptService menyimpan urutan dan skor opsi tetapi examPayload membaca teks dan opsi terbaru. Opsi yang dihapus bisa hilang dari tampilan. Jika pernah dipilih, restrictOnDelete di create_attempt_answers_table dapat menggagalkan penghapusan massal di saveOptions. Validasi ulang saat publikasi dan mulai, gunakan versi soal tetap untuk ujian dan pembahasan, serta tampilkan pesan saat penghapusan ditolak. Uji edit soal sebelum mulai, saat ujian, dan setelah selesai.
7. **Ujian ditinggal bisa tetap ongoing.** Perintah exam:finalize-expired tersedia tetapi jadwal tidak ditemukan di routes/console.php atau bootstrap/app.php. Cron eksternal belum diverifikasi. exam/index.blade.php menentukan tombol Lanjutkan dari status saja. Jadwalkan perintah dan pantau eksekusinya. Uji tutup browser sampai lewat tenggat dan pastikan nilai muncul sekali. Selaraskan masa toleransi saveAnswer dengan take yang langsung menutup ujian lewat waktu.
8. **Logout menyisakan data sesi.** Auth/AuthenticatedSessionController.php baris 35–41 mengeluarkan user dan mengganti token CSRF. Tes memastikan guest tetapi penanda question_import_demo tetap ada. Pratinjau impor dan waktu konfirmasi password juga memakai sesi. Gunakan invalidate sebelum regenerateToken seperti ProfileController::destroy. Uji pergantian akun di browser sama dan pastikan data akun lama hilang.
9. **Pembatasan login tercampur antar akun.** Form login mengirim login, sedangkan LoginRequest::throttleKey membaca email. Pengguna di jaringan ujian dengan IP bersama berbagi penghitung kegagalan. Gunakan identitas login yang sudah dinormalisasi dan IP. Uji dua akun dari IP yang sama.
10. **Dashboard gagal setelah login pada SQLite.** DashboardController::getChartData memakai EXTRACT(MONTH FROM finished_at). Tes GET /dashboard menghasilkan SQL error dekat FROM. PostgreSQL lokal mendukung sintaks tersebut. Gunakan agregasi sesuai driver atau jalankan CI dengan PostgreSQL. Tes login harus mengikuti redirect sampai halaman akhir.
11. **Impor pengguna melaporkan sukses berlebih.** UsersImport::processBatch memakai insertOrIgnore, sementara BaseImport.php baris 169–173 menghitung seluruh baris yang dikirim. Gunakan jumlah aktual yang masuk dan laporkan duplikat. Uji satu pengguna baru dan satu duplikat. Notifikasi harus menunjukkan satu tersimpan dan satu dilewati.
12. **Statistik pertumbuhan menyesatkan.** DashboardController::getUserStats membandingkan total sepanjang waktu dengan satu bulan. startOfMonth dan endOfMonth memodifikasi objek Carbon yang sama sehingga kedua batas bisa menjadi akhir bulan. Gunakan CarbonImmutable, subMonthNoOverflow dan rentang dua periode sebanding. Gunakan finished_at untuk ujian selesai. Uji pergantian tahun, tanggal 31, dan bulan tanpa data.

## P2 — Konsistensi dan kompatibilitas

13. **Registrasi dan login tidak selalu cocok.** RegisteredUserController menerima username berbentuk email, sedangkan LoginRequest selalu membacanya sebagai email. Username otomatis juga dibuat setelah validasi unik sehingga benturan dapat menjadi exception. Samakan aturan identitas, tangani benturan otomatis dan uji username kosong serta username berbentuk email. Login selalu menuju dashboard walau pengguna awalnya membuka tautan ujian. Gunakan intended dengan tujuan cadangan sesuai role.
14. **Verifikasi email belum menjadi syarat.** User tidak mengimplementasikan MustVerifyEmail dan rute memakai auth saja. Jika verifikasi wajib, aktifkan kontrak, notifikasi dan middleware verified bersama-sama. Jika opsional, dokumentasikan perilakunya.
15. **Mulai ganda pada MySQL.** Migrasi create_attempts_table baris 44–51 hanya membuat indeks unik bersyarat pada PostgreSQL dan SQLite. MySQL di .env.example tidak memiliki jaminan yang diandalkan AttemptService::start. Bila mendukung MySQL, serialisasi pembuatan dan periksa ulang attempt aktif dalam transaksi. Uji klik ganda bersamaan.

## Urutan verifikasi sebelum rilis

1. Pastikan peserta tidak dapat melakukan administrasi, lock berlaku pada sesi baru dan lama, serta logout membersihkan sesi.
2. Jalankan alur pengelola di PostgreSQL dari impor hingga publikasi, termasuk edit opsi ber-ID dua digit dan duplikat impor.
3. Jalankan ujian di browser dengan jaringan lambat dan dua tab. Cocokkan jawaban terakhir yang diakui server dengan skor, pembahasan, Excel dan tampilan cetak.
4. Tutup browser tanpa submit, periksa penutupan otomatis dan statistik. Ulangi tes login dengan mengikuti redirect pada setiap driver yang didukung.
