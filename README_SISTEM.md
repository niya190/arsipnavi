# Sistem Manajemen Arsip Nota Dinas dan Perlengkapan Navigasi

## 🚀 Quick Start

### Prasyarat
- PHP 7.4+
- MySQL/MariaDB
- Composer
- CodeIgniter 4

### Instalasi Cepat

1. **Setup Database**
```bash
# Jalankan migrations untuk membuat table
php spark migrate
```

2. **Buat Folder Upload**
```bash
mkdir -p writable/uploads/nota_dinas
mkdir -p writable/uploads/perlengkapan
mkdir -p writable/uploads/arsip
chmod 755 writable/uploads/*
```

3. **Jalankan Aplikasi**
```bash
php spark serve
# Akses: http://localhost:8080
```

---

## 📋 Fitur Sistem

### 1️⃣ Manajemen Nota Dinas
Kelola dokumen intern dengan tracking status lengkap
- 📝 CRUD nota dinas
- 🎯 Status workflow (Draft → Terkirim → Diterima → Diproses → Selesai)
- 🚨 Level urgensi (Rendah, Sedang, Tinggi, Sangat Tinggi)
- 📂 Kategorisasi dokumen
- 📄 Upload file pendukung (PDF, DOC, DOCX)
- 🔍 Search dan filter lengkap

**Akses:** `/nota-dinas`

### 2️⃣ Manajemen Perlengkapan Navigasi
Kelola inventaris peralatan navigasi dengan monitoring kondisi
- 📦 Database inventory lengkap
- 📊 Tracking stok barang (Total vs Tersedia)
- 🔧 Monitor kondisi (Baik, Cukup, Rusak Ringan, Rusak Berat)
- 🗓️ Scheduling kalibrasi (Auto-detect >1 tahun)
- 📸 Upload foto peralatan
- 📈 Dashboard dengan statistik real-time
- ⚠️ Alert otomatis untuk:
  - Peralatan yang perlu kalibrasi
  - Peralatan dalam kondisi rusak
  - Stok yang terbatas

**Tipe Peralatan:** GPS, Kompas, Peta, Alat Ukur, Radar, Sonar

**Akses:** `/perlengkapan-navigasi`

### 3️⃣ Manajemen Arsip Dokumentasi
Perpustakaan digital untuk berbagai jenis dokumen
- 📁 Upload dokumen multiple format (PDF, DOC, DOCX, XLS, XLSX, TXT, JPG, PNG)
- 🏷️ Tagging dan kategorisasi
- 🔐 Tingkat akses (Publik, Internal, Rahasia)
- ⬇️ Download dokumen
- 📅 Organisasi by tahun dan tipe dokumen
- 🔎 Search dan filter powerful

**Tipe Dokumen:** Nota Dinas, Laporan, Manual, Panduan, Memo

**Akses:** `/arsip`

---

## 🗂️ Struktur Direktori Penting

```
app/
├── Controllers/
│   ├── NotaDinasController.php        # Logika nota dinas
│   ├── PerlengkapanNaviController.php # Logika perlengkapan
│   └── ArsipController.php            # Logika arsip
├── Models/
│   ├── NotaDinas.php
│   ├── PerlengkapanNavigasi.php
│   └── ArsipNavigasi.php
├── Views/
│   ├── layouts/main.php               # Layout template
│   ├── nota_dinas/
│   ├── perlengkapan_navigasi/
│   └── arsip/
└── Helpers/
    └── ArsipHelper.php               # Helper functions

writable/uploads/
├── nota_dinas/                        # Upload nota dinas
├── perlengkapan/                      # Foto perlengkapan
└── arsip/                             # Upload dokumen arsip
```

---

## 📡 API Routes

### Nota Dinas
| Method | Route | Fungsi |
|--------|-------|--------|
| GET | `/nota-dinas` | Daftar semua nota |
| GET | `/nota-dinas/create` | Form tambah nota |
| POST | `/nota-dinas/store` | Simpan nota baru |
| GET | `/nota-dinas/{id}` | Lihat detail nota |
| GET | `/nota-dinas/{id}/edit` | Form edit nota |
| POST | `/nota-dinas/{id}/update` | Update nota |
| GET | `/nota-dinas/{id}/delete` | Hapus nota |
| GET | `/nota-dinas/urgent` | Lihat nota mendesak |
| POST | `/nota-dinas/{id}/update-status` | Update status nota |

### Perlengkapan Navigasi
| Method | Route | Fungsi |
|--------|-------|--------|
| GET | `/perlengkapan-navigasi` | Daftar perlengkapan |
| GET | `/perlengkapan-navigasi/dashboard` | Dashboard dengan statistik |
| GET | `/perlengkapan-navigasi/create` | Form tambah perlengkapan |
| POST | `/perlengkapan-navigasi/store` | Simpan perlengkapan |
| GET | `/perlengkapan-navigasi/{id}` | Detail perlengkapan |
| GET | `/perlengkapan-navigasi/{id}/edit` | Form edit |
| POST | `/perlengkapan-navigasi/{id}/update` | Update perlengkapan |
| GET | `/perlengkapan-navigasi/{id}/delete` | Hapus perlengkapan |
| GET | `/perlengkapan-navigasi/available` | Perlengkapan tersedia |
| GET | `/perlengkapan-navigasi/need-calibration` | Perlu kalibrasi |
| GET | `/perlengkapan-navigasi/damaged` | Perlengkapan rusak |

### Arsip Dokumentasi
| Method | Route | Fungsi |
|--------|-------|--------|
| GET | `/arsip` | Daftar dokumen |
| GET | `/arsip/create` | Form upload dokumen |
| POST | `/arsip/store` | Simpan dokumen |
| GET | `/arsip/{id}` | Lihat detail dokumen |
| GET | `/arsip/{id}/edit` | Form edit dokumen |
| POST | `/arsip/{id}/update` | Update dokumen |
| GET | `/arsip/{id}/delete` | Hapus dokumen |
| GET | `/arsip/{id}/download` | Download dokumen |
| GET | `/arsip/search?q=keyword` | Cari dokumen |

---

## 💾 Database Schema

### Tabel: nota_dinas
```sql
- id (PK)
- nomor_nota (UNIQUE)
- tanggal_nota (DATE)
- pengirim, tujuan (VARCHAR)
- perihal (VARCHAR)
- isi_nota (LONGTEXT)
- file_path (VARCHAR)
- status (ENUM: draft, terkirim, diterima, diproses, selesai)
- kategori (VARCHAR)
- urgensi (ENUM: rendah, sedang, tinggi, sangat_tinggi)
- timestamps (created_at, updated_at, deleted_at)
- user tracking (created_by, updated_by)
```

### Tabel: perlengkapan_navigasi
```sql
- id (PK)
- nama_perlengkapan, kode_barang (UNIQUE)
- tipe_navigasi (ENUM: gps, kompas, peta, alat_ukur, radar, sonar)
- deskripsi (LONGTEXT)
- lokasi_penyimpanan
- jumlah_total, jumlah_tersedia (INT)
- kondisi (ENUM: baik, cukup, rusak_ringan, rusak_berat)
- merk, nomor_seri
- tanggal_perolehan, tanggal_kalibrasi_terakhir
- harga_perolehan (DECIMAL)
- status (ENUM: aktif, tidak_aktif, perbaikan)
- catatan, foto_path
- timestamps dan user tracking
```

### Tabel: arsip_navigasi
```sql
- id (PK)
- nama_file, file_path
- tipe_dokumen (ENUM: nota_dinas, laporan, manual, panduan, memo)
- deskripsi (LONGTEXT)
- tanggal_dokumen, tahun_dokumen
- kategori, tag
- penulis, ukuran_file, format_file
- status (ENUM: aktif, arsip, revisi)
- akses_level (ENUM: publik, internal, rahasia)
- timestamps dan user tracking
```

---

## 🔧 Konfigurasi

### Upload File Settings
File `.env`:
```
CI_ENVIRONMENT = production
database.default.hostname = localhost
database.default.database = arsip_navigasi
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### Helper Functions
Include helper di controller:
```php
$this->helpers = ['form', 'url', 'date', 'arsip'];
```

---

## 📚 Dokumentasi Lengkap

Baca dokumentasi detail di: `DOKUMENTASI_SISTEM.md`

---

## 🎯 Workflow Nota Dinas

```
┌─────────┐
│ DRAFT   │ (Baru dibuat)
└────┬────┘
     │ Kirim
     ▼
┌──────────┐
│TERKIRIM  │ (Sudah dikirim)
└────┬─────┘
     │ Diterima
     ▼
┌──────────┐
│DITERIMA  │ (Sudah diterima)
└────┬─────┘
     │ Proses
     ▼
┌──────────┐
│DIPROSES  │ (Sedang diproses)
└────┬─────┘
     │ Selesai
     ▼
┌──────────┐
│ SELESAI  │ (Selesai)
└──────────┘
```

---

## 📊 Dashboard Perlengkapan

Dashboard menampilkan:
- ✅ Statistik inventory per tipe
- ⚠️ Peralatan dalam kondisi rusak (top 5)
- 🗓️ Peralatan perlu kalibrasi (top 5)
- 📈 Grafik stok tersedia

---

## 🔐 Keamanan

✅ **Fitur Keamanan:**
- CSRF Protection
- Input validation lengkap
- Soft delete (data recovery)
- User tracking (who created/updated)
- Access level untuk dokumen
- File upload validation

---

## ⚡ Performance Tips

1. **Index Database** - Sudah ada index pada field:
   - nomor_nota, status, urgensi, tanggal_nota
   - kode_barang, tipe_navigasi, kondisi
   - tipe_dokumen, kategori, tahun_dokumen

2. **Pagination** - 20 item per halaman (configurable)

3. **Query Optimization** - Model menggunakan efficient queries

---

## 🐛 Troubleshooting

**Q: Folder upload tidak bisa ditulis?**
A: Pastikan permission folder writable/uploads/ adalah 755
```bash
chmod -R 755 writable/uploads/
```

**Q: Database error pada migration?**
A: Pastikan database dan credentials sudah benar di .env

**Q: Session/Auth error?**
A: Pastikan session configured dengan benar (jika menggunakan auth)

---

## 📝 Catatan

- Sistem menggunakan soft delete (deleted_at)
- Semua waktu disimpan dalam UTC
- File upload di-handle di folder writable/
- Template menggunakan Bootstrap 5.3

---

## 📄 License

Proyak ini dibuat untuk kebutuhan khusus. Silakan modifikasi sesuai kebutuhan.

---

**Dikembangkan dengan ❤️ menggunakan CodeIgniter 4**

**Butuh bantuan? Baca DOKUMENTASI_SISTEM.md**
