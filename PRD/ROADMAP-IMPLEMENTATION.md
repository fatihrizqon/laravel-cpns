# Rencana Eksekusi Bertahap (Roadmap & Implementation Plan)
## Sistem Akuntansi Multi-Company — Laravel 13

Dokumen ini merupakan panduan implementasi teknis bertahap untuk membangun sistem akuntansi multi-company berdasarkan spesifikasi pada [ACCOUNTING-DESIGN.md](file:///Users/mymac/Development/php/accounting-laravel/PRD/ACCOUNTING-DESIGN.md).

---

## Ringkasan Progres & Status Fase

| Fase | Nama Modul / Tahapan | Status | Fokus Utama |
| :---: | :--- | :---: | :--- |
| **0** | **Fondasi Multi-Company & RBAC Teams** | ✅ **Selesai (Validated)** | Database tenancy (`companies`, `company_members`), Spatie teams, session context, Audit logs, Cast Money, Exception |
| **0.V**| **Views & UI Interaksi Tahap 1** | 🔄 **Sedang Dikerjakan** | Company switcher dropdown di header, Company Management CRUD (`/dashboard/companies`), Transfer Ownership UI |
| **1** | **Master Data: COA, Taxes & Konfigurasi** | ⏳ **Tahap Berikutnya** | Groups, Subgroups, Accounts (3 level), Master Pajak (`taxes`), `company_configurations`, Sequences penomoran dokumen |
| **2** | **Fiscal Management (Year & Period)** | ⏳ Menunggu | Kalender fiskal (`fiscal_years`, `fiscal_periods`, logs), status Open/Closed/Locked, readiness check closing tahun |
| **3** | **Core Journal Engine & Posting Rules** | ⏳ Menunggu | Jurnal manual & otomatis, debit=kredit validation, status Posted (immutable), mekanisme Reversal, Staging import saldo awal |
| **4** | **Buku Besar & Laporan Finansial Inti** | ⏳ Menunggu | General Ledger, Trial Balance (saldo awal + mutasi + akhir), Laba Rugi, Neraca, Journal Book, export Excel/PDF |
| **5** | **Year-End Closing & Saldo Awal Otomatis**| ⏳ Menunggu | Closing JE (nol laba rugi ke laba ditahan), Opening JE tahun baru, anti double-count balance, validasi readiness closing |
| **6** | **Sub-ledger Sales (Penjualan)** | ⏳ Menunggu | Customers, Quotation → Invoice → Revenue, auto-journal AR & Revenue, alokasi pembayaran parsial/penuh |
| **7** | **Sub-ledger Purchases (Pembelian)** | ⏳ Menunggu | Vendors, PO → Bill → Expense, auto-journal AP & Expense, alokasi pelunasan tagihan |
| **8** | **Bank Accounts & Rekonsiliasi** | ⏳ Menunggu | Rekening Kas/Bank, Bank Statements, Bank Reconciliations (matching transaksi mutasi dengan jurnal) |
| **9** | **Laporan Lanjutan, Aging & Dashboard** | ⏳ Menunggu | Arus Kas (metode langsung), Laporan Perubahan Ekuitas, AR/AP Aging, Overview Dashboard KPI Finansial |
| **10**| **Approval Workflow Engine & Hardening** | ⏳ Menunggu | Workflow bertingkat per dokumen (opsional/toggle per company), maker-checker gate, load testing & isolasi hardening |

---

## Detail Rencana Pelaksanaan Per Tahap

### Fase 0.V: Views & UI Interaksi Multi-Company (Saat Ini)
1. **Header Company Switcher Component**:
   - Komponen dropdown di sidebar/navbar yang menampilkan nama company aktif.
   - Opsi berpindah company yang memicu POST ke `/dashboard/company/switch`.
2. **Halaman List & Kelola Company (`/dashboard/companies`)**:
   - Tabel daftar perusahaan yang dimiliki / diikuti oleh user.
   - Form modal untuk membuat company baru atau mengubah profil (NPWP, Alamat, Legal Name, Logo).
3. **Modal Transfer Ownership**:
   - Khusus owner: opsi mengalihkan kepemilikan ke anggota yang terdaftar di company tersebut.

---

### Fase 1: Master Data COA, Taxes & Company Configuration
* **Tabel & Migrasi**:
  - `account_groups` (`code`, `name`, `type` [asset/liability/equity/revenue/expense], `normal_balance`, `sort_order`, `is_active`).
  - `account_subgroups` (`group_id`, `code`, `name`, `sort_order`, `is_active`).
  - `accounts` (`subgroup_id`, `code`, `name`, `is_bank`, `is_cash`, `is_active`, `description`).
  - `taxes` (`code`, `name`, `rate`, `type`, `is_active`).
  - `company_configurations` (pemetaan default akun: AR, AP, Laba Ditahan, Bank, Kas, Selisih Rekonsiliasi, prefix dokumen: INV/BILL/PO/QUO).
  - `document_sequences` (tabel penomoran otomatis komposit `company_id + doc_type + year_month`).
* **Seeder & Provisioning**:
  - Template COA standar Indonesia (PSAK-EMKM).
  - Otomatis provisioning template COA dan konfigurasi awal saat company dibuat.
* **Views**:
  - Tree-view atau tabel bertingkat COA (Groups → Subgroups → Accounts).
  - Halaman konfigurasi akun perusahaan & pengaturan nomor dokumen.

---

### Fase 2: Fiscal Management (Tahun & Periode Buku)
* **Tabel & Migrasi**:
  - `fiscal_years` (`name`, `start_date`, `end_date`, `period_type` [monthly/quarterly], `status` [draft/active/closed], `closing_je_id`, `opening_je_id`).
  - `fiscal_periods` (`fiscal_year_id`, `period_number`, `name`, `start_date`, `end_date`, `status` [open/closed/locked], `is_stub`).
  - `fiscal_period_logs` (pencatatan audit perubahan status Open ⇄ Closed → Locked beserta alasan).
* **Business Logic & Actions**:
  - Validasi tidak boleh ada gap atau overlap tahun buku.
  - Multi-active fiscal year: mengizinkan tahun baru dibuka sebelum tahun buku lama ditutup.
  - Middleware / Guard `EnsurePeriodOpen`: memblokir pembuatan jurnal jika tanggal transaksi jatuh pada periode yang Closed/Locked.

---

### Fase 3: Core Journal Engine & Posting Rules
* **Tabel & Migrasi**:
  - `journal_entries` (`entry_number`, `date`, `fiscal_period_id`, `journal_type` [manual, purchase, sale, payment, opening, closing, adjustment, reversal], `status` [draft, posted, reversed], `reference`, `notes`, `reversal_of_id`, `reversed_by_id`, `posted_at`, `posted_by`).
  - `journal_lines` (`journal_entry_id`, `account_id`, `debit`, `credit`, `description`).
  - `journal_import_staging` (staging table untuk bulk upload jurnal / saldo awal).
* **Actions & Services**:
  - `PostJournalAction`: validasi balance ($\sum \text{Debit} = \sum \text{Kredit}$), verifikasi periode Open, cek keaktifan akun, immutability data setelah status `posted`.
  - `ReverseJournalAction`: membuat pasangan jurnal kebalikan secara otomatis tanpa menghapus riwayat sebelumnya.
* **Views**:
  - List Journal Entries dengan filter status & tanggal.
  - Form Jurnal Manual dengan form repeater baris dinamis (akun, debit, kredit, deskripsi).

---

### Fase 4: Laporan Keuangan Inti (Financial Reports)
* **Services**:
  - `GeneralLedgerService`: mutasi akun per periode dengan running balance.
  - `TrialBalanceService`: format komprehensif (Saldo Awal + Total Debit + Total Kredit + Saldo Akhir).
  - `ProfitLossService`: pendapatan vs beban dengan subtotal per subgroup.
  - `BalanceSheetService`: aset = liabilitas + ekuitas (mengambil saldo awal tahun berjalan + akumulasi jurnal tahun berjalan).
  - `JournalBookService`: buku register seluruh jurnal transaksi.
* **Views**:
  - Filter interaktif (range tanggal, periode, akun).
  - Tampilan laporan responsive dengan tombol Export Excel (`Maatwebsite`) dan print-friendly view.

---

### Fase 5: Year-End Closing & Opening Balance
* **Actions**:
  - `FiscalYearReadinessAction`: pengecekan prasyarat (seluruh periode bulanan sudah Closed, tidak ada jurnal draft menggantung, akun Laba Ditahan sudah diatur).
  - `CloseFiscalYearAction`:
    - Menghitung laba/rugi bersih tahun berjalan.
    - Menghasilkan **Closing Journal Entry** otomatis (mengosongkan seluruh akun Revenue & Expense ke akun Retained Earnings).
    - Membentuk **Opening Journal Entry** otomatis di tahun fiskal berikutnya (memindahkan saldo riil Neraca).
  - Anti double-count invariant check.

---

### Fase 6: Sub-ledger Sales (Penjualan)
* **Tabel & Alur Dokumen**:
  - `customers`: master kontak pelanggan.
  - `quotations` → `invoices` → `revenues`.
  - `invoice_items` & `revenue_lines` (menyimpan deskripsi bebas, kuantitas, harga, diskon, pajak, dan `account_id` pendapatan).
  - `revenue_invoice_allocations`: relasi fleksibel pelunasan invoice (mendukung bayar sebagian / mencakup beberapa invoice).
* **Auto-Journaling**:
  - Confirm Invoice: otomatis mendebit Piutang Usaha (AR) dan mengkredit Pendapatan + Utang PPN.
  - Konversi Invoice → Revenue (Pelunasan): otomatis mendebit Kas/Bank dan mengkredit Piutang Usaha (AR).

---

### Fase 7: Sub-ledger Purchases (Pembelian)
* **Tabel & Alur Dokumen**:
  - `vendors`: master kontak pemasok.
  - `purchase_orders` → `bills` → `expenses`.
  - `bill_items` & `expense_lines` (deskripsi bebas, akun beban/biaya, kuantitas, harga, pajak).
  - `expense_bill_allocations`: relasi alokasi pembayaran utang vendor.
* **Auto-Journaling**:
  - Confirm Bill: otomatis mendebit Beban/Aset/PPN Masukan dan mengkredit Utang Usaha (AP).
  - Konversi Bill → Expense (Pelunasan): otomatis mendebit Utang Usaha (AP) dan mengkredit Kas/Bank.

---

### Fase 8: Bank Management & Rekonsiliasi
* **Tabel & Fitur**:
  - `bank_accounts`: master rekening bank & kas (terhubung 1:1 ke akun COA).
  - `bank_statement_lines`: baris mutasi bank yang diimpor dari rekening koran.
  - `bank_reconciliations` & `bank_reconciliation_items`: proses pencocokan mutasi bank dengan jurnal buku kas di sistem hingga selisih 0.

---

### Fase 9: Laporan Lanjutan & Dashboard Eksekutif
* **Laporan**:
  - Arus Kas (Cash Flow) Metode Langsung dari mutasi akun Kas/Bank.
  - Laporan Perubahan Ekuitas (Statement of Changes in Equity).
  - Aging Piutang (AR Aging) & Aging Utang (AP Aging) (0-30, 31-60, 61-90, 90+ hari).
* **Dashboard**:
  - Setup checklist (kelengkapan konfigurasi akun, fiscal year aktif, COA).
  - Widget metrik: Total Kas/Bank, Piutang Jatuh Tempo, Utang Jatuh Tempo, Laba Rugi Berjalan, Chart Tren Arus Kas.

---

### Fase 10: Approval Workflow & Hardening
* **Approval Engine**:
  - Menyiapkan workflow dinamis per tipe dokumen (PO, Bill, Invoice, Quotation) bila fitur diaktifkan.
  - Maker-checker guard (`SELF_APPROVAL_NOT_ALLOWED`).
* **Hardening & Quality Assurance**:
  - Snapshot saldo (`account_balances`) untuk performa tinggi pada periode yang sudah Closed/Locked.
  - Sinkronisasi event realtime melalui Laravel Reverb.
  - Automated Stress & Invariant Tests (memastikan Neraca selalu seimbang di bawah volume ribuan transaksi).
