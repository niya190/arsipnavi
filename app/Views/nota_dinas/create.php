<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h1><i class="fas fa-file-alt"></i> Tambah Nota Dinas Baru</h1>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Input Nota Dinas</h5>
    </div>
    <div class="card-body">
        <form method="post" action="/nota-dinas/store" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nomor_nota" class="form-label">Nomor Nota <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nomor_nota" name="nomor_nota" 
                               value="<?= old('nomor_nota') ?>" required>
                        <?php if ($validation->hasError('nomor_nota')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('nomor_nota') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_nota" class="form-label">Tanggal Nota <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_nota" name="tanggal_nota" 
                               value="<?= old('tanggal_nota') ?>" required>
                        <?php if ($validation->hasError('tanggal_nota')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('tanggal_nota') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="pengirim" class="form-label">Pengirim <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pengirim" name="pengirim" 
                               value="<?= old('pengirim') ?>" required>
                        <?php if ($validation->hasError('pengirim')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('pengirim') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tujuan" name="tujuan" 
                               value="<?= old('tujuan') ?>" required>
                        <?php if ($validation->hasError('tujuan')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('tujuan') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="perihal" class="form-label">Perihal <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="perihal" name="perihal" 
                       value="<?= old('perihal') ?>" required>
                <?php if ($validation->hasError('perihal')): ?>
                    <div class="invalid-feedback" style="display: block;">
                        <?= $validation->getError('perihal') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="isi_nota" class="form-label">Isi Nota <span class="text-danger">*</span></label>
                <textarea class="form-control" id="isi_nota" name="isi_nota" rows="6" required><?= old('isi_nota') ?></textarea>
                <?php if ($validation->hasError('isi_nota')): ?>
                    <div class="invalid-feedback" style="display: block;">
                        <?= $validation->getError('isi_nota') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kategori" name="kategori" 
                               value="<?= old('kategori') ?>" required>
                        <?php if ($validation->hasError('kategori')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('kategori') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="urgensi" class="form-label">Urgensi <span class="text-danger">*</span></label>
                        <select class="form-select" id="urgensi" name="urgensi" required>
                            <option value="">-- Pilih --</option>
                            <option value="rendah" <?= old('urgensi') == 'rendah' ? 'selected' : '' ?>>Rendah</option>
                            <option value="sedang" <?= old('urgensi') == 'sedang' ? 'selected' : '' ?>>Sedang</option>
                            <option value="tinggi" <?= old('urgensi') == 'tinggi' ? 'selected' : '' ?>>Tinggi</option>
                            <option value="sangat_tinggi" <?= old('urgensi') == 'sangat_tinggi' ? 'selected' : '' ?>>Sangat Tinggi</option>
                        </select>
                        <?php if ($validation->hasError('urgensi')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('urgensi') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft" <?= old('status') == 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="terkirim" <?= old('status') == 'terkirim' ? 'selected' : '' ?>>Terkirim</option>
                            <option value="diterima" <?= old('status') == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                            <option value="diproses" <?= old('status') == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= old('status') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                        <?php if ($validation->hasError('status')): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?= $validation->getError('status') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="file_path" class="form-label">File Dokumen (PDF, DOC, DOCX)</label>
                <input type="file" class="form-control" id="file_path" name="file_path" accept=".pdf,.doc,.docx">
                <small class="text-muted">Format maksimal: 10MB</small>
                <?php if ($validation->hasError('file_path')): ?>
                    <div class="invalid-feedback" style="display: block;">
                        <?= $validation->getError('file_path') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="/nota-dinas" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
