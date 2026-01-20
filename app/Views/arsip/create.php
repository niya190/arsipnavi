<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h1><i class="fas fa-upload"></i> Upload Dokumen Baru</h1>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Upload Dokumen Arsip</h5>
    </div>
    <div class="card-body">
        <form method="post" action="/arsip/store" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_file" class="form-label">Nama File <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_file" name="nama_file" 
                               value="<?= old('nama_file') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_dokumen" class="form-label">Tanggal Dokumen <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_dokumen" name="tanggal_dokumen" 
                               value="<?= old('tanggal_dokumen') ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tipe_dokumen" class="form-label">Tipe Dokumen <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipe_dokumen" name="tipe_dokumen" required>
                            <option value="">-- Pilih --</option>
                            <option value="nota_dinas" <?= old('tipe_dokumen') == 'nota_dinas' ? 'selected' : '' ?>>Nota Dinas</option>
                            <option value="laporan" <?= old('tipe_dokumen') == 'laporan' ? 'selected' : '' ?>>Laporan</option>
                            <option value="manual" <?= old('tipe_dokumen') == 'manual' ? 'selected' : '' ?>>Manual</option>
                            <option value="panduan" <?= old('tipe_dokumen') == 'panduan' ? 'selected' : '' ?>>Panduan</option>
                            <option value="memo" <?= old('tipe_dokumen') == 'memo' ? 'selected' : '' ?>>Memo</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">-- Pilih --</option>
                            <option value="teknis" <?= old('kategori') == 'teknis' ? 'selected' : '' ?>>Teknis</option>
                            <option value="administrasi" <?= old('kategori') == 'administrasi' ? 'selected' : '' ?>>Administrasi</option>
                            <option value="operasional" <?= old('kategori') == 'operasional' ? 'selected' : '' ?>>Operasional</option>
                            <option value="lainnya" <?= old('kategori') == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                        </select>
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
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis" 
                               value="<?= old('penulis') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tag" class="form-label">Tag (pisahkan dengan koma)</label>
                        <input type="text" class="form-control" id="tag" name="tag" 
                               value="<?= old('tag') ?>" placeholder="tag1, tag2, tag3">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="akses_level" class="form-label">Tingkat Akses <span class="text-danger">*</span></label>
                        <select class="form-select" id="akses_level" name="akses_level" required>
                            <option value="internal" <?= old('akses_level') == 'internal' ? 'selected' : '' ?>>Internal</option>
                            <option value="publik" <?= old('akses_level') == 'publik' ? 'selected' : '' ?>>Publik</option>
                            <option value="rahasia" <?= old('akses_level') == 'rahasia' ? 'selected' : '' ?>>Rahasia</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="aktif" <?= old('status') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="arsip" <?= old('status') == 'arsip' ? 'selected' : '' ?>>Arsip</option>
                            <option value="revisi" <?= old('status') == 'revisi' ? 'selected' : '' ?>>Revisi</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="file_path" class="form-label">File Dokumen <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="file_path" name="file_path" 
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.jpg,.png" required>
                <small class="text-muted">Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, TXT, JPG, PNG (Maks 50MB)</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-upload"></i> Upload
                </button>
                <a href="/arsip" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
