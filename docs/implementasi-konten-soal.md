# Rencana implementasi konten soal CPNS

Dokumen kerja untuk pengembang, QA, dan pengelola bank soal. Acuan kode `5364edf`, 15 Desember 2026. Semua perubahan di bawah adalah rencana. Nama layanan, tabel tambahan, dan pengaturan fitur merupakan usulan.

**Mulai dari fase 0 dan 1A.** Soal yang tampak benar di halaman pratinjau masih bisa gagal masuk paket jika akar subtes kosong. Selesaikan verifikasi alur itu sebelum memperluas editor. Jangan aktifkan penulisan format baru di produksi sampai halaman ujian, hasil, cetak, dan ekspor dapat membacanya.

## 1. Peta pekerjaan

| Urutan | Hasil yang harus tersedia | Syarat melanjutkan |
|---|---|---|
| 0 | Data uji dan tes perilaku lama | Hasil awal tercatat, risiko bisa direproduksi |
| 1A | Validasi kategori, paket dan perlindungan riwayat | Soal hasil impor masuk subtes yang tepat, perubahan bank aman |
| 1B | Model media, format dan renderer bersama | Data lama terbaca, pembahasan terisolasi |
| 1C | Impor dan ekspor XLSX | Tidak ada gambar hilang, tertukar atau ganda |
| 2 | Tampilan peserta, zoom dan navigasi | Identitas jawaban, waktu, dan nilai tetap benar |
| 3 | Editor admin dan pratinjau | Semua jalur input memakai validasi yang sama |
| 4 | Hasil, pembahasan, cetak dan ekspor peserta | Skor dan label konsisten di semua keluaran |
| 5 | Uji penerimaan, peluncuran dan pemulihan | Uji menyeluruh dan simulasi pemulihan lulus |

Setiap baris dapat menjadi satu atau beberapa PR. Pisahkan migrasi, perubahan perilaku, dan pengisian data lama agar bisa diperiksa sendiri. Kerjakan pengujian pada PR yang mengubah perilaku. Fase 4 dapat dimulai setelah kontrak data fase 2 stabil.

## 2. Kondisi awal dan risiko

| Area | Bukti di repositori | Risiko dan tindakan |
|---|---|---|
| Impor | [QuestionImportService](../app/Services/QuestionImportService.php) menyimpan satu drawing per baris dan kolom, membaca gambar soal dan opsi, menetapkan format text | Gambar pada koordinat sama tertimpa, gambar pembahasan terlewat. Gunakan daftar per sel dan inventaris sebelum validasi |
| Ekspor | [QuestionsExport](../app/Exports/QuestionsExport.php) memakai D untuk gambar soal dan H untuk opsi A, header berada di E dan I | Gambar menempel pada status atau skor. Hitung koordinat dari nama header. Uji file fisik karena toleransi importer dapat menutupi kesalahan |
| Kelayakan | Importer mengisi category_id tanpa scored_root_id. [PackageService](../app/Services/PackageService.php) menyaring berdasarkan scored_root_id | Impor berhasil tetapi stok paket tidak bertambah. Buktikan dengan kategori bertingkat |
| Admin | [QuestionController](../app/Http/Controllers/Dashboard/QuestionController.php) memiliki saveOptions yang menghapus opsi yang tidak dikirim. Ada pula [controller opsi](../app/Http/Controllers/Dashboard/QuestionOptionController.php) terpisah | Simpan parsial bisa menghilangkan opsi. Lindungi semua jalur, termasuk impor opsi dan edit stimulus |
| Ujian | [AttemptService](../app/Services/AttemptService.php) menyimpan urutan dan skor, membaca isi dari relasi bank saat membangun payload | Teks, media dan opsi yang belum dipilih dapat berubah ketika peserta memuat ulang |
| Tampilan | [take.blade.php](../resources/views/exam/take.blade.php) memakai JavaScript dan innerHTML. [Hasil](../resources/views/exam/result.blade.php) dan [cetak](../resources/views/exam/result-pdf.blade.php) memakai Blade | Komponen Blade saja tidak menyelesaikan pergantian soal dinamis. HTML lama perlu sanitasi |
| Nilai | [AttemptResultExport](../app/Exports/AttemptResultExport.php) membaca label dan skor bank. Hasil web juga membaca skor opsi saat ini | Label bisa berbeda setelah shuffle, skor penjelasan bisa berbeda dari nilai final |
| Cetak | [ExamController](../app/Http/Controllers/Exam/ExamController.php) mengembalikan view dari downloadPdf | Pertahankan cetak melalui browser. PDF server merupakan pengembangan terpisah |

### Aturan bisnis yang harus dipertahankan

- [Konfigurasi ujian](../config/exam.php) memberi default TWK 30, TIU 35, TKP 45, durasi 100 menit dan toleransi jaringan 5 detik. Gunakan nilai paket dan konfigurasi aktual. Jangan memaksakan 110 soal, lima opsi atau skor maksimum lima pada semua paket.
- Impor saat ini memerlukan kode unik, kategori yang dikenal, body terisi, minimal dua opsi dan skor numerik pada setiap opsi terisi. Opsi boleh hanya gambar. Nilai nol valid. Baris pertama yang valid untuk suatu kode menang. Duplikat dilewati tanpa memperbarui data.
- Status yang dikenali adalah `draft`, `needs_review`, `published`. Pertahankan fallback draft untuk status tidak dikenal dan tampilkan peringatan. Bedakan valid untuk disimpan dari layak untuk paket.
- Saat pengisian paket, syarat lama adalah published, akar sesuai, minimal dua opsi, dan ada skor positif. Pertahankan target per bagian, pengecualian soal yang sudah dipakai dalam paket, dan urutan prioritas pemilihan. Pemeriksaan jumlah saat publish belum menjamin konten masih valid.
- Pertahankan otorisasi, pembatasan percobaan, lanjutkan sesi berjalan, urutan per bagian, pengelompokan stimulus saat pengacakan, simpan/hapus jawaban, tanda ragu, kedaluwarsa, dan finalisasi sekali saja.
- Skor per soal berasal dari `option_scores[option_id]` saat mulai. Kosong bernilai nol. Maksimum per soal berasal dari nilai tertinggi snapshot. Kelompokkan dengan `scored_root_id` pada jawaban. Passing grade dibaca saat finalisasi, nilai null berarti lulus bagian. Jangan menghitung ulang hasil lama saat render.
- Pola TWK/TIU satu opsi bernilai 5 dan sisanya 0, serta TKP 1–5, dipakai sebagai peringatan editorial untuk paket standar. Perubahan menjadi larangan global memerlukan keputusan bisnis tersendiri.

## 3. Fase 0 — Bekukan contoh dan perilaku awal

### Inventaris acuan questions.xlsx

Hitungan dari XML workbook lokal, sebelum aplikasi memprosesnya. Satu kemunculan gambar dihitung sekali meskipun berkas binernya identik.

| Objek | Ekspektasi |
|---|---|
| Baris data dan kode unik | 110 dan 110, terdiri dari 30 TWK, 35 TIU, 45 TKP |
| Gambar pertanyaan | 15 di E |
| Gambar pembahasan | 64 di F pada 59 baris |
| Dua gambar pada sel yang sama | F52, F60, F61, F65, F66 |
| Gambar pilihan | 45, masing-masing 9 di I, M, Q, U, Y |
| Total | 124 kemunculan |

- [ ] Buat fixture sintetis kecil dengan gambar berwarna dan nomor berbeda untuk soal, tiap opsi, dua gambar pembahasan, dan pembahasan opsi. Tambahkan contoh baris kosong di tengah, opsi keenam, skor nol, teks multiline, dan dua gambar identik di lokasi berbeda. Simpan fixture sintetis di tes, hindari memasukkan workbook asli ke Git.
- [ ] Gunakan salinan workbook asli di staging privat. Siapkan kategori lengkap beserta induknya. Catat checksum workbook serta manifest sheet, koordinat, offset, urutan, checksum gambar. Angka 124 adalah target deteksi meskipun ada baris duplikat atau invalid.
- [ ] Rekam waktu impor, memori puncak, jumlah kueri, ukuran payload, waktu pindah soal dan tampilan ponsel untuk pembanding.
- [ ] Jalankan [tes impor lama](../tests/Feature/QuestionExportImportTest.php). Acuan lokal lulus 4 tes, 21 assertion pada SQLite in-memory. Cakupannya meliputi lebih dari lima opsi, duplikat, campuran baris valid dan salah, serta ekspor lalu impor ke database kosong. Tambahkan pemeriksaan gambar yang belum tercakup.
- [ ] Buat tes reproduksi terpisah untuk akar kosong, pergeseran koordinat, gambar tertimpa, label hasil setelah shuffle dan perubahan bank saat sesi berlangsung. Sertakan perbaikannya sebelum menggabungkan PR.

## 4. Fase 1A — Pastikan soal dapat dipakai dan riwayat tetap utuh

### 4.1 Akar kategori dan kesiapan paket

1. Buat resolver bersama yang menerima category_id, memeriksa kategori sendiri lalu naik melalui parent_id hingga menemukan is_scored_root. Simpan ID yang sudah dikunjungi untuk mendeteksi siklus. Laporkan rantai tanpa akar, induk hilang atau akar ganda sebagai konflik data.
2. Gunakan resolver di pratinjau, commit, tambah/edit admin dan perubahan hierarki. Validasi ulang saat commit jika kategori berubah sejak preview. Jangan menebak akar dari awalan kode. Untuk draft tanpa akar beri peringatan dan biarkan tidak eligible. Untuk publikasi baru, tolak jika akar belum jelas. Ini pengetatan yang diusulkan, sesuaikan fixture lama agar memiliki akar yang sah.
3. Buat perintah audit dengan mode bawaan hanya baca. Laporkan q_key, akar lama, akar hasil resolusi, paket yang terdampak dan alasan. Isi akar kosong yang jelas secara bertahap setelah laporan ditinjau. Pisahkan konflik akar terisi untuk pemeriksaan manual. Jangan mengubah attempt_answers atau hasil final.
4. Tambahkan pemeriksaan konten saat publish dan sebelum membuat attempt baru. Periksa ulang status, akar, opsi, skor, stimulus dan keberadaan media wajib. Berikan daftar kode soal ke admin tanpa mengungkap isi ke peserta. Hindari membuat attempt setengah jadi atau menghabiskan kuota saat gagal. Sesi berjalan tetap dapat dilanjutkan.
5. Uji kategori akar langsung dan tiga tingkat, perubahan induk, duplikat, regenerasi bagian, penghapusan soal dari paket draft, stok kurang, serta publikasi ulang. Pastikan perubahan kategori tidak memindahkan nilai ujian lama.

### 4.2 Perlindungan isi ujian

Usulan awal yang paling sederhana adalah mengunci konten yang sudah dipakai. Terapkan di service bersama dengan transaksi, termasuk operasi massal. Kebijakan ini membatasi edit admin dan perlu dicatat dalam panduan operasional.

- [ ] Untuk soal dalam paket published atau pernah masuk attempt, cegah penggantian isi, opsi, label, skor, stimulus dan media yang memengaruhi sesi atau riwayat. Periksa stimulus bersama terhadap semua soal terkait. FK untuk option_id terpilih tidak melindungi semua ID dalam JSON option_order.
- [ ] Sediakan aksi duplikasi dengan q_key baru, status draft, ID opsi baru dan referensi media yang tetap valid. Untuk koreksi, gunakan revisi di paket baru atau paket draft sesuai aturan PackageService. Hindari memasukkan versi lama dan baru sekaligus ke paket yang sama. Catat hubungan versi agar admin bisa menelusurinya.
- [ ] Jika pengelola membutuhkan edit langsung, implementasikan versi konten tetap yang dirujuk saat mulai sebelum membuka kunci. Versi mencakup stimulus, body, opsi, pembahasan dan referensi berkas. Jangan menduplikasi biner per peserta.
- [ ] Lindungi persaingan antara mulai ujian dan edit dengan urutan lock konsisten. Uji dua koneksi pada mesin database yang digunakan produksi. SQLite saja tidak menguji seluruh perilaku lock.
- [ ] Audit riwayat lama dengan ID opsi yang hilang atau skor snapshot kosong. Tampilkan penanda data tidak tersedia, pertahankan nilai final tersimpan dan laporkan ke admin. Isi historis yang dahulu ditimpa tidak dapat direkonstruksi hanya dari snapshot skor.

**Kriteria lulus** — Impor satu soal kategori anak hingga dapat dipilih oleh fill, publikasikan paket, mulai ujian, coba edit/hapus lewat kedua controller dan edit stimulus, lalu muat ulang. Peserta melihat konten dan urutan yang sama.

## 5. Fase 1B — Format, media dan penyajian bersama

### 5.1 Migrasi aditif

| Entitas | Perubahan usulan | Kompatibilitas |
|---|---|---|
| questions | Pertahankan body_format, tambahkan explanation_format dan option_layout | Default text dan auto. Tambahkan markdown pada validasi [Question](../app/Models/Question.php) |
| question_options | Tambahkan body_format dan explanation_format | Default text, body nullable untuk opsi gambar |
| stimuli | Pakai body_format yang ada dan perluas validasinya | Pertahankan title, body dan image lama |
| question_media | Satu baris per penempatan media | File boleh sama, penempatan tetap berbeda |

Kolom minimum question_media yang diusulkan:

| Kolom | Ketentuan |
|---|---|
| id, mediable_type, mediable_id | Gunakan morph map stabil untuk question, option, stimulus. Validasi kepemilikan setiap kali menghubungkan media |
| section, media_key | body atau explanation dan kunci lokal seperti 1, 2. Unik per pemilik, bagian dan kunci |
| disk, path, mime_type, size_bytes, checksum | Path buatan server, checksum SHA-256 untuk verifikasi. Checksum tidak unik per penempatan |
| width, height, alt_text, caption, sort_order, timestamps | Simpan dimensi asli dan urutan eksplisit. Jangan isi alt dengan kunci jawaban |

- [ ] Periksa batas panjang kolom teks dan ukuran indeks pada DB tujuan. Tolak konten melebihi batas dengan pesan per field sebelum transaksi. Tambahkan relasi, casts, validasi, eager loading dan pemetaan ekspor. Relasi polymorphic perlu prosedur pembersihan karena DB tidak otomatis menjaga FK pemilik.
- [ ] Urutan baca per bagian adalah media baru bila tersedia, lalu image lama bila belum dimigrasikan. Jangan merender keduanya sekaligus. Pertahankan jalur storage lama. Pengisian media lama harus bisa diulang tanpa menambah penempatan ganda.
- [ ] Simpan media pembahasan pada disk privat. Validasi hak admin atau kepemilikan attempt yang sudah selesai dan keberadaan soal di attempt setiap kali file diminta. URL bertanda tangan berumur pendek dapat melengkapi otorisasi. Jangan menaruh URL pembahasan di payload ujian, preload, indeks pencarian peserta atau cache publik.
- [ ] Pisahkan akses media publik dan privat walaupun checksum sama. Hapus file hanya setelah transaksi sukses, masa retensi berakhir, dan tidak ada referensi dari revisi, stimulus, pratinjau aktif atau riwayat.

### 5.2 Kontrak penulisan

Gunakan satu sintaks gambar utama untuk Markdown. Kunci bersifat lokal terhadap pemilik dan bagian, sehingga gambar 1 pada opsi A berbeda dari gambar 1 pada pembahasan.

```markdown
**Langkah 1**

- Kenaikan awal 30%
- Target kenaikan 75%

![Diagram volume](media:1)

$$
\frac{30}{75}=\frac{540}{x}
$$

**Langkah 2**

![Diagram hasil](media:2)

Jadi, diperlukan **1.350 liter**.
```

| Format | Perilaku |
|---|---|
| text | Escape HTML, pertahankan paragraf dan baris baru. Tanda dolar, bintang dan garis bawah tetap literal |
| html lama | Sanitasi dengan daftar elemen dan atribut yang diizinkan. Bandingkan contoh lama secara visual sebelum aktivasi |
| latex lama | Inventaris contoh lama terlebih dahulu. Pertahankan tampilan teks jika sintaks tidak dapat dipastikan. Konversi hanya setelah preview |
| markdown | Dukung paragraf, list bertingkat, bold, italic, kutipan, tabel, rumus inline dan blok, serta media lokal. Matikan HTML mentah |

- [ ] Untuk template baru, dukung alias `{{image:1}}` pada tahap impor dengan normalisasi ke sintaks utama. Jangan mengubah isi text lama secara otomatis. Untuk embedded tanpa penanda, tampilkan media sesudah teks sesuai urutan. Bila sebagian ditandai, laporkan sisanya dan minta penulis meninjau posisi sebelum publikasi.
- [ ] Lindungi formula dari pemrosesan escape Markdown melalui parser token yang mengenali delimiter, blok kode, dolar literal dan backslash. Gunakan CommonMark dengan ekstensi yang diperlukan, sanitasi hasil, lalu KaTeX lokal dengan trust dinonaktifkan dan pembatasan ekspansi. Periksa dependensi langsung dan lockfile sebelum menambah paket.
- [ ] Rumus gagal harus terlihat sebagai pesan di editor serta sumber ter-escape saat membaca data lama. Jangan memutus render soal lain. Pada baris Excel 45, periksa pengulangan representasi pecahan secara manual. Jangan menghapus digit atau mengubah perhitungan otomatis.
- [ ] Tolak URL berbahaya, event handler, path arbitrer, media pemilik lain dan HTML aktif. Jangan mengambil gambar jarak jauh saat impor. Uji juga caption, alt, judul stimulus dan nama file.

### 5.3 Satu sumber penyajian

1. Buat ContentRenderer di server dengan input sumber, format, media terotorisasi, dan konteks. Keluarkan HTML tersanitasi serta diagnostik terpisah untuk admin. Pertahankan sumber asli untuk edit dan ekspor.
2. Gunakan keluaran yang sama pada Blade dan data terstruktur untuk JavaScript take. Serialisasi aman melalui fasilitas Laravel. Jangan menyisipkan sumber mentah ke innerHTML. Jika perlu cache, pisahkan konteks admin, peserta dan hasil serta versi konten. Jangan menyimpan URL privat lintas pengguna.
3. Buat fungsi JavaScript bersama untuk memproses rumus dan zoom sesudah konten dipasang. Jalankan ulang pada pergantian soal, modal preview dan cetak. Hindari pemrosesan ganda. Muat pustaka melalui build proyek agar ujian tetap bekerja tanpa CDN.
4. Pisahkan pembentuk data ujian dari pembentuk data hasil. Gunakan daftar field yang boleh keluar. Jangan mengirim model lengkap dengan relasi media, option_scores, kunci, penjelasan atau metadata internal ke browser saat ujian.

**Kriteria lulus** — Fixture yang sama terlihat konsisten pada preview dan take. Uji respons HTML awal, JSON, permintaan media langsung dan cache dengan akun kedua. Konten tersembunyi lewat CSS tetap dianggap bocor bila terkirim ke browser.

## 6. Fase 1C — Impor dan ekspor yang menjaga isi

### 6.1 Skema XLSX

Pertahankan template lama dan susunan kolom A–Z. Tambahkan kolom opsional di akhir, sesudah semua kelompok opsi, termasuk opsi lebih dari E. Gunakan satu definisi header untuk template, mapping, validasi dan koordinat drawing.

| Header | Arti |
|---|---|
| question_code, category, body, status, image, explanation | Pemetaan lama, question_code menjadi q_key |
| option_{label}_body, option_{label}_score, option_{label}_image, option_{label}_explanation | Kelompok opsi dinamis. Pertahankan label, urutan dan skor nol |
| body_format, explanation_format, option_layout | Default text, text, auto jika kosong |
| option_{label}_body_format, option_{label}_explanation_format | Format opsi per bagian, perbarui parseOptionHeaders |
| stimulus_code | Opsional setelah tersedia kunci stimulus unik yang stabil. Validasi referensi dan ekspor stimulus terpisah sebelum mengaktifkannya |

Untuk menjaga alt, caption, kunci media dan urutan saat ekspor ulang, usulkan sheet tambahan `media_manifest` berisi question_code, label opsi bila ada, section, media_key, koordinat, nomor drawing, checksum, alt dan caption. Baca sheet soal secara eksplisit. Validasi kecocokan manifest dengan gambar aktual. Workbook tanpa manifest tetap didukung. Rilis awal fokus pada XLSX embedded. ZIP dan nama berkas eksternal dapat ditambahkan terpisah setelah alur ini stabil.

### 6.2 Urutan pemrosesan

1. **Terima file.** Pertahankan otorisasi [route dashboard](../routes/web.php). Batasi ukuran upload, jumlah baris, gambar, piksel dan total ukuran ekstraksi berdasarkan hasil uji staging. Pertahankan batas lama 2 MB per gambar dan format yang diizinkan. Periksa MIME dan kemampuan decode. Gunakan direktori privat unik per token.
2. **Baca struktur.** Petakan indeks berdasarkan nama header yang dinormalisasi. Tolak header wajib hilang dan nama ganda. Gunakan nomor baris fisik yang sama untuk cell dan drawing walau ada baris kosong. Deteksi drawing pada baris kosong atau sheet tidak dikenal, jangan diam-diam dilewati.
3. **Inventaris.** Ubah hasil extractDrawings menjadi daftar per sheet, baris, kolom. Simpan koordinat, offset Y lalu X, urutan XML sebagai pemutus seri, hash dan error. Pertahankan dukungan Drawing dan MemoryDrawing. Jangan mereduksi daftar saat checksum sama.
4. **Petakan.** Prioritaskan sel tepat. E dan kolom image opsi untuk body, F dan kolom explanation opsi untuk pembahasan. Kompatibilitas file ekspor lama satu kolom ke kiri hanya ketika header dan posisi cocok, target kosong dan tidak ambigu. Catat peringatan. Satu drawing fisik hanya dikonsumsi sekali. Jika ambigu, blokir baris sampai dikoreksi.
5. **Validasi.** Pertahankan aturan bagian 2. Bedakan kosong dari angka 0. Validasi skor sebagai integer 0–255 sesuai [QuestionOption](../app/Models/QuestionOption.php), laporkan pecahan, negatif dan overflow sebelum cast. Ini memperketat pemeriksaan numerik lama. Resolusi nama file lama hanya dari storage yang sah dan benar-benar ada. Periksa format, placeholder hilang, media rusak, akar, referensi stimulus dan pola skor.
6. **Preview.** Tampilkan ringkasan valid, dilewati, gagal, peringatan, jumlah gambar per bagian, dan lokasi fisik tiap masalah di [import-preview](../resources/views/dashboard/questions/import-preview.blade.php). Tampilkan preview peserta dan pembahasan admin secara terpisah. Beri alasan jelas untuk baris invalid. Kesalahan struktur global menghentikan file, kesalahan satu soal tidak membatalkan soal lain.
7. **Konfirmasi.** Pertahankan alur upload → preview → confirm. Saat ini session menyimpan preview dan pull mengambilnya saat konfirmasi. Simpan manifest besar di sisi server, ikat token ke pengguna, hash file dan waktu kedaluwarsa. Gunakan lock atau transisi status atomik. Cek ulang hak akses, kategori, konflik q_key dan keberadaan file. Klik ganda harus menghasilkan satu commit.
8. **Commit per soal.** Siapkan file dengan path unik dan verifikasi tulis berhasil. Dalam satu transaksi buat soal dengan akar dan format, opsi, lalu seluruh penempatan media. Kegagalan satu gambar membatalkan seluruh soal tersebut. Tangani benturan indeks unik antarimpor sebagai duplikat setelah verifikasi. Catat imported, skipped dan failed beserta nomor baris.
9. **Pemulihan.** Transaksi DB tidak membatalkan penulisan file. Catat file baru per percobaan, bersihkan yang tidak lagi dirujuk saat gagal. Sediakan pembersihan berkala untuk preview batal, kedaluwarsa atau proses terputus. Jangan menghapus file yang digunakan impor lain. Simpan ringkasan per batch agar percobaan ulang dapat ditelusuri.

### 6.3 Ekspor dan rekonsiliasi

- [ ] Ganti koordinat tetap di drawings() dengan lookup nama header. Gunakan urutan record dan opsi yang sama untuk map dan drawings. Pastikan I, M, Q, U, Y untuk opsi A–E pada skema lama. Beri offset agar gambar pada sel sama tidak menutupi satu sama lain.
- [ ] Simpan isi soal, kode, LaTeX dan pembahasan sebagai string eksplisit, termasuk teks yang dimulai tanda sama dengan. Simpan skor sebagai angka. Hindari eksekusi formula spreadsheet dari teks. Uji angka nol, baris baru, Unicode dan kode berawalan nol.
- [ ] Audit [ekspor opsi](../app/Exports/QuestionOptionsExport.php), [impor opsi](../app/Imports/QuestionOptionsImport.php), [impor soal lain](../app/Imports/QuestionsImport.php) dan [ekspor stimulus](../app/Exports/StimuliExport.php). Telusuri pemanggil aktual. Jalur lama yang tidak mampu membawa media harus memberi peringatan atau menolak operasi yang menghilangkan data.
- [ ] Buka hasil ekspor menggunakan pembaca independen dan periksa XML anchor. Impor ke DB uji kosong dengan kategori yang sama. Bandingkan berdasarkan q_key, label, bagian, teks, format, skor, stimulus, urutan dan checksum. Jika ada encoding ulang, bandingkan dimensi serta piksel hasil decode dan dokumentasikan pengecualian.
- [ ] Untuk setiap batch, jumlah drawing terdeteksi harus sama dengan jumlah yang dipetakan ke baris valid, dilewati, gagal, dan belum terpetakan secara terpisah. Jangan hitung file unik sebagai jumlah penempatan. File acuan harus memiliki nol gambar belum terpetakan. Jika semua baris valid dan baru, hasilnya 110 soal dan 124 penempatan. Impor ulang tanpa perubahan harus melewati 110 kode tanpa menambah file permanen.

**Kasus pemulihan khusus** — Jika workbook pernah diimpor oleh versi lama, impor ulang akan melewati kode yang sudah ada. Buat alat rekonsiliasi terpisah dengan mode simulasi. Cocokkan q_key, isi, label dan skor. Tampilkan selisih, isi hanya gambar yang terbukti hilang pada data yang boleh diedit. Untuk soal terkunci, buat revisi. Jangan otomatis mengganti data admin atau menduplikasi gambar yang sudah dipulihkan.

## 7. Fase 2 — Pengalaman peserta

1. Di AttemptService::examPayload, eager-load hanya media body soal, opsi dan stimulus yang diizinkan. Pertahankan id, position, section, option_id, is_flagged dan waktu yang dibutuhkan klien. Susun opsi menurut option_order dan gunakan ID sebagai nilai radio. Buat satu fungsi untuk label berdasarkan posisi tampil, termasuk setelah Z jika didukung. Jangan mengambil label dari bank saat shuffle.
2. Di take.blade.php, pertahankan logika timer, antrean simpan, navigasi dan submit. Ganti bagian presentasi saja. Kosongkan stimulus, media dan pesan error lama saat pindah soal. Abaikan callback gambar lama yang selesai setelah navigasi. Pertahankan urutan DOM sama dengan urutan baca.
3. Pilih grid bila semua opsi hanya gambar. Gunakan daftar untuk teks, rumus, atau konten campuran. Override layout hanya bila konten tetap terbaca. Mulai dari teks 16–18 px, line-height 1,65, lebar baca sekitar 800 px. Uji pembesaran teks, tabel dan rumus lebar dengan scroll lokal.
4. Tampilkan gambar dengan rasio asli dan latar putih untuk diagram gelap. Pakai dimensi asli agar layout stabil. Muat gambar aktif lebih dahulu. Sediakan tombol perbesar di luar label radio, type button, mendukung sentuhan, keyboard, Escape dan pengembalian fokus. Zoom tidak memilih opsi, memindahkan soal, mengirim jawaban atau menghentikan timer.
5. Jika gambar gagal, tampilkan informasi dan tombol coba lagi tanpa menghapus jawaban. Catat ID media dan attempt untuk dukungan, hindari isi soal di log. Jangan otomatis memilih opsi, melewati soal atau menambah waktu. Jika waktu habis saat zoom, tutup dialog dan ikuti alur finalisasi yang ada.
6. Pertahankan Gate di controller. Uji pengguna lain, option_id dari soal lain, flag tanpa mengganti pilihan, hapus jawaban, reload dan kiriman lambat. Verifikasi terhadap DB setelah respons sukses. Jangan menganggap perubahan warna tombol sebagai bukti tersimpan.

**Kriteria lulus** — Uji pada lebar 360, 768 dan 1280 px, mode terang dan gelap, perangkat sentuh serta keyboard. Navigasi cepat dari stimulus bergambar ke soal teks tidak menyisakan gambar. Tidak ada pilihan tersimpan akibat zoom. Timer tetap mengikuti waktu server.

## 8. Fase 3 — Editor admin

- [ ] Mulai dengan textarea Markdown dan preview di [form soal](../resources/views/dashboard/questions/form.blade.php), [form opsi](../resources/views/dashboard/questions/options.blade.php), editor stimulus dan CRUD opsi terpisah. Gunakan renderer fase 1B. Pertahankan input lama saat validasi gagal, termasuk baris opsi dinamis dan unggahan sementara.
- [ ] Tambahkan toolbar paragraf, penekanan, list, tabel, formula dan gambar. Tiptap dapat ditambahkan setelah tes konversi Markdown → editor → Markdown mempertahankan semantik. Batasi fitur pada format yang bisa diekspor kembali. Jika fitur tidak dikenal, pertahankan sumber dan buka mode teks.
- [ ] Pisahkan upload sementara per pengguna, form, opsi dan bagian. Gunakan ID sementara stabil untuk opsi baru. Setelah opsi tersimpan, hubungkan file ke ID permanen. Uji urut ulang, hapus, tambah ulang, paste dari clipboard, batal dan dua tab sekaligus.
- [ ] Pada saveOptions, pastikan ID yang dikirim milik soal tersebut. Bedakan data hilang akibat form tidak lengkap dari permintaan hapus eksplisit. Pertahankan mekanisme penggantian label unik dalam transaksi. Uji pertukaran A/B tanpa menukar media atau skor. Deteksi edit bersamaan dengan versi atau updated_at.
- [ ] Untuk modal yang dimuat melalui AJAX, pasang editor setelah modal dibuka dan lepas listener saat ditutup. Pastikan tidak ada submit ganda. Sediakan preview peserta tanpa pembahasan dan preview hasil khusus admin.
- [ ] Tampilkan peringatan bila teks menyebut huruf opsi atau daftar skor statis. Untuk pembahasan baru gunakan referensi opsi terstruktur yang diselesaikan ke ID saat penyimpanan dan dikembalikan ke label sumber saat ekspor. Jangan mengganti semua huruf A–E dengan regex. Periksa juga gambar yang menyebut huruf jawaban sebelum mengaktifkan shuffle.

**Kriteria lulus** — Soal lama dibuka dan disimpan tanpa perubahan isi, format, ID, skor atau jumlah media. Soal baru yang dibuat melalui dashboard dan Excel menghasilkan tampilan peserta yang setara.

## 9. Fase 4 — Hasil, pembahasan dan cetak

Buat satu pembentuk data hasil untuk result, download dan downloadPdf. Pertahankan otorisasi, larangan melihat hasil saat masih berjalan, serta filter subtes di masing-masing jalur.

| Data tampilan | Sumber |
|---|---|
| Nomor dan subtes | position dan scored_root_id dari jawaban attempt |
| Label peserta | Posisi ID dalam option_order, sama seperti saat take |
| Dipilih | Perbandingan option_id dengan ID opsi |
| Skor tiap pilihan dan opsi terbaik | option_scores dari attempt. Tampilkan semua yang seri jika maksimum positif dan sama |
| Poin peserta | score_obtained tersimpan. Bedakan tidak dijawab dari jawaban bernilai nol |
| Total, maksimum dan kelulusan | Hasil final yang tersimpan untuk attempt dan subtes |
| Isi dan pembahasan | Konten terlindungi atau versi yang diikat pada attempt |

**Contoh uji wajib** — Urutan ID bank A=11, B=12, C=13. Snapshot skor 11=5, 12=0, 13=0. Urutan peserta [13, 11, 12]. Peserta memilih B sehingga ID tersimpan 11. Hasil web, cetak dan XLSX harus menyebut B, 5 poin, sekalipun label bank adalah A. Ulangi untuk TKP dengan pilihan 4 dari 5. Bedakan pilihan peserta dari pilihan terbaik.

- [ ] Render pembahasan umum dan per opsi, gambar berurutan, tabel nilai TKP dan rumus. Hindari menyimpulkan semua skor positif adalah jawaban terbaik. Jangan menghapus teks skor lama secara massal. Tandai konflik untuk ditinjau admin sebelum menerbitkan revisi.
- [ ] Di view cetak, tunggu font, KaTeX dan gambar selesai atau tampilkan daftar kegagalan sebelum mencetak. Atur CSS print untuk lebar A4, pecah halaman antarbagiannya, pertahankan gambar dengan caption dan hindari memotong rumus. Uji Save as PDF dari browser. Pertahankan kemampuan cetak tanpa layanan baru.
- [ ] Di AttemptResultExport, gunakan label peserta dan snapshot yang sama. Pertahankan tujuan laporan peserta, filter dan urutan. Beri representasi teks yang jelas untuk gambar dan rumus bila format laporan belum menyematkan media. Jangan sertakan URL privat permanen. Bedakan laporan nilai ini dari ekspor lengkap bank soal.

## 10. Matriks pengujian minimum

Nama kelompok tes berikut adalah usulan. Gunakan factory, storage uji, jam terkendali dan transaksi terisolasi. Jalankan pengujian konkurensi di database staging terpisah dengan mesin yang sama seperti produksi.

| ID | Skenario | Hasil yang wajib diperiksa |
|---|---|---|
| IMP-01 | Template lama tanpa kolom baru, opsi F, skor 0 | Teks dan label utuh, 0 tersimpan, opsi keenam ikut diekspor |
| IMP-02 | Dua drawing di F65 dan lima opsi gambar | Kedua gambar berurutan, tidak menempel ke opsi, setiap opsi dapat dipilih |
| IMP-03 | Berkas lama gambar di D/H dan baru di E/I | Pemetaan benar, tidak mengambil gambar tetangga dua kali |
| IMP-04 | Baris kosong, invalid, lalu valid dengan kode sama | Nomor error benar dan baris valid pertama diterima |
| IMP-05 | Disk gagal pada gambar kedua, lalu retry | Tidak ada soal atau opsi setengah jadi, baris lain berhasil, file bersama aman |
| IMP-06 | Token milik orang lain, kedaluwarsa, klik ganda, dua impor bersamaan | Tidak ada akses silang atau duplikasi, ringkasan sesuai DB |
| IMP-07 | File asli → ekspor → impor bersih | 124 penempatan teridentifikasi, lima sel ganda utuh, tidak ada pergeseran |
| PKG-01 | Kategori anak, draft, needs_review, seluruh skor nol | Hanya soal eligible masuk bagian yang benar |
| PKG-02 | Admin mengubah soal setelah fill, sebelum publish | Pemeriksaan ulang mencegah paket rusak, jumlah dan target tetap sesuai |
| EXM-01 | Shuffle soal dan opsi aktif/nonaktif dalam empat kombinasi | Stimulus tetap berkelompok saat diacak, urutan stabil setelah reload |
| EXM-02 | Pilih, tandai ragu, hapus, pindah cepat, reload | Pilihan terakhir yang dikonfirmasi dan flag sesuai DB |
| EXM-03 | Kirim sebelum, tepat pada, dan sesudah batas grace | Verifikasi perilaku saveAnswer dan jalur finalizeExpired secara terpisah, tidak membuka kembali sesi final |
| EXM-04 | Submit ganda bersamaan dengan proses expiry | Hanya satu hasil final dan satu agregat per akar, status akhir konsisten |
| EXM-05 | Ubah soal, stimulus, opsi tak terpilih atau media saat sesi aktif | Perubahan ditolak atau versi lama tetap utuh setelah refresh dan selesai |
| SEC-01 | Periksa JSON, HTML, direktori media, akses langsung sebelum submit | Tidak ada kunci, nilai opsi atau pembahasan yang bisa diambil peserta |
| SEC-02 | Akun lain membuka hasil, unduhan, preview atau gambar privat | Ditolak tanpa mengungkap konten |
| SEC-03 | HTML aktif, URL terlarang, formula rusak, file menyamar | Tidak dieksekusi, lokasi masalah terlihat, navigasi tetap berfungsi |
| UI-01 | Zoom dengan klik, sentuh, keyboard, gambar gagal dan timer habis | Tidak mengubah jawaban, fokus kembali, finalisasi tetap berlangsung |
| ADM-01 | Tukar label, edit bersamaan, validasi gagal, batal unggah | Tidak ada media silang atau edit hilang diam-diam |
| RES-01 | Shuffle, skor seri, kosong, skor nol, filter subtes | Web, cetak dan XLSX konsisten dengan snapshot, filter tidak mengubah total final |
| RES-02 | Nilai di bawah, sama dengan, di atas passing grade dan grade null | Lulus per bagian dan keseluruhan sesuai AttemptService |
| LEG-01 | Data lama tanpa media baru atau tanpa snapshot lengkap | Gambar lama muncul sekali, data hilang ditandai, nilai final tidak berubah |

### Perintah verifikasi

Jalankan di lingkungan pengujian setelah memastikan konfigurasi DB dan storage terisolasi. [phpunit.xml](../phpunit.xml) mengatur SQLite in-memory. Jangan menjalankan RefreshDatabase pada basis data bersama.

```bash
vendor/bin/phpunit --filter QuestionExportImportTest
vendor/bin/phpunit
npm run build
git diff --check
```

Verifikasi manual browser dan hasil cetak tetap diperlukan. Catat commit, browser, perangkat, fixture, hasil aktual, perbedaan dari baseline dan bukti tangkapan layar tanpa data pribadi. Untuk uji performa bandingkan fixture, mesin dan kondisi cache yang sama. Periksa kueri per relasi, penggunaan memori dan ukuran respons sebelum menentukan ambang produksi.

## 11. Fase 5 — Peluncuran dan pemulihan

### Uji penerimaan lintas peran

1. Admin mengimpor workbook ke staging kosong dengan kategori lengkap, memeriksa semua peringatan dan mencocokkan manifest. Periksa manual baris 34 untuk paragraf, 45 untuk rumus, 65 untuk opsi dan dua gambar pembahasan, serta 100 untuk skor TKP. Simpan sumber asli sebelum koreksi.
2. Admin memperbaiki rumus bermasalah di salinan, meninjau referensi huruf, menyiapkan paket standar dan paket kecil dengan durasi serta target khusus. Pastikan paket yang kekurangan soal tidak dapat dipublikasikan.
3. Peserta pertama mengerjakan paket tanpa shuffle. Peserta kedua memakai paket dengan shuffle. Catat posisi, ID opsi dan poin harapan sebelum submit. Uji koneksi putus, lanjutkan sesi, tanda ragu, zoom, kosongkan jawaban, submit manual dan sesi lain sampai kedaluwarsa.
4. Admin mencoba mengedit bank saat peserta aktif. Verifikasi perlindungan riwayat. Bandingkan hasil peserta, filter, cetak dan ekspor dengan perhitungan independen berdasarkan snapshot.
5. Ekspor bank, impor ulang ke DB pengujian lain, bandingkan manifest dan ulangi preview. Uji pemulihan setelah gagal tulis file dan setelah fitur penulisan baru dimatikan.

### Urutan deploy

- [ ] Simpan backup DB, berkas media dan konfigurasi yang saling sesuai. Uji restore di lingkungan terpisah. Catat batch dan versi aplikasi.
- [ ] Deploy migrasi aditif dan pembaca kompatibel lebih dahulu. Pastikan server web, worker dan proses terjadwal sudah menggunakan versi yang kompatibel.
- [ ] Jalankan audit tanpa perubahan. Terapkan pengisian data dalam batch kecil yang bisa diulang. Bandingkan jumlah soal eligible per akar, target paket dan nilai historis sebelum dan sesudahnya.
- [ ] Pisahkan pengaturan untuk penulisan format baru, import baru, editor dan layout. Mulai dari admin internal dan paket uji. Pertahankan pembaca format baru setelah ada data baru. Jangan mengganti tampilan di tengah sesi aktif tanpa pengujian kompatibilitas.
- [ ] Pantau jumlah media gagal dimuat, gambar tanpa pemilik, kegagalan simpan jawaban, duplikat commit, durasi render, selisih skor dan keluhan peserta. Gunakan ID batch dan attempt, hindari isi soal dan jawaban di log.

### Tindakan ketika terjadi masalah

| Gejala | Tindakan segera | Syarat membuka kembali |
|---|---|---|
| Gambar hilang atau tertukar | Hentikan impor baru dan penerbitan paket terdampak. Pertahankan akses sesi lama. Cocokkan manifest dengan file dan DB | Seluruh penempatan sesuai dan uji impor ulang lulus |
| Pembahasan dapat diakses sebelum selesai | Cabut akses media terdampak, invalidasi cache atau URL terkait dan hentikan mulai paket terdampak | Uji akses langsung, lintas akun dan payload bersih |
| Jawaban tidak tersimpan atau nilai berbeda | Hentikan mulai sesi baru pada paket terdampak, pertahankan data dan bukti transaksi. Gunakan tampilan kompatibel yang sudah diuji | Uji simpan, reload, expiry dan rekonsiliasi snapshot lulus |
| Editor mengubah isi lama | Matikan penulisan baru, pakai pembaca kompatibel dan pulihkan revisi terkait secara selektif | Uji buka–simpan tanpa perubahan lulus |

Jangan rollback dengan menghapus tabel media atau mengembalikan seluruh database ke backup saat sudah ada jawaban baru. Pulihkan cadangan ke lingkungan terpisah, bandingkan perubahan dan pulihkan hanya data yang terdampak. Jangan hapus batch melalui cascade jika soal sudah masuk paket atau attempt. Pertahankan nilai final sampai pemeriksaan dan keputusan koreksi terdokumentasi.

### Definisi selesai

- [ ] Tes lama dan matriks relevan lulus, termasuk pengujian browser, cetak dan konkurensi.
- [ ] Semua gambar workbook terlacak, tidak ada konten hilang diam-diam, dan peringatan editorial telah ditinjau.
- [ ] Admin dapat membuat, mengedit, mengimpor, mengekspor dan menerbitkan soal sambil mempertahankan data lama.
- [ ] Peserta dapat menyelesaikan ujian tanpa kebocoran pembahasan, perubahan urutan atau perbedaan nilai lintas keluaran.
- [ ] Pengelola bank soal memeriksa ketepatan isi dan QA mencatat bukti hasil uji. Tim operasi berhasil mensimulasikan pemulihan tanpa kehilangan jawaban.

