# Dokumentasi Struktur Folder Sibook V3

Proyek Sibook V3 dibangun menggunakan arsitektur **Laravel Monolith** dengan kombinasi **Inertia.js (React)** untuk sisi Frontend dan **Filament PHP** untuk Admin Panel. Berikut adalah penjelasan terperinci mengenai struktur folder utama dalam proyek ini.

## 📁 Struktur Root Direktori
```text
/
├── app/                  # Inti logika aplikasi (Backend Laravel)
├── bootstrap/            # Skrip pemuatan awal framework (Bootstrapping)
├── config/               # Seluruh file konfigurasi aplikasi
├── database/             # Skema, migrasi, dan seeder database
├── public/               # File yang dapat diakses publik (entry point)
├── resources/            # Aset mentah (Views, React Components, CSS, JS)
├── routes/               # Definisi routing (web, api, console)
├── storage/              # Penyimpanan file, log, dan cache yang digenerate sistem
├── tests/                # Pengujian otomatis (Unit/Feature Testing)
├── vendor/               # Dependensi Backend (dikelola oleh Composer)
├── node_modules/         # Dependensi Frontend (dikelola oleh NPM)
└── ...                   # File konfigurasi root (composer.json, package.json, vite.config.ts, dsb.)
```

---

## 📂 Penjelasan Detail Folder Utama

### 1. `app/` (Core Logic)
Di sinilah logika bisnis (backend) utama berada.
- **`app/Console/`**: Tempat mendaftarkan *custom Artisan commands*.
- **`app/Exports/`**: Berisi *class* untuk export data (Excel), menggunakan `maatwebsite/excel`. Menangani report dari 4 Modul Rekap Admin.
- **`app/Filament/`**: Berisi file-file yang berkaitan dengan Admin Panel Filament (Resources, Pages, Widgets). Digunakan oleh administrator.
- **`app/Http/`**: Menangani alur request HTTP.
  - **`Controllers/`**: Controller aplikasi (seperti `LogbookController`, `PresensiController` dengan sistem guard ketat).
  - **`Middleware/`**: Filter request masuk, validasi autentikasi, dsb.
- **`app/Models/`**: Model Eloquent yang memetakan *business logic* ke tabel database.
- **`app/Providers/`**: *Service providers* yang melakukan *bind* logika atau *service* saat aplikasi dijalankan.

### 2. `resources/` (Frontend & Views)
Bagian ini mengatur semua aset yang belum di-compile untuk disajikan ke user.
- **`resources/js/`**: Source code utama untuk frontend React (Inertia.js). Biasanya berisi folder `Pages` (untuk routing view) dan `Components` (untuk UI reusable berbasis Neo-Brutalism).
- **`resources/css/`**: File CSS utama (Tailwind CSS atau custom CSS).
- **`resources/views/`**: Template Blade Laravel. Termasuk `app.blade.php` sebagai kerangka pembungkus bagi Inertia.js, dan juga view custom untuk fallback UI gambar (misal `detail_bukti.blade.php`).

### 3. `database/` (Data Structure)
- **`database/migrations/`**: Berisi *blueprint* modifikasi skema tabel database. (Contoh: modifikasi `jenis_kegiatan` dari ENUM ke STRING).
- **`database/seeders/`**: Script pengisian *dummy data* awal.
- **`database/factories/`**: Pabrik data palsu untuk testing atau seeding.

### 4. `public/` (Web Root)
Titik akses yang ter-expose (Document Root).
- **`public/index.php`**: Pintu masuk utama aplikasi (Entry point).
- **`public/build/`**: (Digenerate otomatis) Hasil *compile asset* dari Vite.
- **`public/storage/`**: *Symlink* ke `storage/app/public` agar file yang diunggah dapat diakses dari browser.
- **`public/sapujagat.php`**: Script utilitas khusus (fallback Hostinger) untuk memperbaiki file *symlink* storage yang rusak saat dideploy ke shared hosting.

### 5. `storage/` (App Storage & Logs)
- **`storage/app/public/`**: Folder tujuan upload dari user (seperti `presensiManual`, `perizinan`, `presensi_faces`). Wajib bisa diakses lewat symlink/sapujagat.php.
- **`storage/logs/`**: Menyimpan log aplikasi (error Laravel.log). Sangat penting untuk *debugging*.
- **`storage/framework/`**: Menyimpan file yang di-*generate* framework, seperti cache view atau *session*.

### 6. `routes/` (Routing)
- **`routes/web.php`**: Semua *route* yang bersifat web-based (Inertia dan Blade views). Dilengkapi dengan middleware web (session, CSRF protection). 
- **`routes/api.php`**: (Opsional) Route untuk REST API murni jika dibutuhkan (tanpa state/session web).

---

## 🔧 File Konfigurasi Vital di Root
- **`.env`**: Konfigurasi environment variabel aplikasi (Database, APP_URL, FILESYSTEM_DISK). **Penting:** Pastikan `APP_URL` diset ke domain produksi dengan HTTPS, dan `FILESYSTEM_DISK=public`.
- **`vite.config.ts`**: Pengaturan Vite untuk proses *compile* file React, CSS/Tailwind agar optimal.
- **`composer.json`** & **`package.json`**: Daftar *packages* yang dibutuhkan Backend (PHP) dan Frontend (Node/JS).
- **`SIBOOK_V3_ARCHITECTURE_HANDOVER.md`**: Dokumen acuan arsitektur bisnis dan logika sistem.
- **`sapujagat.php` (di public)**: Skrip fallback manajemen storage pada *shared hosting*.
