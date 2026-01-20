<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h1><i class="fas fa-file-alt"></i> Nota Dinas</h1>
        </div>
        <div class="col-auto">
            <a href="/nota-dinas/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nota Baru
            </a>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nomor, perihal, pengirim..." value="<?= $search ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="draft" <?= $status_filter == 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="terkirim" <?= $status_filter == 'terkirim' ? 'selected' : '' ?>>Terkirim</option>
                    <option value="diterima" <?= $status_filter == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                    <option value="diproses" <?= $status_filter == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="selesai" <?= $status_filter == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="urgensi" class="form-select">
                    <option value="">-- Semua Urgensi --</option>
                    <option value="rendah" <?= $urgensi_filter == 'rendah' ? 'selected' : '' ?>>Rendah</option>
                    <option value="sedang" <?= $urgensi_filter == 'sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="tinggi" <?= $urgensi_filter == 'tinggi' ? 'selected' : '' ?>>Tinggi</option>
                    <option value="sangat_tinggi" <?= $urgensi_filter == 'sangat_tinggi' ? 'selected' : '' ?>>Sangat Tinggi</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-info w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th width="15%">Nomor Nota</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Perihal</th>
                <th width="15%">Pengirim</th>
                <th width="10%">Urgensi</th>
                <th width="10%">Status</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($nota_dinas)): ?>
                <?php foreach ($nota_dinas as $nota): ?>
                    <tr>
                        <td><strong><?= $nota['nomor_nota'] ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($nota['tanggal_nota'])) ?></td>
                        <td><?= substr($nota['perihal'], 0, 30) ?>...</td>
                        <td><?= $nota['pengirim'] ?></td>
                        <td>
                            <?php
                            $urgensiColor = [
                                'rendah' => 'success',
                                'sedang' => 'info',
                                'tinggi' => 'warning',
                                'sangat_tinggi' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?= $urgensiColor[$nota['urgensi']] ?? 'secondary' ?>">
                                <?= ucfirst(str_replace('_', ' ', $nota['urgensi'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $statusColor = [
                                'draft' => 'secondary',
                                'terkirim' => 'info',
                                'diterima' => 'primary',
                                'diproses' => 'warning',
                                'selesai' => 'success'
                            ];
                            ?>
                            <span class="badge bg-<?= $statusColor[$nota['status']] ?? 'secondary' ?>">
                                <?= ucfirst($nota['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="/nota-dinas/<?= $nota['id'] ?>" class="btn btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/nota-dinas/<?= $nota['id'] ?>/edit" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/nota-dinas/<?= $nota['id'] ?>/delete" class="btn btn-danger" 
                                   onclick="return confirm('Yakin ingin menghapus?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-inbox"></i> Tidak ada nota dinas
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($pager): ?>
    <div class="mt-4">
        <?= $pager->links() ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
