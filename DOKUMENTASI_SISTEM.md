# Dokumentasi Sistem Manajemen Arsip Nota Dinas dan Perlengkapan Navigasi

## Daftar Isi
1. [Overview](#overview)
2. [Fitur Utama](#fitur-utama)
3. [Struktur Database](#struktur-database)
4. [Struktur Folder](#struktur-folder)
5. [Panduan Penggunaan](#panduan-penggunaan)
6. [API Endpoints](#api-endpoints)
7. [Catatan Teknis](#catatan-teknis)

---

## Overview

Sistem ini adalah aplikasi web berbasis CodeIgniter 4 untuk mengelola:
- **Nota Dinas**: Dokumen intern dengan tracking status
- **Perlengkapan Navigasi**: Inventaris peralatan dengan monitoring kondisi
- **Arsip Dokumentasi**: Perpustakaan digital untuk berbagai jenis dokumen

---

## Fitur Utama

### 1. Manajemen Nota Dinas
- ✅ CRUD nota dinas lengkap
- ✅ Tracking status (Draft → Terkirim → Diterima → Diproses → Selesai)
- ✅ Level urgensi (Rendah, Sedang, Tinggi, Sangat Tinggi)
- ✅ Kategorisasi dokumen
- ✅ Upload file pendukung
- ✅ Search dan filter
- ✅ Paginasi

### 2. Manajemen Perlengkapan Navigasi
- ✅ Database inventory lengkap
- ✅ Tracking stok barang
- ✅ Monitor kondisi peralatan
- ✅ Scheduling kalibrasi
- ✅ Tipe peralatan: GPS, Kompas, Peta, Alat Ukur, Radar, Sonar
- ✅ Upload foto peralatan
- ✅ Dashboard dengan statistik
- ✅ Alert untuk peralatan rusak atau perlu kalibrasi

### 3. Manajemen Arsip Dokumentasi
- ✅ Upload dokumen multiple format (PDF, DOC, DOCX, XLS, XLSX, TXT, JPG, PNG)
- ✅ Kategorisasi dokumen
- ✅ Tagging dokumen
- ✅ Tingkat akses (Publik, Internal, Rahasia)
- ✅ Download dokumen
- ✅ Search dan filter
- ✅ Organisasi berdasarkan tahun dan tipe

---

## Struktur Database

### Tabel: nota_dinas
```
- id (Primary Key)
- nomor_nota (Unique)
- tanggal_nota
- pengirim
- tujuan
- perihal
- isi_nota (LONGTEXT)
- file_path
- status (ENUM: draft, terkirim, diterima, diproses, selesai)
- kategori
- urgensi (ENUM: rendah, sedang, tinggi, sangat_tinggi)
- created_by
- updated_by
- created_at (Timestamp)
- updated_at (Timestamp)
- deleted_at (Soft Delete)
```

### Tabel: perlengkapan_navigasi
```
- id (Primary Key)
- nama_perlengkapan
- kode_barang (Unique)
- tipe_navigasi (ENUM: gps, kompas, peta, alat_ukur, radar, sonar)
- deskripsi (LONGTEXT)
- lokasi_penyimpanan
- jumlah_total
- jumlah_tersedia
- kondisi (ENUM: baik, cukup, rusak_ringan, rusak_berat)
- merk
- nomor_seri
- tanggal_perolehan
- harga_perolehan (DECIMAL)
- tanggal_kalibrasi_terakhir
- status (ENUM: aktif, tidak_aktif, perbaikan)
- catatan
- foto_path
- created_by
- updated_by
- created_at (Timestamp)
- updated_at (Timestamp)
- deleted_at (Soft Delete)
```

### Tabel: arsip_navigasi
```
- id (Primary Key)
- nama_file
- file_path
- tipe_dokumen (ENUM: nota_dinas, laporan, manual, panduan, memo)
- deskripsi (LONGTEXT)
- tanggal_dokumen
- tahun_dokumen
- kategori
- tag
- penulis
- ukuran_file
- format_file
- status (ENUM: aktif, arsip, revisi)
- akses_level (ENUM: publik, internal, rahasia)
- created_by
- updated_by
- created_at (Timestamp)
- updated_at (Timestamp)
- deleted_at (Soft Delete)
```

---

## Struktur Folder

```
app/
├── Controllers/
│   ├── NotaDinasController.php          # Controller untuk nota dinas
│   ├── PerlengkapanNaviController.php   # Controller untuk perlengkapan
│   └── ArsipController.php              # Controller untuk arsip
├── Models/
│   ├── NotaDinas.php                    # Model nota dinas
│   ├── PerlengkapanNavigasi.php         # Model perlengkapan
│   └── ArsipNavigasi.php                # Model arsip
├── Database/
│   └── Migrations/
│       ├── 2026-01-19-000001_CreateNotaDinasTable.php
│       ├── 2026-01-19-000002_CreatePerlengkapanNavigasiTable.php
│       └── 2026-01-19-000003_CreateArsipNavigasiTable.php
├── Views/
│   ├── layouts/
│   │   └── main.php                     # Layout utama
│   ├── nota_dinas/
│   │   ├── index.php                    # Daftar nota
│   │   └── create.php                   # Form tambah nota
│   ├── perlengkapan_navigasi/
│   │   ├── index.php                    # Daftar perlengkapan
│   │   └── create.php                   # Form tambah perlengkapan
│   └── arsip/
│       ├── index.php                    # Daftar dokumen
│       └── create.php                   # Form upload dokumen
└── Config/
    └── Routes.php                       # Konfigurasi routes

writable/uploads/
├── nota_dinas/                          # Direktori penyimpanan file nota
├── perlengkapan/                        # Direktori penyimpanan foto
└── arsip/                               # Direktori penyimpanan dokumen
```

---

## Panduan Penggunaan

### Instalasi & Setup

1. **Jalankan Migrations**
```bash
php spark migrate
```

2. **Buat Direktori Upload**
```bash
mkdir writable/uploads/nota_dinas
mkdir writable/uploads/perlengkapan
mkdir writable/uploads/arsip
```

3. **Set Permissions** (untuk Linux/Mac)
```bash
chmod 755 writable/uploads/nota_dinas
chmod 755 writable/uploads/perlengkapan
chmod 755 writable/uploads/arsip
```

### Penggunaan Aplikasi

#### A. Nota Dinas
1. Klik menu "Nota Dinas" di sidebar
2. Klik "Nota Baru" untuk menambah nota
3. Isi form dengan data lengkap:
   - Nomor nota (unik)
   - Tanggal nota
   - Pengirim dan tujuan
   - Perihal dan isi
   - Kategori dan urgensi
   - Status awal
   - File pendukung (opsional)
4. Simpan dan status dapat diubah kemudian

#### B. Perlengkapan Navigasi
1. Klik menu "Perlengkapan Navigasi" di sidebar
2. View Dashboard untuk melihat statistik
3. Klik "Tambah Perlengkapan" untuk tambah item baru
4. Isi data perlengkapan:
   - Nama, kode, tipe, merk
   - Jumlah total dan tersedia
   - Lokasi penyimpanan
   - Kondisi dan status
   - Tanggal perolehan dan kalibrasi
   - Harga dan catatan
   - Foto (opsional)
5. Gunakan fitur khusus:
   - "Perlu Kalibrasi": Lihat peralatan yang perlu dikalibrasi
   - "Rusak": Lihat peralatan rusak
   - "Tersedia": Lihat peralatan yang bisa dipakai

#### C. Arsip Dokumentasi
1. Klik menu "Arsip Dokumentasi" di sidebar
2. Klik "Upload Dokumen" untuk menambah dokumen
3. Isi form upload:
   - Nama file dan tanggal dokumen
   - Tipe dokumen
   - Kategori dan tag
   - Penulis
   - Tingkat akses (publik/internal/rahasia)
   - Status
   - File dokumen
4. Gunakan search dan filter untuk mencari dokumen
5. Download dokumen kapan saja

---

## API Endpoints

### Nota Dinas
```
GET    /nota-dinas                    Daftar semua nota
GET    /nota-dinas/create             Tampilkan form tambah
POST   /nota-dinas/store              Simpan nota baru
GET    /nota-dinas/{id}               Lihat detail nota
GET    /nota-dinas/{id}/edit          Tampilkan form edit
POST   /nota-dinas/{id}/update        Update nota
GET    /nota-dinas/{id}/delete        Hapus nota
GET    /nota-dinas/category/{category} Nota berdasarkan kategori
GET    /nota-dinas/status/{status}    Nota berdasarkan status
GET    /nota-dinas/urgent             Nota yang mendesak
POST   /nota-dinas/{id}/update-status Update status nota
```

### Perlengkapan Navigasi
```
GET    /perlengkapan-navigasi                      Daftar perlengkapan
GET    /perlengkapan-navigasi/dashboard            Dashboard
GET    /perlengkapan-navigasi/create               Form tambah
POST   /perlengkapan-navigasi/store                Simpan perlengkapan
GET    /perlengkapan-navigasi/{id}                 Detail perlengkapan
GET    /perlengkapan-navigasi/{id}/edit            Form edit
POST   /perlengkapan-navigasi/{id}/update          Update perlengkapan
GET    /perlengkapan-navigasi/{id}/delete          Hapus perlengkapan
GET    /perlengkapan-navigasi/type/{type}          Perlengkapan berdasarkan tipe
GET    /perlengkapan-navigasi/available            Perlengkapan tersedia
GET    /perlengkapan-navigasi/need-calibration     Perlu kalibrasi
GET    /perlengkapan-navigasi/damaged              Perlengkapan rusak
POST   /perlengkapan-navigasi/{id}/update-condition Update kondisi
POST   /perlengkapan-navigasi/{id}/update-stock    Update stok
POST   /perlengkapan-navigasi/{id}/update-calibration Update kalibrasi
```

### Arsip
```
GET    /arsip                         Daftar dokumen
GET    /arsip/dashboard               Dashboard arsip
GET    /arsip/create                  Form upload
POST   /arsip/store                   Simpan dokumen
GET    /arsip/{id}                    Detail dokumen
GET    /arsip/{id}/edit               Form edit
POST   /arsip/{id}/update             Update dokumen
GET    /arsip/{id}/delete             Hapus dokumen
GET    /arsip/{id}/download           Download dokumen
GET    /arsip/category/{category}     Dokumen per kategori
GET    /arsip/type/{type}             Dokumen per tipe
GET    /arsip/year/{year}             Dokumen per tahun
GET    /arsip/search?q=keyword        Cari dokumen
POST   /arsip/{id}/update-status      Update status
```

---

## Catatan Teknis

### Fitur Keamanan
- ✅ CSRF Protection
- ✅ Input Validation
- ✅ Soft Delete (data tidak terhapus permanen)
- ✅ User tracking (created_by, updated_by)
- ✅ Tingkat akses dokumen

### Search & Filter
Semua halaman utama mendukung:
- Search by keywords
- Filter by kategori/status/kondisi
- Pagination (20 item per halaman)

### Custom Methods di Model
Setiap model memiliki method khusus:

**NotaDinas:**
- `getNoteByCategory($category)` - Filter by kategori
- `getNoteByStatus($status)` - Filter by status
- `getUrgentNotes()` - Ambil nota mendesak
- `searchNotes($keyword)` - Pencarian

**PerlengkapanNavigasi:**
- `getByType($type)` - Filter by tipe
- `getAvailableEquipment()` - Peralatan tersedia
- `getNeedCalibration()` - Perlu kalibrasi (>1 tahun)
- `getDamagedEquipment()` - Peralatan rusak
- `searchEquipment($keyword)` - Pencarian
- `getStockStatus()` - Statistik stok

**ArsipNavigasi:**
- `getByCategory($category)` - Filter by kategori
- `getByYear($year)` - Filter by tahun
- `getByType($type)` - Filter by tipe
- `searchDocuments($keyword)` - Pencarian
- `getArchiveStats()` - Statistik arsip
- `getLatestDocuments($limit)` - Dokumen terbaru

### Validation Rules
Semua input divalidasi di model dengan rules lengkap untuk keamanan dan integritas data.

---

## Pengembangan Lebih Lanjut

Berikut adalah saran untuk pengembangan:
1. Tambahkan export ke Excel/PDF
2. Tambahkan approval workflow untuk nota dinas
3. Implementasi notifikasi email
4. Tambahkan OCR untuk dokumen scan
5. Implementasi versioning dokumen
6. Tambahkan digital signature
7. Integrasi dengan sistem lain (HRM, Finance, dll)
8. Dashboard dengan charts dan analytics
9. Mobile app untuk monitoring
10. Advanced search dengan full-text search

---

**Dibuat: 19 Januari 2026**
**Framework: CodeIgniter 4**
**Database: MySQL/MariaDB**
