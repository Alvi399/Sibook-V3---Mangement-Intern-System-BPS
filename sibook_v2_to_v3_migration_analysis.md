# 🔄 SiBook V2 → V3: Analisis Migrasi Data

> **Engineer**: Backend Integration Analysis  
> **Tanggal**: Mei 2026  
> **Scope**: Identifikasi gap schema, data quality issues, dan strategi migrasi aman

---

## 📊 1. Perbandingan Schema: V2 vs V3

### 1.1 Tabel `logbooks` — Perbedaan Kritis

| Kolom | V2 (SQL Dump) | V3 (Schema Docs) | Action |
|-------|--------------|-----------------|--------|
| `id` | ✅ bigint | ✅ bigint | Copy as-is |
| `user_id` | ✅ NOT NULL | ✅ FK | Map langsung |
| `pembina_id` | ✅ NOT NULL | `pembina_id` nullable FK to `pegawais` | **⚠️ V2: hard FK, V3: nullable** |
| `petugas_id` | ✅ NOT NULL | `petugas_id` nullable FK to `pegawais` | **⚠️ Sama, perlu validasi** |
| `jenis_kegiatan` | `varchar(255)` | `string` (bukan ENUM) | ✅ Kompatibel |
| `tanggal_pengerjaan` | `date` | `date` | ✅ |
| `jam_mulai` | `time DEFAULT NULL` | `time Nullable` | ✅ |
| `tanggal_selesai` | `date DEFAULT NULL` | `date Nullable` | ✅ |
| `jam_selesai` | `time DEFAULT NULL` | `time Nullable` | ✅ |
| `deskripsi_kegiatan` | `text DEFAULT NULL` | `text` | ✅ |
| `status` | `enum('Belum Selesai','Selesai')` | `enum('Belum Selesai','Selesai')` | ✅ |
| `link_bukti_dukung` | `varchar(255) NOT NULL` (data kosong ada) | `string` | ⚠️ V2 punya banyak nilai kosong `''` |
| `progress` | `int(11) DEFAULT 0` | ❌ **TIDAK ADA** di V3 | **🔴 Perlu mapping/drop** |
| `is_selesai` | ❌ TIDAK ADA di V2 | `boolean` | **🔴 Perlu kalkulasi** |
| `gsbpm` | ❌ TIDAK ADA di V2 | `string` | **🔴 Kolom baru, akan NULL** |
| `parent_logbook_id` | ❌ TIDAK ADA di V2 | `FK Nullable (cascade delete)` | **🔴 Fitur baru**, tidak perlu diisi |
| `created_at / updated_at` | ✅ | (standard) | ✅ |

### 1.2 Tabel `users` — Perbedaan

| Kolom | V2 | V3 | Action |
|-------|----|----|--------|
| `name` | ✅ | ✅ | Copy |
| `username` | ✅ `varchar` UNIQUE | ✅ `string` UNIQUE | Copy |
| `email` | ✅ UNIQUE | ✅ UNIQUE | Copy |
| `no_whatsapp` | ✅ | ✅ | Copy |
| `asal_universitas` | ✅ | ✅ | Copy |
| `tim_divisi` | ✅ (V2 ada) | ✅ "Global user division" | Copy |
| `tanggal_lahir` | ✅ | ✅ | Copy |
| `jenis_kelamin` | ✅ | ✅ enum | Copy |
| `tanggal_masuk` | ✅ | ✅ | Copy |
| `tanggal_keluar` | ✅ | ✅ | Copy |
| `total_hari_kerja` | ✅ | ✅ integer | Copy |
| `status` | ✅ | ✅ "Aktif/Non-Aktif" | Copy |
| `role` | ✅ | ✅ "magang/admin/pembina" | Copy |
| `password` | ✅ | ✅ | Copy (sudah bcrypt) |

### 1.3 Tabel V2 yang ADA, tapi TIDAK ADA di V3

| Tabel V2 | Status di V3 | Keputusan |
|----------|-------------|-----------|
| `agendas` | ❌ Tidak ada | **🔵 Custom module** - pertimbangkan apakah perlu dimigrasikan atau di-drop |
| `cache` / `cache_locks` | Laravel built-in | Skip (runtime data) |
| `failed_jobs` / `jobs` | Laravel built-in | Skip |
| `sessions` | Laravel built-in | Skip |
| `password_reset_tokens` | Laravel built-in | Skip/Regenerate |

### 1.4 Tabel V3 yang BARU, tidak ada di V2

| Tabel V3 | Keterangan |
|----------|-----------|
| `perizinans` | Modul izin baru |
| `testimonials` | Modul testimoni baru |
| `permohonan_magangs` | Form pendaftaran magang online |
| `pegawais` | Master data pegawai/pembina |
| `pengumumans` | Modul pengumuman |
| `jadwal_presensis` | Konfigurasi jam masuk/pulang global |
| `presensi_manuals` | WebRTC-based attendance (baru) |

---

## 🚨 2. Masalah Kualitas Data V2 (Data Quality Issues)

### 2.1 **Masalah Kritis: Duplikasi Data Logbook**

Dari SQL dump, ditemukan **data duplikat sistematis** — logbook dengan ID `1-431` tampaknya juga muncul kembali dengan ID `3028+` dengan konten yang **hampir identik** (beda tipis di waktu):

```
ID 1: user_id=2, 'Scrapping web', '2025-07-21', jam_mulai='09:00:00'
ID 3028: user_id=2, 'Scrapping web', '2025-07-21', jam_mulai='09:00:00'  ← DUPLIKAT!

ID 3: user_id=5, jam_mulai='17:48:00'  (format WIB asli)
ID 3030: user_id=5, jam_mulai='05:48:00'  ← Sudah dikonversi ke UTC!
```

> **⚠️ Root Cause**: Kemungkinan terjadi proses migrasi/konversi timezone di V2 yang menghasilkan duplikat. Data dengan ID 3028+ merupakan versi **UTC** dari data original yang dalam **WIB (+7)**.

**Harus dideduplikasi sebelum migrasi!**

### 2.2 **Masalah: Timezone Inconsistency**

Dari analisis data:
- Logbook ID 1-431: `jam_mulai` dan `jam_selesai` dalam format **WIB (+7)**
- Logbook ID 3028+: Waktu sama tapi **sudah dikonversi -7 jam** (UTC)

```sql
-- Contoh inkonsistensi timezone:
ID 3: jam_mulai='17:48:00'  → ID 3030: jam_mulai='05:48:00'  (selisih 12 jam!)
ID 91: jam_mulai='09:30:00' → ID 3115: jam_mulai='09:30:00'  (sama, mungkin hari sama)
```

**Wajib tentukan: apakah V3 menyimpan dalam WIB atau UTC?**

### 2.3 **Masalah: Data `link_bukti_dukung` Kosong**

Di V2, banyak logbook dengan `link_bukti_dukung = ''` (string kosong), padahal di V2 kolom ini **NOT NULL**. Di V3, kolom ini adalah `string` (nullable implisit). Perlu standarisasi ke `NULL` saat migrasi.

### 2.4 **Masalah: Nilai `progress` di V2**

V2 punya kolom `progress` integer (0-100). V3 **tidak punya kolom ini** — sebagai penggantinya ada `is_selesai` (boolean) dan `status` (enum).

**Strategi Mapping:**
```sql
-- Kalkulasi is_selesai dari V2 progress:
is_selesai = (progress = 100 OR status = 'Selesai')
```

### 2.5 **Masalah: Tanggal Tidak Valid (`tanggal_pengerjaan`)**

Ditemukan data dengan tanggal aneh:
```
ID 263: tanggal_pengerjaan = '0005-10-07'  ← Tahun 5 Masehi!
ID 264: tanggal_pengerjaan = '2005-10-07'  ← Tahun 2005 (mahasiswa magang?)
```

Perlu validasi & cleansing tanggal.

### 2.6 **Masalah: `pembina_id` dan `petugas_id` — Relasi ke Mana?**

Di V2, `pembina_id` dan `petugas_id` merujuk ke tabel **`users`** (user yang berperan sebagai pembina/petugas). Di V3, kolom ini FK ke tabel **`pegawais`** (tabel terpisah).

**Ini adalah GAP paling kritis:**
- Di V2: `pembina_id = 2` → `users.id = 2` (admin/pembina)
- Di V3: `pembina_id = X` → `pegawais.id = X` (tabel berbeda!)

**Harus dipetakan ulang: users (pembina role) → pegawais sebelum migrasi logbook!**

### 2.7 **Masalah: `jenis_kegiatan` Nilai Lama vs Baru**

V2 menggunakan nilai:
- `Pengumpulan`, `Perencanaan`, `Proses`, `Penyebarluasan`, `Kegiatan Lainnya`

V3 mendukung:
- `Distribusi`, `ZI`, `PSS`, `POTIK`, `Produksi`, `Sosial`, `TU`, `Neraca`, `Humas`, `IPDS`, `Umum`, `UKK`

**Nilai lama V2 TIDAK cocok dengan kategori baru V3!**  
Perlu keputusan: apakah nilai lama tetap dipertahankan (karena V3 sudah pakai STRING bukan ENUM), atau dilakukan remapping?

---

## 📋 3. Pertimbangan Per-Tabel

### 3.1 `users` — ✅ Relatif Aman

```
PERTIMBANGKAN:
✔ Cek UNIQUE constraint: username, email, no_whatsapp
✔ Password sudah bcrypt → aman dimigrasikan langsung
✔ Cek user dengan role 'pembina' → perlu juga dimasukkan ke tabel `pegawais`
✔ Cek user dengan role 'admin' → tidak perlu masuk `pegawais`
⚠️ `tanggal_lahir`, `tanggal_masuk`, `tanggal_keluar` — pastikan format date konsisten
```

### 3.2 `logbooks` — 🔴 Kompleks

```
PERTIMBANGKAN:
🔴 Deduplikasi: Hapus satu set ID (3028+) sebelum migrasi
🔴 Timezone: Pastikan konsisten (gunakan ID 1-431, format WIB)
🔴 Mapping pembina_id/petugas_id dari users → pegawais
🔴 Kalkulasi is_selesai dari kolom progress/status
🔴 Kolom progress → DROP saat insert ke V3
🔴 Kolom gsbpm → Set NULL untuk semua record lama
🔴 parent_logbook_id → Set NULL (tidak ada di V2)
🔴 Validasi tanggal aneh (0005-10-07 dll.)
⚠️ link_bukti_dukung = '' → convert ke NULL
```

### 3.3 `presensis` & `presensi_manuals` — ✅ Bisa Dimigrasikan

Data presensi GPS bisa dimigrasikan jika schema kompatibel. Data `presensi_manuals` adalah modul baru di V3 (WebRTC) — tidak perlu dimigrasikan dari V2.

### 3.4 `agendas` — 🔵 Opsional

Tabel `agendas` ada di V2 tapi tidak ada di V3. Perlu keputusan bisnis:
- Apakah fitur agenda akan diteruskan ke V3?
- Jika tidak, data ini akan hilang

### 3.5 `pegawais` — 🔴 Harus Dibuat Dulu

Tabel baru di V3. **Perlu di-populate terlebih dahulu** sebelum logbook bisa dimigrasikan:
1. Ambil users dengan `role IN ('pembina', 'admin')`
2. Masukkan ke `pegawais` dengan field: `nama`, `team_divisi`, `jabatan`
3. Catat mapping: `users.id` → `pegawais.id`

---

## 🗺️ 4. Urutan Migrasi yang Direkomendasikan

```
FASE 1 — Data Cleansing (Di database V2, JANGAN di V3!)
├─ Deduplikasi logbooks (hapus ID 3028+)
├─ Fix tanggal tidak valid
├─ Normalize link_bukti_dukung '' → NULL
└─ Validasi timezone consistency

FASE 2 — Setup Master Data V3
├─ Migrate `users` (magang + pembina + admin)
├─ Populate `pegawais` dari users yang berperan sebagai pembina/petugas
├─ Catat id_mapping: old_users_id ↔ new_pegawais_id
└─ Setup `jadwal_presensis` (single row config)

FASE 3 — Migrate Transactional Data
├─ Migrate `logbooks` (dengan transformasi kolom)
├─   ↳ Map pembina_id/petugas_id via id_mapping
├─   ↳ Kalkulasi is_selesai
├─   ↳ Set gsbpm = NULL, parent_logbook_id = NULL
├─ Migrate `presensis` (GPS attendance)
└─ Skip `presensi_manuals` (data baru setelah V3 live)

FASE 4 — Validasi Post-Migrasi
├─ COUNT comparison V2 vs V3
├─ Sample check 10-20 record logbook
├─ Verify FK integrity (logbooks.user_id, pembina_id, petugas_id)
└─ Test business logic guard (presensi → logbook → checkout)
```

---

## 📝 5. Contoh Script Transformasi (Referensi)

### 5.1 Populate `pegawais` dari `users`

```sql
-- Jalankan di database V3, setelah users dimigrasikan
INSERT INTO pegawais (nama, team_divisi, jabatan, created_at, updated_at)
SELECT 
    name,
    tim_divisi,
    CASE role
        WHEN 'pembina' THEN 'Pembina Magang'
        WHEN 'admin' THEN 'Administrator'
        ELSE 'Pegawai'
    END as jabatan,
    NOW(), NOW()
FROM users
WHERE role IN ('pembina', 'admin');
```

### 5.2 Migrate `logbooks` dengan Transformasi

```sql
-- Template INSERT dengan transformasi kritis
INSERT INTO logbooks (
    id, user_id, pembina_id, petugas_id,
    jenis_kegiatan, tanggal_pengerjaan,
    jam_mulai, tanggal_selesai, jam_selesai,
    deskripsi_kegiatan, status, is_selesai,
    link_bukti_dukung, gsbpm, parent_logbook_id,
    created_at, updated_at
)
SELECT
    v2.id,
    v2.user_id,
    pm_pembina.new_pegawai_id,   -- Mapped dari users → pegawais
    pm_petugas.new_pegawai_id,   -- Mapped dari users → pegawais
    v2.jenis_kegiatan,
    v2.tanggal_pengerjaan,
    v2.jam_mulai,
    v2.tanggal_selesai,
    v2.jam_selesai,
    v2.deskripsi_kegiatan,
    v2.status,
    -- Kalkulasi is_selesai dari V2 progress/status:
    CASE WHEN (v2.progress = 100 OR v2.status = 'Selesai') THEN 1 ELSE 0 END,
    NULLIF(v2.link_bukti_dukung, ''),  -- Convert '' → NULL
    NULL,   -- gsbpm: tidak ada di V2
    NULL,   -- parent_logbook_id: tidak ada di V2
    v2.created_at,
    v2.updated_at
FROM v2_logbooks v2
JOIN id_mapping pm_pembina ON pm_pembina.old_user_id = v2.pembina_id
JOIN id_mapping pm_petugas ON pm_petugas.old_user_id = v2.petugas_id
WHERE v2.id < 3000  -- Exclude duplikat 3028+
  AND v2.tanggal_pengerjaan > '2020-01-01';  -- Filter tanggal tidak valid
```

---

## ⚠️ 6. Risiko & Mitigasi

| Risiko | Level | Mitigasi |
|--------|-------|----------|
| Duplikasi data logbook (1-431 vs 3028+) | 🔴 TINGGI | DeduplicatE sebelum migrasi, hanya import ID < 3000 |
| pembina_id/petugas_id FK mismatch | 🔴 TINGGI | Buat id_mapping table dulu |
| Timezone inconsistency menyebabkan data salah | 🟡 SEDANG | Pilih satu set data (preferably ID 1-431 / WIB) |
| Attendance guard di V3 akan memblokir data V2 | 🟡 SEDANG | Disable guard sementara via seeder/artisan command khusus, atau set flag bypass |
| `gsbpm` NULL pada semua record lama | 🟢 RENDAH | Acceptable, user bisa update sendiri |
| `jenis_kegiatan` nilai lama tidak match kategori baru | 🟡 SEDANG | V3 pakai STRING bukan ENUM → nilai lama tetap valid, tapi UI filter perlu disesuaikan |
| Data `agendas` hilang | 🟢 RENDAH | Inform stakeholder, backup V2 tetap ada |

---

## 🎯 7. Rekomendasi Akhir

> [!IMPORTANT]
> **URUTAN PRIORITAS** sebelum migrasi:
> 1. Konfirmasi: apakah `agendas` perlu di-carry-over ke V3?
> 2. Konfirmasi: pakai data set mana untuk logbook (ID 1-431 atau 3028+)?
> 3. Buat stored procedure/seeder khusus migrasi yang bisa di-rollback
> 4. Jalankan migrasi di environment **staging** dulu, bukan langsung production

> [!WARNING]
> **JANGAN** langsung import SQL dump V2 ke V3 tanpa transformasi. Schema tidak kompatibel 1:1 — terutama FK `pembina_id`/`petugas_id` yang sekarang merujuk ke tabel `pegawais`, BUKAN `users`.

> [!TIP]
> Buat sebuah **Migration Artisan Command** di Laravel (`php artisan migrate:from-v2`) yang:
> - Membaca dari koneksi database V2 (config `DB_V2_*`)
> - Melakukan transformasi dan validasi
> - Melakukan insert ke V3
> - Menghasilkan laporan sukses/gagal per record

---

*Dibuat oleh: Backend Integration Analysis, Mei 2026*
