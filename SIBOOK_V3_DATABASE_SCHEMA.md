# SIBOOK V3 - Database Schema Documentation

Dokumen ini merangkum struktur database terbaru untuk proyek **Sibook V3** (Mei 2026), hasil konsolidasi dan penyederhanaan fitur logbook.

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ LOGBOOKS : "creates"
    USERS ||--o{ PRESENSIS : "performs"
    USERS ||--o{ PRESENSI_MANUALS : "performs"
    USERS ||--o{ PERIZINANS : "requests"
    USERS ||--o{ TESTIMONIALS : "gives"
    JADWAL_PRESENSIS ||--o{ PRESENSIS : "governs logic"
    LOGBOOKS ||--o{ LOGBOOKS : "subtask (parent_logbook_id)"
    PEGAWAIS ||--o{ LOGBOOKS : "supervises (pembina_id)"
    PEGAWAIS ||--o{ LOGBOOKS : "officer (petugas_id)"
    
    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string no_whatsapp UK
        string asal_universitas
        string tim_divisi "Global user division"
        date tanggal_lahir
        enum jenis_kelamin
        date tanggal_masuk
        date tanggal_keluar
        integer total_hari_kerja
        string status "Aktif/Non-Aktif"
        string role "magang/admin/pembina"
        string password
        timestamp email_verified_at
    }

    LOGBOOKS {
        bigint id PK
        foreignId user_id FK
        foreignId pembina_id FK "Nullable"
        foreignId petugas_id FK "Nullable"
        string jenis_kegiatan "Flexible team names (Distribusi, ZI, PSS, TU, etc.)"
        date tanggal_pengerjaan
        time jam_mulai "Nullable"
        date tanggal_selesai "Nullable"
        time jam_selesai "Nullable"
        text deskripsi_kegiatan "Detailed task content"
        enum status "Belum Selesai / Selesai"
        boolean is_selesai "Checklist master state"
        string link_bukti_dukung "URL drive/file"
        string gsbpm "BPS Standard 1-8"
        foreignId parent_logbook_id FK "Nullable - Cascade delete"
    }

    PRESENSIS {
        bigint id PK
        foreignId user_id FK
        time jam_datang
        time jam_pulang
        string status_datang
        string status_pulang
    }

    PRESENSI_MANUALS {
        bigint id PK
        foreignId user_id FK
        time jam_datang
        string long_datang
        string lat_datang
        time jam_pulang
        string long_pulang
        string lat_pulang
        string bukti_datang "Base64/Path"
        string bukti_pulang "Base64/Path"
    }

    PERIZINANS {
        bigint id PK
        foreignId user_id FK
        date tanggal_izin
        string keterangan_izin
        string bukti "Path"
    }

    TESTIMONIALS {
        bigint id PK
        foreignId user_id FK
        text konten
        integer rating "1-5"
    }

    PERMOHONAN_MAGANGS {
        bigint id PK
        string nama
        string asal_universitas
        string program_studi
        string no_whatsapp
        string email
        date tanggal_mulai
        date tanggal_selesai
        string link_cv
        string link_proposal
        string status "Pending/Approved/Rejected"
    }

    PEGAWAIS {
        bigint id PK
        string nama
        string team_divisi
        string jabatan
    }

    PENGUMUMANS {
        bigint id PK
        string tingkat_urgensi
        string judul_pengumuman
        text isi_pengumuman
        date untuk_tanggal
        boolean status_pengumuman
    }

    JADWAL_PRESENSIS {
        bigint id PK
        time jam_masuk_batas "Cutoff for ontime/telat"
        time jam_pulang_batas "Cutoff for ontime/pulang awal"
    }
```

## 2. Table Details (Crucial Changes)

### `logbooks` (V3 Simplified & Hardened)
Modul inti yang telah dikonsolidasi untuk menghindari redundansi.
- **`jenis_kegiatan` (STRING)**: Telah diubah dari ENUM menjadi STRING untuk fleksibilitas daftar tim (Distribusi, ZI, PSS, POTIK, Produksi, Sosial, TU, Neraca, Humas, IPDS, Umum, UKK).
- **`is_selesai`**: Menggantikan logika progress bar. Digunakan untuk merender status DRAFT vs SELESAI di Frontend.
- **`jam_selesai`**: Menyimpan waktu spesifik tugas diselesaikan (dikunci via logic toggle selesai).
- **Validation Rules**:
    - **Presensi Prerequisite**: Wajib ada catatan `jam_datang` di tabel `presensis` atau `presensi_manuals` sebelum logbook bisa dibuat.
    - Tanggal lanjutan (`parent_logbook_id` exists) tidak boleh lebih awal dari tanggal induk.

### `presensis` & `presensi_manuals`
- **Bidirectional Dependency**: 
    1. **Masuk**: User tidak bisa absen jika belum ada logbook? (Lama). **BARU (V3.1)**: User tidak bisa isi Logbook jika belum absen masuk.
    2. **Pulang**: User **wajib** mengisi/melanjutkan logbook hari ini sebelum diizinkan melakukan presensi pulang.

### `testimonis` (Tabel Testimoni)
- Dibatasi secara parsial: User hanya diperbolehkan membuat **1 testimoni**. Metode submit menggunakan `updateOrCreate`.

### `jadwal_presensis`
- Merupakan tabel **single-row configuration** untuk mengatur rule global jam kerja. Menjadi panduan Controller untuk status `ontime` / `telat` / `pulang_awal`.

## 3. Key Logic Overview

1.  **Strict Sequencing**: Alur kerja wajib: Presensi Datang -> Logbook -> Presensi Pulang.
2.  **Attendance Rate Computation**: Seluruh perhitungan wajib difilter dengan constraint hari kerja (mengabaikan akhir pekan) menggunakan `whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')`.
3.  **Inertia Validation**: Semua guard logic di Controller mengirimkan error melalui `withErrors()` untuk memastikan state modal di React tetap terjaga saat terjadi penolakan logic.

---
> **Dicatat oleh**: Antravity (Senior Agentic Assistant)
> **Versi**: 3.1.0 - Hardened Logic & Flexible Schema Realignment
