# Membangun Enterprise Laravel Boilerplate: Arsitektur, Pattern, dan Realtime Notification dari Nol

> _Panduan lengkap arsitektur boilerplate Laravel modern yang scalable, dari struktur folder hingga WebSocket realtime dengan Reverb._

---

## Pendahuluan

Setiap kali memulai proyek Laravel baru, kita sering menghabiskan waktu berharga untuk menata ulang hal-hal yang sama: autentikasi, manajemen role & permission, CRUD yang konsisten, sistem import Excel dengan performa tinggi, hingga notifikasi. Alih-alih terus mengulang pekerjaan yang sama, saya membangun sebuah **Enterprise Laravel Boilerplate** yang menjadi fondasi kokoh untuk proyek apa pun.

Artikel ini akan membahas arsitektur, keputusan desain, dan setiap lapisan teknis yang ada di dalamnya secara menyeluruh.

---

## 🛠 Tech Stack

### Backend

| Paket                         | Versi | Fungsi                         |
| ----------------------------- | ----- | ------------------------------ |
| **PHP**                       | ^8.4  | Runtime utama                  |
| **Laravel Framework**         | ^13.0 | Web framework                  |
| **Laravel Reverb**            | ^1.0  | WebSocket server (self-hosted) |
| **Laravel Scout**             | ^11.0 | Full-text search engine        |
| **Maatwebsite/Excel**         | ^4.0  | Import/Export Excel & CSV      |
| **Spatie Laravel Permission** | ^8.0  | Role & Permission management   |

### Frontend

| Paket            | Versi  | Fungsi                          |
| ---------------- | ------ | ------------------------------- |
| **Tailwind CSS** | ^3.4   | Utility-first CSS framework     |
| **Preline UI**   | ^3.0   | Komponen UI berbasis Tailwind   |
| **Alpine.js**    | ^3.4   | Reactive JS ringan              |
| **Lucide Icons** | ^0.487 | Icon library modern             |
| **Laravel Echo** | ^2.6   | WebSocket client                |
| **Pusher JS**    | ^8.6   | WebSocket protocol adapter      |
| **jQuery**       | ^3.7   | DOM manipulation & AJAX utility |
| **Vite**         | ^6.2   | Build tool frontend             |

---

## 📁 Struktur Direktori

```
laravel-boilerplate/
├── app/
│   ├── Enum/                    ← PHP 8.1 Backed Enums
│   │   ├── RolesEnum.php
│   │   ├── PermissionsEnum.php
│   │   └── MonthEnum.php
│   ├── Exports/
│   │   └── UsersExport.php      ← Export ke Excel
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/            ← Auth dari Laravel Breeze
│   │   │   ├── Dashboard/
│   │   │   │   ├── DashboardController.php
│   │   │   │   └── UserController.php
│   │   │   ├── NotificationController.php
│   │   │   └── ProfileController.php
│   │   └── Requests/
│   │       └── UserRequest.php
│   ├── Imports/
│   │   ├── BaseImport.php  ← Abstract base class (HIGH PERF)
│   │   └── UsersImport.php      ← Concrete implementation
│   ├── Models/
│   │   ├── ImportBatch.php      ← Tracking status import
│   │   ├── ImportError.php      ← Log error per baris
│   │   └── User.php
│   ├── Notifications/
│   │   └── ImportCompletedNotification.php
│   └── Traits/
│       ├── ControllerTrait.php  ← RESTful routing magic
│       ├── ModelTrait.php       ← Auto-fill & schema helpers
│       └── ValidatableTrait.php ← Inline validation pattern
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_permission_tables.php  ← Spatie
│   │   ├── ..._create_import_errors_table.php
│   │   ├── ..._create_import_batches_table.php
│   │   └── ..._create_notifications_table.php ← Laravel native
│   └── seeders/
├── resources/
│   ├── css/
│   │   └── custom.css           ← Component classes (@apply)
│   ├── js/
│   │   ├── app.js
│   │   ├── bootstrap.js
│   │   ├── echo.js              ← Laravel Echo + Reverb config
│   │   └── main.js              ← Custom JS utilities
│   └── views/
│       ├── auth/                ← Login, Register, Reset Password
│       ├── components/          ← Blade components reusable
│       ├── dashboard/
│       │   ├── index.blade.php
│       │   ├── notifications/
│       │   └── users/
│       ├── layouts/
│       │   ├── dashboard.blade.php
│       │   └── partials/
│       │       ├── header.blade.php
│       │       └── sidebar.blade.php
│       └── templates/
│           └── modals.blade.php ← Global modal containers
└── routes/
    ├── web.php
    ├── api.php
    ├── auth.php
    └── channels.php             ← Broadcasting channels
```

---

## 🏗 Arsitektur & Design Patterns

### 1. Trait-Based Controller Pattern

Salah satu keputusan arsitektur terpenting di boilerplate ini adalah penggunaan `ControllerTrait` untuk menghilangkan boilerplate RESTful yang berulang.

```php
// app/Traits/ControllerTrait.php
trait ControllerTrait {
    public function show(string $id) {
        return App::call([$this, 'view'], ['id' => $id]);
    }
    public function create() {
        return App::call([$this, 'form']);
    }
    public function edit(string $id) {
        return App::call([$this, 'form'], ['id' => $id]);
    }
    public function store() {
        return App::call([$this, 'save']);
    }
    public function update(string $id) {
        return App::call([$this, 'save'], ['id' => $id]);
    }
    public function destroy(string $id) {
        return App::call([$this, 'delete'], ['id' => $id]);
    }
}
```

**Kenapa ini elegan?** Laravel Resource Controller membutuhkan method `create`, `edit`, `store`, `update` yang terpisah padahal logikanya hampir identik. Dengan trait ini, setiap controller cukup mengimplementasikan `form()` (untuk create & edit) dan `save()` (untuk store & update), menghemat ~60% baris kode controller yang redundan.

// UserController & CompanyController mengikuti template method save() yang konsisten:
class UserController extends Controller {
use ControllerTrait;

    public function form(string $id = null) { /* ... */ }

    public function save(Request $request, string $id = null)
    {
        $model = empty($id) ? new User : $this->findModel(['id' => $id]);

        $params = $request->all();

        // 1. Tentukan scenario validasi (create vs update)
        $model->rules(empty($id) ? null : 'update');

        // 2. Jalankan validasi inline dari model
        $model->validator($params)->validate();

        // 3. Early return jika request AJAX (misal validasi real-time dari modal)
        if ($request->ajax()) {
            return;
        }

        // 4. Otomatis fill hanya atribut yang ada di schema table
        $model->autoFill($params);

        // 5. Simpan data (trigger event Eloquent / booted)
        $model->saveOrFail();

        return back()->with('success', __('Previous action has been saved.'));
    }

    public function findModel(array $params) { /* ... */ }

}

````

#### 💡 Best Practice: Memisahkan Side-Effects ke Model Lifecycle (`booted()`)

Ketika ada logika bisnis tambahan saat pembuatan record (misalnya: menetapkan `owner_id`, mengaitkan member relasi pivot, atau set session perusahaan aktif seperti pada `Company`), **jangan letakkan logic tersebut di dalam Controller**. Pindahkan ke method `booted()` pada Model:

- **Event `creating`**: Digunakan untuk mutasi/injeksi attribute sebelum record disimpan ke database (misal: `$company->owner_id = $user->id; $company->status = 1;`).
- **Event `created`**: Digunakan untuk aksi yang membutuhkan Primary Key / ID record yang baru terbentuk (misal: `$company->members()->attach($user->id);` atau inisialisasi session).
- **Event `updating`**: Digunakan untuk mutasi field audit saat pembaruan (misal: `$company->updated_by = $user->id;`).

Dengan memisahkan lifecycle hook ini ke Model:
1. Controller tetap **tipis (skinny controller)**, konsisten, dan mudah dipahami developer junior.
2. Logika relasi dan default value tetap berjalan seragam meskipun record dibuat dari Controller, Artisan Command, Seeder, maupun Queue Job.


---

### 2. Inline Validation Pattern (ValidatableTrait)

Alih-alih membuat `FormRequest` terpisah untuk setiap resource, boilerplate ini menempatkan logika validasi langsung di dalam **Model** melalui `ValidatableTrait`. Model menjadi sumber kebenaran tunggal (_single source of truth_) untuk schema dan aturan validasinya.

```php
// app/Models/User.php
public function rules($scenario = null) {
    $scenarios = [
        null => [
            'username' => ['required', 'lowercase', Rule::unique($this->getTable())->ignore($this)],
            'password' => ['required', 'min:5', 'confirmed'],
        ],
        'update' => [
            'username' => ['nullable', 'lowercase', Rule::unique($this->getTable())->ignore($this)],
        ],
    ];
    return $scenarios[$scenario] ?? $scenarios[null];
}
````

Controller memanggil validasi dengan:

```php
$model->rules(empty($id) ? null : 'update');
$model->validator($params)->validate();
```

Pattern ini mendukung **scenario-based validation** — aturan berbeda untuk create dan update — tanpa perlu dua class FormRequest terpisah.

---

### 3. ModelTrait — Auto-Fill & Schema Introspection

`ModelTrait` menyediakan dua fitur kritis:

**a) `autoFill()`** — Mengisi model hanya dengan kolom yang benar-benar ada di database, mencegah mass-assignment dari kolom yang tidak eksis:

```php
public function autoFill(array $params, array $customFields = []) {
    return $this->fill(Arr::only($params, $this->getFields()));
}

public function getFields() {
    static $columns;
    $columns ??= Schema::getColumnListing($this->getTable());
    return $columns;
}
```

**b) `options()`** — Menghasilkan array `[key => value]` yang siap dipakai di `<select>` HTML:

```php
public static function options($key, $val, $query = null): array { /* ... */ }
```

---

### 4. PHP 8.1 Backed Enums

Boilerplate menggunakan **Backed Enums** untuk semua konstanta yang memiliki makna bisnis:

```php
enum RolesEnum: string {
    case Admin = 'admin';
    case User  = 'user';

    public function label(): string {
        return match($this) {
            self::Admin => 'Administrator',
            self::User  => 'Pengguna',
        };
    }

    public static function labels(): array {
        return [self::Admin->value => 'Admin', self::User->value => 'User'];
    }
}
```

Enum digunakan saat seeding permission dan di middleware gate, menghindari _magic strings_ yang rawan typo.

---

## ⚡ Sistem Import Excel — High Performance Architecture

Ini adalah bagian paling teknis dari boilerplate. Sistem import dirancang untuk memproses **ratusan ribu baris data** secara efisien tanpa menghabiskan memory PHP.

### Arsitektur Import Pipeline

```
[Upload File] → [HTTP Request]
      ↓
[Buat record ImportBatch (status: pending)]
      ↓
[Excel::import() → Push ke Queue]
      ↓
[Queue Worker berjalan di background]
      ├── BeforeImport → Update status: 'processing'
      ├── ReadChunk (5.000 baris per job)
      │     ├── mapRow() → Transformasi & validasi per baris
      │     ├── Skip baris error → logError() (atomic DB increment)
      │     └── processBatch() → DB::table()->insert() bulk
      └── AfterImport → Update status: 'done' → Kirim Notifikasi
```

### Abstract Base Class: BaseImport

```php
abstract class BaseImport implements ToArray, WithChunkReading, ShouldQueue, WithHeadingRow, WithEvents
{
    use RegistersEventListeners;

    public function chunkSize(): int { return 5000; } // ← Baca 5.000 baris/job

    // Template Method: dipanggil otomatis per chunk
    public function array(array $rows): void {
        $data = [];
        foreach ($rows as $row) {
            $mapped = $this->mapRow($row); // Hook untuk child class
            if ($mapped) $data[] = $mapped;
        }
        if (!empty($data)) {
            $this->processBatch($data); // Hook untuk child class
            // Atomic increment, AMAN di multi-worker environment:
            ImportBatch::where('batch_id', $this->importBatchId)
                ->increment('success_rows', count($data), [
                    'total_rows' => DB::raw("total_rows + " . count($data))
                ]);
        }
    }

    // Dua method yang WAJIB diimplementasi oleh child class:
    abstract protected function mapRow(array $row): ?array;
    abstract protected function processBatch(array $data): void;
}
```

**Keputusan kritis yang diambil:**

1. **`ShouldQueue` + `WithChunkReading`**: Setiap chunk diproses sebagai job terpisah di background queue. Ini memungkinkan file 100.000 baris diproses dalam 20 job paralel (masing-masing 5.000 baris) tanpa timeout.

2. **Atomic DB Increment**: Progress tracking menggunakan `DB::increment()` bukan variabel PHP `$count++`. Ini kritis karena dalam queue multi-worker, variabel PHP di-reset di antara setiap job dispatch.

3. **Strategy "Skip & Log"**: Baris yang gagal validasi tidak membatalkan seluruh proses import. Ia dilewati (skip) dan dicatat ke tabel `import_errors` dengan data asli baris dan pesan errornya. Ini memungkinkan user untuk memperbaiki dan re-import hanya baris yang bermasalah.

4. **`RegistersEventListeners` + Static Methods**: Laravel Queue tidak dapat menggunakan closure dalam `registerEvents()` secara andal. Menggunakan `RegistersEventListeners` trait dengan method `static beforeImport()` dan `static afterImport()` adalah cara yang benar dan _production-grade_.

### Membuat Import Baru (Implementasi Konkret)

Untuk modul baru, cukup extend `BaseImport` dan implementasikan dua method:

```php
class UsersImport extends BaseImport {
    public function __construct(string $batchId) {
        parent::__construct('users', $batchId);
    }

    protected function mapRow(array $row): ?array {
        if (empty($row['email'])) {
            $this->logError($row, 'Email tidak boleh kosong');
            return null; // ← Skip baris ini
        }
        return [
            'name'  => $row['name'],
            'email' => strtolower($row['email']),
            // ...
        ];
    }

    protected function processBatch(array $data): void {
        DB::table('users')->upsert($data, ['email'], ['name']);
    }
}
```

### Skema Database Import

```sql
-- import_batches: Satu record per file yang diupload
CREATE TABLE import_batches (
    batch_id        CHAR(36) PRIMARY KEY,  -- UUID
    user_id         BIGINT,
    module_name     VARCHAR(100),          -- 'users', 'products', dll
    original_filename VARCHAR(255),
    status          ENUM('pending', 'processing', 'done'),
    total_rows      INT DEFAULT 0,
    success_rows    INT DEFAULT 0,
    error_rows      INT DEFAULT 0,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP
);

-- import_errors: Satu record per baris yang gagal
CREATE TABLE import_errors (
    id              BIGINT PRIMARY KEY,
    import_batch_id CHAR(36),
    module_name     VARCHAR(100),
    row_data        JSON,              -- Data asli baris Excel
    error_message   TEXT,
    created_at      TIMESTAMP
);
```

---

## 🔔 Realtime Notification System

### Arsitektur 3 Layer

```
[Queue Worker: AfterImport]
        │
        ↓ $user->notify(new ImportCompletedNotification($batch))
        │
[Laravel Notification System]
        │
        ├── Channel: 'database'  → INSERT ke tabel notifications
        └── Channel: 'broadcast' → Push event ke Laravel Reverb
                                          │
                              [Reverb WebSocket Server :8080]
                                          │
                              [Laravel Echo (browser)]
                                          │
                              Echo.private('App.Models.User.{id}')
                              .notification((data) => {
                                  // Update badge count
                                  // Inject item ke dropdown
                                  // Tampilkan Toast Alert
                              })
```

### Notification Class

```php
class ImportCompletedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public function via(object $notifiable): array {
        return ['database', 'broadcast']; // ← Dual channel
    }

    public function toArray(object $notifiable): array {
        return [
            'title'        => 'Import ' . ucfirst($this->batch->module_name) . ' Selesai',
            'message'      => "Proses import {$this->batch->original_filename} telah selesai.",
            'icon'         => $this->batch->error_rows > 0 ? 'alert-triangle' : 'check',
            'icon_color'   => $this->batch->error_rows > 0 ? 'yellow' : 'green',
            'url'          => route('notifications.show', $this->batch->batch_id, false), // ← Relative URL!
            'success_rows' => $this->batch->success_rows,
            'error_rows'   => $this->batch->error_rows,
        ];
    }
}
```

**Keputusan penting**: URL disimpan sebagai **relative path** menggunakan parameter ketiga `false` pada fungsi `route()`. Ini memastikan notifikasi tetap bisa diklik di environment manapun (localhost, staging, production) karena URL absolut di-resolve saat runtime di browser menggunakan `url($notif->data['url'])`, bukan saat job dijalankan di queue.

### Generic Notification Schema

Payload notifikasi menggunakan schema generik berbasis JSON dengan field `title`, `message`, `icon`, `icon_color`, dan `url`. Desain ini sengaja dibuat **tidak spesifik terhadap import**, sehingga di masa depan bisa langsung digunakan untuk:

- Notifikasi workflow approval
- Notifikasi verifikasi data
- Alert sistem
- Reminder deadline

Cukup buat `Notification` class baru dan mengisi field yang sama — bell notification, badge count, dropdown, dan toast alert akan bekerja secara otomatis tanpa modifikasi frontend.

### Cara Kerja Realtime di Browser

```javascript
// dashboard.blade.php (diinject untuk user yang login)
window.Echo.private(`App.Models.User.{{ auth()->id() }}`).notification(
    (notification) => {
        // 1. Badge merah di bell icon bertambah
        // 2. Item HTML baru diinsert ke dropdown
        // 3. Toast Alert muncul dari pojok kanan bawah (auto-dismiss 6 detik)
    },
);
```

---

## 🔐 Role & Permission System

Menggunakan **Spatie Laravel Permission** dengan PHP Enums sebagai wrapper:

```php
// app/Enum/PermissionsEnum.php
enum PermissionsEnum: string {
    case ManageUsers = 'manage-users';
    case ViewReports = 'view-reports';
    // ...
}

// Di Seeder:
Permission::create(['name' => PermissionsEnum::ManageUsers->value]);
$adminRole = Role::create(['name' => RolesEnum::Admin->value]);
$adminRole->givePermissionTo(PermissionsEnum::ManageUsers);
```

Di controller:

```php
$this->authorize(PermissionsEnum::ManageUsers->value);
// atau
abort_unless(auth()->user()->can(PermissionsEnum::ManageUsers->value), 403);
```

---

## 🎨 Frontend Architecture

### Layout System

Boilerplate memiliki 4 layout:

- `dashboard.blade.php` — Layout utama dengan sidebar, header, notifikasi
- `auth.blade.php` — Halaman login/register
- `app.blade.php` — Layout umum
- `guest.blade.php` — Landing page publik

### 📝 Form Architecture: Simple Form (Modal) vs Advanced Form (Page)

Boilerplate ini menyediakan **dua pendekatan form** yang sudah didukung secara _native_ oleh helper JavaScript di `main.js` dan `vendor.js`:

| Fitur / Karakteristik     | Simple Form (Modal Form)                                                  | Advanced Form (Page Form)                                                |
| :------------------------ | :------------------------------------------------------------------------ | :----------------------------------------------------------------------- |
| **Kapan Digunakan**       | CRUD cepat, resource simpel (3–8 field), tambah/ubah tanpa pindah halaman | Form panjang, multi-tab, master-detail (repeater), upload dokumen banyak |
| **Wadah Tampilan**        | Modal overlay Preline (`#modal-form-ajax` via `HSOverlay`)                | Halaman penuh mandiri (`<x-dashboard-layout>`)                           |
| **Trigger Pemanggilan**   | `<a href="..." onclick="modalFormAjax(this, event)">`                     | Navigasi rute standar `<a href="...">` atau PJAX                         |
| **Pengisian Data (Edit)** | Otomatis via `jsonScriptToFormFields()`                                   | Server-side Blade value / `FormFieldMultiple`                            |
| **Handling Pengiriman**   | Asinkron via `$('#form-element').formAjaxSubmit()`                        | Standard HTTP POST / AJAX Submit / PJAX                                  |
| **Feedback Validasi**     | Realtime 422 JSON bind ke `.invalid-feedback` & `.is-invalid`             | Direct Blade `@error` / inline feedback                                  |

---

#### 1. Pendekatan 1: Simple Form (Modal Form)

Pendekatan ini dirancang untuk aksi CRUD cepat tanpa me-reload atau meninggalkan halaman tabel data.

##### A. Trigger di Tombol (Tabel / Header)

Gunakan tag `<a>` yang mengarah ke rute create/edit dengan memanggil `modalFormAjax(this, event)`:

```blade
{{-- Tombol Tambah --}}
<a href="{{ route('users.create') }}" onclick="modalFormAjax(this, event)" class="btn-sm btn-ghost">
    <i data-lucide="plus" class="size-4"></i> Create
</a>

{{-- Tombol Edit per Baris Tabel --}}
<a href="{{ route('users.edit', $user->id) }}" onclick="modalFormAjax(this, event)" class="text-blue-600">
    <i data-lucide="settings-2" class="size-4"></i>
</a>
```

##### B. Mekanisme Kerja `modalFormAjax()` (di `main.js`)

1. Mencegah navigasi bawaan browser (`e.preventDefault()`).
2. Menampilkan placeholder loading _"Please wait..."_ dan membuka modal `#modal-form-ajax` via Preline UI (`window.HSOverlay.open(modal)`).
3. Melakukan `fetch()` ke rute tujuan dengan header `X-Requested-With: XMLHttpRequest`.
4. Menginjeksi response HTML dari controller ke kontainer `#modal-form-content`.
5. Mengeksekusi ulang tag `<script>` yang ada di dalam form agar event listener & binding langsung aktif.

##### C. Struktur File Partial Form (`resources/views/.../form.blade.php`)

Form partial cukup mengembalikan elemen `<form>` yang dibungkus kelas utilitas modal:

```blade
@php
$action = empty($model->id) ? route('users.store') : route('users.update', $model->id);
@endphp

<form id="form-element" action="{{ $action }}" method="POST" enctype="multipart/form-data" class="modal-wrapper">
    @csrf
    @if (!empty($model->id))
        @method('PUT')
    @endif

    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">{{ empty($model->id) ? 'Create' : 'Edit' }} User</h1>
    </div>

    <div class="modal-body space-y-4">
        <div>
            <x-input-label for="username">Username</x-input-label>
            <x-text-input id="username" name="username" type="text" />
        </div>
        <div>
            <x-input-label for="email">Email</x-input-label>
            <x-text-input id="email" name="email" type="email" />
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn-default" onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            Cancel
        </button>
        <button type="submit" class="btn-primary">
            Save
        </button>
    </div>
</form>

<script>
    // 1. Data-binding otomatis (mengisi seluruh input berdasarkan data JSON model)
    jsonScriptToFormFields('#form-element', @json($model));

    // 2. AJAX submit handler dengan live validation
    $('#form-element').formAjaxSubmit({
        doneCallback: function() {
            window.location.reload(); // Atau update baris datatable
        }
    });
</script>
```

##### D. Keunggulan Fitur JS Pendukung Simple Form:

- **`jsonScriptToFormFields(formElem, jsonData)`**:
  Secara cerdas memetakan objek model (termasuk checkbox, radio, dan _nested/flattened attributes_) ke elemen input yang memiliki atribut `name` yang cocok. Anda **tidak perlu lagi** menulis `value="{{ old('email', $model->email) }}"` manual di setiap input modal!
- **`formAjaxSubmit(options)`**:
    - Mencegah form reload ganda & otomatis men-disable tombol submit selama proses kirim.
    - Jika server me-return error validasi 422, fungsi otomatis mencari elemen `.invalid-feedback` di sekitar input, mengisinya dengan pesan error, dan memberi border merah melalui kelas `.is-invalid`.
    - Membersihkan pesan error lama secara otomatis saat form dikirimkan kembali.

---

#### 2. Pendekatan 2: Advanced Form (Page Form)

Pendekatan ini digunakan untuk form skala enterprise yang membutuhkan ruang kerja luas, susunan multi-tab, relasi master-detail (baris item dinamis/repeater), atau alur multi-langkah (_wizard_).

##### A. Struktur Halaman Penuh (`resources/views/.../create.blade.php` atau `edit.blade.php`)

Form ditempatkan langsung di dalam layout dashboard utama:

```blade
<x-dashboard-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <div>
            <h1 class="page-title">Tambah Invoice Baru</h1>
            <p class="page-subtitle">Formulir pemesanan lengkap dengan multi-item dinamis.</p>
        </div>

        <form id="advanced-form" action="{{ route('invoices.store') }}" method="POST">
            @csrf

            {{-- Section 1: Informasi Utama --}}
            <div class="bg-white dark:bg-neutral-800 p-6 rounded-xl border border-gray-200 dark:border-neutral-700 space-y-4">
                <h3 class="text-base font-semibold">Informasi Pelanggan</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="customer_name">Nama Pelanggan</x-input-label>
                        <x-text-input id="customer_name" name="customer_name" />
                    </div>
                    <div>
                        <x-input-label for="invoice_date">Tanggal</x-input-label>
                        <x-text-input id="invoice_date" name="invoice_date" type="date" />
                    </div>
                </div>
            </div>

            {{-- Section 2: Dynamic Repeater Items --}}
            <div class="bg-white dark:bg-neutral-800 p-6 rounded-xl border border-gray-200 dark:border-neutral-700 space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-base font-semibold">Daftar Item</h3>
                    <button type="button" id="btn-add-item" class="btn-sm btn-primary">
                        <i data-lucide="plus" class="size-4"></i> Tambah Baris
                    </button>
                </div>

                {{-- Kontainer Repeater --}}
                <div id="items-wrapper" class="space-y-3">
                    {{-- Template Baris (Akan di-clone otomatis oleh FormFieldMultiple) --}}
                    <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-neutral-900 rounded-lg item-row">
                        <input type="text" name="product_name" placeholder="Nama Produk" class="form-input flex-1" />
                        <input type="number" name="quantity" placeholder="Qty" class="form-input w-24" />
                        <input type="number" name="price" placeholder="Harga" class="form-input w-36" />
                        <button type="button" data-action="delete" class="text-red-500 hover:text-red-700 p-2">
                            <i data-lucide="trash-2" class="size-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('invoices.index') }}" class="btn-default">Batal</a>
                <button type="submit" class="btn-primary">Simpan Invoice</button>
            </div>
        </form>
    </div>

    @push('script')
    <script>
        // Menggunakan helper class FormFieldMultiple bawaan boilerplate di main.js
        const itemRepeater = new FormFieldMultiple({
            wrapper: '#items-wrapper',
            fieldPrefix: 'items', // Menghasilkan name="items[unique_id][product_name]"
            models: @json($invoice->items ?? []), // Diisi data saat Edit, atau kosong saat Create
            actions: {
                delete: function(button, template, model) {
                    template.remove(); // Handler tombol hapus baris
                }
            }
        });

        document.getElementById('btn-add-item').addEventListener('click', () => {
            itemRepeater.render(); // Tambah baris baru secara instan
            if (window.lucide) window.lucide.createIcons();
        });
    </script>
    @endpush
</x-dashboard-layout>
```

##### B. Keunggulan `FormFieldMultiple` (di `main.js`)

Class `FormFieldMultiple` memecahkan masalah klasik formulir repeater di Laravel:

1. **Otomatisasi Penamaan Array**: Secara cerdas mengubah `name="product_name"` menjadi format array terstruktur `name="items[unique_id][product_name]"`.
2. **Sinkronisasi Dot-Notation Laravel**: Memberikan atribut `dataset.errorSelector` yang cocok dengan penamaan error validasi Laravel (contoh: `items.0.product_name`), sehingga pesan validasi error dari backend langsung tertaut presisi ke baris yang bersangkutan.
3. **Template Cloning Bersih**: Elemen baris pertama di dalam kontainer secara otomatis dijadikan blueprint/template dan di-clone setiap kali method `render()` dipanggil.
4. **Lifecycle Hooks**: Menyediakan callback `modelCallback` dan `modelFieldCallback` untuk manipulasi lanjutan (misalnya format currency, select2, datepicker).

##### C. Integrasi Navigasi & PJAX (`$.fn.pjaxCreate`)

Untuk page form yang menginginkan transisi halus tanpa browser reload penuh, boilerplate juga menyertakan helper PJAX di `vendor.js`:

```javascript
$("#main-container").pjaxCreate({
    timeout: 5000,
});
```

Helper ini memastikan link navigasi dan form submit di dalam container berjalan mulus dengan mempertahankan state JavaScript.

### CSS Component Classes

Alih-alih utility classes panjang yang berulang, Tailwind `@apply` digunakan untuk mendefinisikan komponen:

```css
/* resources/css/custom.css */
@layer components {
    .modal-wrapper {
        @apply grid gap-4 items-center px-8 py-6;
    }
    .modal-header {
        @apply flex justify-between items-center;
    }
    .modal-body {
        @apply overflow-y-auto flex flex-col w-full space-y-4;
    }
    .modal-footer {
        @apply flex justify-between items-center gap-x-2;
    }
    .btn-default {
        @apply py-3 px-4 inline-flex items-center gap-x-2 text-sm font-normal rounded-lg;
    }
    .btn-primary {
        @apply border border-blue-200 bg-white text-blue-800 hover:bg-blue-50 transition;
    }
}
```

---

## 🗄 Skema Database Lengkap

```
users
├── id (bigint, PK)
├── username (varchar, unique)
├── name (varchar)
├── email (varchar, unique)
├── password (varchar, hashed)
├── status (tinyint)
└── timestamps

roles / permissions          ← Spatie
model_has_roles
model_has_permissions
role_has_permissions

import_batches
├── batch_id (char(36), PK, UUID)
├── user_id (bigint, FK)
├── module_name (varchar)
├── original_filename (varchar)
├── status (enum: pending|processing|done)
├── total_rows, success_rows, error_rows (int)
└── timestamps

import_errors
├── id (bigint, PK)
├── import_batch_id (char(36), FK)
├── module_name (varchar)
├── row_data (json)           ← Data asli baris Excel
├── error_message (text)
└── timestamps

notifications                 ← Laravel native
├── id (char(36), PK, UUID)
├── type (varchar)            ← Fully-qualified class name
├── notifiable_type (varchar)
├── notifiable_id (bigint)
├── data (json)               ← Generic payload
├── read_at (timestamp, nullable)
└── timestamps
```

---

## 🚀 Cara Menjalankan

### Development (4 proses paralel)

```bash
# Terminal 1: PHP Development Server
php artisan serve

# Terminal 2: Vite (HMR untuk JS & CSS)
npm run dev

# Terminal 3: Queue Worker (memproses background jobs)
php artisan queue:work

# Terminal 4: Reverb WebSocket Server (realtime)
php artisan reverb:start
```

### Setup Awal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```

---

## 📋 Checklist Fitur

| Fitur                                                  | Status |
| ------------------------------------------------------ | ------ |
| Autentikasi lengkap (Login, Register, Forgot Password) | ✅     |
| Role & Permission (Spatie)                             | ✅     |
| CRUD User dengan filter & search                       | ✅     |
| Trait-based RESTful Controller                         | ✅     |
| Scenario-based Inline Validation                       | ✅     |
| Export Excel                                           | ✅     |
| Import Excel Async (Queue + Chunks)                    | ✅     |
| Error logging per baris import                         | ✅     |
| Import Batch tracking (status, progress)               | ✅     |
| Realtime Notification (Laravel Reverb)                 | ✅     |
| Toast Alert realtime                                   | ✅     |
| Generic Notification System (extensible)               | ✅     |
| Dark Mode                                              | ✅     |
| Preline UI components                                  | ✅     |
| Full-text Search (Laravel Scout)                       | ✅     |
| Environment-aware URLs                                 | ✅     |

---

## 💡 Kesimpulan

Boilerplate ini bukan sekadar starter kit biasa. Setiap keputusan arsitektur diambil dengan mempertimbangkan skalabilitas jangka panjang:

- **Trait Pattern** mengurangi duplikasi kode tanpa mengorbankan keterbacaan
- **Abstract BaseImport** memungkinkan penambahan modul import baru hanya dengan mengimplementasikan 2 method
- **Generic Notification Schema** memastikan sistem notifikasi bisa berkembang untuk use case apapun
- **Laravel Reverb** memberikan kemampuan realtime kelas enterprise tanpa biaya langganan eksternal

Dengan fondasi ini, pengembang dapat fokus pada **logika bisnis** proyek mereka, bukan mengulang infrastruktur yang sama setiap kali memulai proyek baru.

---

_Ditulis berdasarkan pengalaman membangun dan me-refactor sistem production Laravel. Semua code snippet diambil dari implementasi aktual boilerplate._
