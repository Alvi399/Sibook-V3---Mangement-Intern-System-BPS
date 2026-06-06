# Sibook V3 Architecture & AI Handover Document

> **Dokumen ini ditujukan bagi AI Agent atau Developer selanjutnya yang akan memelihara dan mengembangkan Sibook V3 mulai tahap ini.**
> Terakhir Diperbarui: Mei 2026 (Logic Hardening & Hostinger Storage Fallback Update)

---

## 1. Tech Stack & Integration Patterns
Proyek ini menggunakan arsitektur **Inertia.js Monolith** yang sangat efisien untuk pengolahan state sinkron antara Laravel dan React.
- **Frontend State Management**: Menggunakan `useForm` dari `@inertiajs/react` untuk sinkronisasi form. State list data dikelola secara pasif melalui props yang dikirim dari Kontroler Laravel (`usePage().props`).
- **Data Refresh Logic**: Mutasi data harus menggunakan `withErrors()` di sisi Laravel agar Inertia.js (React) dapat menangani error validasi tanpa menutup modal secara prematur.

## 2. Fitur Utama & Logika Bisnis (Core Logic)

### A. Master Logbook (Strict Sequencing & Data Flexibility)
V3 menerapkan pengamanan data tingkat tinggi:
1.  **Dynamic Status & Time**: Modul Logbook kini mendukung kolom `jam_selesai`. Field ini bersifat dinamis (hanya muncul/aktif jika checkbox "Selesai" dicentang).
2.  **Extended Team Support**: Kolom `jenis_kegiatan` telah diubah dari ENUM menjadi **STRING** (Database level) untuk fleksibilitas total terhadap daftar tim (Distribusi, ZI, PSS, POTIK, Produksi, Sosial, TU, Neraca, Humas, IPDS, Umum, UKK).
3.  **Logbook Prerequisite**: Mahasiswa **tidak bisa** membuat atau melanjutkan logbook jika belum melakukan Presensi Masuk (GPS atau WebRTC) pada tanggal pengerjaan tersebut.

### B. Modul Presensi (Strict Bidirectional Lock)
Sistem sekarang menerapkan "Double-Check" penguncian:
1. **Guard Masuk**: Presensi Datang (GPS/WebRTC) adalah gerbang utama. Tanpa ini, Logbook terkunci.
2. **Guard Pulang**: Mahasiswa **tidak diizinkan** melakukan Presensi Pulang (checkout) jika belum ada rekaman Logbook (baru atau lanjutan) pada hari tersebut. Ini menjamin setiap kehadiran fisik dibarengi dengan pelaporan kinerja.
3. **Attendance Rate Logic**: Sistem persentase absensi dihitung dengan mengabaikan rekaman pada hari Sabtu & Minggu (kecuali jika ada kerja di akhir pekan yang terekam) melalui klausa `whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')`.
4. **Validasi Radius Jarak**: Validasi Haversine tetap berlaku (maks. 1 KM).

### C. Modul Testimoni (Conditional Module)
Fitur `Testimoni` sangat terisolasi dengan rule khusus:
- **Prasyarat Akses**: 
  1. H-7 sebelum masa magang usai (`diffDays <= 7`).
  2. Attendance Rate di atas `89%`.
- **Edit Mechanism**: Menggunakan `updateOrCreate`. Frontend (Inertia) menampilkan UI "Edit Mode" otomatis.

### D. Universal Date Filtering
Implementasi filter tanggal dilakukan di sisi **Server (Backend)**:
- Komponen `DateRangePicker` mengirim `start_date` dan `end_date` ke URL query via `router.get`.
- Controller menggunakan Eloquent `->whereBetween('tanggal_pengerjaan', [...])`.

### E. Cross-Validation Guards (Hardened Logic)
- **Logbook vs Presensi**: Logic guard diperketat untuk mengecek kedua tabel presensi (GPS `presensis` & WebRTC `presensi_manuals`).
- **Perizinan**: Izin tetap independen, namun jika izin sudah disetujui, tombol Presensi akan otomatis disabling untuk menjaga integritas data.

### F. Excel Reporting Export
- Seluruh 4 Modul Rekap Admin difasilitasi dengan ekspor `.xlsx` menggunakan package `maatwebsite/excel` dan logic terisolasi di `App\Exports`.

## 3. UI/UX & Styling Guidelines
V3 sepenuhnya mengadopsi struktur estetika **Neo-Brutalism Sophisticated**:
- **Borders & Shadows**: `border-[2.5px] border-ink` dengan `shadow-hard`.
- **Form Integrity**: Menghapus fitur "Quick Toggle Selesai" dari list riwayat logbook guna memastikan user mengisi `jam_selesai` melalui form resmi (Edit/Lanjutkan).
- **Toast & Error Messaging**: Integrasi pesan error menggunakan `flash` message dan mapping `errors` dari Inertia untuk UX yang lebih komunikatif.

## 4. Handover for Next AI Agent
Jika Anda adalah AI yang melanjutkan tugas ini:
1.  **Logic Integrity**: Jangan pernah melemahkan guard di `LogbookController` dan `PresensiController`. Keduanya adalah pilar kedisiplinan sistem ini.
2.  **Database ENUM**: Hindari penggunaan ENUM untuk kolom yang sering berubah (seperti daftar tim). Gunakan String dengan validasi di `Request`.
3.  **Inertia Redirects**: Selalu gunakan `redirect()->back()->withErrors()` untuk error logic agar modal di frontend tidak tertutup paksa.

## 5. Deployment & Hostinger Troubleshooting
V3 memiliki penyesuaian khusus untuk di-deploy pada lingkungan shared hosting seperti **Hostinger** yang sering kali bermasalah dengan integrasi symlink dan path absolute.

### A. Isu `storage:link` & Fallback `sapujagat.php`
Di Hostinger, menjalankan perintah `php artisan storage:link` terkadang menghasilkan *symlink* dengan absolute path lokal server (yang tidak bisa diakses via web). Sistem telah diperkeras dengan script utilitas deployment:
- **`public/sapujagat.php`**: Berfungsi mengecek apakah simlink valid. Jika *broken*, ia akan membuat direktori fisik `public/storage` sebagai *fallback* dan otomatis menyalin folder vital (`presensiManual`, `perizinan`, `presensi_faces`).
- Selalu jalankan `https://[domain].com/sapujagat.php?token=sibook330` setiap melakukan migrasi atau ketika ada indikasi file media tidak dapat dirender.

### B. Konfigurasi Environment (`.env`)
Pastikan konfigurasi `.env` production menggunakan:
1. `APP_URL=https://[domain-anda].com` (Wajib, agar `asset()` merender host yang benar, bukan `localhost`).
2. `FILESYSTEM_DISK=public` (Wajib, memastikan file masuk ke folder yang ter-expose publik, bukan di dalam direktori `private`).

### C. UI Image Viewer Fallback
Semua modal viewer gambar di Admin Panel Filament (Bukti Perizinan: `detail_bukti.blade.php` dan Presensi WebRTC: `photo-viewer.blade.php`) telah dilengkapi dengan mekanisme *UI Fallback*. 
- Jika symlink rusak atau gambar gagal dimuat (trigger atribut `onerror` pada `<img>`), sistem akan merender pesan bantuan beserta tombol "Buka Langsung di Tab Baru" guna mencegah *blank page*.
- Bukti perizinan juga menggunakan rendering kondisional (`<iframe>` untuk `.pdf` dan `<img>` untuk gambar).

---
**Salam Integrasi, Developer!**
*Sistem ini telah diperkeras untuk siap digunakan di lingkungan produksi maupun shared hosting ekstrim sekalipun.*

