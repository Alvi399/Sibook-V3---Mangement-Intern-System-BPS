# SiBook / V3.0 (Laravel Application)

Aplikasi berbasis web yang dibangun dengan framework **Laravel 11**. Proyek ini menggunakan **Filament v3** untuk panel administrasi (admin dashboard), **TailwindCSS**, dan menggunakan **SQLite** sebagai basis data bawaan.

## 🚀 Teknologi Utama

- **PHP** `^8.2`
- **Laravel Framework** `^11.31`
- **Filament** `v3.3` (Admin Panel)
- **TailwindCSS** `^3.4.13`
- **Vite** (Frontend Tooling)
- **barryvdh/laravel-dompdf** (PDF Generation)
- **SQLite** (Default Database)

---

## 🛠️ Persyaratan Sistem

Sebelum menjalankan proyek ini, pastikan sistem Anda telah memiliki:

1. **PHP >= 8.2** (pastikan ekstensi SQLite, pdo_sqlite, mbstring, openssl aktif)
2. **Composer** (untuk instalasi dependensi PHP)
3. **Node.js & NPM** (untuk kompilasi *asset* *frontend* Tailwind & Vite)

---

## 📦 Panduan Instalasi (Development)

Ikuti langkah-langkah berikut untuk mengatur jalannya aplikasi ini di lingkungan lokal Anda (Localhost):

### 1. Ekstrak & Masuk ke Folder Proyek
Pastikan Anda sudah berada di dalam folder `public_html` dari proyek ini:
```bash
cd public_html
```

### 2. Instalasi Dependensi
Install paket-paket yang diperlukan baik dari sisi PHP maupun Node.js:
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
*(Khusus Windows, Anda bisa menggunakan perintah `copy .env.example .env`)*

Selanjutnya konfigurasi telah disetel menggunakan `DB_CONNECTION=sqlite`, Anda tidak perlu menyetel konfigurasi MySQL secara manual kecuali ingin beralih *database*.

### 4. Buat Application Key
Generate *key* Laravel agar sisi keamanan sesi berjalan:
```bash
php artisan key:generate
```

### 5. Konfigurasi Database (SQLite)
Apabila file SQLite belum ada, Anda harus membuatnya secara manual di dalam folder `database`:
```bash
# Windows (PowerShell)
New-Item -Path "database\database.sqlite" -ItemType "file" -Force
```
Lalu jalankan migrasi database:
```bash
php artisan migrate
```
*(Gunakan `php artisan migrate --seed` jika ingin sekaligus memasukkan data *dummy* awal)*

### 6. Menjalankan Aplikasi
Laravel 11 menyediakan shortcut `dev` pada composer untuk menjalankan server lokal dan Vite secara bersamaan (fitur Laravel Pail/Concurrently). Jalankan:
```bash
composer run dev
```

Jika terjadi masalah dengan *command* di atas, Anda buka dua terminal terpisah dan jalankan:
- Terminal 1: `php artisan serve`
- Terminal 2: `npm run dev`

Aplikasi dapat diakses pada: `http://localhost:8000`

---

## 🏗️ Struktur Arsitektur Singkat

- **Backend / Core**: Menggunakan pola MVC (Model-View-Controller) bawaan Laravel yang berada pada folder `app/`.
- **Admin Dashboard**: Konfigurasi panel admin diatur sepenuhnya oleh Filament pada direktori `app/Filament/`.
- **Frontend / View**: Ada di `resources/views/`. Modifikasi *styling* berbasis kelas Tailwind.
- **Routing**: Routing utama aplikasi diatur pada `routes/web.php`.
- **Database**: Skema *database* berlokasi pada `database/migrations/`.

---

## 🙋‍♂️ Bantuan & Pemecahan Masalah

- **Lupa Password Admin?** Jika ada akun bawaan, periksa `database/seeders/` untuk melihat akun utama apa yang dimasukkan. Anda juga dapat membuat *user* Filament baru dengan perintah: `php artisan make:filament-user`.
- **Layar CSS Hancur?** Pastikan Anda sudah menjalankan perintah `npm run build` jika akan dinaikkan ke production, atau membiarkan `npm run dev` menyala selama masa *development*.
