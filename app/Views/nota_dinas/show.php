<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h1><i class="fas fa-file-alt"></i> Detail Nota Dinas</h1>
        </div>
        <div class="col-auto">
            <div class="btn-group" role="group">
                <a href="/nota-dinas/<?= $nota['id'] ?>/edit" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="/nota-dinas/<?= $nota['id'] ?>/delete" class="btn btn-danger" 
                   onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="fas fa-trash"></i> Hapus
                </a>
                <a href="/nota-dinas" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-info">
                <h5 class="mb-0">Informasi Nota Dinas</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Nomor Nota</label>
                        <p class="lead"><strong><?= $nota['nomor_nota'] ?></strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Tanggal Nota</label>
                        <p class="lead"><strong><?= format_date_id($nota['tanggal_nota']) ?></strong></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Pengirim</label>
                        <p><strong><?= $nota['pengirim'] ?></strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Tujuan</label>
                        <p><strong><?= $nota['tujuan'] ?></strong></p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Perihal</label>
                    <p><strong><?= $nota['perihal'] ?></strong></p>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Isi Nota</label>
                    <div class="border rounded p-3 bg-light">
                        <p><?= nl2br($nota['isi_nota']) ?></p>
                    </div>
                </div>

                <?php if ($nota['file_path']): ?>
                    <div class="mb-3">
                        <label class="text-muted small">File Pendukung</label>
                        <div class="alert alert-info">
                            <i class="fas fa-file"></i> 
                            <strong><?= basename($nota['file_path']) ?></strong>
                            <a href="/<?= $nota['file_path'] ?>" class="btn btn-sm btn-info float-end" target="_blank">
                                <i class="fas fa-download"></i> Unduh
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Status Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary">
                <h5 class="mb-0">Status & Metadata</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        <?php
                        $statusColors = [
                            'draft' => 'secondary',
                            'terkirim' => 'info',
                            'diterima' => 'primary',
                            'diproses' => 'warning',
                            'selesai' => 'success'
                        ];
                        $color = $statusColors[$nota['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $color ?> p-2 d-block text-center">
                            <?= ucfirst($nota['status']) ?>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Urgensi</label>
                    <div>
                        <?php
                        $urgensiColors = [
                            'rendah' => 'success',
                            'sedang' => 'info',
                            'tinggi' => 'warning',
                            'sangat_tinggi' => 'danger'
                        ];
                        $color = $urgensiColors[$nota['urgensi']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $color ?> p-2 d-block text-center">
                            <?= ucfirst(str_replace('_', ' ', $nota['urgensi'])) ?>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Kategori</label>
                    <p><strong><?= ucfirst($nota['kategori']) ?></strong></p>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="text-muted small">Dibuat Pada</label>
                    <p>
                        <i class="fas fa-calendar"></i> 
                        <strong><?= format_date_id($nota['created_at']) ?></strong>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Diperbarui Pada</label>
                    <p>
                        <i class="fas fa-calendar"></i> 
                        <strong><?= format_date_id($nota['updated_at']) ?></strong>
                    </p>
                </div>

                <hr>

                <!-- Change Status -->
                <div class="mb-3">
                    <label class="text-muted small">Ubah Status</label>
                    <form method="post" action="/nota-dinas/<?= $nota['id'] ?>/update-status" id="statusForm">
                        <?= csrf_field() ?>
                        <div class="input-group input-group-sm">
                            <select name="status" class="form-select">
                                <option value="">-- Pilih Status --</option>
                                <option value="draft">Draft</option>
                                <option value="terkirim">Terkirim</option>
                                <option value="diterima">Diterima</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                            <button class="btn btn-info btn-sm" type="submit">
                                <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
