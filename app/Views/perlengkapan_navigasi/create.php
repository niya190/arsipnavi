<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h1><i class="fas fa-compass"></i> Tambah Perlengkapan Navigasi Baru</h1>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Input Perlengkapan</h5>
    </div>
    <div class="card-body">
        <form method="post" action="/perlengkapan-navigasi/store" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_perlengkapan" class="form-label">Nama Perlengkapan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_perlengkapan" name="nama_perlengkapan" 
                               value="<?= old('nama_perlengkapan') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_barang" name="kode_barang" 
                               value="<?= old('kode_barang') ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tipe_navigasi" class="form-label">Tipe Navigasi <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipe_navigasi" name="tipe_navigasi" required>
                            <option value="">-- Pilih --</option>
                            <option value="gps" <?= old('tipe_navigasi') == 'gps' ? 'selected' : '' ?>>GPS</option>
                            <option value="kompas" <?= old('tipe_navigasi') == 'kompas' ? 'selected' : '' ?>>Kompas</option>
                            <option value="peta" <?= old('tipe_navigasi') == 'peta' ? 'selected' : '' ?>>Peta</option>
                            <option value="alat_ukur" <?= old('tipe_navigasi') == 'alat_ukur' ? 'selected' : '' ?>>Alat Ukur</option>
                            <option value="radar" <?= old('tipe_navigasi') == 'radar' ? 'selected' : '' ?>>Radar</option>
                            <option value="sonar" <?= old('tipe_navigasi') == 'sonar' ? 'selected' : '' ?>>Sonar</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="merk" class="form-label">Merk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="merk" name="merk" 
                               value="<?= old('merk') ?>" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= old('deskripsi') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="lokasi_penyimpanan" class="form-label">Lokasi Penyimpanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lokasi_penyimpanan" name="lokasi_penyimpanan" 
                               value="<?= old('lokasi_penyimpanan') ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="jumlah_total" class="form-label">Jumlah Total <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="jumlah_total" name="jumlah_total" 
                               value="<?= old('jumlah_total') ?>" required min="1">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="jumlah_tersedia" class="form-label">Jumlah Tersedia <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="jumlah_tersedia" name="jumlah_tersedia" 
                               value="<?= old('jumlah_tersedia') ?>" required min="0">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="nomor_seri" class="form-label">Nomor Seri</label>
                        <input type="text" class="form-control" id="nomor_seri" name="nomor_seri" 
                               value="<?= old('nomor_seri') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                        <select class="form-select" id="kondisi" name="kondisi" required>
                            <option value="">-- Pilih --</option>
                            <option value="baik" <?= old('kondisi') == 'baik' ? 'selected' : '' ?>>Baik</option>
                            <option value="cukup" <?= old('kondisi') == 'cukup' ? 'selected' : '' ?>>Cukup</option>
                            <option value="rusak_ringan" <?= old('kondisi') == 'rusak_ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                            <option value="rusak_berat" <?= old('kondisi') == 'rusak_berat' ? 'selected' : '' ?>>Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="aktif" <?= old('status') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="tidak_aktif" <?= old('status') == 'tidak_aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                            <option value="perbaikan" <?= old('status') == 'perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_perolehan" name="tanggal_perolehan" 
                               value="<?= old('tanggal_perolehan') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_kalibrasi_terakhir" class="form-label">Tanggal Kalibrasi Terakhir</label>
                        <input type="date" class="form-control" id="tanggal_kalibrasi_terakhir" name="tanggal_kalibrasi_terakhir" 
                               value="<?= old('tanggal_kalibrasi_terakhir') ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="harga_perolehan" class="form-label">Harga Perolehan (Rp)</label>
                        <input type="number" class="form-control" id="harga_perolehan" name="harga_perolehan" 
                               value="<?= old('harga_perolehan', 0) ?>" min="0" step="0.01">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="foto_path" class="form-label">Foto Perlengkapan</label>
                        <input type="file" class="form-control" id="foto_path" name="foto_path" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG (Maksimal 5MB)</small>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="3"><?= old('catatan') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="/perlengkapan-navigasi" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
