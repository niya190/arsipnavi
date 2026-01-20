<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h1><i class="fas fa-file-alt"></i> Edit Nota Dinas</h1>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Nota Dinas: <?= $nota['nomor_nota'] ?></h5>
    </div>
    <div class="card-body">
        <form method="post" action="/nota-dinas/<?= $nota['id'] ?>/update" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nomor_nota" class="form-label">Nomor Nota <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nomor_nota" name="nomor_nota" 
                               value="<?= old('nomor_nota', $nota['nomor_nota']) ?>" required>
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
                               value="<?= old('tanggal_nota', $nota['tanggal_nota']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="pengirim" class="form-label">Pengirim <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pengirim" name="pengirim" 
                               value="<?= old('pengirim', $nota['pengirim']) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tujuan" name="tujuan" 
                               value="<?= old('tujuan', $nota['tujuan']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="perihal" class="form-label">Perihal <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="perihal" name="perihal" 
                       value="<?= old('perihal', $nota['perihal']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="isi_nota" class="form-label">Isi Nota <span class="text-danger">*</span></label>
                <textarea class="form-control" id="isi_nota" name="isi_nota" rows="6" required><?= old('isi_nota', $nota['isi_nota']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kategori" name="kategori" 
                               value="<?= old('kategori', $nota['kategori']) ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="urgensi" class="form-label">Urgensi <span class="text-danger">*</span></label>
                        <select class="form-select" id="urgensi" name="urgensi" required>
                            <option value="rendah" <?= old('urgensi', $nota['urgensi']) == 'rendah' ? 'selected' : '' ?>>Rendah</option>
                            <option value="sedang" <?= old('urgensi', $nota['urgensi']) == 'sedang' ? 'selected' : '' ?>>Sedang</option>
                            <option value="tinggi" <?= old('urgensi', $nota['urgensi']) == 'tinggi' ? 'selected' : '' ?>>Tinggi</option>
                            <option value="sangat_tinggi" <?= old('urgensi', $nota['urgensi']) == 'sangat_tinggi' ? 'selected' : '' ?>>Sangat Tinggi</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft" <?= old('status', $nota['status']) == 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="terkirim" <?= old('status', $nota['status']) == 'terkirim' ? 'selected' : '' ?>>Terkirim</option>
                            <option value="diterima" <?= old('status', $nota['status']) == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                            <option value="diproses" <?= old('status', $nota['status']) == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= old('status', $nota['status']) == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="file_path" class="form-label">File Dokumen (PDF, DOC, DOCX)</label>
                <?php if ($nota['file_path']): ?>
                    <div class="alert alert-info mb-2">
                        <i class="fas fa-file"></i> File saat ini: <strong><?= basename($nota['file_path']) ?></strong>
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" id="file_path" name="file_path" accept=".pdf,.doc,.docx">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti file</small>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Dibuat pada</label>
                        <div class="form-control-plaintext">
                            <i class="fas fa-calendar"></i> <?= format_date_id($nota['created_at']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Diperbarui pada</label>
                        <div class="form-control-plaintext">
                            <i class="fas fa-calendar"></i> <?= format_date_id($nota['updated_at']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Perbarui
                </button>
                <a href="/nota-dinas/<?= $nota['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
