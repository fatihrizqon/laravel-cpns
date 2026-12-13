# UAT Laravel CPNS · 13 Desember 2026

## Retest ketiga · Autosave dan timer

**Lulus untuk skenario yang diuji.** Chrome headless 8/8. SQLite in-memory 29/29 tes bawaan dan 13/13 FlowTest (219 assertion). PostgreSQL terakhir diuji pada iterasi kedua. Perubahan aplikasi iterasi ini hanya pada tampilan ujian.

| Kasus | Hasil aktual |
|---|---|
| UAT-06 · slow | Tidak ada submit saat request tertunda. Satu submit setelah sukses |
| UAT-07 · offline | Dua request gagal, submit ditahan, peserta dapat mencoba lagi atau kembali |
| UAT-07 · recover | Retry sukses, tepat satu submit |
| UAT-08 · timerFail | Timer mengunci soal, mencoba ulang, menampilkan peringatan dan menahan submit jika tetap gagal |
| UAT-09 · flag | Request kedua memuat pilihan yang belum tersimpan bersama tanda ragu-ragu |
| UAT-10 · zero | Timer mulai dari nol tanpa error dan memanggil submit sekali |
| clear | Hapus jawaban mengirim null meski penyimpanan pilihan sebelumnya gagal |
| hung | Request menggantung dibatalkan setelah 3,5 detik per percobaan. Dua kegagalan menampilkan opsi retry dengan soal terkunci |

### Jalankan ulang dari root proyek

Gunakan konfigurasi Laravel tanpa cache dan database pengujian terisolasi. Chrome memakai profil sementara. Di luar macOS, atur CHROME_BIN ke executable Chrome.

```sh
fixture=$(mktemp)
DB_URL='' DB_CONNECTION=sqlite DB_DATABASE=:memory: QA_EXAM_HTML="$fixture" vendor/bin/phpunit qa/FlowTest.php &&
python3 qa/autosave.py "$fixture"
```

Simulasi memakai HTML render Laravel dengan fetch, waktu, dan submit yang diinstrumentasi. Belum mengukur skor akhir lewat jaringan nyata. Perubahan belum terkonfirmasi disimpan di memori tab. Menutup atau memuat ulang tab dapat menghilangkannya. Batas penerimaan tetap mengikuti server, termasuk toleransi 5 detik. Retry setelah batas itu tidak menjamin jawaban diterima.

## Riwayat sebelum perbaikan autosave

**Retest kedua · NO-GO untuk ujian resmi.** Working tree lokal termasuk perubahan staged, unstaged dan middleware baru. Enam dari tujuh skenario awal lulus sesuai langkah reproduksi awal. UAT-07 masih gagal dan tiga variasi tambahan gagal. Asumsi akses peserta tanpa role adalah tidak boleh melihat daftar pengguna.

## Hasil retest kedua

PHP 8.5.12, PHPUnit 13.4.3. Di masing-masing SQLite in-memory dan PostgreSQL sementara, suite bawaan lulus 29/29 (81 assertion) dan FlowTest lulus 13/13 (138 assertion). Chrome headless lulus 2 dari 6 simulasi. Hasil database yang sama tidak dihitung dua kali.

| ID | Status | Bukti retest |
|---|---|---|
| UAT-01 | Lulus | Login username akun status 0 tetap guest |
| UAT-02 | Lulus | Setelah status berubah menjadi 0, akses /exam diarahkan ke login pada tes actingAs |
| UAT-03 | Lulus | Akun tanpa role mendapat 403 pada daftar pengguna. Akses staff dan accountant belum divalidasi terhadap kebijakan bisnis |
| UAT-04 | Lulus | Pertukaran label A/B tersimpan pada soal dengan opsi ID 9–12 |
| UAT-05 | Lulus | Jawaban dua menit setelah mulai ujian satu menit mendapat 409 dan status expired tersimpan |
| UAT-06 | Lulus untuk respons lambat yang berhasil | Chrome mencatat nol submit selama fetch tertunda, lalu satu submit setelah konfirmasi simpan |
| UAT-07 | Gagal · P0 | Saat offline, klik Selesai lalu konfirmasi. Dua request gagal, form tetap submit satu kali dengan indikator gagal. Kontrol positif lulus ketika request kedua berhasil |
| UAT-08 | Gagal · P0 | Pilih jawaban saat offline, lalu waktu habis. Hanya satu request gagal, tanpa retry, form tetap submit |
| UAT-09 | Gagal · P0 | Penyimpanan pilihan gagal, kemudian tandai ragu-ragu pada soal yang sama saat koneksi pulih. Hanya flag yang sukses, UI menampilkan Tersimpan tanpa mengirim ulang pilihan |
| UAT-10 | Gagal · P1 | Muat halaman dengan seconds_left = 0. tick membaca chain sebelum inisialisasi sehingga muncul ReferenceError dan render awal terhenti |

### Kriteria penutupan

- UAT-07 dan 08. Di resources/views/exam/take.blade.php baris 81 dan 164–169, periksa hasil antrean sebelum submit. Saat masih ada waktu, sediakan kesempatan retry jika gagal. Saat waktu habis, hentikan perubahan dan rekonsiliasi jawaban sesuai tenggat server. Tampilkan data yang belum dikonfirmasi. Uji pula request yang tidak pernah selesai.
- UAT-09. Di baris 97–100, bedakan perubahan option_id dan is_flagged. Status Tersimpan hanya valid setelah semua perubahan terkonfirmasi.
- UAT-10. Inisialisasi antrean sebelum tick pertama. Uji pembukaan di detik terakhir dan pastikan finalisasi atau redirect terjadi tepat sekali.

### Metode browser

HTML exam.take dirender ulang dari fixture test_exam terbaru. Chrome menggunakan dokumen lokal dengan fetch dan waktu simulasi serta pencatat submit. Kasus nol detik menggunakan payload sintetis. Observasi menunjukkan pemanggilan submit dan status UI. Kehilangan nilai di server belum diukur. Simulasi browser tidak dijalankan oleh FlowTest.

## Riwayat pengujian awal sebelum perbaikan

PHP 8.5.12, PHPUnit 13.4.3. Suite bawaan lulus 29/29 (81 assertion) di masing-masing SQLite in-memory dan PostgreSQL sementara. Suite tambahan FlowTest lulus 8/13 (136 assertion dijalankan) di masing-masing database. Dua simulasi Chrome headless gagal. Pengulangan pada database berbeda dihitung sebagai skenario yang sama.

| Tes HTTP Laravel | Hasil di kedua database |
|---|---|
| registration_to_logout | Lulus. Tamu diarahkan login, registrasi, login username, dashboard, profil, logout, data sementara hilang dan dashboard kembali terlindungi |
| limit | Lulus. Lima kegagalan akun lain melalui field login tidak memblokir akun valid di IP sama |
| draft | Lulus. Paket kosong mendapat peringatan, tetap draft dan tidak dapat dimulai |
| exam | Lulus. Administrator membuat dan menerbitkan paket. Mulai ulang berurutan memakai attempt sama, tiga jawaban benar menghasilkan 15 dan lulus. Submit ulang tidak menggandakan skor. Jawaban setelah submit mendapat 409. Hasil, unduhan XLSX dan tampilan cetak merespons sukses |
| owner | Lulus. Enam operasi atas attempt milik akun lain ditolak |
| clear_and_resume | Lulus. Tandai, hapus jawaban, buka kembali halaman |
| mixed_scores | Lulus. Satu benar dan dua kosong menghasilkan 5, tidak lulus, filter TWK sesuai |
| expiry_job | Lulus. Menjalankan command secara manual mengubah status menjadi expired |
| lock, active_lock, role, options, timeout | Gagal. Lihat UAT-01 sampai UAT-05 |

### Defek awal dan kriteria retest

| ID | Prioritas | Langkah dan hasil aktual | Kriteria lulus |
|---|---|---|---|
| UAT-01 | P0 | Login dengan akun status 0 berhasil. LoginRequest::authenticate tidak memeriksa status | Akun tetap guest, termasuk saat menggunakan email |
| UAT-02 | P0 | Buka /exam sebagai user aktif, ubah status menjadi 0, buka lagi. HTTP 200 | Akses dihentikan dan sesi berakhir. Tes memakai actingAs, ulangi juga lewat dua browser |
| UAT-03 | P0 | Akun factory tanpa role membuka /dashboard/users dan mendapat 200 | Akses ditolak sesuai matriks hak. Tes mengharapkan 403. Operasi tulis admin oleh peserta belum diuji |
| UAT-04 | P1 | Administrator menukar label A/B pada soal ketiga dengan opsi ID 9–12 setelah paket dimulai. HTTP 500, HasMany::values() tidak tersedia di QuestionController::saveOptions | Jika edit diperbolehkan, ambil collection sebelum values dan pastikan label tersimpan unik. Jika soal dibekukan, tampilkan penolakan terkontrol. Uji pula pada draft |
| UAT-05 | P1 | Ujian satu menit, majukan waktu dua menit, kirim autosave. HTTP 409 tetapi database masih ongoing | Status expired dan nilai disimpan satu kali tanpa menunggu navigasi. AttemptClosedException di dalam transaksi saveAnswer membatalkan finalize. Kembalikan hasil transaksi sebelum memberi sinyal penutupan |
| UAT-06 | P0 | Pilih jawaban, tahan respons fetch, majukan timer hingga habis. Form submit dipanggil ketika indikator masih Menyimpan… | Pastikan perubahan terakhir yang memenuhi tenggat diproses sebelum nilai dikunci. Verifikasi skor di server dengan jaringan lambat |
| UAT-07 | P0 | Pilih jawaban, simulasikan fetch gagal, klik Selesai lalu konfirmasi. Form submit dipanggil saat indikator Gagal menyimpan | Tampilkan perubahan yang belum tersimpan, beri kesempatan retry selama waktu tersedia dan jangan diam-diam memfinalisasi jawaban lama |

## Pengulangan

Jalankan dari root proyek dengan konfigurasi Laravel tanpa cache dan database pengujian terisolasi. RefreshDatabase menjalankan migrasi ulang. Hindari memakai database kerja. Suite tambahan berada di luar tests agar tidak mengubah suite bawaan.

```sh
DB_URL='' DB_CONNECTION=sqlite DB_DATABASE=:memory: vendor/bin/phpunit qa/FlowTest.php
```

Untuk PostgreSQL gunakan instance pengujian kosong dengan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME dan DB_PASSWORD khusus tes. Server sementara sesi ini sudah dihentikan.

Chrome memakai HTML hasil render exam.take dari fixture test_exam, tanpa aset Vite. Fetch, jam, interval dan submit diinstrumentasi untuk mengamati pemanggilan submit tanpa mengirim form. Kedua kasus membuktikan urutan event. Kehilangan nilai pada server nyata belum diukur.

## Batas sign-off

Belum diuji penuh dari browser ke server, koneksi paralel, pengiriman email nyata, worker impor dan notifikasi, jadwal otomatis, isi file hasil, atau akurasi statistik bulanan. Pengujian ulang perlu mencakup defek yang masih terbuka, kedua database, dan alur browser dengan data nilai yang dicocokkan ke laporan. Persetujuan bisnis tetap pada pemilik aplikasi.
