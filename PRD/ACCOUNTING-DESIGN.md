# Dokumen Desain Aplikasi Accounting Multi-Company

**Versi:** 1.0-draft  |  **Platform:** Laravel 13 (Enterprise Laravel Boilerplate)  |  **Pasar:** Indonesia  |  **Mata uang:** IDR  |  **Metode:** Akrual

Dokumen ini menyatukan tiga artefak desain yang sebelumnya terpisah menjadi satu kesatuan yang saling merujuk.

| Bagian | Isi | Untuk siapa |
| --- | --- | --- |
| **I. Spesifikasi Sistem** | Scope, arsitektur multi-company, aturan domain (fiscal, COA, jurnal, closing), modul, pajak, approval, penomoran, ERD, RBAC, adaptasi boilerplate, roadmap, error code | Semua pihak; sumber kebenaran aturan bisnis |
| **II. Use Case** | Aktor, ±95 use case dengan alur utama/alternatif, skenario end-to-end, matriks permission | Analis, QA, developer (acceptance criteria) |
| **III. Class Diagram & Struktur Data** | Diagram Mermaid per domain, enum, kamus data tiap tabel, constraint, pemetaan Eloquent | Developer, DBA |

### Cara merujuk antar bagian
- Rujukan `[Spec x.y]` atau "bagian x" di Bagian II dan III berarti **Bagian I §x.y**.
- Rujukan "Lampiran A" berarti katalog error code di akhir **Bagian I**.
- Nama tabel/kolom/enum di Bagian I dan II mengikuti kamus data di **Bagian III §5**; bila berbeda, Bagian III yang berlaku.

### Keputusan yang sudah dikunci
- Satu database multi-company (`company_id` + global scope), role per company lewat Spatie Teams, satu owner per company.
- Single currency IDR; **metode akrual saja** (basis kas di luar scope v1).
- Alur Purchases `PO → Bill → Expense` dan Sales `Quotation → Invoice → Revenue`; konversi menghasilkan **jurnal otomatis**. Jurnal Bill/Invoice dibentuk saat *confirm*, jurnal pelunasan saat konversi. Tidak ada dokumen Payment/Receipt terpisah.
- **Approval default nonaktif**; titik `ApprovalGate` dan tabel approval disiapkan agar dapat dinyalakan kelak per jenis dokumen.
- Jurnal posted immutable; koreksi lewat **reversal**. Saldo Neraca dihitung per tahun fiskal dari opening journal (anti double-count).
- Beberapa fiscal year berurutan boleh aktif bersamaan; periode Open/Closed/Locked dengan log.
- Tanpa master item/stok, tanpa overpayment/uang muka, arus kas metode langsung.

### Keputusan yang masih terbuka (default usulan dipakai di seluruh dokumen)
| # | Pertanyaan | Default yang dipakai |
| --- | --- | --- |
| 1 | Adjustment di periode Closed | Dibuat sebagai jurnal di periode **Open berjalan**; periode Closed tidak menerima posting |
| 2 | Pemisahan pembuat dan pem-post jurnal manual | **Opsional** per company (pemisahan hak `write` vs `post` selalu ada) |
| 3 | Penomoran dokumen draft | Nomor diberikan **saat confirm/post**, draft tampil "Draft" |
| 4 | Lainnya (storage lampiran, template COA, cetak/email, PPh bawaan, periode kuartalan, skala) | Lihat Bagian I §15 |

---


## Bagian I — Spesifikasi Sistem


> Dibangun di atas Enterprise Laravel Boilerplate (Laravel 13, Reverb, Spatie Permission, Maatwebsite Excel, Preline + Alpine).
> Status: **DRAFT untuk review**. **[ASUMSI]** = perlu dikonfirmasi. **[OPEN]** = pertanyaan terbuka (bagian 15).
> Sumber: draft v0.1 + *Accounting PRD v1.0* (`accounting_prd_v1.md`). Dari PRD hanya model domain, aturan bisnis, dan alur dokumen yang dipakai; seluruh implementasi mengikuti Laravel dan boilerplate.

---

### 0. Changelog v0.1 → v0.2

**Diadopsi dari PRD:**
- `company_configurations` sebagai tabel pemetaan akun (AR, AP, Pendapatan, Pajak, Bank, Kas, Beban default, Laba Ditahan) + prefix dokumen + hari jatuh tempo.
- Status periode **Open / Closed / Locked** dengan reopen hanya dari Closed, plus tabel `fiscal_period_logs`.
- Status fiscal year **Draft / Active / Closed**, `period_type` monthly/quarterly, periode stub, `closing_je_id` & `opening_je_id`, **readiness check** sebelum year-end close.
- Pemisahan permission **`transactions:write`** dan **`transactions:post`**.
- Matriks role dasar owner / admin / accountant / staff, aturan "satu owner per company, hanya bisa ditransfer".
- Siklus dokumen: PO → Bill → Payment, Quotation → Invoice → Payment; konversi PO/Quotation satu kali.
- Aturan perhitungan baris (`amount`, `dpp`, `tax_amount`, `grand_total`) dan format nomor `{PREFIX}-{YYYYMM}-{NNNN}`.
- Laporan tambahan: **Journal Book** dan **Equity Statement**; Dashboard overview.
- Katalog error code bisnis (Lampiran A).
- Validasi "dokumen tidak bisa dikonfirmasi bila akun konfigurasi belum diisi".

**Dikoreksi/diperkuat dibanding PRD** (alasan lengkap di bagian 14): aturan "satu fiscal year aktif", double count saldo awal, void tanpa reversal, pembayaran invoice satu kali, akun pendapatan per baris, Trial Balance tanpa saldo awal, cash flow dari satu akun bank.

**Dari review komentar:** alur Purchases `PO → Bill → Expense` dan Sales `Quotation → Invoice → Revenue`; konversi Bill/Invoice menghasilkan Expense/Revenue dengan **jurnal otomatis**; tidak ada dokumen Payment/Receipt terpisah (bagian 2, 4.7, 5.2, 5.3).

**Tidak dipakai:** bagian PRD yang spesifik teknologi (arsitektur folder, autentikasi token, header company, endpoint `dropdown/*`). Padanannya mengikuti boilerplate: session Breeze, company aktif di session, `Model::options()`.

---

### 1. Ringkasan

Aplikasi accounting web untuk pasar Indonesia, **multi-company**, **single currency (IDR)**, **basis akrual (accrual basis)**, mendukung **multi-year fiscal**, **start & closing period**, sub-ledger pembelian dan penjualan dengan **approval workflow**, rekonsiliasi bank, dan laporan keuangan. Generik (retail dan jasa).

#### Tujuan
- Integritas data finansial: jurnal posted immutable, koreksi lewat reversal.
- Isolasi data antar company yang ketat.
- Siklus akuntansi lengkap: transaksi → jurnal → buku besar → laporan → closing → tahun baru.
- Auditability seluruh event finansial.

#### Di luar scope v1
Basis kas (cash basis, baik sebagai metode pembukuan maupun toggle laporan), multi-currency, inventory/stok dan master item, aset tetap, payroll, konsolidasi antar company, integrasi e-Faktur/Coretax, overpayment/uang muka, partial conversion PO/Quotation, API publik.

---

### 2. Scope Modul

| Area | Modul |
| --- | --- |
| Master Data | Customers, Vendors |
| Purchases | Purchase Orders → Bills → Expenses |
| Sales | Quotations → Invoices → Revenues |
| Accounting | Journal Entries, Bank Accounts, Bank Reconciliations |
| Chart of Accounts | Groups, Subgroups, Accounts |
| Reports | Financial Reports |
| Configuration | Company Management, Fiscal Management, User Management |
| Tambahan | Dashboard overview, Company Configuration (pemetaan akun) |

**[ASUMSI] Definisi:**
- **Alur Purchases:** `Purchase Order → Bill → Expense`. Bill = tagihan vendor (AP). **Konversi Bill → Expense** merealisasikan tagihan (pembayaran dari Bank/Kas) dan **otomatis membentuk jurnal Expense**. Expense juga dapat dibuat langsung tanpa Bill (biaya langsung dibayar).
- **Alur Sales:** `Quotation → Invoice → Revenue`. Invoice = tagihan ke customer (AR). **Konversi Invoice → Revenue** merealisasikan penerimaan (ke Bank/Kas) dan **otomatis membentuk jurnal Revenue**. Revenue juga dapat dibuat langsung tanpa Invoice (pendapatan langsung diterima).
- Konversi mendukung **parsial** (satu Bill/Invoice dapat direalisasikan bertahap oleh beberapa Expense/Revenue) dan **banyak Bill/Invoice dalam satu Expense/Revenue**. Dengan ini tidak ada dokumen terpisah "Payment/Receipt"; fungsinya dipegang Expense dan Revenue.
- Baris dokumen berupa **deskripsi bebas + akun** (tidak ada master item/stok di v1).

#### 2.1 Navigasi & Routing

Semua halaman berada di bawah prefix **`/dashboard`** dan mengikuti pola `parent` (grup sidebar) + `label` (judul halaman/breadcrumb). Company aktif berasal dari session, sehingga **tidak ada `company_id` di URL**.

| Route | Parent (grup sidebar) | Label |
| --- | --- | --- |
| `/dashboard` | (root) | Dashboard |
| `/dashboard/customers` | Master Data | Customers |
| `/dashboard/vendors` | Master Data | Vendors |
| `/dashboard/purchase-orders` | Purchases | Purchase Orders |
| `/dashboard/bills` | Purchases | Bills |
| `/dashboard/expenses` | Purchases | Expenses |
| `/dashboard/quotations` | Sales | Quotations |
| `/dashboard/invoices` | Sales | Invoices |
| `/dashboard/revenues` | Sales | Revenues |
| `/dashboard/journal-entries` | Accounting | Journal Entries |
| `/dashboard/bank-accounts` | Accounting | Bank Accounts |
| `/dashboard/bank-reconciliations` | Accounting | Bank Reconciliations |
| `/dashboard/coa-groups` | Chart of Accounts | Groups |
| `/dashboard/coa-subgroups` | Chart of Accounts | Subgroups |
| `/dashboard/coa` | Chart of Accounts | Accounts |
| `/dashboard/reports` | Reports | Financial Reports |
| `/dashboard/reports/{general-ledger, trial-balance, profit-loss, balance-sheet, cash-flow, equity-statement, journal-book, ar-aging, ap-aging}` | Reports | (nama laporan) |
| `/dashboard/companies` | Configuration | Company Management |
| `/dashboard/company-configuration` | Configuration | Company Configuration |
| `/dashboard/fiscal-years` (+ `/dashboard/fiscal-periods`) | Configuration | Fiscal Management |
| `/dashboard/users` | Configuration | User Management |
| `/dashboard/taxes` | Configuration | Taxes |
| `/dashboard/approval-workflows` | Configuration | Approval Workflows |
| `/dashboard/notifications` | (header) | Notifications |

**[ASUMSI]** Route Purchases dan Sales sesuai daftar yang kamu berikan; route modul lain mengikuti konvensi yang sama (kebab-case, jamak). Sidebar dan breadcrumb dibangun dari satu peta konfigurasi, mis. `config/navigation.php`:

```php
return [
    '/dashboard/purchase-orders' => ['parent' => 'Purchases', 'label' => 'Purchase Orders'],
    '/dashboard/bills'           => ['parent' => 'Purchases', 'label' => 'Bills'],
    '/dashboard/expenses'        => ['parent' => 'Purchases', 'label' => 'Expenses'],

    // Sales
    '/dashboard/quotations'      => ['parent' => 'Sales', 'label' => 'Quotations'],
    '/dashboard/invoices'        => ['parent' => 'Sales', 'label' => 'Invoices'],
    '/dashboard/revenues'        => ['parent' => 'Sales', 'label' => 'Revenues'],
    // ...grup lain mengikuti tabel di atas
];
```

Peta ini juga menentukan visibilitas menu per permission (mis. grup Reports hanya tampil bila user punya `reports:read`, Configuration > Fiscal bila `fiscal:read`).

**Route standar** (dari `ControllerTrait`): `index`, `create`, `show`, `edit`, `store`, `update`, `destroy` untuk setiap modul di atas. **Route aksi** tambahan (semua `POST`/`PUT`, memanggil Action):

| Modul | Aksi |
| --- | --- |
| Purchase Orders | `/{id}/submit`, `/{id}/approve`, `/{id}/reject`, `/{id}/send`, `/{id}/convert-to-bill` |
| Bills | `/{id}/submit`, `/{id}/confirm`, `/{id}/cancel`, `/{id}/convert-to-expense` |
| Expenses | `/{id}/submit`, `/{id}/post`, `/{id}/reverse` |
| Quotations | `/{id}/submit`, `/{id}/send`, `/{id}/accept`, `/{id}/decline`, `/{id}/convert-to-invoice` |
| Invoices | `/{id}/submit`, `/{id}/confirm`, `/{id}/cancel`, `/{id}/convert-to-revenue` |
| Revenues | `/{id}/submit`, `/{id}/post`, `/{id}/reverse` |
| Journal Entries | `/{id}/post`, `/{id}/reverse` |
| Bank Reconciliations | `/{id}/match`, `/{id}/complete` |
| Fiscal Years | `/{id}/activate`, `/{id}/readiness`, `/{id}/close`, `/{id}/opening-balance` (POST/DELETE) |
| Fiscal Periods | `/{id}/close`, `/{id}/reopen`, `/{id}/lock`, `/{id}/logs` |
| Company | `/dashboard/company/switch` (ganti company aktif), `/dashboard/companies/{id}/transfer-ownership` |

---

### 3. Arsitektur Multi-Company

**Keputusan:** satu database, kolom `company_id` pada semua tabel bisnis.

- Trait `BelongsToCompany` + **global scope**; event `creating` mengisi `company_id` otomatis.
- Company aktif disimpan di **session**; middleware `SetActiveCompany` memvalidasi keanggotaan user. Bila nanti ada API, gunakan Sanctum dengan middleware yang sama.
- Keanggotaan: tabel `company_members` (`company_id`, `user_id`, `invited_by`, `joined_at`), unik `(company_id, user_id)`. **Role per company disimpan di Spatie Permission mode Teams** (`team_foreign_key = company_id`, tabel `model_has_roles`), bukan di `company_members`.
- **Satu owner per company** (ditegakkan lewat `companies.owner_id` NOT NULL); owner tidak dapat dihapus atau diubah rolenya lewat menu biasa, hanya lewat aksi **Transfer Ownership**.
- Role global: **superadmin** (membuat/menonaktifkan company dan user di level platform).
- Unique index selalu komposit, mis. `unique(company_id, code)`.
- Queue job, notifikasi, import wajib membawa `company_id` eksplisit (global scope tidak aktif di konteks queue).
- **Company provisioning** (saat company dibuat): buat `company_members` (owner), buat `company_configurations` kosong, salin template COA, buat fiscal year pertama (draft), buat role default, buat sequence.
- **Setup readiness:** dokumen penjualan/pembelian tidak bisa di-confirm jika akun wajib di `company_configurations` belum diisi (error `*_ACCOUNT_NOT_CONFIGURED`). Dashboard menampilkan *setup checklist* (COA, fiscal year aktif, konfigurasi akun, bank account).

---

### 4. Konsep Domain Inti

#### 4.1 Fiscal Year & Period

**Fiscal Year** (`draft → active → closed`):
- `draft`: bisa diedit/dihapus (hanya bila belum ada jurnal posted).
- `active`: dapat menerima transaksi pada periodenya yang Open.
- `closed`: year-end closing selesai; immutable (kecuali reopen terkontrol).
- `period_type`: `monthly` (12 periode) atau `quarterly` (4 periode). Tanggal mulai-akhir bebas (tidak harus Jan-Des). Mendukung **periode stub** (`is_stub`) untuk tahun pertama yang pendek.
- Tidak boleh ada fiscal year yang tumpang tindih; tidak boleh ada celah antar tahun berurutan.
- **Beberapa fiscal year boleh `active` bersamaan** selama berurutan dan tidak tumpang tindih (lihat bagian 14 poin 1). Menutup tahun N mensyaratkan semua tahun sebelumnya sudah `closed`.

**Fiscal Period** (`open ⇄ closed → locked`):

```
Open ──close──▶ Closed ──lock──▶ Locked
  ▲                │
  └───reopen───────┘            (Locked tidak dapat di-reopen lewat alur normal)
```

| Status | Posting transaksi | Catatan |
| --- | --- | --- |
| Open | Semua user berizin (`transactions:post`) | normal |
| Closed | Ditolak (`NO_OPEN_PERIOD`). **[OPEN]** izinkan jurnal adjustment oleh role dengan permission `journal:post-closed-period`? | bisa di-reopen oleh `fiscal:manage` |
| Locked | Ditolak total. Koreksi dilakukan di periode Open terdekat | reopen hanya lewat prosedur khusus (permission `fiscal:unlock` + alasan + audit) |

- Setiap transisi dicatat di **`fiscal_period_logs`** (action, from, to, reason, performed_by, performed_at).
- Posting jurnal: sistem mencari periode berdasarkan tanggal jurnal, mengisi `fiscal_period_id`, dan menolak jika periode tidak Open.

#### 4.2 Readiness Check (sebelum Year-End Close)

| Check | Syarat |
| --- | --- |
| `all_periods_closed` | Semua periode tahun tsb Closed atau Locked |
| `previous_years_closed` | Semua tahun sebelumnya sudah Closed |
| `retained_earnings_configured` | `retained_earnings_account_id` terisi |
| `no_draft_documents` | Tidak ada jurnal/dokumen Draft atau Pending Approval bertanggal di tahun tsb |
| `trial_balance_balanced` | Total debit = total kredit (dari jurnal Posted) |
| `bank_reconciliation_done` | Semua rekonsiliasi bank di tahun tsb berstatus Completed (peringatan, bukan blocker) |

#### 4.3 Year-End Closing & Saldo Awal Tahun

**Closing:**
1. Jalankan readiness check; semua blocker harus lulus.
2. Hitung saldo akun Revenue dan Expense (termasuk section COGS/Other) tahun tsb.
3. Buat **closing journal** (`type = closing`): debit akun pendapatan, kredit akun beban, selisih (laba/rugi) ke **Laba Ditahan**. Simpan di `fiscal_years.closing_je_id`.
4. `fiscal_years.status = closed`, `closed_at`, `closed_by`.
5. Seluruh proses dalam satu DB transaction, **idempotent**, dijalankan via queue, notifikasi Reverb saat selesai.

**Opening balance tahun berikutnya** (`type = opening`, simpan di `fiscal_years.opening_je_id` milik tahun berikutnya):
- Berisi saldo akhir akun **Neraca** tahun sebelumnya (setelah closing journal).
- Aksi *Generate Opening Balance* dan *Delete Opening Balance* (hanya bila tahun berikutnya belum punya jurnal Posted selain opening).
- Untuk tahun pertama (migrasi), jurnal `opening` diisi manual atau import saldo awal.

**Aturan anti double-count (penting):**
> Saldo Neraca pada tanggal T di tahun fiskal Y dihitung dari **opening journal tahun Y + seluruh jurnal Posted di tahun Y hingga T**. Jurnal tahun-tahun sebelum Y **tidak dijumlahkan lagi**. Laporan Laba Rugi mengabaikan jurnal `closing` dan `opening`.

Bila tahun Y belum punya opening journal (tahun sebelumnya belum ditutup), saldo awal dihitung sementara dari akumulasi jurnal Posted semua tahun sebelumnya (kecuali `closing`/`opening`) ditambah saldo laba berjalan, dan UI memberi peringatan "Saldo awal sementara".

**Reopen year-end:** reverse closing journal + hapus opening journal tahun berikutnya; hanya bila tahun berikutnya belum memiliki periode Locked. Wajib alasan + audit.

#### 4.4 Chart of Accounts (3 level)

```
Account Group      (mis. 1 ASET, 2 LIABILITAS, 3 EKUITAS, 4 PENDAPATAN, 5 HPP, 6 BEBAN, 7 PENDAPATAN LAIN, 8 BEBAN LAIN)
 └─ Account Subgroup  (mis. 1.1 Aset Lancar, 1.2 Aset Tetap)
     └─ Account         (mis. 1.1.01 Kas, 1.1.02 Bank BCA)
```

- **Group**: `type` ∈ {`asset`, `liability`, `equity`, `revenue`, `expense`} dan `normal_balance` (asset/expense = debit; liability/equity/revenue = credit). Tambahan `report_section` opsional (`cogs`, `other_revenue`, `other_expense`) agar Laba Rugi bisa menampilkan HPP, Laba Kotor, Pendapatan/Beban Lain **tanpa menambah tipe dasar**.
- **Subgroup**: pengelompokan dan subtotal laporan.
- **Account**: `code` (unik per company), `name`, `is_active`, `is_bank`/`is_cash` (penanda akun kas-bank), `is_system`. Hanya level Account yang dapat dirujuk jurnal (jadi semua Account postable).
- Hierarki tiga level tetap, tidak bersarang.
- **Aturan hapus:** Group tidak dapat dihapus bila punya Subgroup; Subgroup tidak bila punya Account; Account tidak bila dipakai di `journal_lines`, `company_configurations`, atau `bank_accounts` (`ACCOUNT_IN_USE`) → cukup dinonaktifkan.
- Akun nonaktif tidak dapat dipilih di jurnal baru (`INACTIVE_ACCOUNT`).
- Template COA default Indonesia disalin saat provisioning; dapat diubah.
- Akun sistem (dirujuk konfigurasi): AR, AP, PPN Keluaran, PPN Masukan, Laba Ditahan, Selisih Rekonsiliasi.

#### 4.5 Journal Entry

- Header `journal_entries` + `journal_lines`; **debit = kredit**, minimal 2 baris, tiap baris hanya debit **atau** kredit (> 0).
- `type`: `general`, `revenue`, `expense`, `payable` (confirm bill), `receivable` (confirm invoice), `payment` (jurnal otomatis konversi Bill → Expense / Invoice → Revenue), `bank`, `adjustment`, `reversal`, `closing`, `opening`.
- `status`: `draft → posted → reversed`. **Posted tidak dapat diedit atau dihapus.**
- **Void** dari sisi user = membuat **jurnal reversal** (debit/kredit dibalik, tanggal di periode Open) dan menandai jurnal asal `reversed`; keduanya tetap ada dan masuk laporan (net nol). Jurnal `closing`/`opening` tidak dapat di-void manual (`CANNOT_VOID_SYSTEM_ENTRY`).
- `source_type` + `source_id` menunjuk dokumen asal; jurnal otomatis read-only di menu Journal Entries.
- Posting memerlukan: status Draft, balance, periode Open, semua akun aktif.
- Nomor jurnal: `JE-{YYYYMM}-{NNNN}` (prefix per type), diberikan saat Post.

#### 4.6 Perhitungan Dokumen (PO, Bill, Quotation, Invoice)

```
item.amount    = (qty × price) − discount
subtotal       = Σ item.amount
discount_total = Σ item.discount
dpp            = subtotal            (dasar pengenaan pajak, setelah diskon)
tax_amount     = Σ (item.amount × tax_rate) untuk item kena pajak
grand_total    = dpp + tax_amount
```

- Penyimpanan uang: `DECIMAL(20,4)` (sama dengan PRD). **Aturan pembulatan [ASUMSI]:** pajak per baris dibulatkan ke 2 desimal sebelum dijumlah, jurnal dibentuk dari angka yang sudah dibulatkan sehingga selalu balance; tampilan tanpa desimal.
- Mode harga **inclusive/exclusive** pajak per dokumen (lihat bagian 6).

#### 4.7 Posting Engine

Dokumen bisnis tidak menulis jurnal langsung; gunakan **Action class** dalam DB transaction:

| Action | Fungsi |
| --- | --- |
| `PostJournalAction` / `ReverseJournalAction` | Posting dan reversal jurnal |
| `ConfirmBillAction`, `ConvertBillToExpenseAction`, `CancelBillAction` | Siklus Bill; konversi membuat Expense + jurnal otomatis |
| `ConfirmInvoiceAction`, `ConvertInvoiceToRevenueAction`, `CancelInvoiceAction` | Siklus Invoice; konversi membuat Revenue + jurnal otomatis |
| `PostExpenseAction`, `PostRevenueAction` | Posting Expense/Revenue (langsung maupun hasil konversi) |
| `ClosePeriodAction`, `ReopenPeriodAction`, `LockPeriodAction` | Transisi periode |
| `CloseFiscalYearAction`, `GenerateOpeningBalanceAction` | Year-end |
| `RebuildBalancesAction` | Rebuild snapshot saldo |

**Pemetaan jurnal (posting rules)**, akun diambil dari `company_configurations` atau dari baris dokumen:

| Event | Debit | Kredit |
| --- | --- | --- |
| Confirm **Bill** | Akun beban/aset per baris (`bill_items.account_id`, fallback `default_expense_account_id`), Pajak Masukan | Utang Usaha (AP) = grand_total |
| **Expense dari Bill** (konversi) | Utang Usaha | Kas/Bank (`payment_account_id`) |
| Confirm **Invoice** | Piutang Usaha (AR) = grand_total | Pendapatan per baris (`invoice_items.account_id`, fallback `sales_revenue`/`service_revenue`), Pajak Keluaran |
| **Revenue dari Invoice** (konversi) | Kas/Bank | Piutang Usaha |
| **Expense langsung** (tanpa Bill) | Akun beban, Pajak Masukan | Kas/Bank |
| **Revenue langsung** (tanpa Invoice) | Kas/Bank | Akun pendapatan, Pajak Keluaran |

Customer/Vendor yang punya `coa_id` sendiri memakai akun tersebut menggantikan AR/AP default (sub-ledger khusus).

**Metode akuntansi: akrual (diputuskan).**
- Pendapatan dan beban diakui saat **Bill/Invoice di-confirm** (jurnal `payable`/`receivable`), bukan saat kas bergerak. Konversi ke Expense/Revenue hanya menjurnal pelunasan AP/AR terhadap Kas/Bank.
- Expense/Revenue **langsung** (tanpa Bill/Invoice) mengakui beban/pendapatan sekaligus pergerakan kas pada tanggal dokumen.
- Tidak ada setting `accounting_method` dan tidak ada toggle laporan basis kas; Neraca selalu memuat AR dan AP. Jurnal manual tidak memerlukan penanda basis.
- Aging AR/AP, Rekap PPN, dan Arus Kas mengikuti aturan akrual ini (Arus Kas tetap dari pergerakan akun kas-bank).

---

### 5. Spesifikasi Modul

#### 5.1 Master Data: Customers & Vendors
- Field: `code` (unik per company), nama, NPWP/NIK, email, telepon, alamat, `coa_id` (opsional, akun AR/AP khusus), termin default, `status`, catatan.
- Tidak dapat dihapus bila punya dokumen terbuka (`CUSTOMER_HAS_OPEN_TRANSACTIONS` / `VENDOR_HAS_OPEN_TRANSACTIONS`); gunakan `status = 0`.
- Import Excel (`BaseImport`, skip & log). Halaman detail: saldo, dokumen, aging.
- Form: **Simple Form (modal)**.

#### 5.2 Purchases

**Purchase Order** (administratif, tanpa jurnal)
- Status: `draft → pending_approval → approved → sent`, atau `declined`; lalu `billed` setelah dikonversi. (PRD: `draft → sent → approved`; di sini approval internal didahulukan, "sent" berarti terkirim ke vendor.)
- Edit/hapus hanya `draft`. Konversi ke Bill **satu kali** (`purchase_orders.converted_bill_id`), error `PO_NOT_APPROVED` / `PO_ALREADY_CONVERTED`. Partial billing di luar v1.

**Bill**
- Dibuat dari PO atau langsung. Field: nomor bill vendor, `bill_date`, `due_date` (default `bill_date + bill_due_days`), `purchase_order_id`.
- `bill_status`: `draft → pending_approval → confirmed`, atau `cancelled`. `payment_status`: `unpaid / partial / paid`.
- **Confirm** → membentuk jurnal (4.7), mengisi `journal_entry_id`. Syarat: `ap_account_id` terkonfigurasi, periode Open.
- **Cancel**: hanya `confirmed` dan `unpaid`; membuat jurnal reversal.
- **Konversi Bill → Expense** (aksi "Convert to Expense" pada Bill `confirmed`): membuat Expense yang terhubung ke Bill lewat `expense_bill_allocations` (`expense_id`, `bill_id`, `amount`). Validasi: `amount > 0` dan ≤ `amount_due` (`OVERPAYMENT`), `payment_account_id` harus akun Bank/Kas (`INVALID_PAYMENT_ACCOUNT`), Bill harus `confirmed` (`BILL_NOT_CONFIRMED`). Jurnal Expense dibentuk otomatis saat Expense diposting (4.7). Setelah itu `amount_paid`, `amount_due`, `payment_status` pada Bill diperbarui. Mendukung parsial dan banyak Bill per Expense. Pemotongan PPh pada pembayaran (bagian 6; disimpan di `expenses.withholding_tax_id` dan `withholding_amount`). Bila approval Expense aktif, Expense hasil konversi mengikuti workflow dan threshold Expense.

**Expense**: realisasi pengeluaran. Dua sumber: (a) **hasil konversi Bill** (lines/akun terisi otomatis dari Bill, tanpa input ulang), (b) **langsung** tanpa Bill (paid-from Bank/Kas, vendor opsional, lines akun beban + pajak, lampiran). Status `draft → pending_approval → posted → reversed`.

#### 5.3 Sales

**Quotation**
- Status: `draft → pending_approval → sent → accepted / declined / expired`. Tanpa jurnal.
- Konversi ke Invoice hanya dari `accepted`, **satu kali** (`QUOTATION_NOT_ACCEPTED`, `QUOTATION_ALREADY_CONVERTED`).

**Invoice**
- `invoice_status`: `draft → pending_approval → confirmed`, atau `cancelled`. `payment_status`: `unpaid / partial / paid`; `overdue` diturunkan dari `due_date`.
- `due_date` default `invoice_date + invoice_due_days`.
- `tax_status`: `draft / issued / reported` (nomor seri faktur pajak disimpan; tanpa integrasi DJP).
- Confirm: syarat `ar_account_id` dan akun pendapatan (di baris atau konfigurasi), periode Open.
- Cancel: hanya `confirmed` dan belum ada pembayaran; membuat jurnal reversal.
- **Konversi Invoice → Revenue** (aksi "Convert to Revenue" pada Invoice `confirmed`): membuat Revenue yang terhubung ke Invoice lewat `revenue_invoice_allocations` (`revenue_id`, `invoice_id`, `amount`). Mendukung **parsial** dan banyak Invoice per Revenue (perbaikan dari PRD yang hanya satu pembayaran). Validasi: `amount` ≤ `amount_due`; overpayment ditolak di v1 (`OVERPAYMENT`); akun penerimaan harus Bank/Kas (`INVALID_PAYMENT_ACCOUNT`); Invoice harus `confirmed` (`INVOICE_NOT_CONFIRMED`). Jurnal Revenue dibentuk otomatis saat Revenue diposting; `amount_paid`, `amount_due`, `payment_status` Invoice diperbarui.
- Cetak PDF dengan template per company.

**Revenue**: realisasi penerimaan. Dua sumber: (a) **hasil konversi Invoice** (terisi otomatis dari Invoice), (b) **langsung** tanpa Invoice (received-to Bank/Kas, customer opsional, lines akun pendapatan + pajak). Status seperti Expense.

#### 5.4 Accounting

**Journal Entries**
- Input manual (`general`/`adjustment`), import Excel via staging, daftar seluruh jurnal (otomatis = read-only), reversal, filter periode/tipe/akun/sumber/status.
- Pemisahan hak: `transactions:write` (buat/edit draft) vs `transactions:post` (posting/reversal). Ini menjadi kontrol maker-checker minimal untuk jurnal manual **tanpa** approval workflow (lihat [OPEN] 4).

**Bank Accounts**: master rekening (bank, nomor, **akun COA terhubung** unik, saldo awal, status); transfer antar rekening; import mutasi rekening koran (CSV/Excel) ke `bank_statement_lines`. Akun COA yang terhubung otomatis `is_bank = true`.

**Bank Reconciliation**
- Per bank account per tanggal statement: saldo akhir statement vs saldo buku.
- Auto-match (nominal + tanggal ± toleransi + referensi), match manual 1-1/1-N/N-1, tandai outstanding, buat jurnal untuk item belum tercatat (biaya admin, bunga).
- Status `in_progress → completed`; selesai bila selisih = 0 atau dicatat ke akun Selisih Rekonsiliasi dengan alasan.

#### 5.5 Reports

Semua laporan: hanya jurnal **Posted** (termasuk pasangan reversal), scoped company aktif, filter `date_from/date_to/fiscal_year_id/fiscal_period_id`, export Excel/PDF, laporan besar di queue + notifikasi.

| Laporan | Aturan |
| --- | --- |
| **General Ledger** | Per akun: **saldo awal**, entri kronologis, **running balance**, total, saldo akhir; drill-down ke dokumen sumber |
| **Trial Balance** | Kolom: saldo awal, mutasi debit, mutasi kredit, saldo akhir; indikator `is_balanced`. (PRD hanya mutasi periode; di sini ditambah saldo awal agar sah untuk periode selain bulan pertama) |
| **Laba Rugi** | Section: Pendapatan, HPP, Laba Kotor, Beban, Pendapatan/Beban Lain, Laba Bersih. Abaikan jurnal `closing` & `opening`. Pendapatan = kredit − debit; Beban = debit − kredit (tanda positif untuk saldo normal) |
| **Neraca** | Per tanggal, dengan aturan saldo awal per tahun (4.3); laba tahun berjalan ditampilkan sebagai baris ekuitas; `is_balanced` |
| **Arus Kas** | Pergerakan seluruh akun `is_bank`/`is_cash` (bukan hanya satu akun konfigurasi), saldo awal, inflow/outflow, running balance, dikelompokkan berdasarkan `source_type` (penerimaan customer, pembayaran vendor, expense, revenue, transfer). Ini metode langsung **[ASUMSI]** |
| **Perubahan Ekuitas** | Per akun ekuitas: saldo awal, laba bersih periode, mutasi lain, saldo akhir |
| **Journal Book** | Daftar kronologis jurnal Posted dengan seluruh baris, filter tipe |
| **AR Aging / AP Aging** | Bucket 0-30/31-60/61-90/>90 per customer/vendor |
| **Buku Kas/Bank** | Per bank account |
| **Rekap PPN** | PPN Keluaran/Masukan per periode |

#### 5.6 Dashboard
Filter fiscal year (default: aktif). Kartu: Total Pendapatan, Total Beban, Laba Bersih (periode), Saldo Kas+Bank, Total Piutang (Σ `amount_due` invoice confirmed), Total Utang (Σ `amount_due` bill confirmed), 5 transaksi terakhir, daftar approval menunggu, setup checklist.

#### 5.7 Configuration

**Company Management**: profil (nama, nama legal, NPWP, alamat, telepon, email, industri, logo), status, soft delete.

**Company Configuration** (`company_configurations`, 1:1 dengan company):

| Kelompok | Field |
| --- | --- |
| Pajak | `enable_tax`, default tax (merujuk master Taxes) |
| Akun | `ar_account_id`, `ap_account_id`, `sales_revenue_account_id`, `service_revenue_account_id`, `tax_payable_account_id` (PPN Keluaran), `tax_receivable_account_id` (PPN Masukan), `cash_account_id`, `default_expense_account_id`, `retained_earnings_account_id`, `reconciliation_diff_account_id` |
| Dokumen | `invoice_prefix`, `quotation_prefix`, `purchase_order_prefix`, `bill_prefix`, `invoice_due_days`, `bill_due_days` |

Rekening bank dikelola di **Bank Accounts** (bukan satu `bank_account_id` tunggal seperti PRD).

**Fiscal Management**: CRUD fiscal year, activate, daftar periode, close/reopen/lock periode dengan log, readiness check, close year, generate/delete opening balance, riwayat audit.

**User Management**: user, penugasan ke company dan role, aktif/nonaktif, transfer ownership, reset password.

---

### 6. Pajak (Indonesia)

- Master `taxes` per company: nama, kode, tarif, tipe (`ppn_output`, `ppn_input`, `pph_withholding`), akun terkait, tanggal berlaku. **Tarif tidak di-hardcode** (PRD memakai satu `tax_rate` default 0.11 per company; sebagai MVP boleh diawali dengan satu tarif default lalu dikembangkan ke master).
- Per baris dokumen: `tax_id` nullable (menggantikan `tax_applicable` boolean PRD) dan **snapshot `tax_rate`** saat dokumen dibuat, sehingga perubahan tarif tidak mengubah dokumen lama. Per dokumen: harga inclusive/exclusive.
- PPh v1: **withholding pada pembayaran** (mengurangi kas, mencatat Utang PPh).
- Faktur pajak: v1 hanya menyimpan nomor seri.
- Pembulatan: lihat 4.6.

---

### 7. Approval Workflow (Purchases & Sales)

Berlaku untuk **PO, Bill, Expense, Quotation, Invoice, Revenue**, dapat dinyalakan per jenis dokumen per company. **Default saat ini: nonaktif untuk semua jenis dokumen**; user ber-permission (mis. Accountant) langsung melakukan confirm/post/konversi. Agar fleksibel ke depan, setiap Action confirm/post/konversi melewati satu titik `ApprovalGate::check($document)` yang langsung meloloskan bila workflow nonaktif, sehingga menyalakan approval kelak tidak mengubah alur dokumen. Jika dimatikan, dokumen langsung bergerak `draft → confirmed/posted` oleh user ber-permission `transactions:post`.

- `approval_workflows` (per company, tipe dokumen, aktif), `approval_workflow_steps` (urutan, approver role/user, threshold nominal, any-one/all), `approval_requests`, `approval_actions`.
- **Segregation of duties:** maker tidak boleh menyetujui dokumennya sendiri.
- Reject → kembali ke `draft` dengan alasan wajib; `pending_approval` terkunci dari edit; perubahan material mereset approval.
- **Approved memicu konfirmasi/posting** (jurnal dibentuk di tahap ini).
- Notifikasi realtime memakai schema generik boilerplate (`title, message, icon, icon_color, url`).
- Jurnal manual tidak memakai workflow di v1; kontrol lewat pemisahan `write` vs `post`.

---

### 8. Penomoran Dokumen

- Format default **`{PREFIX}-{YYYYMM}-{NNNN}`**, contoh `INV-202601-0001`, `JE-202601-0001`; prefix dari `company_configurations`.
- Tabel `document_sequences`: `(company_id, type, year_month)` unik, `last_sequence`; increment atomik dalam transaction (`lockForUpdate` atau `UPDATE … RETURNING`).
- **Nomor diberikan saat dokumen di-confirm/post** (bukan saat draft) agar tanpa lubang; draft ditampilkan dengan label "Draft". Perbedaan dari PRD yang menomori saat dibuat. **[OPEN]** bila ingin nomor sejak draft untuk PO/Quotation.
- Cancel/void tidak memakai ulang nomor.

---

### 9. Model Data (ERD ringkas)

Semua tabel bisnis memiliki `company_id`, `created_by`, `updated_by`, timestamps. Uang `DECIMAL(20,4)`. Soft delete untuk master data, company, user. Skema kolom rinci, enum, dan constraint ada di **Bagian III §5**; ERD di bawah hanya ringkasan.

```
users ─< company_members >─ companies ─┬─ company_configurations (1:1)
                                       ├─< fiscal_years ─< fiscal_periods ─< fiscal_period_logs
                                       ├─< account_groups ─< account_subgroups ─< accounts
                                       ├─< customers, vendors, taxes
                                       ├─< document_sequences
                                       ├─< approval_workflows ─< approval_workflow_steps
                                       │     approval_requests ─< approval_actions
                                       ├─< purchase_orders ─< purchase_order_items
                                       ├─< bills ─< bill_items
                                       ├─< expense_bill_allocations  (Expense → Bill)
                                       ├─< expenses ─< expense_lines
                                       ├─< quotations ─< quotation_items
                                       ├─< invoices ─< invoice_items
                                       ├─< revenue_invoice_allocations  (Revenue → Invoice)
                                       ├─< revenues ─< revenue_lines
                                       ├─< journal_entries ─< journal_lines
                                       ├─< bank_accounts ─< bank_statement_lines
                                       ├─< bank_reconciliations ─< bank_reconciliation_items
                                       ├─< account_balances (snapshot)
                                       ├─< attachments (polymorphic)
                                       ├─< audit_logs
                                       └─< import_batches ─< import_errors, journal_import_staging
```

#### Tabel kunci

**fiscal_years**: `id, company_id, name, start_date, end_date, period_type (monthly|quarterly), status (draft|active|closed), closing_je_id, opening_je_id, closed_at, closed_by`

**fiscal_periods**: `id, company_id, fiscal_year_id, name, period_number, start_date, end_date, is_stub, status (open|closed|locked), closed_at/by, locked_at/by`

**fiscal_period_logs**: `id, fiscal_period_id, action (close|reopen|lock|unlock), from_status, to_status, reason, performed_by, performed_at`

**journal_entries**: `id, company_id, fiscal_period_id (diisi saat post), journal_number, type, date, description, status (draft|posted|reversed), source_type, source_id, reversal_of_id, reversed_by_id, total_debit, total_credit, posted_at, posted_by`

**journal_lines**: `id, journal_entry_id, company_id, account_id, description, debit, credit, customer_id?, vendor_id?` + denormalisasi `fiscal_period_id, date, status` untuk laporan.
- Index: `(company_id, account_id, date)`, `(company_id, fiscal_period_id, account_id)`. CHECK `(debit = 0 OR credit = 0) AND debit >= 0 AND credit >= 0`.

**invoices**: `id, company_id, invoice_number, quotation_id, customer_id, invoice_date, due_date, subtotal, discount_total, dpp, tax_amount, grand_total, amount_paid, amount_due, invoice_status, payment_status, tax_status, tax_invoice_no, notes, journal_entry_id`
**invoice_items**: `description, qty, price, discount, tax_id, amount, account_id` (akun pendapatan per baris; **perbaikan** karena PRD hanya satu akun pendapatan konfigurasi). Struktur `bills`/`bill_items`/`purchase_orders`/`quotations` paralel; `bills.amount_paid/amount_due` dan `purchase_orders.converted_bill_id`, `quotations.converted_invoice_id` sesuai PRD.

**account_balances** (snapshot): `company_id, fiscal_period_id, account_id, opening, debit, credit, closing`, unik `(company_id, fiscal_period_id, account_id)`.

**audit_logs**: append-only (`event, auditable_type/id, old_values, new_values, user_id, ip, user_agent`).

**Invariant** (ditegakkan di Action + constraint DB bila memungkinkan):
1. Σ debit = Σ kredit per jurnal.
2. Jurnal Posted immutable.
3. Tanggal jurnal berada di periode Open.
4. Akun aktif dan milik company yang sama dengan jurnal.
5. Seluruh referensi (akun, customer, vendor, periode, dokumen) satu `company_id`.
6. `amount_due = grand_total − amount_paid`, tidak negatif.

---

### 10. Strategi Saldo & Performa

**Hybrid:**
- Periode berjalan: hitung langsung dari `journal_lines` (index tepat).
- Periode Closed/Locked: pakai `account_balances` snapshot yang dibangun saat close.
- Saldo awal tahun: dari jurnal `opening` (aturan 4.3).
- `RebuildBalancesAction` (queue) sebagai alat perbaikan dan verifikasi konsistensi snapshot vs jurnal.
- Cache laporan berat per `(company, laporan, parameter, versi data)`; invalidasi saat posting.
- Partisi/arsip `journal_lines` per fiscal year bila volume sangat besar.

---

### 11. Role & Permission

Penamaan permission mengikuti PRD: **`modul:aksi`**. Role dasar dari PRD, ditambah role khusus alur bisnis.

| Permission | owner | admin | accountant | staff |
| --- | :-: | :-: | :-: | :-: |
| `company:read` | ✅ | ✅ | ✅ | ✅ |
| `company:update` | ✅ | ✅ | ❌ | ❌ |
| `company:delete` | ✅ | ❌ | ❌ | ❌ |
| `users:read` / `users:manage` | ✅ | ✅ | ❌ | ❌ |
| `coa:read` | ✅ | ✅ | ✅ | ✅ |
| `coa:manage` | ✅ | ✅ | ✅ | ❌ |
| `transactions:read` | ✅ | ✅ | ✅ | ✅ |
| `transactions:write` | ✅ | ✅ | ✅ | ✅ |
| `transactions:post` | ✅ | ✅ | ✅ | ❌ |
| `reports:read` | ✅ | ✅ | ✅ | ❌ |
| `fiscal:read` | ✅ | ✅ | ✅ | ❌ |
| `fiscal:manage` | ✅ | ✅ | ❌ | ❌ |

Permission tambahan (v0.2): `approval:manage` (atur workflow), `approval:decide`, `bank:manage`, `bank-reconciliation:complete`, `fiscal:unlock`, `journal:post-closed-period` **[OPEN]**, `report:export`, `audit:read`, `ownership:transfer`.

Role tambahan (opsional, bisa diturunkan dari kombinasi permission): **Approver**, **Treasury/Cashier** (konversi ke Expense/Revenue, bank, rekonsiliasi), **Purchasing**, **Sales**, **Auditor** (read-only + audit log).

Seeding lewat `PermissionsEnum` / `RolesEnum`; superadmin global di luar tim company.

---

### 12. Adaptasi terhadap Boilerplate

| Komponen | Penyesuaian |
| --- | --- |
| `ControllerTrait` | Tetap dipakai (`form`/`save`/`view`/`delete`); logika bisnis dipindah ke Action. Endpoint transisi (`confirm`, `post`, `reverse`, `pay`, `cancel`, `convert`, `close`, `reopen`, `lock`) berupa route tambahan ke Action |
| `ModelTrait::autoFill()` | **Jangan** untuk tabel transaksi; gunakan `$fillable` eksplisit. Boleh untuk master sederhana |
| `ValidatableTrait` | Validasi field. Aturan lintas-tabel (periode, balance, status, konfigurasi akun) di Action dengan exception berkode (Lampiran A) |
| `Model::options()` | Pengganti endpoint `dropdown/*` pada PRD (customers, vendors, accounts, PO approved belum dikonversi, bill outstanding) |
| `BaseImport` | Tambah `company_id`. Master (COA, customer, vendor) skip & log; **jurnal & saldo awal lewat staging table** + validasi balance per nomor jurnal |
| `DB::table()->upsert()` | Lewati model events; hanya master data + audit manual |
| Reverb/Notification | Approval, selesai import/closing/rebuild/report; payload generik |
| Simple Form (modal) | COA, customer, vendor, tax, bank account, fiscal year/period |
| Advanced Form (page) | PO, Bill, Invoice, Quotation, Expense, Revenue, Journal (repeater `FormFieldMultiple`) |
| Spatie Permission | Mode **teams** (`company_id`) |
| Auth | Session Breeze bawaan boilerplate |
| Scout | Pencarian dokumen/customer/vendor/akun (scope company) |

**Komponen baru:** `app/Actions`, `app/Services/{Posting,Reporting,Numbering,Approval}`, `app/Policies`, trait `BelongsToCompany` & `Auditable`, cast `Money`, middleware `SetActiveCompany` & `EnsurePeriodOpen`, enum status (`JournalStatus`, `PeriodStatus`, `FiscalYearStatus`, `DocumentStatus`, `PaymentStatus`, `AccountType`, `JournalType`), exception `BusinessRuleException` dengan `error_code`.

```
app/
├── Actions/{Accounting,Purchases,Sales,Fiscal,Bank}/
├── Services/{Posting,Reporting,Numbering,Approval}/
├── Enum/
├── Models/{Concerns}/
├── Policies/
├── Reports/
├── Exports/ Imports/
└── Http/Controllers/{Master,Purchases,Sales,Accounting,Reports,Config}/
```

---

### 13. Non-Functional

- **Keamanan:** isolasi company (global scope + policy + test otomatis), CSRF, rate limit login, 2FA opsional (v1.1).
- **Audit:** create/update/delete master dan semua event finansial (post, reverse, approve, confirm, cancel, close, lock, reopen) tercatat; log append-only.
- **Konkurensi:** `lockForUpdate` pada penomoran, transisi status, pembayaran (cegah overpayment race); optimistic lock pada dokumen.
- **Backup:** harian + uji restore; prosedur rebuild saldo.
- **Testing:** unit Action posting/closing; feature test isolasi company; skenario multi-year (closing → opening → tahun baru); test invarian (jurnal acak selalu balance); test anti double-count saldo awal.
- **Performa target [ASUMSI]:** Trial Balance 1 juta baris jurnal < 3 detik (snapshot), input dokumen < 500 ms.
- **Lokalisasi:** UI Indonesia, tanggal `dd/mm/yyyy`, angka `1.234.567`.

---

### 14. Keputusan: PRD vs Spesifikasi Ini

| # | Topik | PRD | Keputusan v0.2 | Alasan |
| --- | --- | --- | --- | --- |
| 1 | Fiscal year aktif | Hanya **satu** `active` | Beberapa berurutan boleh aktif | Awal Januari transaksi tahun baru sudah berjalan sementara tahun lama belum ditutup; aturan satu-aktif memblokir ini |
| 2 | Saldo awal | Closing JE + Opening JE, Neraca "kumulatif dari awal" | Neraca per tahun: opening JE + jurnal tahun itu; closing/opening dikecualikan dari Laba Rugi | Kumulatif + opening JE menghitung saldo dua kali |
| 3 | Void jurnal posted | `status = void`, baris tetap tapi keluar dari laporan | **Reversal** (pasangan jurnal, net nol) | Riwayat tidak berubah, dapat diaudit, konsisten dengan periode terkunci |
| 4 | Pembayaran invoice | Satu pembayaran penuh (`payment_journal_id`) | Revenue hasil konversi Invoice + alokasi, parsial | Praktik umum; PRD sendiri menandai sebagai keterbatasan |
| 5 | Akun pendapatan invoice | Satu akun dari konfigurasi | Per baris + fallback konfigurasi | Retail dan jasa punya akun pendapatan berbeda |
| 6 | Trial Balance | Mutasi periode saja | Saldo awal + mutasi + saldo akhir | Periode non-pertama tidak valid tanpa saldo awal |
| 7 | Arus kas | Dari dua akun konfigurasi (satu bank, satu kas) | Semua akun `is_bank`/`is_cash` + kelompok sumber | Perusahaan punya banyak rekening |
| 8 | Status periode | Open/Closed/Locked | Sama, + `fiscal_period_logs`; adjustment di periode Closed ditandai [OPEN] | Selaras PRD |
| 9 | Pajak | Satu `tax_rate` per company + `tax_applicable` | Master `taxes` + `tax_id` per baris (MVP boleh satu tarif) | Regulasi berubah, ada PPh |
| 10 | Penomoran | Saat dokumen dibuat | Saat confirm/post | Hindari lubang nomor pada draft yang dihapus |
| 11 | Approval | Hanya status PO "sent/approved" | Workflow approval internal bertingkat | Permintaan: workflow di Purchases & Sales |
| 12 | Revenue/Expense | Jurnal bertipe, user isi debit/kredit manual | Dokumen terpisah (paid-from/received-to + lines) yang menghasilkan jurnal otomatis; juga menjadi hasil konversi Bill/Invoice | UX lebih aman bagi non-akuntan; fallback ke model PRD bila ingin lebih sederhana |
| 13 | Konversi PO/Quotation | Satu kali | Sama (partial billing ditunda) | Menyederhanakan v1 |

---

### 15. Pertanyaan Terbuka [OPEN]

Sebagian pertanyaan v0.1 terjawab oleh PRD dan dijadikan asumsi (tercantum di bawah). Konfirmasi bila tidak setuju.

**Terjawab (sebagai asumsi):**
- Inventory/produk → tidak ada master item/stok di v1 (PRD berbasis baris deskripsi).
- Overpayment/uang muka → ditolak di v1 (`OVERPAYMENT`), fitur uang muka v1.1.
- Arus kas → metode langsung dari pergerakan akun kas-bank.
- Metode akuntansi → **akrual saja** (jurnal Bill/Invoice dibentuk saat confirm); basis kas di luar scope v1.

**Masih terbuka:**
1. **Adjustment di periode Closed:** izinkan jurnal oleh role khusus (`journal:post-closed-period`), atau Closed = tolak total?
2. **Maker-checker jurnal manual:** cukup pemisahan `write` vs `post`, atau perlu approval workflow juga?
3. **Penomoran draft:** nomor sejak draft (seperti PRD) atau saat confirm?
4. **[Terjawab]** Waktu pembentukan jurnal: **akrual**. Jurnal Bill/Invoice dibentuk saat confirm, jurnal pelunasan saat konversi ke Expense/Revenue (lihat 4.7).
5. **Lampiran:** storage lokal atau S3-compatible?
6. **Template COA default:** acuan (PSAK-EMKM, milik klien)?
7. **Cetak/email:** hanya PDF, atau template custom + kirim email?
8. **PPh bawaan (21/23/4(2)):** seed awal atau manual lewat master Taxes?
9. **Periode kuartalan:** dibutuhkan di v1 atau hanya bulanan?
10. **Skala:** jumlah company, user, jurnal per tahun.

---

### 16. Roadmap Implementasi

Mengikuti rantai ketergantungan seperti PRD (§2.5), disesuaikan untuk Laravel dan multi-company.

| Fase | Isi | Output kunci |
| --- | --- | --- |
| **0. Fondasi** | Multi-company, Spatie teams, `company_members`, audit log, cast Money, struktur Action/Service, exception berkode, test isolasi | Company switcher, role per company |
| **1. Konfigurasi & COA** | Company management + provisioning, COA 3 level + template, taxes, `company_configurations`, sequences | Company siap dipakai |
| **2. Fiscal** | Fiscal year/period (draft/active/closed), close/reopen/lock + log | Kalender akuntansi |
| **3. Jurnal inti** | Journal entry, post, reversal, import saldo awal (staging) | Buku besar berfungsi |
| **4. Laporan dasar** | GL, Trial Balance, Laba Rugi, Neraca, Journal Book, export | Laporan valid |
| **5. Closing** | Readiness check, year-end close, opening balance, reopen terkontrol | Siklus multi-year utuh |
| **6. Master & Sales** | Customers, Quotation, Invoice, Revenue (+ konversi Invoice → Revenue) + posting rules | AR berjalan |
| **7. Purchases** | Vendors, PO, Bill, Expense (+ konversi Bill → Expense) | AP berjalan |
| **8. Approval** | Workflow engine Purchases & Sales, notifikasi (**ditunda**: approval default nonaktif; hanya titik `ApprovalGate` dan status `pending_approval` disiapkan sejak fase 6-7) | Maker-checker |
| **9. Bank** | Bank accounts, import mutasi, rekonsiliasi | Kas-bank terekonsiliasi |
| **10. Laporan lanjutan & Dashboard** | Arus kas, ekuitas, aging, rekap PPN, snapshot saldo, dashboard | Pelaporan lengkap |
| **11. Hardening** | Performa, uji beban, review keamanan, dokumentasi | Siap produksi |

Fase 0-5 adalah **inti yang tidak boleh salah**; sub-ledger (6-9) bergantung pada kebenaran jurnal dan periode.

---

### 17. Kriteria Keberhasilan Uji Coba Boilerplate

- Modul master baru (mis. Customer) cukup Model + Controller (`form`/`save`) + view modal.
- Tidak ada kebocoran data antar company di seluruh endpoint (diuji otomatis).
- Siklus penuh lulus: company → fiscal year → COA → konfigurasi akun → transaksi → laporan → close periode → year-end → tahun baru dengan saldo awal benar dan Neraca seimbang.
- Temuan kelemahan boilerplate dikumpulkan untuk perbaikan.

---

### Lampiran A. Katalog Error Code Bisnis

Dilempar sebagai `BusinessRuleException` oleh Action, ditampilkan sebagai flash/toast (halaman) atau JSON 422 (AJAX modal).

| error_code | Deskripsi |
| --- | --- |
| `VALIDATION_ERROR` | Validasi input gagal |
| `FORBIDDEN` | Tidak punya permission |
| `HAS_CHILD_RECORDS` | Tidak dapat dihapus, masih punya data turunan |
| `ACCOUNT_IN_USE` | Akun COA dipakai jurnal/konfigurasi/bank account |
| `INACTIVE_ACCOUNT` | Akun nonaktif |
| `INVALID_STATE_TRANSITION` | Aksi tidak diizinkan pada status saat ini |
| `UNBALANCED_ENTRY` | Debit ≠ kredit |
| `NO_OPEN_PERIOD` | Tidak ada periode Open untuk tanggal tersebut |
| `PERIOD_LOCKED` | Periode Locked |
| `FISCAL_YEAR_OVERLAP` | Fiscal year tumpang tindih / ada celah |
| `FISCAL_YEAR_NOT_READY` | Readiness check belum lulus |
| `CANNOT_VOID_SYSTEM_ENTRY` | Jurnal closing/opening tidak dapat di-void |
| `AR_ACCOUNT_NOT_CONFIGURED` | Akun AR belum dikonfigurasi |
| `AP_ACCOUNT_NOT_CONFIGURED` | Akun AP belum dikonfigurasi |
| `REVENUE_ACCOUNT_NOT_CONFIGURED` | Akun pendapatan belum dikonfigurasi |
| `RETAINED_EARNINGS_NOT_CONFIGURED` | Akun Laba Ditahan belum dikonfigurasi |
| `PO_NOT_APPROVED` | PO belum approved |
| `PO_ALREADY_CONVERTED` | PO sudah dikonversi |
| `QUOTATION_NOT_ACCEPTED` | Quotation belum accepted |
| `QUOTATION_ALREADY_CONVERTED` | Quotation sudah dikonversi |
| `BILL_NOT_CONFIRMED` | Bill belum confirmed |
| `INVOICE_NOT_CONFIRMED` | Invoice belum confirmed |
| `INVOICE_ALREADY_PAID` | Invoice sudah lunas |
| `OVERPAYMENT` | Pembayaran melebihi sisa tagihan |
| `INVALID_PAYMENT_ACCOUNT` | Akun pembayaran bukan Bank/Kas |
| `CUSTOMER_HAS_OPEN_TRANSACTIONS` | Customer punya dokumen terbuka |
| `VENDOR_HAS_OPEN_TRANSACTIONS` | Vendor punya dokumen terbuka |
| `SELF_APPROVAL_NOT_ALLOWED` | Maker tidak boleh menyetujui dokumennya sendiri |
| `OWNER_PROTECTED` | Owner tidak dapat dihapus/diubah selain lewat transfer ownership |

### Lampiran B. Urutan Migrasi

```
1.  users, password_reset_tokens (boilerplate), permission tables (teams mode)
2.  companies, company_members
3.  account_groups, account_subgroups, accounts
4.  company_configurations
5.  taxes, document_sequences
6.  fiscal_years, fiscal_periods, fiscal_period_logs
7.  customers, vendors
8.  journal_entries, journal_lines (+ FK closing_je_id/opening_je_id di fiscal_years)
9.  purchase_orders, purchase_order_items, bills, bill_items, expenses, expense_lines, expense_bill_allocations
10. quotations, quotation_items, invoices, invoice_items, revenues, revenue_lines, revenue_invoice_allocations
11. bank_accounts, bank_statement_lines, bank_reconciliations, bank_reconciliation_items
12. approval_workflows, approval_workflow_steps, approval_requests, approval_actions
13. account_balances, attachments, audit_logs, import_batches/import_errors (+ company_id), notifications
```


---

## Bagian II — Use Case


> Bagian ini turunan dari Bagian I. Rujukan *[Spec x.y]* berarti Bagian I §x.y; error code mengacu ke Lampiran A Bagian I.
> **Metode akuntansi: akrual (diputuskan).** Jurnal dibentuk saat **Bill/Invoice di-confirm**, lalu jurnal pelunasan saat **konversi ke Expense/Revenue**. Basis kas tidak didukung di v1.
> **Approval (default nonaktif):** pada tahap ini approval **tidak dipakai**. Langkah *Submit → Approve* dilewati dan user ber-permission `transactions:post` langsung melakukan Confirm/Post/Konversi. Use case approval (UC-APR) dan langkah Submit pada tiap modul berlaku **hanya bila workflow dinyalakan** per jenis dokumen oleh Owner/Admin.

---

### 1. Aktor

| Aktor | Deskripsi | Role |
| --- | --- | --- |
| **Superadmin** | Pengelola platform (lintas company) | role global |
| **Owner** | Pemilik company, satu per company | `owner` |
| **Admin** | Pengelola company dan user | `admin` |
| **Accountant** | Akuntan: posting, jurnal, closing | `accountant` |
| **Staff** | Input draft dokumen (Purchasing/Sales) | `staff` |
| **Approver** | Penyetuju dokumen sesuai workflow | permission `approval:decide` |
| **Treasury** | Kas, bank, konversi ke Expense/Revenue, rekonsiliasi | permission `bank:manage` dkk |
| **Auditor** | Read-only, laporan, audit log | permission `audit:read` |
| **Sistem** | Queue worker, Reverb, scheduler | otomatis |

### 2. Konvensi Penulisan

- **ID:** `UC-<MODUL>-<nn>`. Modul: AUT, CMP, USR, CFG, COA, FIS, MST, JRN, PUR (PO), BIL, EXP, QUO, INV, REV, BNK, REC, APR, RPT, DSH, SYS.
- **Prasyarat umum (berlaku semua UC kecuali AUT):** user sudah login, memiliki company aktif, dan memiliki permission yang disebut.
- **Pascakondisi umum:** setiap perubahan data dicatat di `audit_logs`; kegagalan aturan bisnis menampilkan pesan dengan `error_code` dan **tidak mengubah data** (transaksi DB di-rollback).
- **Status dokumen:** `draft → pending_approval → confirmed/posted → cancelled/reversed`.

### 3. Daftar Use Case

| Modul | Use case |
| --- | --- |
| Autentikasi | UC-AUT-01 Register, 02 Login, 03 Reset password, 04 Ubah profil |
| Company | UC-CMP-01 Buat company, 02 Ganti company aktif, 03 Ubah profil company, 04 Nonaktifkan/hapus company, 05 Transfer ownership |
| User | UC-USR-01 Tambah anggota, 02 Ubah role, 03 Keluarkan anggota, 04 Nonaktifkan user |
| Konfigurasi | UC-CFG-01 Pemetaan akun, 02 Prefix & jatuh tempo, 03 Kelola pajak, 04 Setup checklist |
| COA | UC-COA-01 Kelola group, 02 Kelola subgroup, 03 Kelola account, 04 Nonaktifkan/hapus account, 05 Muat template COA, 06 Import COA |
| Fiscal | UC-FIS-01 Buat fiscal year, 02 Aktifkan, 03 Tutup periode, 04 Buka kembali periode, 05 Kunci periode, 06 Buka kunci periode, 07 Readiness check, 08 Year-end closing, 09 Generate opening balance, 10 Reopen year-end, 11 Hapus fiscal year draft |
| Master | UC-MST-01 Kelola customer/vendor, 02 Import, 03 Nonaktifkan, 04 Lihat detail & saldo |
| Jurnal | UC-JRN-01 Buat jurnal manual, 02 Edit draft, 03 Posting, 04 Reversal, 05 Import jurnal, 06 Import saldo awal, 07 Cari & lihat jurnal |
| Purchase Order | UC-PUR-01 Buat PO, 02 Submit, 03 Approve/Reject, 04 Kirim ke vendor, 05 Konversi ke Bill, 06 Batalkan/Decline |
| Bill | UC-BIL-01 Buat Bill, 02 Submit, 03 Confirm, 04 Konversi ke Expense, 05 Cancel |
| Expense | UC-EXP-01 Buat Expense langsung, 02 Posting, 03 Reversal |
| Quotation | UC-QUO-01 Buat, 02 Submit/Approve, 03 Kirim, 04 Accept/Decline/Expire, 05 Konversi ke Invoice |
| Invoice | UC-INV-01 Buat, 02 Submit, 03 Confirm, 04 Konversi ke Revenue, 05 Cancel, 06 Cetak PDF |
| Revenue | UC-REV-01 Buat Revenue langsung, 02 Posting, 03 Reversal |
| Bank | UC-BNK-01 Kelola rekening, 02 Import mutasi, 03 Transfer antar rekening, 04 Buku bank |
| Rekonsiliasi | UC-REC-01 Mulai, 02 Auto-match, 03 Match manual, 04 Jurnal penyesuaian, 05 Selesaikan, 06 Batalkan |
| Approval | UC-APR-01 Atur workflow, 02 Approve, 03 Reject, 04 Tarik kembali (withdraw) |
| Laporan | UC-RPT-01 General Ledger, 02 Trial Balance, 03 Laba Rugi, 04 Neraca, 05 Arus Kas, 06 Perubahan Ekuitas, 07 Journal Book, 08 Aging AR/AP, 09 Rekap PPN, 10 Export/laporan asinkron |
| Dashboard | UC-DSH-01 Lihat overview |
| Sistem | UC-SYS-01 Penomoran dokumen, 02 Notifikasi realtime, 03 Rebuild saldo, 04 Lihat audit log |

---

### 4. Autentikasi

#### UC-AUT-01 Register
- **Aktor:** Calon user. **Prasyarat:** belum login.
- **Alur utama:** 1) Isi username, nama, email, password. 2) Sistem validasi (unik, format). 3) Sistem membuat user (password di-hash). 4) Sistem login-kan user dan mengarahkan ke halaman buat company.
- **Alternatif:** A1 email/username sudah ada → pesan validasi. A2 password tidak memenuhi syarat → ditolak.
- **Pascakondisi:** user terbuat dan belum tergabung di company mana pun.

#### UC-AUT-02 Login
- **Alur utama:** 1) Isi email dan password. 2) Sistem memverifikasi. 3) Sistem membuat session dan memilih company terakhir yang dipakai (atau halaman pilih company bila lebih dari satu).
- **Alternatif:** A1 kredensial salah → pesan generik (tidak membedakan email/password). A2 `status = 0` → ditolak "akun nonaktif". A3 terlalu banyak percobaan → rate limit.

#### UC-AUT-03 Reset Password
- **Alur utama:** 1) Minta tautan reset dengan email. 2) Sistem mengirim email bertoken. 3) User membuka tautan dan mengisi password baru. 4) Sistem menyimpan dan mencabut session lain.
- **Alternatif:** A1 token kedaluwarsa → minta ulang.

#### UC-AUT-04 Ubah Profil
- **Alur utama:** user mengubah nama, email, password miliknya sendiri. **Alternatif:** A1 email bentrok → ditolak.

---

### 5. Company & User

#### UC-CMP-01 Buat Company *(provisioning)*
- **Aktor:** User login (atau Superadmin). **Permission:** login.
- **Alur utama:**
  1. Isi nama, nama legal, NPWP, alamat, kontak, industri.
  2. Pilih template COA (default Indonesia untuk jasa/dagang) dan tanggal awal tahun fiskal.
  3. Sistem dalam satu transaksi: membuat company; membuat `company_members` dengan role **owner**; membuat `company_configurations` kosong; menyalin COA template; membuat fiscal year pertama (draft) beserta periode; menyiapkan sequence dan role default.
  4. Sistem menjadikan company ini company aktif dan menampilkan **setup checklist** (UC-CFG-04).
- **Alternatif:** A1 gagal di tengah → rollback total, tidak ada company setengah jadi.
- **Pascakondisi:** company siap dikonfigurasi, belum bisa mengonfirmasi transaksi sebelum akun konfigurasi diisi.

#### UC-CMP-02 Ganti Company Aktif
- **Alur:** pilih company dari company switcher → sistem memvalidasi keanggotaan → menyimpan di session → seluruh data difilter ke company tersebut.
- **Alternatif:** A1 bukan anggota → `FORBIDDEN`. A2 company nonaktif → ditolak.

#### UC-CMP-03 Ubah Profil Company
- **Permission:** `company:update`. Mengubah nama, NPWP, alamat, logo, kontak. Perubahan NPWP/nama legal dicatat di audit.

#### UC-CMP-04 Nonaktifkan / Hapus Company
- **Aktor:** Owner. **Permission:** `company:delete`.
- **Alur:** konfirmasi dengan mengetik nama company → sistem **soft delete** (`deleted_at`) → semua anggota kehilangan akses.
- **Alternatif:** A1 bukan owner → `FORBIDDEN`. Data finansial tidak dihapus fisik.

#### UC-CMP-05 Transfer Ownership
- **Aktor:** Owner. **Permission:** `ownership:transfer`.
- **Alur:** pilih anggota tujuan → konfirmasi password → sistem menukar role (owner lama → admin, tujuan → owner) secara atomik.
- **Alternatif:** A1 tujuan bukan anggota → ditolak. Invarian: selalu tepat satu owner (`OWNER_PROTECTED`).

#### UC-USR-01 Tambah Anggota
- **Aktor:** Owner/Admin. **Permission:** `users:manage`.
- **Alur:** 1) Cari user (email) atau kirim undangan. 2) Pilih role. 3) Sistem menambahkan ke `company_members` dan mengirim notifikasi.
- **Alternatif:** A1 sudah anggota → pesan duplikat. A2 role `owner` dipilih → ditolak (`OWNER_PROTECTED`).

#### UC-USR-02 Ubah Role Anggota
- **Alur:** pilih anggota → pilih role baru → simpan. **Alternatif:** A1 target owner → ditolak. A2 mengubah role diri sendiri hingga kehilangan hak kelola → peringatan.

#### UC-USR-03 Keluarkan Anggota
- **Alur:** pilih anggota → konfirmasi → anggota dihapus dari company. Dokumen yang dibuat user tersebut tetap ada (`created_by`). **Alternatif:** A1 target owner → `OWNER_PROTECTED`.

#### UC-USR-04 Nonaktifkan User *(Superadmin)*
- **Alur:** set `status = 0`; semua session dicabut; user tidak dapat login (UC-AUT-02 A2).

---

### 6. Konfigurasi

#### UC-CFG-01 Pemetaan Akun
- **Aktor:** Owner/Admin. **Permission:** `company:update`.
- **Alur:** 1) Buka Company Configuration. 2) Pilih akun untuk: AR, AP, Pendapatan Penjualan, Pendapatan Jasa, PPN Keluaran, PPN Masukan, Kas, Beban Default, Laba Ditahan, Selisih Rekonsiliasi. 3) Simpan.
- **Alternatif:** A1 akun bertipe tidak sesuai (mis. AR dipilih akun beban) → peringatan/ditolak. A2 akun nonaktif tidak muncul di pilihan.
- **Pascakondisi:** transaksi yang bergantung pada akun tersebut dapat dikonfirmasi. Perubahan dicatat di audit.

#### UC-CFG-02 Prefix & Jatuh Tempo
- Atur prefix (`INV`, `QUO`, `PO`, `BILL`) dan default hari jatuh tempo invoice/bill. Berlaku untuk nomor berikutnya, tidak mengubah nomor lama.

#### UC-CFG-03 Kelola Pajak
- **Alur:** tambah/ubah pajak (nama, kode, tarif, tipe PPN keluaran/masukan/PPh, akun, tanggal berlaku) → simpan.
- **Alternatif:** A1 pajak yang sudah dipakai dokumen tidak boleh diubah tarifnya (buat versi baru dengan tanggal berlaku). A2 dua tarif aktif tumpang tindih untuk kode sama → ditolak.

#### UC-CFG-04 Setup Checklist
- Dashboard menampilkan: COA terisi, fiscal year aktif, akun konfigurasi lengkap, minimal satu bank account, pajak (jika dipakai). Tiap item menaut ke halaman perbaikannya.

---

### 7. Chart of Accounts

#### UC-COA-01 Kelola Group
- **Permission:** `coa:manage`. **Alur:** tambah/ubah group (kode, nama, `type`, `normal_balance`, `report_section` opsional) → simpan.
- **Alternatif:** A1 kode duplikat dalam company → ditolak. A2 ubah `type` pada group yang sudah punya akun bertransaksi → ditolak. A3 hapus group yang punya subgroup → `HAS_CHILD_RECORDS`.

#### UC-COA-02 Kelola Subgroup
- Sama dengan UC-COA-01, wajib memilih group induk. Hapus ditolak bila punya account (`HAS_CHILD_RECORDS`).

#### UC-COA-03 Kelola Account
- **Alur:** pilih subgroup → isi kode, nama, penanda `is_bank`/`is_cash` → simpan.
- **Alternatif:** A1 kode duplikat → ditolak. A2 mengubah subgroup ke group dengan `type` berbeda pada akun bersaldo → ditolak.

#### UC-COA-04 Nonaktifkan / Hapus Account
- **Alur:** pilih akun → Nonaktifkan: akun tidak muncul pada jurnal baru, riwayat tetap. Hapus: hanya bila tidak pernah dipakai.
- **Alternatif:** A1 dipakai di jurnal/konfigurasi/bank account → hapus ditolak `ACCOUNT_IN_USE`, tawarkan Nonaktifkan. A2 akun yang menjadi akun konfigurasi dinonaktifkan → peringatan, perlu pemetaan ulang.

#### UC-COA-05 Muat Template COA
- Hanya diizinkan bila COA company masih kosong. Sistem menyalin template (group/subgroup/account). **Alternatif:** A1 COA sudah berisi → ditolak (gunakan import).

#### UC-COA-06 Import COA
- **Alur:** unduh template Excel → isi → upload → sistem membuat `import_batches` dan memproses di queue (skip & log baris error) → notifikasi selesai dengan jumlah sukses/gagal → user melihat `import_errors`, memperbaiki, dan import ulang baris bermasalah.
- **Alternatif:** A1 parent (group/subgroup) tidak ditemukan → baris di-skip dan dicatat.

---

### 8. Fiscal Management

#### UC-FIS-01 Buat Fiscal Year
- **Permission:** `fiscal:manage`.
- **Alur:** 1) Isi nama, tanggal mulai/akhir, tipe periode (bulanan/kuartalan). 2) Sistem memvalidasi tidak tumpang tindih dan tidak ada celah dengan tahun sebelumnya. 3) Sistem membuat tahun berstatus `draft` dan seluruh periode (stub bila tanggal tidak penuh).
- **Alternatif:** A1 tumpang tindih/celah → `FISCAL_YEAR_OVERLAP`.

#### UC-FIS-02 Aktifkan Fiscal Year
- **Alur:** pilih tahun draft → Aktifkan → status `active`; periodenya dapat menerima transaksi.
- **Alternatif:** A1 bukan `draft` → `INVALID_STATE_TRANSITION`. A2 tahun sebelumnya belum ada/tidak berurutan → ditolak. Beberapa tahun berurutan boleh aktif bersamaan.

#### UC-FIS-03 Tutup Periode
- **Aktor:** Owner/Admin (`fiscal:manage`).
- **Prasyarat:** periode `open`.
- **Alur:** 1) Pilih periode. 2) Sistem menampilkan pemeriksaan: dokumen draft/pending approval bertanggal di periode, rekonsiliasi bank belum selesai (peringatan). 3) Isi alasan opsional. 4) Sistem set `closed`, catat di `fiscal_period_logs`, bangun snapshot `account_balances` periode (queue).
- **Alternatif:** A1 ada dokumen `pending_approval` → peringatan keras; user dapat melanjutkan hanya bila memindahkan/menolak dokumen. A2 periode sebelumnya masih `open` → peringatan urutan (disarankan menutup berurutan).
- **Pascakondisi:** transaksi baru pada tanggal periode ditolak `NO_OPEN_PERIOD`.

#### UC-FIS-04 Buka Kembali Periode
- **Prasyarat:** periode `closed` (bukan `locked`), periode berikutnya tidak `locked`, tahun belum `closed`.
- **Alur:** pilih periode → isi alasan (wajib) → status `open`, snapshot periode dan setelahnya ditandai perlu rebuild, log tercatat.
- **Alternatif:** A1 `locked` → `PERIOD_LOCKED`.

#### UC-FIS-05 Kunci Periode
- **Prasyarat:** periode `closed`. **Alur:** pilih periode → konfirmasi → status `locked`, log tercatat. Pembukaan hanya lewat UC-FIS-06.

#### UC-FIS-06 Buka Kunci Periode
- **Aktor:** user dengan `fiscal:unlock` (disarankan Owner).
- **Alur:** pilih periode `locked` → alasan wajib + konfirmasi password → status `closed` (lalu dapat dibuka dengan UC-FIS-04) → log dan notifikasi ke Owner/Auditor.
- **Alternatif:** A1 periode berikutnya `locked` → ditolak (buka dari yang terakhir).

#### UC-FIS-07 Readiness Check
- **Alur:** pilih fiscal year → sistem menjalankan pemeriksaan dan menampilkan hasil per item: semua periode closed/locked, tahun sebelumnya closed, Laba Ditahan terkonfigurasi, tidak ada dokumen draft/pending, trial balance seimbang, rekonsiliasi bank selesai (peringatan).
- **Hasil:** `is_ready = true` hanya bila seluruh blocker lulus; tiap item gagal menaut ke penyelesaian.

#### UC-FIS-08 Year-End Closing
- **Aktor:** Owner/Admin. **Prasyarat:** UC-FIS-07 lulus.
- **Alur:** 1) Klik Close Fiscal Year → konfirmasi. 2) Sistem mengantrekan proses dan menampilkan status. 3) Worker (satu transaksi, idempotent): hitung saldo Revenue/Expense; buat **jurnal closing** (debit pendapatan, kredit beban, selisih ke Laba Ditahan); simpan `closing_je_id`; set tahun `closed`. 4) Notifikasi realtime "Closing selesai" dengan laba/rugi tahun berjalan.
- **Alternatif:** A1 readiness gagal → `FISCAL_YEAR_NOT_READY` dengan daftar penyebab. A2 `retained_earnings` kosong → `RETAINED_EARNINGS_NOT_CONFIGURED`. A3 proses gagal di tengah → rollback, status tetap, notifikasi gagal. A4 dijalankan dua kali → idempotent (tidak membuat jurnal ganda).

#### UC-FIS-09 Generate Opening Balance
- **Prasyarat:** tahun N `closed`, tahun N+1 ada.
- **Alur:** pilih tahun N → Generate Opening Balance → sistem membuat **jurnal opening** di periode pertama tahun N+1 berisi saldo akhir akun Neraca → simpan `opening_je_id` pada tahun N+1.
- **Alternatif:** A1 tahun N+1 tidak ada → buat dahulu (UC-FIS-01). A2 sudah ada opening → ditolak, gunakan UC-FIS-10 untuk menghapus.

#### UC-FIS-10 Reopen Year-End
- **Alur:** pilih tahun `closed` → alasan wajib → sistem membalik jurnal closing, menghapus opening tahun berikutnya, mengembalikan status tahun ke `active`, mencatat audit.
- **Alternatif:** A1 tahun berikutnya punya periode `locked` atau transaksi selain opening → ditolak.

#### UC-FIS-11 Hapus Fiscal Year Draft
- **Prasyarat:** status `draft` dan tidak ada jurnal posted. **Alur:** hapus → tahun dan periodenya dihapus. **Alternatif:** A1 non-draft → `INVALID_STATE_TRANSITION`.

---

### 9. Master Data

#### UC-MST-01 Kelola Customer / Vendor
- **Aktor:** Staff/Accountant (`transactions:write`). **Alur:** tambah/ubah lewat modal (kode, nama, NPWP, kontak, alamat, termin default, akun AR/AP khusus opsional) → validasi → simpan.
- **Alternatif:** A1 kode duplikat dalam company → ditolak. A2 format NPWP tidak valid → ditolak.

#### UC-MST-02 Import Customer/Vendor
- Upload Excel → queue `BaseImport` → skip & log → notifikasi hasil. Kode duplikat melakukan *upsert* (update) atau skip sesuai pilihan.

#### UC-MST-03 Nonaktifkan
- **Alur:** nonaktifkan (status 0); tidak muncul di pilihan dokumen baru. **Alternatif:** A1 hapus fisik ditolak bila punya dokumen (`CUSTOMER_HAS_OPEN_TRANSACTIONS` / `VENDOR_HAS_OPEN_TRANSACTIONS`).

#### UC-MST-04 Lihat Detail & Saldo
- Menampilkan profil, daftar dokumen, saldo piutang/utang, dan aging customer/vendor tersebut.

---

### 10. Journal Entries

#### UC-JRN-01 Buat Jurnal Manual
- **Aktor:** Accountant/Staff (`transactions:write`).
- **Alur:** 1) Pilih tanggal dan deskripsi. 2) Tambah baris (akun, debit atau kredit, keterangan; repeater). 3) Sistem menampilkan total dan selisih real-time. 4) Simpan sebagai `draft` (belum bernomor).
- **Alternatif:** A1 baris berisi debit dan kredit sekaligus atau keduanya nol → ditolak. A2 kurang dari dua baris → ditolak. A3 akun nonaktif → `INACTIVE_ACCOUNT`.

#### UC-JRN-02 Edit Draft
- Hanya `draft`; seluruh baris diganti. **Alternatif:** A1 sudah posted → `INVALID_STATE_TRANSITION`. Draft dapat dihapus.

#### UC-JRN-03 Posting Jurnal
- **Aktor:** Accountant (`transactions:post`).
- **Alur:** 1) Pilih jurnal draft → Post. 2) Sistem memvalidasi: balance, periode `open` untuk tanggal jurnal, seluruh akun aktif, semua referensi satu company. 3) Dalam satu transaksi: set `fiscal_period_id`, ambil nomor `JE-{YYYYMM}-{NNNN}`, set `posted`, catat `posted_by/at`, audit. 4) Snapshot saldo periode berjalan diperbarui bila diperlukan.
- **Alternatif:** A1 `UNBALANCED_ENTRY`. A2 `NO_OPEN_PERIOD` / `PERIOD_LOCKED`. A3 `INACTIVE_ACCOUNT`. A4 pembuat jurnal = pem-post dan kebijakan company mewajibkan pemisahan → ditolak `SELF_APPROVAL_NOT_ALLOWED` (opsional, [Spec 15 no. 2]).
- **Pascakondisi:** jurnal immutable dan masuk laporan.

#### UC-JRN-04 Reversal Jurnal
- **Aktor:** Accountant (`transactions:post`). **Prasyarat:** jurnal `posted` dan bukan tipe `closing`/`opening`.
- **Alur:** 1) Pilih jurnal → Reverse. 2) Pilih tanggal reversal (default hari ini) dan isi alasan. 3) Sistem membuat jurnal baru (debit/kredit dibalik, `reversal_of_id`), memostingnya di periode `open` sesuai tanggal, dan menandai jurnal asal `reversed`.
- **Alternatif:** A1 `CANNOT_VOID_SYSTEM_ENTRY`. A2 tanggal di periode tertutup → pilih tanggal periode terbuka berikutnya. A3 jurnal asal bersumber dokumen (Bill/Invoice/Expense/Revenue) → diarahkan ke aksi Cancel/Reverse pada dokumen sumber agar status dokumen ikut konsisten.

#### UC-JRN-05 Import Jurnal Historis
- **Alur:** 1) Unduh template (nomor jurnal, tanggal, akun, debit, kredit, keterangan). 2) Upload. 3) Sistem memuat ke **staging**, mengelompokkan per nomor jurnal, memvalidasi balance, akun, dan periode. 4) Tampilkan pratinjau: valid vs bermasalah. 5) User mengonfirmasi commit; sistem membuat jurnal `draft` atau langsung `posted` sesuai pilihan (permission `post`). 6) Notifikasi selesai dengan ringkasan.
- **Alternatif:** A1 satu nomor jurnal tidak balance → seluruh jurnal itu ditolak dan dicatat. A2 tanggal di periode tertutup → ditolak. A3 file besar → diproses di queue dengan progres.

#### UC-JRN-06 Import Saldo Awal
- Seperti UC-JRN-05, tetapi menghasilkan satu jurnal `opening` di periode pertama fiscal year awal. **Alternatif:** A1 total debit ≠ kredit → ditolak dengan menampilkan selisih. A2 sudah ada opening di tahun itu → ditolak (hapus dahulu).

#### UC-JRN-07 Cari & Lihat Jurnal
- Filter: periode, tipe, status, akun, sumber, rentang tanggal, nomor; detail menampilkan baris, dokumen sumber, jurnal reversal terkait, histori audit. Jurnal otomatis tampil read-only.

---

### 11. Purchases

#### UC-PUR-01 Buat Purchase Order
- **Aktor:** Staff/Purchasing (`transactions:write`).
- **Alur:** pilih vendor, tanggal, tanggal kedaluwarsa; isi baris (deskripsi, qty, harga, diskon, pajak); sistem menghitung subtotal, DPP, pajak, grand total *[Spec 4.6]*; simpan `draft`.
- **Alternatif:** A1 vendor nonaktif → tidak dapat dipilih. A2 qty/harga ≤ 0 → ditolak.

#### UC-PUR-02 Submit PO
- Draft → `pending_approval` (UC-APR) atau, bila workflow mati, langsung `approved` oleh user ber-permission. Dokumen terkunci dari edit.

#### UC-PUR-03 Approve / Reject PO
- Lihat UC-APR-02/03. Approved → `approved`; Rejected → kembali `draft` dengan alasan.

#### UC-PUR-04 Kirim PO ke Vendor
- **Prasyarat:** `approved`. **Alur:** cetak PDF atau kirim email → status `sent`. **Alternatif:** A1 bukan `approved` → ditolak.

#### UC-PUR-05 Konversi PO ke Bill
- **Prasyarat:** PO `approved`/`sent`, belum dikonversi.
- **Alur:** 1) Klik Convert to Bill. 2) Isi tanggal bill dan jatuh tempo (default dari konfigurasi). 3) Sistem membuat Bill `draft` dengan salinan baris dan mengisi `purchase_orders.converted_bill_id`; status PO `billed`.
- **Alternatif:** A1 `PO_NOT_APPROVED`. A2 `PO_ALREADY_CONVERTED`.

#### UC-PUR-06 Batalkan / Decline PO
- Dari `approved/sent` yang belum dikonversi: status `declined` (alasan wajib). Tidak ada jurnal.

---

### 12. Bills

#### UC-BIL-01 Buat Bill
- **Aktor:** Staff/Accountant. **Alur:** langsung (vendor, tanggal bill, jatuh tempo, nomor tagihan vendor, baris dengan akun beban per baris) atau dari PO (UC-PUR-05). Simpan `draft`.
- **Alternatif:** A1 baris tanpa akun → memakai `default_expense_account_id`; bila juga kosong → peringatan saat Confirm.

#### UC-BIL-02 Submit Bill
- Sama pola UC-PUR-02 → `pending_approval`.

#### UC-BIL-03 Confirm Bill (jurnal otomatis)
- **Aktor:** Accountant (`transactions:post`) atau otomatis setelah Approved.
- **Prasyarat:** status `draft` atau `pending_approval` yang sudah approved.
- **Alur:** 1) Pilih Confirm. 2) Sistem memvalidasi akun AP dan akun pada baris, periode `open` untuk tanggal bill. 3) Dalam satu transaksi: ambil nomor `BILL-{YYYYMM}-{NNNN}`; buat jurnal tipe `payable` (**Dr** akun beban/aset per baris dan Pajak Masukan, **Cr** Utang Usaha = grand total; memakai akun khusus bila vendor punya `coa_id`); set `bill_status = confirmed`, `payment_status = unpaid`, `amount_due = grand_total`; audit.
- **Alternatif:** A1 `AP_ACCOUNT_NOT_CONFIGURED`. A2 `NO_OPEN_PERIOD`. A3 sudah confirmed → `INVALID_STATE_TRANSITION`.

#### UC-BIL-04 Konversi Bill ke Expense (pembayaran + jurnal otomatis)
- **Aktor:** Treasury/Accountant. **Prasyarat:** Bill `confirmed` dengan `amount_due > 0`.
- **Alur:**
  1. Buka Bill → **Convert to Expense** (atau pilih beberapa Bill vendor yang sama).
  2. Isi tanggal pembayaran, akun Bank/Kas, jumlah per Bill (default = `amount_due`), pemotongan PPh bila ada, catatan.
  3. Sistem membuat Expense `draft` (terhubung lewat `expense_bill_allocations`) dengan baris terisi otomatis.
  4. User menyimpan lalu Post (atau Submit bila approval Expense aktif).
  5. Saat Posted, sistem membuat jurnal `payment` (**Dr** Utang Usaha, **Cr** Kas/Bank; **Cr** Utang PPh bila ada pemotongan), memperbarui `amount_paid`, `amount_due`, `payment_status` (`partial` atau `paid`) pada Bill.
- **Alternatif:** A1 `BILL_NOT_CONFIRMED`. A2 jumlah > `amount_due` → `OVERPAYMENT`. A3 akun bukan Bank/Kas → `INVALID_PAYMENT_ACCOUNT`. A4 periode tanggal pembayaran tertutup → `NO_OPEN_PERIOD`. A5 dua user membayar bersamaan → baris Bill di-lock, yang kedua melihat `amount_due` terbaru atau `OVERPAYMENT`.
- **Pascakondisi:** saldo AP berkurang, saldo Bank/Kas berkurang, bank statement dapat direkonsiliasi (UC-REC).

#### UC-BIL-05 Cancel Bill
- **Prasyarat:** `confirmed` dan `unpaid` (tidak ada Expense terhubung yang posted).
- **Alur:** alasan wajib → sistem membuat reversal jurnal Bill, `bill_status = cancelled`; PO asal (bila ada) kembali tersedia untuk dikonversi.
- **Alternatif:** A1 sudah ada pembayaran → ditolak; reversal Expense terkait dahulu. A2 periode tanggal bill tertutup → reversal di periode terbuka berikutnya dengan peringatan.

---

### 13. Expenses

#### UC-EXP-01 Buat Expense Langsung
- **Aktor:** Staff/Accountant. **Alur:** pilih akun sumber dana (Bank/Kas), tanggal, vendor opsional; isi baris (akun beban, jumlah, pajak); lampirkan bukti; simpan `draft`.
- **Alternatif:** A1 akun sumber dana bukan Bank/Kas → `INVALID_PAYMENT_ACCOUNT`.

#### UC-EXP-02 Posting Expense
- **Alur:** Submit (bila approval aktif) → Approve → Post; atau langsung Post. Sistem membuat nomor dan jurnal (**Dr** beban + Pajak Masukan, **Cr** Kas/Bank), set `posted`. Untuk Expense hasil konversi lihat UC-BIL-04.
- **Alternatif:** A1 `NO_OPEN_PERIOD`. A2 saldo bank negatif → peringatan (tidak memblokir).

#### UC-EXP-03 Reversal Expense
- **Alur:** pilih Expense `posted` → alasan → sistem membuat jurnal pembalik dan status `reversed`; bila terhubung ke Bill, `amount_paid/due/payment_status` Bill dipulihkan.
- **Alternatif:** A1 baris sudah dicocokkan pada rekonsiliasi `completed` → ditolak sampai rekonsiliasi dibatalkan (UC-REC-06).

---

### 14. Sales

#### UC-QUO-01 Buat Quotation
- Seperti UC-PUR-01 untuk customer; ada masa berlaku. Simpan `draft`.

#### UC-QUO-02 Submit / Approve Quotation
- `draft → pending_approval → (approved internal)`; atau langsung bila approval mati.

#### UC-QUO-03 Kirim Quotation
- Cetak PDF/kirim email → status `sent`.

#### UC-QUO-04 Accept / Decline / Expire
- Pengguna mencatat respon customer: `accepted` atau `declined`. **Sistem** mengubah `sent` melewati masa berlaku menjadi `expired` (scheduler harian).

#### UC-QUO-05 Konversi Quotation ke Invoice
- **Prasyarat:** `accepted`, belum dikonversi.
- **Alur:** isi tanggal invoice dan jatuh tempo → sistem membuat Invoice `draft` dengan salinan baris, mengisi `converted_invoice_id`.
- **Alternatif:** A1 `QUOTATION_NOT_ACCEPTED`. A2 `QUOTATION_ALREADY_CONVERTED`.

#### UC-INV-01 Buat Invoice
- Langsung atau dari Quotation; akun pendapatan per baris (fallback konfigurasi); simpan `draft`.

#### UC-INV-02 Submit Invoice
- Pola UC-PUR-02.

#### UC-INV-03 Confirm Invoice (jurnal otomatis)
- **Prasyarat:** `draft`/approved.
- **Alur:** validasi akun AR, akun pendapatan, periode `open` → nomor `INV-{YYYYMM}-{NNNN}` → jurnal `receivable` (**Dr** Piutang Usaha = grand total; **Cr** Pendapatan per baris; **Cr** PPN Keluaran) → `invoice_status = confirmed`, `payment_status = unpaid`, `amount_due = grand_total`; `tax_status = draft` (nomor faktur pajak dapat diisi).
- **Alternatif:** A1 `AR_ACCOUNT_NOT_CONFIGURED`. A2 `REVENUE_ACCOUNT_NOT_CONFIGURED`. A3 `NO_OPEN_PERIOD`.

#### UC-INV-04 Konversi Invoice ke Revenue (penerimaan + jurnal otomatis)
- **Aktor:** Treasury/Accountant. **Prasyarat:** Invoice `confirmed`, `amount_due > 0`.
- **Alur:** 1) Convert to Revenue pada Invoice (atau beberapa Invoice customer yang sama). 2) Isi tanggal penerimaan, akun Bank/Kas, jumlah per Invoice, catatan. 3) Sistem membuat Revenue `draft` (terhubung lewat `revenue_invoice_allocations`). 4) Post. 5) Sistem membuat jurnal `payment` (**Dr** Kas/Bank, **Cr** Piutang Usaha), memperbarui `amount_paid`, `amount_due`, `payment_status`.
- **Alternatif:** A1 `INVOICE_NOT_CONFIRMED`. A2 `INVOICE_ALREADY_PAID`. A3 `OVERPAYMENT`. A4 `INVALID_PAYMENT_ACCOUNT`.
- **Pascakondisi:** `overdue` hilang bila lunas; aging diperbarui.

#### UC-INV-05 Cancel Invoice
- **Prasyarat:** `confirmed`, belum ada penerimaan. Alasan wajib → reversal jurnal Invoice → `cancelled`; Quotation asal tetap `converted`. **Alternatif:** A1 sudah ada Revenue terhubung → ditolak.

#### UC-INV-06 Cetak PDF Invoice
- Render template per company (logo, rekening bank, catatan, nomor faktur pajak). Dapat dikirim email ke customer.

#### UC-REV-01 Buat Revenue Langsung
- Pilih akun penerima (Bank/Kas), tanggal, customer opsional, baris (akun pendapatan, jumlah, pajak). Simpan `draft`.

#### UC-REV-02 Posting Revenue
- Pola UC-EXP-02: jurnal **Dr** Kas/Bank, **Cr** Pendapatan + PPN Keluaran.

#### UC-REV-03 Reversal Revenue
- Pola UC-EXP-03; bila terhubung ke Invoice, `amount_paid/due` Invoice dipulihkan.

---

### 15. Bank & Rekonsiliasi

#### UC-BNK-01 Kelola Rekening Bank
- **Permission:** `bank:manage`. **Alur:** isi nama bank, nomor rekening, pilih akun COA (unik per rekening, otomatis `is_bank`), saldo awal (opsional, diposting sebagai jurnal opening) → simpan.
- **Alternatif:** A1 akun COA sudah terhubung ke rekening lain → ditolak. A2 nonaktifkan rekening bersaldo ≠ 0 → peringatan.

#### UC-BNK-02 Import Mutasi Rekening Koran
- **Alur:** pilih rekening → upload CSV/Excel → pemetaan kolom (tanggal, keterangan, debit, kredit, saldo) → sistem memuat ke `bank_statement_lines` (queue) → hasil: jumlah baris baru, duplikat dilewati (deteksi tanggal+jumlah+referensi).
- **Alternatif:** A1 format salah → baris error dicatat di `import_errors`.

#### UC-BNK-03 Transfer Antar Rekening
- **Alur:** pilih rekening asal/tujuan, jumlah, tanggal → Post → jurnal **Dr** akun tujuan, **Cr** akun asal. **Alternatif:** A1 asal = tujuan → ditolak. A2 `NO_OPEN_PERIOD`.

#### UC-BNK-04 Buku Bank
- Daftar mutasi buku per rekening dengan saldo berjalan dan status rekonsiliasi per baris.

#### UC-REC-01 Mulai Rekonsiliasi
- **Aktor:** Treasury. **Alur:** pilih rekening, tanggal statement, saldo akhir statement → sistem membuat rekonsiliasi `in_progress` dan menampilkan dua daftar (mutasi statement belum cocok vs mutasi buku belum cocok).
- **Alternatif:** A1 sudah ada rekonsiliasi `in_progress` untuk rekening tersebut → lanjutkan yang ada. A2 tanggal sebelum rekonsiliasi `completed` terakhir → ditolak.

#### UC-REC-02 Auto-Match
- Sistem mencocokkan nominal + tanggal (± toleransi) + referensi dan menandai pasangan *tentatif*; user meninjau dan menerima/menolak.

#### UC-REC-03 Match Manual
- Pilih satu/lebih baris statement dan satu/lebih baris buku → total harus sama (atau selisih dicatat) → pasangkan. Dapat melepas pasangan sebelum selesai.

#### UC-REC-04 Buat Jurnal Penyesuaian dari Statement
- Untuk baris statement tanpa pasangan (biaya admin, bunga): pilih akun lawan → sistem membuat jurnal bank (Posted) dan langsung memasangkannya. **Alternatif:** A1 periode tertutup → ditolak `NO_OPEN_PERIOD`.

#### UC-REC-05 Selesaikan Rekonsiliasi
- **Prasyarat:** `bank-reconciliation:complete`. **Alur:** sistem menghitung selisih = saldo statement − outstanding − saldo buku. Jika 0 → status `completed`, pasangan terkunci. Jika ≠ 0 → user dapat mencatat selisih ke akun Selisih Rekonsiliasi dengan alasan atau kembali mencocokkan.
- **Alternatif:** A1 selisih ≠ 0 dan tanpa alasan → tidak dapat selesai.

#### UC-REC-06 Batalkan Rekonsiliasi
- Dari `completed` → `in_progress` (alasan wajib) bila periode terkait belum `locked`; pasangan dapat diubah lagi.

---

### 16. Approval Workflow

#### UC-APR-01 Atur Workflow
- **Aktor:** Owner/Admin (`approval:manage`). **Alur:** pilih tipe dokumen (PO, Bill, Expense, Quotation, Invoice, Revenue) → aktifkan → tambah step (urutan, approver berupa role/user, rentang nominal, mode any-one/all) → simpan.
- **Alternatif:** A1 rentang nominal tumpang tindih/celah → peringatan. A2 step tanpa approver → ditolak. Perubahan hanya berlaku untuk dokumen yang baru disubmit.

#### UC-APR-02 Approve Dokumen
- **Aktor:** Approver. **Alur:** buka notifikasi/daftar "Menunggu Persetujuan" → tinjau dokumen → Approve (komentar opsional) → bila step terakhir: dokumen menjadi `approved` dan **dikonfirmasi/diposting otomatis** (jurnal terbentuk) atau menunggu aksi Confirm sesuai pengaturan; bila masih ada step: lanjut ke approver berikutnya dengan notifikasi realtime.
- **Alternatif:** A1 approver = pembuat → `SELF_APPROVAL_NOT_ALLOWED`. A2 dokumen berubah sejak diminta → approval direset. A3 periode tertutup saat auto-konfirmasi → dokumen `approved` tetapi konfirmasi gagal dengan `NO_OPEN_PERIOD` dan notifikasi ke pembuat.

#### UC-APR-03 Reject Dokumen
- Alasan wajib → dokumen kembali `draft`, notifikasi ke pembuat, histori tercatat di `approval_actions`.

#### UC-APR-04 Tarik Kembali (Withdraw)
- Pembuat menarik dokumen `pending_approval` → `draft`; request approval ditandai `cancelled`.

---

### 17. Laporan

Prasyarat umum: `reports:read`. Semua laporan membaca jurnal **posted** (termasuk pasangan reversal) pada company aktif.

#### UC-RPT-01 General Ledger
- **Alur:** pilih akun, rentang tanggal → tampilkan saldo awal, baris kronologis (nomor jurnal, keterangan, debit, kredit, saldo berjalan), total, saldo akhir; klik baris → dokumen sumber.
- **Alternatif:** A1 rentang melewati batas tahun → saldo awal tiap tahun dihitung dari opening journal tahun tersebut *[Spec 4.3]*.

#### UC-RPT-02 Trial Balance
- Filter periode/tahun → tabel akun dengan saldo awal, mutasi debit, mutasi kredit, saldo akhir, dikelompokkan per tipe; indikator `is_balanced`. **Alternatif:** A1 tidak seimbang → peringatan dan tautan ke pemeriksaan integritas (UC-SYS-03).

#### UC-RPT-03 Laba Rugi
- Section Pendapatan, HPP, Laba Kotor, Beban, Pendapatan/Beban Lain, Laba Bersih; jurnal `closing`/`opening` dikecualikan. Opsi perbandingan dengan periode/tahun sebelumnya.

#### UC-RPT-04 Neraca
- Per tanggal; laba tahun berjalan tampil di ekuitas; `is_balanced`. **Alternatif:** A1 tahun belum punya opening journal → banner "Saldo awal sementara".

#### UC-RPT-05 Arus Kas
- Rentang tanggal → saldo awal kas+bank (semua akun `is_bank`/`is_cash`), arus masuk/keluar dikelompokkan per sumber, perubahan neto, saldo akhir.

#### UC-RPT-06 Perubahan Ekuitas
- Per akun ekuitas: saldo awal, laba bersih periode, mutasi lain, saldo akhir.

#### UC-RPT-07 Journal Book
- Daftar kronologis jurnal beserta seluruh barisnya, filter tipe/tanggal.

#### UC-RPT-08 Aging AR / AP
- Posisi per tanggal: customer/vendor × bucket 0-30, 31-60, 61-90, >90, total; klik → daftar dokumen.

#### UC-RPT-09 Rekap PPN
- Per periode: total DPP dan PPN Keluaran (dari Invoice/Revenue), PPN Masukan (dari Bill/Expense), selisih kurang/lebih bayar. Bukan pengganti SPT/e-Faktur.

#### UC-RPT-10 Export & Laporan Asinkron
- **Alur:** pilih Export Excel/PDF → bila data kecil, unduh langsung; bila besar, sistem mengantrekan dan mengirim notifikasi realtime berisi tautan unduh. **Alternatif:** A1 job gagal → notifikasi gagal dengan opsi coba lagi.

---

### 18. Dashboard & Sistem

#### UC-DSH-01 Lihat Overview
- **Alur:** buka `/dashboard` → pilih fiscal year (default aktif) → tampil kartu Total Pendapatan, Total Beban, Laba Bersih, Saldo Kas+Bank, Total Piutang, Total Utang, 5 transaksi terakhir, daftar "Menunggu Persetujuan Saya", setup checklist. Kartu hanya muncul sesuai permission.

#### UC-SYS-01 Penomoran Dokumen
- **Pemicu:** Confirm/Post dokumen. Sistem mengambil sequence `(company, type, YYYYMM)` secara atomik (`lockForUpdate`) dan membentuk `{PREFIX}-{YYYYMM}-{NNNN}`. Nomor tidak dipakai ulang setelah cancel/void; dua proses bersamaan tidak pernah mendapat nomor sama.

#### UC-SYS-02 Notifikasi Realtime
- **Pemicu:** approval diminta/diputuskan, import selesai, closing selesai, laporan siap, rebuild selesai. Sistem menyimpan notifikasi (database) dan menyiarkan lewat Reverb ke channel privat user; UI memperbarui badge, dropdown, dan toast. Payload generik `title, message, icon, icon_color, url`.

#### UC-SYS-03 Rebuild Saldo / Cek Integritas
- **Aktor:** Admin/Accountant, atau scheduler. **Alur:** pilih periode/tahun → sistem menghitung ulang `account_balances` dari jurnal posted dan membandingkan dengan snapshot → laporan selisih (bila ada) → opsi perbaiki otomatis. Juga memeriksa invarian: setiap jurnal posted seimbang, `amount_due` dokumen = grand_total − alokasi.

#### UC-SYS-04 Lihat Audit Log
- **Aktor:** Auditor/Owner (`audit:read`). Filter user, event, modul, rentang tanggal, dokumen; tampil nilai lama vs baru. Log tidak dapat diubah atau dihapus.

---

### 19. Skenario End-to-End

#### S1. Onboarding Company
1. Owner mendaftar (UC-AUT-01) dan membuat company (UC-CMP-01).
2. Owner mengisi pemetaan akun (UC-CFG-01), pajak (UC-CFG-03), rekening bank (UC-BNK-01).
3. Owner menambah anggota dan role (UC-USR-01).
4. Accountant mengimpor saldo awal (UC-JRN-06) dan customer/vendor (UC-MST-02).
5. Owner mengaktifkan fiscal year (UC-FIS-02). Checklist hijau → siap transaksi.

#### S2. Purchase-to-Pay
1. Purchasing membuat PO (UC-PUR-01) → Submit → Approver menyetujui (UC-APR-02).
2. PO dikirim ke vendor (UC-PUR-04); barang/jasa diterima; PO dikonversi ke Bill (UC-PUR-05).
3. Accountant Confirm Bill → jurnal akrual (UC-BIL-03).
4. Saat jatuh tempo, Treasury **Convert to Expense** (UC-BIL-04) → jurnal pelunasan; Bill `paid`.
5. Mutasi bank direkonsiliasi (S6).

#### S3. Order-to-Cash
1. Sales membuat Quotation (UC-QUO-01) → approval → dikirim → customer menerima (UC-QUO-04).
2. Konversi ke Invoice (UC-QUO-05) → Confirm → jurnal AR + pendapatan + PPN (UC-INV-03).
3. Customer membayar sebagian: **Convert to Revenue** (UC-INV-04) → Invoice `partial`; sisanya `overdue` tampil di aging (UC-RPT-08).
4. Pelunasan kedua → Invoice `paid`.

#### S4. Closing Bulanan
1. Accountant memeriksa dokumen draft/pending dan rekonsiliasi bank bulan tersebut.
2. Review Trial Balance dan Laba Rugi (UC-RPT-02/03).
3. Admin menutup periode (UC-FIS-03); snapshot dibangun.
4. Setelah laporan final disetujui, Owner mengunci periode (UC-FIS-05).

#### S5. Closing Tahunan & Tahun Baru
1. Tahun N+1 sudah aktif sehingga transaksi Januari berjalan normal.
2. Semua periode tahun N Closed/Locked; jalankan readiness check (UC-FIS-07).
3. Year-end closing (UC-FIS-08) → jurnal closing; laba ke Laba Ditahan.
4. Generate opening balance tahun N+1 (UC-FIS-09).
5. Verifikasi: Neraca 1 Jan N+1 sama dengan Neraca 31 Des N (UC-RPT-04) dan Laba Rugi N+1 mulai dari nol.

#### S6. Rekonsiliasi Bank Bulanan
1. Treasury mengimpor rekening koran (UC-BNK-02) dan memulai rekonsiliasi (UC-REC-01).
2. Auto-match (UC-REC-02) → tinjau; match manual sisanya (UC-REC-03).
3. Biaya admin/bunga dibuatkan jurnal (UC-REC-04).
4. Selisih 0 → selesaikan (UC-REC-05).

#### S7. Koreksi Setelah Periode Ditutup
1. Ditemukan salah akun pada jurnal bulan lalu (periode `closed`).
2. Opsi 1: Admin membuka periode (UC-FIS-04, alasan wajib) → reversal + jurnal benar (UC-JRN-04/01/03) → tutup kembali.
3. Opsi 2 (periode `locked` atau kebijakan melarang pembukaan): buat jurnal adjustment di **periode Open berjalan** dengan referensi jurnal asal.
4. Seluruh langkah tercatat di audit dan `fiscal_period_logs`.

#### S8. Pembatalan Invoice yang Sudah Dikonfirmasi
1. Invoice salah jumlah dan belum dibayar → Cancel (UC-INV-05) → reversal jurnal.
2. Buat Invoice baru yang benar (nomor baru; nomor lama tetap berstatus `cancelled`).
3. Bila sudah ada Revenue terhubung: reversal Revenue (UC-REV-03) terlebih dahulu, baru Cancel.

---

### 20. Matriks Use Case × Permission × Role

Ya = default diizinkan. Role tambahan (Approver, Treasury, Auditor) berupa kombinasi permission.

| Kelompok UC | Permission | Owner | Admin | Accountant | Staff | Approver | Treasury | Auditor |
| --- | --- | :-: | :-: | :-: | :-: | :-: | :-: | :-: |
| Lihat company/COA/dokumen | `company:read`, `coa:read`, `transactions:read` | Ya | Ya | Ya | Ya | Ya | Ya | Ya |
| Ubah company & konfigurasi akun | `company:update` | Ya | Ya | - | - | - | - | - |
| Hapus company, transfer ownership | `company:delete`, `ownership:transfer` | Ya | - | - | - | - | - | - |
| Kelola user & role | `users:manage` | Ya | Ya | - | - | - | - | - |
| Kelola COA | `coa:manage` | Ya | Ya | Ya | - | - | - | - |
| Buat/edit draft dokumen & jurnal | `transactions:write` | Ya | Ya | Ya | Ya | - | Ya | - |
| Posting, confirm, reversal, cancel | `transactions:post` | Ya | Ya | Ya | - | - | Ya* | - |
| Konversi Bill/Invoice ke Expense/Revenue | `transactions:write` + `bank:manage` | Ya | Ya | Ya | - | - | Ya | - |
| Atur workflow approval | `approval:manage` | Ya | Ya | - | - | - | - | - |
| Approve/reject | `approval:decide` | Ya | Ya | Opsional | - | Ya | - | - |
| Rekening bank & rekonsiliasi | `bank:manage`, `bank-reconciliation:complete` | Ya | Ya | Ya | - | - | Ya | - |
| Lihat fiscal | `fiscal:read` | Ya | Ya | Ya | - | - | - | Ya |
| Tutup/buka/kunci periode, year-end | `fiscal:manage` | Ya | Ya | - | - | - | - | - |
| Buka kunci periode | `fiscal:unlock` | Ya | - | - | - | - | - | - |
| Laporan | `reports:read` | Ya | Ya | Ya | - | - | Opsional | Ya |
| Export laporan | `report:export` | Ya | Ya | Ya | - | - | - | Ya |
| Audit log | `audit:read` | Ya | Ya | - | - | - | - | Ya |

\* Treasury memposting hanya dokumen kas/bank (Expense/Revenue, transfer, jurnal rekonsiliasi).

---

### 21. Hal yang Perlu Dikonfirmasi

1. **[Terjawab]** Metode akuntansi akrual (Spec 15 no. 4); UC-BIL-03/04 dan UC-INV-03/04 mengikuti keputusan ini.
2. **Adjustment di periode Closed** (Spec 15 no. 1): S7 opsi 2 mengasumsikan jurnal adjustment di periode terbuka berjalan, bukan di periode Closed.
3. **Pemisahan pembuat dan pem-post jurnal manual** (UC-JRN-03 A4): wajib atau opsional per company?
4. **Auto-konfirmasi setelah Approved** (UC-APR-02): otomatis atau tetap menunggu aksi Confirm oleh Accountant?
5. **[Terjawab]** Saat ini **approval tidak diperlukan** (nonaktif untuk semua dokumen). Konversi Bill/Invoice ke Expense/Revenue dilakukan langsung oleh user ber-permission yang sesuai (mis. Accountant). Bila approval dinyalakan kelak, Expense/Revenue hasil konversi mengikuti workflow Expense/Revenue (UC-BIL-04, UC-INV-04), tanpa perubahan alur.
6. **Penomoran draft** (Spec 15 no. 3) memengaruhi UC-SYS-01 dan tampilan daftar dokumen draft.


---

## Bagian III — Class Diagram & Struktur Data


> Bagian ini turunan dari Bagian I dan II. Diagram memakai **Mermaid** (render di GitHub, GitLab, VS Code, dan banyak viewer Markdown). Kamus data lengkap ada di §5 bagian ini.
> **Asumsi yang dipakai (belum final):** (1) nomor dokumen diberikan saat transisi *confirm* (PO: `approved`, Quotation: `sent`, Bill/Invoice: `confirmed`, Expense/Revenue/Jurnal: `posted`); (2) adjustment dibuat di periode terbuka berjalan; (3) approval **default nonaktif** namun tabelnya tetap disediakan.

---

### 1. Konvensi

| Topik | Keputusan |
| --- | --- |
| Primary key | `bigint unsigned` auto-increment (konsisten dengan boilerplate). Pengecualian: `notifications.id` (UUID Laravel) dan `import_batches.batch_id` (UUID dari boilerplate) |
| Uang | `DECIMAL(20,4)` lewat cast `MoneyCast` (string desimal, hitung dengan `bcmath`; tidak pernah `float`) |
| Tarif pajak | `DECIMAL(7,4)` (mis. `0.1100`) |
| Tanggal | `date` untuk tanggal bisnis; `timestamp` UTC untuk jejak waktu |
| Enum | Kolom `string` yang di-cast ke PHP Backed Enum |
| Multi-company | Semua tabel bisnis memiliki `company_id` (trait `BelongsToCompany`) |
| Jejak | `created_by`, `updated_by` (FK `users`), `created_at`, `updated_at` pada semua tabel bisnis |
| Soft delete | `deleted_at` hanya untuk master (company, user, customer, vendor, tax) |
| Polimorfik | `source_*` (jurnal), `approvable_*`, `attachable_*`, `auditable_*` |
| Role per company | Disimpan di Spatie Permission mode **teams** (`model_has_roles.company_id`). Tabel `company_members` **tidak** menyimpan kolom role (sudah diselaraskan di Bagian I §3) |

#### Trait & concern (dipakai lintas model)

| Trait | Fungsi |
| --- | --- |
| `BelongsToCompany` | Global scope `company_id`, isi otomatis saat `creating`, relasi `company()` |
| `Auditable` | Mencatat create/update/delete ke `audit_logs` (old/new values) |
| `HasDocumentNumber` | Mengambil nomor dari `document_sequences` secara atomik saat confirm/post |
| `HasLineItems` | Menghitung `amount`, `subtotal`, `dpp`, `tax_amount`, `grand_total` dari item *[Spec 4.6]* |
| `HasSettlement` | `amount_paid`, `amount_due`, `refreshPaymentStatus()` untuk Bill/Invoice |
| `Postable` | Guard: tidak dapat diubah/dihapus setelah `posted/confirmed` |
| `ValidatableTrait`, `ModelTrait` | Dari boilerplate (`autoFill()` **tidak** dipakai di model transaksi) |

---

### 2. Enum

| Enum | Case |
| --- | --- |
| `AccountType` | `asset`, `liability`, `equity`, `revenue`, `expense` |
| `NormalBalance` | `debit`, `credit` |
| `ReportSection` | `cogs`, `other_revenue`, `other_expense` |
| `PeriodType` | `monthly`, `quarterly` |
| `FiscalYearStatus` | `draft`, `active`, `closed` |
| `PeriodStatus` | `open`, `closed`, `locked` |
| `JournalType` | `general`, `revenue`, `expense`, `payable`, `receivable`, `payment`, `bank`, `adjustment`, `reversal`, `closing`, `opening` |
| `JournalStatus` | `draft`, `posted`, `reversed` |
| `PurchaseOrderStatus` | `draft`, `pending_approval`, `approved`, `sent`, `billed`, `declined`, `cancelled` |
| `QuotationStatus` | `draft`, `pending_approval`, `sent`, `accepted`, `declined`, `expired`, `converted` |
| `SettlementStatus` (Bill & Invoice) | `draft`, `pending_approval`, `confirmed`, `cancelled` |
| `PaymentStatus` | `unpaid`, `partial`, `paid` |
| `PostingStatus` (Expense & Revenue) | `draft`, `pending_approval`, `posted`, `reversed` |
| `TaxType` | `ppn_output`, `ppn_input`, `pph_withholding` |
| `TaxInvoiceStatus` | `draft`, `issued`, `reported` |
| `StatementLineStatus` | `unmatched`, `matched`, `ignored` |
| `ReconciliationStatus` | `in_progress`, `completed` |
| `MatchType` | `auto`, `manual`, `adjustment` |
| `ApprovalStatus` | `pending`, `approved`, `rejected`, `cancelled` |
| `ApprovalMode` | `any`, `all` |
| `ApproverType` | `role`, `user` |
| `DocumentType` | `purchase_order`, `bill`, `expense`, `quotation`, `invoice`, `revenue`, `journal` (dipakai sequence dan workflow) |
| `ImportStatus` | `pending`, `processing`, `done` |

---

### 3. Class Diagram per Domain

#### 3.1 Tenancy, Akses, dan Konfigurasi

```mermaid
classDiagram
    direction LR

    class User {
        +bigint id
        +string username
        +string name
        +string email
        +string password
        +int status
        +bigint last_company_id
        +datetime email_verified_at
        +datetime deleted_at
        +isActive() bool
        +companies() Collection
    }

    class Company {
        +bigint id
        +string name
        +string legal_name
        +string tax_id
        +string address
        +string phone
        +string email
        +string industry
        +string currency
        +string logo_path
        +int status
        +bigint owner_id
        +datetime deleted_at
        +provision() void
        +transferOwnership(User to) void
    }

    class CompanyMember {
        +bigint id
        +bigint company_id
        +bigint user_id
        +bigint invited_by
        +datetime joined_at
    }

    class CompanyConfiguration {
        +bigint id
        +bigint company_id
        +bigint ar_account_id
        +bigint ap_account_id
        +bigint sales_revenue_account_id
        +bigint service_revenue_account_id
        +bigint tax_payable_account_id
        +bigint tax_receivable_account_id
        +bigint cash_account_id
        +bigint default_expense_account_id
        +bigint retained_earnings_account_id
        +bigint reconciliation_diff_account_id
        +bool enable_tax
        +bigint default_tax_id
        +string invoice_prefix
        +string quotation_prefix
        +string purchase_order_prefix
        +string bill_prefix
        +int invoice_due_days
        +int bill_due_days
        +missingRequiredAccounts() array
    }

    class Role {
        <<Spatie>>
        +bigint id
        +bigint company_id
        +string name
    }

    class Permission {
        <<Spatie>>
        +bigint id
        +string name
    }

    class DocumentSequence {
        +bigint id
        +bigint company_id
        +string doc_type
        +string year_month
        +int last_sequence
        +next() string
    }

    User "1" --> "*" CompanyMember
    Company "1" --> "*" CompanyMember
    Company "1" --> "1" CompanyConfiguration
    Company "1" --> "*" DocumentSequence
    Company "*" --> "1" User : owner
    User "*" --> "*" Role : per company
    Role "*" --> "*" Permission
```

#### 3.2 Chart of Accounts, Pajak, dan Fiscal

```mermaid
classDiagram
    direction TB

    class AccountGroup {
        +bigint id
        +bigint company_id
        +string code
        +string name
        +AccountType type
        +NormalBalance normal_balance
        +ReportSection report_section
        +int sort_order
        +bool is_active
    }

    class AccountSubgroup {
        +bigint id
        +bigint company_id
        +bigint group_id
        +string code
        +string name
        +int sort_order
        +bool is_active
    }

    class Account {
        +bigint id
        +bigint company_id
        +bigint subgroup_id
        +string code
        +string name
        +bool is_active
        +bool is_bank
        +bool is_cash
        +bool is_system
        +string description
        +type() AccountType
        +normalBalance() NormalBalance
        +isInUse() bool
        +canDelete() bool
    }

    class Tax {
        +bigint id
        +bigint company_id
        +string code
        +string name
        +TaxType type
        +decimal rate
        +bigint account_id
        +date effective_from
        +date effective_to
        +bool is_active
        +datetime deleted_at
    }

    class FiscalYear {
        +bigint id
        +bigint company_id
        +string name
        +date start_date
        +date end_date
        +PeriodType period_type
        +FiscalYearStatus status
        +bigint closing_je_id
        +bigint opening_je_id
        +datetime closed_at
        +bigint closed_by
        +generatePeriods() void
        +isReadyToClose() ReadinessResult
        +overlaps(FiscalYear other) bool
    }

    class FiscalPeriod {
        +bigint id
        +bigint company_id
        +bigint fiscal_year_id
        +int period_number
        +string name
        +date start_date
        +date end_date
        +bool is_stub
        +PeriodStatus status
        +datetime closed_at
        +bigint closed_by
        +datetime locked_at
        +bigint locked_by
        +isOpen() bool
        +acceptsPosting() bool
        +containsDate(date d) bool
    }

    class FiscalPeriodLog {
        +bigint id
        +bigint fiscal_period_id
        +string action
        +PeriodStatus from_status
        +PeriodStatus to_status
        +string reason
        +bigint performed_by
        +datetime performed_at
    }

    AccountGroup "1" --> "*" AccountSubgroup
    AccountSubgroup "1" --> "*" Account
    Tax "*" --> "0..1" Account : akun pajak
    FiscalYear "1" --> "*" FiscalPeriod
    FiscalPeriod "1" --> "*" FiscalPeriodLog
```

#### 3.3 Buku Besar (Ledger)

```mermaid
classDiagram
    direction LR

    class JournalEntry {
        +bigint id
        +bigint company_id
        +bigint fiscal_period_id
        +string journal_number
        +JournalType type
        +JournalStatus status
        +date date
        +string description
        +string source_type
        +bigint source_id
        +bigint reversal_of_id
        +bigint reversed_by_id
        +decimal total_debit
        +decimal total_credit
        +datetime posted_at
        +bigint posted_by
        +isBalanced() bool
        +post() void
        +reverse(date d, string reason) JournalEntry
    }

    class JournalLine {
        +bigint id
        +bigint company_id
        +bigint journal_entry_id
        +int line_no
        +bigint account_id
        +string description
        +decimal debit
        +decimal credit
        +bigint customer_id
        +bigint vendor_id
        +bigint fiscal_period_id
        +date date
        +string status
    }

    class AccountBalance {
        +bigint id
        +bigint company_id
        +bigint fiscal_period_id
        +bigint account_id
        +decimal opening
        +decimal debit
        +decimal credit
        +decimal closing
        +datetime built_at
    }

    class Account
    class FiscalPeriod
    class SourceDocument {
        <<interface>>
        +journalEntries() Collection
    }

    JournalEntry "1" --> "2..*" JournalLine
    JournalLine "*" --> "1" Account
    JournalEntry "*" --> "0..1" FiscalPeriod
    JournalEntry "0..1" --> "0..1" JournalEntry : reversal_of
    JournalEntry "*" ..> "0..1" SourceDocument : source polimorfik
    AccountBalance "*" --> "1" Account
    AccountBalance "*" --> "1" FiscalPeriod
```

#### 3.4 Purchases (Vendor, PO, Bill, Expense)

```mermaid
classDiagram
    direction TB

    class BaseDocument {
        <<abstract>>
        +string number
        +date date
        +decimal subtotal
        +decimal discount_total
        +decimal dpp
        +decimal tax_amount
        +decimal grand_total
        +bool price_includes_tax
        +string notes
        +recalculate() void
    }

    class BaseDocumentItem {
        <<abstract>>
        +int line_no
        +string description
        +decimal qty
        +decimal price
        +decimal discount
        +bigint tax_id
        +decimal tax_rate
        +decimal tax_amount
        +decimal amount
        +bigint account_id
    }

    class Vendor {
        +bigint id
        +bigint company_id
        +string code
        +string name
        +string tax_id
        +string email
        +string phone
        +string address
        +bigint account_id
        +int payment_term_days
        +int status
        +datetime deleted_at
        +outstanding() decimal
    }

    class PurchaseOrder {
        +bigint id
        +bigint company_id
        +bigint vendor_id
        +date expiry_date
        +PurchaseOrderStatus status
        +bigint converted_bill_id
        +convertToBill() Bill
    }

    class PurchaseOrderItem {
        +bigint id
        +bigint purchase_order_id
    }

    class Bill {
        +bigint id
        +bigint company_id
        +bigint vendor_id
        +bigint purchase_order_id
        +string vendor_bill_number
        +date due_date
        +SettlementStatus status
        +PaymentStatus payment_status
        +decimal amount_paid
        +decimal amount_due
        +bigint journal_entry_id
        +string tax_invoice_no
        +confirm() void
        +cancel() void
        +convertToExpense() Expense
    }

    class BillItem {
        +bigint id
        +bigint bill_id
    }

    class Expense {
        +bigint id
        +bigint company_id
        +bigint vendor_id
        +bigint payment_account_id
        +PostingStatus status
        +decimal withholding_amount
        +bigint withholding_tax_id
        +bigint journal_entry_id
        +string reference
        +post() void
        +reverse() void
    }

    class ExpenseLine {
        +bigint id
        +bigint expense_id
    }

    class ExpenseBillAllocation {
        +bigint id
        +bigint company_id
        +bigint expense_id
        +bigint bill_id
        +decimal amount
    }

    BaseDocument <|-- PurchaseOrder
    BaseDocument <|-- Bill
    BaseDocument <|-- Expense
    BaseDocumentItem <|-- PurchaseOrderItem
    BaseDocumentItem <|-- BillItem
    BaseDocumentItem <|-- ExpenseLine
    Vendor "1" --> "*" PurchaseOrder
    Vendor "1" --> "*" Bill
    Vendor "0..1" --> "*" Expense
    PurchaseOrder "1" --> "*" PurchaseOrderItem
    PurchaseOrder "1" --> "0..1" Bill : converted
    Bill "1" --> "*" BillItem
    Expense "1" --> "*" ExpenseLine
    Expense "1" --> "*" ExpenseBillAllocation
    Bill "1" --> "*" ExpenseBillAllocation
```

#### 3.5 Sales (Customer, Quotation, Invoice, Revenue)

```mermaid
classDiagram
    direction TB

    class BaseDocument {
        <<abstract>>
    }

    class BaseDocumentItem {
        <<abstract>>
    }

    class Customer {
        +bigint id
        +bigint company_id
        +string code
        +string name
        +string tax_id
        +string email
        +string phone
        +string address
        +bigint account_id
        +int payment_term_days
        +int status
        +datetime deleted_at
        +outstanding() decimal
    }

    class Quotation {
        +bigint id
        +bigint company_id
        +bigint customer_id
        +date expiry_date
        +QuotationStatus status
        +bigint converted_invoice_id
        +convertToInvoice() Invoice
    }

    class QuotationItem {
        +bigint id
        +bigint quotation_id
    }

    class Invoice {
        +bigint id
        +bigint company_id
        +bigint customer_id
        +bigint quotation_id
        +date due_date
        +SettlementStatus status
        +PaymentStatus payment_status
        +TaxInvoiceStatus tax_status
        +string tax_invoice_no
        +decimal amount_paid
        +decimal amount_due
        +bigint journal_entry_id
        +confirm() void
        +cancel() void
        +convertToRevenue() Revenue
        +isOverdue() bool
    }

    class InvoiceItem {
        +bigint id
        +bigint invoice_id
    }

    class Revenue {
        +bigint id
        +bigint company_id
        +bigint customer_id
        +bigint receipt_account_id
        +PostingStatus status
        +bigint journal_entry_id
        +string reference
        +post() void
        +reverse() void
    }

    class RevenueLine {
        +bigint id
        +bigint revenue_id
    }

    class RevenueInvoiceAllocation {
        +bigint id
        +bigint company_id
        +bigint revenue_id
        +bigint invoice_id
        +decimal amount
    }

    BaseDocument <|-- Quotation
    BaseDocument <|-- Invoice
    BaseDocument <|-- Revenue
    BaseDocumentItem <|-- QuotationItem
    BaseDocumentItem <|-- InvoiceItem
    BaseDocumentItem <|-- RevenueLine
    Customer "1" --> "*" Quotation
    Customer "1" --> "*" Invoice
    Customer "0..1" --> "*" Revenue
    Quotation "1" --> "*" QuotationItem
    Quotation "1" --> "0..1" Invoice : converted
    Invoice "1" --> "*" InvoiceItem
    Revenue "1" --> "*" RevenueLine
    Revenue "1" --> "*" RevenueInvoiceAllocation
    Invoice "1" --> "*" RevenueInvoiceAllocation
```

#### 3.6 Bank & Rekonsiliasi

```mermaid
classDiagram
    direction LR

    class BankAccount {
        +bigint id
        +bigint company_id
        +bigint account_id
        +string bank_name
        +string account_number
        +string account_holder
        +decimal opening_balance
        +date opening_date
        +bool is_active
        +bookBalance(date d) decimal
    }

    class BankStatementLine {
        +bigint id
        +bigint company_id
        +bigint bank_account_id
        +string import_batch_id
        +date date
        +string description
        +string reference
        +decimal debit
        +decimal credit
        +decimal balance
        +string line_hash
        +StatementLineStatus status
        +bigint reconciliation_id
    }

    class BankReconciliation {
        +bigint id
        +bigint company_id
        +bigint bank_account_id
        +date statement_date
        +decimal statement_ending_balance
        +decimal book_balance
        +decimal outstanding_total
        +decimal difference
        +string difference_reason
        +bigint difference_journal_id
        +ReconciliationStatus status
        +datetime completed_at
        +bigint completed_by
        +autoMatch() int
        +complete() void
        +undo(string reason) void
    }

    class BankReconciliationItem {
        +bigint id
        +bigint reconciliation_id
        +bigint statement_line_id
        +bigint journal_line_id
        +string match_group
        +MatchType match_type
        +decimal amount
        +bool is_confirmed
    }

    class Account
    class JournalLine

    BankAccount "1" --> "1" Account : akun COA
    BankAccount "1" --> "*" BankStatementLine
    BankAccount "1" --> "*" BankReconciliation
    BankReconciliation "1" --> "*" BankReconciliationItem
    BankReconciliationItem "*" --> "0..1" BankStatementLine
    BankReconciliationItem "*" --> "0..1" JournalLine
```

#### 3.7 Lintas Fungsi (Approval, Lampiran, Audit, Import)

```mermaid
classDiagram
    direction LR

    class ApprovalWorkflow {
        +bigint id
        +bigint company_id
        +DocumentType document_type
        +string name
        +bool is_active
    }

    class ApprovalWorkflowStep {
        +bigint id
        +bigint workflow_id
        +int step_order
        +string name
        +ApproverType approver_type
        +string approver_role
        +bigint approver_user_id
        +decimal min_amount
        +decimal max_amount
        +ApprovalMode mode
    }

    class ApprovalRequest {
        +bigint id
        +bigint company_id
        +bigint workflow_id
        +string approvable_type
        +bigint approvable_id
        +int current_step
        +ApprovalStatus status
        +bigint requested_by
        +datetime requested_at
        +datetime completed_at
    }

    class ApprovalAction {
        +bigint id
        +bigint request_id
        +bigint step_id
        +bigint user_id
        +string action
        +string comment
        +datetime acted_at
    }

    class Attachment {
        +bigint id
        +bigint company_id
        +string attachable_type
        +bigint attachable_id
        +string disk
        +string path
        +string original_name
        +string mime_type
        +bigint size
        +bigint uploaded_by
    }

    class AuditLog {
        +bigint id
        +bigint company_id
        +bigint user_id
        +string event
        +string auditable_type
        +bigint auditable_id
        +json old_values
        +json new_values
        +string ip_address
        +string user_agent
        +datetime created_at
    }

    class ImportBatch {
        +string batch_id
        +bigint company_id
        +bigint user_id
        +string module_name
        +string original_filename
        +ImportStatus status
        +int total_rows
        +int success_rows
        +int error_rows
    }

    class ImportError {
        +bigint id
        +bigint company_id
        +string import_batch_id
        +string module_name
        +json row_data
        +string error_message
    }

    class JournalImportStaging {
        +bigint id
        +bigint company_id
        +string import_batch_id
        +string journal_ref
        +date date
        +string account_code
        +decimal debit
        +decimal credit
        +string description
        +string validation_status
        +string validation_message
    }

    ApprovalWorkflow "1" --> "*" ApprovalWorkflowStep
    ApprovalWorkflow "1" --> "*" ApprovalRequest
    ApprovalRequest "1" --> "*" ApprovalAction
    ApprovalWorkflowStep "1" --> "*" ApprovalAction
    ImportBatch "1" --> "*" ImportError
    ImportBatch "1" --> "*" JournalImportStaging
```

#### 3.8 Lapisan Action & Service (alur posting)

```mermaid
classDiagram
    direction LR

    class PostJournalAction {
        +execute(JournalEntry je) JournalEntry
    }
    class ReverseJournalAction {
        +execute(JournalEntry je, date d, string reason) JournalEntry
    }
    class ConfirmBillAction {
        +execute(Bill b) Bill
    }
    class ConvertBillToExpenseAction {
        +execute(array bills, ExpenseData data) Expense
    }
    class ConfirmInvoiceAction {
        +execute(Invoice i) Invoice
    }
    class ConvertInvoiceToRevenueAction {
        +execute(array invoices, RevenueData data) Revenue
    }
    class ClosePeriodAction {
        +execute(FiscalPeriod p, string reason) void
    }
    class CloseFiscalYearAction {
        +execute(FiscalYear y) JournalEntry
    }
    class GenerateOpeningBalanceAction {
        +execute(FiscalYear y) JournalEntry
    }
    class PostingRuleService {
        <<service>>
        +journalForBill(Bill b) JournalEntry
        +journalForInvoice(Invoice i) JournalEntry
        +journalForExpense(Expense e) JournalEntry
        +journalForRevenue(Revenue r) JournalEntry
    }
    class NumberingService {
        <<service>>
        +next(DocumentType t, date d) string
    }
    class ApprovalGate {
        <<service>>
        +check(Model doc) GateResult
    }
    class PeriodGuard {
        <<service>>
        +assertOpen(date d) FiscalPeriod
    }
    class ReportService {
        <<service>>
        +trialBalance(range r) array
        +profitLoss(range r) array
        +balanceSheet(date d) array
        +generalLedger(Account a, range r) array
    }
    class BusinessRuleException {
        +string error_code
    }

    ConfirmBillAction ..> ApprovalGate
    ConfirmBillAction ..> PostingRuleService
    ConfirmBillAction ..> PostJournalAction
    ConvertBillToExpenseAction ..> PostingRuleService
    ConvertBillToExpenseAction ..> PostJournalAction
    ConfirmInvoiceAction ..> PostingRuleService
    ConfirmInvoiceAction ..> PostJournalAction
    ConvertInvoiceToRevenueAction ..> PostingRuleService
    ConvertInvoiceToRevenueAction ..> PostJournalAction
    PostJournalAction ..> PeriodGuard
    PostJournalAction ..> NumberingService
    ReverseJournalAction ..> PostJournalAction
    CloseFiscalYearAction ..> PostJournalAction
    GenerateOpeningBalanceAction ..> PostJournalAction
    ClosePeriodAction ..> PeriodGuard
    PostJournalAction ..> BusinessRuleException
```

---

### 4. Ringkasan Relasi & Kardinalitas

| Dari | Ke | Kardinalitas | Catatan |
| --- | --- | --- | --- |
| Company | CompanyMember | 1 : N | unik `(company_id, user_id)` |
| Company | CompanyConfiguration | 1 : 1 | dibuat saat provisioning |
| Company | User (owner) | N : 1 | tepat satu owner per company |
| AccountGroup → AccountSubgroup → Account | | 1 : N : N | hierarki 3 level |
| Account | JournalLine | 1 : N | RESTRICT delete |
| FiscalYear | FiscalPeriod | 1 : N | CASCADE saat tahun draft dihapus |
| FiscalPeriod | JournalEntry | 1 : N | diisi saat posting |
| FiscalYear | JournalEntry | 1 : 0..1 ×2 | `closing_je_id`, `opening_je_id` |
| JournalEntry | JournalLine | 1 : 2..N | minimal 2 baris, balance |
| JournalEntry | JournalEntry | 0..1 : 0..1 | reversal (dua arah) |
| Dokumen sumber | JournalEntry | 1 : 0..N | polimorfik `source_type/id`; Bill/Invoice punya `journal_entry_id` (jurnal confirm) |
| PurchaseOrder | Bill | 1 : 0..1 | `converted_bill_id`, `bills.purchase_order_id` |
| Quotation | Invoice | 1 : 0..1 | `converted_invoice_id`, `invoices.quotation_id` |
| Expense ↔ Bill | | N : M | via `expense_bill_allocations` |
| Revenue ↔ Invoice | | N : M | via `revenue_invoice_allocations` |
| BankAccount | Account | 1 : 1 | `account_id` unik |
| BankReconciliation | BankReconciliationItem | 1 : N | item menunjuk statement line dan/atau journal line |
| ApprovalWorkflow | ApprovalRequest | 1 : N | `approvable` polimorfik |

---

### 5. Kamus Data

Kolom umum yang **tidak diulang** pada tiap tabel: `id`, `company_id` (kecuali tabel global), `created_by`, `updated_by`, `created_at`, `updated_at`. Tanda `*` = wajib (NOT NULL). `FK` = foreign key. `UQ` = unique.

#### 5.1 Tenancy & Akses

**users** *(boilerplate + tambahan)*

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| username* | varchar(100) UQ | huruf kecil |
| name* | varchar(150) | |
| email* | varchar(150) UQ | |
| password* | varchar | hash |
| status* | tinyint | 1 aktif, 0 nonaktif |
| email_verified_at | timestamp | |
| last_company_id | FK companies | company terakhir dipakai |
| deleted_at | timestamp | soft delete |

**companies**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| name* | varchar(150) | |
| legal_name | varchar(200) | |
| tax_id | varchar(30) | NPWP |
| address | text | |
| phone, email | varchar | |
| industry | varchar(100) | |
| currency* | char(3) | default `IDR` |
| logo_path | varchar | |
| owner_id* | FK users | satu owner |
| status* | tinyint | |
| deleted_at | timestamp | soft delete |

**company_members** — `company_id*`, `user_id*` (UQ gabungan), `invited_by` FK users, `joined_at*`. Role lewat Spatie teams.

**company_configurations** (1:1 company, `company_id` UQ)

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| ar_account_id, ap_account_id | FK accounts | Piutang/Utang Usaha |
| sales_revenue_account_id, service_revenue_account_id | FK accounts | fallback pendapatan |
| tax_payable_account_id, tax_receivable_account_id | FK accounts | PPN Keluaran/Masukan |
| cash_account_id, default_expense_account_id | FK accounts | |
| retained_earnings_account_id | FK accounts | wajib untuk year-end close |
| reconciliation_diff_account_id | FK accounts | selisih rekonsiliasi |
| enable_tax* | boolean | default false |
| default_tax_id | FK taxes | |
| invoice_prefix*, quotation_prefix*, purchase_order_prefix*, bill_prefix* | varchar(10) | default `INV`, `QUO`, `PO`, `BILL` |
| invoice_due_days*, bill_due_days* | int | default 30 |

**document_sequences** — `doc_type*` (DocumentType), `year_month*` char(6), `last_sequence*` int. UQ `(company_id, doc_type, year_month)`.

#### 5.2 Chart of Accounts & Pajak

**account_groups** — `code*` (UQ per company), `name*`, `type*` (AccountType), `normal_balance*`, `report_section` (nullable), `sort_order`, `is_active*`.

**account_subgroups** — `group_id*` FK (RESTRICT), `code*` (UQ per company), `name*`, `sort_order`, `is_active*`.

**accounts** — `subgroup_id*` FK (RESTRICT), `code*` (UQ per company), `name*`, `is_active*`, `is_bank*`, `is_cash*`, `is_system*`, `description`. Index `(company_id, subgroup_id)`.

**taxes**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| code* | varchar(20) | UQ `(company_id, code, effective_from)` |
| name* | varchar(100) | |
| type* | string | TaxType |
| rate* | decimal(7,4) | |
| account_id* | FK accounts | akun PPN/Utang PPh |
| effective_from* | date | |
| effective_to | date | null = berlaku seterusnya |
| is_active* | boolean | |
| deleted_at | timestamp | |

#### 5.3 Fiscal

**fiscal_years** — `name*`, `start_date*`, `end_date*`, `period_type*`, `status*`, `closing_je_id` FK journal_entries, `opening_je_id` FK journal_entries, `closed_at`, `closed_by` FK users. Constraint aplikasi: tidak tumpang tindih, berurutan tanpa celah per company.

**fiscal_periods** — `fiscal_year_id*` FK (CASCADE), `period_number*`, `name*`, `start_date*`, `end_date*`, `is_stub*`, `status*`, `closed_at/by`, `locked_at/by`. UQ `(fiscal_year_id, period_number)`. Index `(company_id, start_date, end_date)` untuk pencarian periode berdasarkan tanggal.

**fiscal_period_logs** — `fiscal_period_id*` FK, `action*` (close, reopen, lock, unlock), `from_status*`, `to_status*`, `reason`, `performed_by*`, `performed_at*`. Append-only.

#### 5.4 Buku Besar

**journal_entries**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| fiscal_period_id | FK fiscal_periods | diisi saat posting |
| journal_number | varchar(30) | null saat draft; UQ `(company_id, journal_number)` |
| type* | string | JournalType |
| status* | string | JournalStatus |
| date* | date | |
| description* | text | |
| source_type, source_id | morph | dokumen asal (Bill, Invoice, Expense, Revenue, FiscalYear, dll.) |
| reversal_of_id | FK journal_entries | jurnal pembalik menunjuk asal |
| reversed_by_id | FK journal_entries | jurnal asal menunjuk pembalik |
| total_debit*, total_credit* | decimal(20,4) | |
| posted_at, posted_by | timestamp, FK users | |

Index: `(company_id, status, date)`, `(company_id, fiscal_period_id)`, `(source_type, source_id)`.

**journal_lines**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| journal_entry_id* | FK (CASCADE) | |
| line_no* | int | |
| account_id* | FK accounts (RESTRICT) | |
| description | text | |
| debit*, credit* | decimal(20,4) | CHECK `(debit = 0 OR credit = 0) AND debit >= 0 AND credit >= 0` |
| customer_id, vendor_id | FK | sub-ledger |
| fiscal_period_id, date, status | denormalisasi | untuk laporan cepat; disinkronkan saat posting |

Index: `(company_id, account_id, date)`, `(company_id, fiscal_period_id, account_id)`.

**account_balances** — `fiscal_period_id*`, `account_id*`, `opening*`, `debit*`, `credit*`, `closing*` (decimal), `built_at*`. UQ `(company_id, fiscal_period_id, account_id)`.

#### 5.5 Dokumen Pembelian & Penjualan

**Kolom bersama header dokumen** (PO, Bill, Expense, Quotation, Invoice, Revenue; `BaseDocument`):

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| number | varchar(30) | null saat draft; UQ `(company_id, number)` per tipe |
| date* | date | po_date, bill_date, invoice_date, dst. |
| subtotal*, discount_total*, dpp*, tax_amount*, grand_total* | decimal(20,4) | *[Spec 4.6]* |
| price_includes_tax* | boolean | harga inklusif pajak |
| notes | text | |

**Kolom bersama baris dokumen** (`BaseDocumentItem`, tabel `*_items` / `*_lines`):

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| line_no* | int | |
| description* | varchar(255) | |
| qty* | decimal(20,4) | > 0 |
| price* | decimal(20,4) | ≥ 0 |
| discount* | decimal(20,4) | nilai, bukan persen |
| tax_id | FK taxes | null = tidak kena pajak |
| tax_rate* | decimal(7,4) | **snapshot** tarif saat dokumen dibuat |
| tax_amount* | decimal(20,4) | dibulatkan 2 desimal per baris |
| amount* | decimal(20,4) | `qty × price − discount` |
| account_id | FK accounts | beban (Bill/Expense) atau pendapatan (Invoice/Revenue); fallback konfigurasi |

**customers / vendors**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| code* | varchar(30) | UQ per company |
| name* | varchar(150) | |
| tax_id | varchar(30) | NPWP/NIK |
| email, phone | varchar | |
| address | text | |
| account_id | FK accounts | akun AR/AP khusus (opsional) |
| payment_term_days | int | default termin |
| status* | tinyint | |
| notes | text | |
| deleted_at | timestamp | |

**purchase_orders** — header bersama + `vendor_id*`, `expiry_date`, `status*` (PurchaseOrderStatus), `converted_bill_id` FK bills. Baris: `purchase_order_items` (`purchase_order_id*` CASCADE).

**bills** — header bersama + `vendor_id*` (RESTRICT), `purchase_order_id`, `vendor_bill_number`, `due_date*`, `status*` (SettlementStatus), `payment_status*`, `amount_paid*`, `amount_due*`, `tax_invoice_no`, `journal_entry_id`. Baris: `bill_items`. Invarian: `amount_due = grand_total − amount_paid ≥ 0`.

**expenses** — header bersama + `vendor_id`, `payment_account_id*` FK accounts (akun Bank/Kas), `status*` (PostingStatus), `withholding_tax_id`, `withholding_amount*`, `reference`, `journal_entry_id`. Baris: `expense_lines`.

**expense_bill_allocations** — `expense_id*` (CASCADE), `bill_id*` (RESTRICT), `amount*`. UQ `(expense_id, bill_id)`. Invarian: Σ alokasi per Bill (Expense `posted`) ≤ `bills.grand_total`.

**quotations** — header bersama + `customer_id*`, `expiry_date`, `status*` (QuotationStatus), `converted_invoice_id`. Baris: `quotation_items`.

**invoices** — header bersama + `customer_id*`, `quotation_id`, `due_date*`, `status*`, `payment_status*`, `tax_status*` (TaxInvoiceStatus), `tax_invoice_no`, `amount_paid*`, `amount_due*`, `journal_entry_id`. Baris: `invoice_items`.

**revenues** — header bersama + `customer_id`, `receipt_account_id*` FK accounts (Bank/Kas), `status*`, `reference`, `journal_entry_id`. Baris: `revenue_lines`.

**revenue_invoice_allocations** — `revenue_id*` (CASCADE), `invoice_id*` (RESTRICT), `amount*`. UQ `(revenue_id, invoice_id)`.

#### 5.6 Bank & Rekonsiliasi

**bank_accounts** — `account_id*` FK accounts **UQ**, `bank_name*`, `account_number*` (UQ per company), `account_holder`, `opening_balance*`, `opening_date`, `is_active*`.

**bank_statement_lines**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| bank_account_id* | FK | |
| import_batch_id | char(36) | asal import |
| date* | date | |
| description | varchar(255) | |
| reference | varchar(100) | |
| debit*, credit* | decimal(20,4) | sisi statement (uang keluar/masuk rekening) |
| balance | decimal(20,4) | saldo setelah baris (jika ada) |
| line_hash* | char(64) | hash `date+amount+reference` untuk deteksi duplikat; UQ `(bank_account_id, line_hash)` |
| status* | string | StatementLineStatus |
| reconciliation_id | FK | rekonsiliasi yang memakainya |

**bank_reconciliations** — `bank_account_id*`, `statement_date*`, `statement_ending_balance*`, `book_balance*`, `outstanding_total*`, `difference*`, `difference_reason`, `difference_journal_id` FK journal_entries, `status*`, `completed_at/by`. Aturan: maksimal satu `in_progress` per rekening.

**bank_reconciliation_items** — `reconciliation_id*` (CASCADE), `statement_line_id`, `journal_line_id`, `match_group*` varchar (penanda satu kelompok pasangan), `match_type*`, `amount*`, `is_confirmed*`. Constraint: minimal salah satu `statement_line_id` atau `journal_line_id` terisi; satu `journal_line_id` hanya boleh pada satu item `confirmed` (UQ parsial).

#### 5.7 Approval, Lampiran, Audit, Import

**approval_workflows** — `document_type*`, `name*`, `is_active*` (default false). UQ `(company_id, document_type)`.

**approval_workflow_steps** — `workflow_id*` (CASCADE), `step_order*`, `name*`, `approver_type*`, `approver_role`, `approver_user_id`, `min_amount`, `max_amount`, `mode*`. UQ `(workflow_id, step_order)`.

**approval_requests** — `workflow_id*`, `approvable_type*`, `approvable_id*`, `current_step*`, `status*`, `requested_by*`, `requested_at*`, `completed_at`. Index `(approvable_type, approvable_id)`.

**approval_actions** — `request_id*` (CASCADE), `step_id*`, `user_id*`, `action*` (approve/reject), `comment`, `acted_at*`. Append-only.

**attachments** — `attachable_type*`, `attachable_id*`, `disk*`, `path*`, `original_name*`, `mime_type*`, `size*` (bigint), `uploaded_by*`.

**audit_logs** *(append-only, tanpa updated_at/soft delete)* — `user_id`, `event*` (created, updated, deleted, posted, reversed, approved, closed, reopened, locked, converted, …), `auditable_type*`, `auditable_id*`, `old_values` json, `new_values` json, `ip_address`, `user_agent`, `created_at*`. Index `(company_id, auditable_type, auditable_id)`, `(company_id, created_at)`.

**import_batches** *(boilerplate + `company_id`)* — `batch_id` char(36) PK, `user_id`, `module_name`, `original_filename`, `status`, `total_rows`, `success_rows`, `error_rows`.

**import_errors** *(boilerplate + `company_id`)* — `import_batch_id` char(36) FK, `module_name`, `row_data` json, `error_message` text.

**journal_import_staging** — `import_batch_id*`, `journal_ref*` (nomor/kunci kelompok jurnal dari file), `date*`, `account_code*`, `debit*`, `credit*`, `description`, `validation_status*` (valid/invalid), `validation_message`. Dibersihkan setelah commit atau dalam N hari.

**notifications** *(Laravel native)* — `id` UUID, `type`, `notifiable_type/id`, `data` json (`title, message, icon, icon_color, url`), `read_at`.

---

### 6. Constraint & Invarian Data

| # | Aturan | Penegakan |
| --- | --- | --- |
| 1 | Σ debit = Σ kredit per jurnal | `PostJournalAction` + test invarian; `total_debit/credit` dihitung ulang dari baris |
| 2 | Baris jurnal: debit **atau** kredit, ≥ 0 | CHECK constraint DB |
| 3 | Jurnal `posted` immutable | trait `Postable` + larangan update/delete di model dan policy |
| 4 | Tanggal jurnal berada di periode `open` | `PeriodGuard::assertOpen()` |
| 5 | Semua FK dalam satu dokumen berasal dari `company_id` yang sama | validasi di Action + test isolasi |
| 6 | `accounts.code`, `customers.code`, `vendors.code` unik per company | unique index komposit |
| 7 | Satu `fiscal_year` tidak tumpang tindih dengan lainnya | validasi `FiscalYear::overlaps()` |
| 8 | `amount_due = grand_total − Σ alokasi posted ≥ 0` | `HasSettlement::refreshPaymentStatus()` + `lockForUpdate` |
| 9 | Akun pembayaran Expense/Revenue harus `is_bank` atau `is_cash` | validasi (`INVALID_PAYMENT_ACCOUNT`) |
| 10 | Akun yang dipakai jurnal/konfigurasi/bank account tidak boleh dihapus | cek `Account::isInUse()` + FK RESTRICT |
| 11 | Tepat satu owner per company | `companies.owner_id` NOT NULL + aksi transfer atomik |
| 12 | Satu rekening bank ↔ satu akun COA | UQ `bank_accounts.account_id` |
| 13 | Satu `journal_line` hanya direkonsiliasi sekali | UQ parsial pada item `confirmed` |
| 14 | Tarif pajak pada baris dokumen tidak berubah setelah dibuat | snapshot `tax_rate` |
| 15 | `audit_logs` dan `fiscal_period_logs` append-only | tanpa route/aksi update-delete; hak DB dibatasi bila memungkinkan |

---

### 7. Pemetaan ke Eloquent (ringkas)

| Model | Relasi utama | Cast |
| --- | --- | --- |
| `Company` | `hasOne(CompanyConfiguration)`, `hasMany(CompanyMember)`, `belongsTo(User, owner)` | `status` int |
| `Account` | `belongsTo(AccountSubgroup)`, `hasManyThrough(AccountGroup)` (akses `type`) | `is_*` boolean |
| `FiscalYear` | `hasMany(FiscalPeriod)`, `belongsTo(JournalEntry, closing)`, `belongsTo(JournalEntry, opening)` | `status` → `FiscalYearStatus`, `period_type` → `PeriodType` |
| `FiscalPeriod` | `belongsTo(FiscalYear)`, `hasMany(FiscalPeriodLog)` | `status` → `PeriodStatus` |
| `JournalEntry` | `hasMany(JournalLine)`, `morphTo(source)`, `belongsTo(self, reversal_of)` | `type`, `status` enum; `total_*` → `MoneyCast` |
| `Bill` / `Invoice` | `hasMany(items)`, `hasMany(allocations)`, `belongsTo(party)`, `belongsTo(JournalEntry)` | `status` → `SettlementStatus`, `payment_status` → `PaymentStatus`, uang → `MoneyCast` |
| `Expense` / `Revenue` | `hasMany(lines)`, `hasMany(allocations)`, `belongsTo(JournalEntry)` | `status` → `PostingStatus` |
| `BankReconciliation` | `hasMany(items)`, `belongsTo(BankAccount)` | `status` → `ReconciliationStatus` |
| `ApprovalRequest` | `morphTo(approvable)`, `hasMany(ApprovalAction)` | `status` → `ApprovalStatus` |

Model transaksi memakai `$fillable` eksplisit; kolom status, nomor, `posted_*`, `journal_entry_id`, `amount_paid/due` hanya diubah lewat Action.

---

### 8. Penyelarasan antar Bagian

**Sudah diterapkan di Bagian I saat dokumen digabung:**
1. `company_members` tidak memiliki kolom `role`; role disimpan di Spatie Teams (Bagian I §3).
2. `companies.owner_id` menegakkan aturan satu owner (Bagian I §3).
3. Snapshot `tax_rate` pada baris dokumen (Bagian I §6) dan kolom `expenses.withholding_*` (Bagian I §5.2).
4. Tabel `journal_import_staging` masuk ke ERD (Bagian I §9).

**Pemetaan nama kolom** (Bagian I dan II memakai nama spesifik per dokumen; Bagian III memakai nama generik dari `BaseDocument`. Keduanya setara, dan nama di Bagian III yang dipakai saat migrasi):

| Bagian I dan II | Bagian III |
| --- | --- |
| `po_number`, `bill_number`, `invoice_number`, `quotation_number` | `number` |
| `po_date`, `bill_date`, `invoice_date`, `quotation_date` | `date` |
| `bill_status`, `invoice_status` | `status` (`SettlementStatus`) |
| `coa_id` pada customer/vendor | `account_id` |
| `payment_journal_id` (PRD, tidak dipakai) | digantikan alokasi `expense_bill_allocations` / `revenue_invoice_allocations` |

**Masih [OPEN]** (default usulan dipakai di seluruh dokumen): penomoran draft, adjustment di periode Closed, dan pemisahan pembuat/pem-post jurnal manual; daftar lengkap di Bagian I §15.
