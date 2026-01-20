<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h1><i class="fas fa-archive"></i> Arsip Dokumentasi</h1>
        </div>
        <div class="col-auto">
            <a href="/arsip/create" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload Dokumen
            </a>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, deskripsi, tag..." value="<?= $search ?>">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">-- Tipe Dokumen --</option>
                    <option value="nota_dinas" <?= $type_filter == 'nota_dinas' ? 'selected' : '' ?>>Nota Dinas</option>
                    <option value="laporan" <?= $type_filter == 'laporan' ? 'selected' : '' ?>>Laporan</option>
                    <option value="manual" <?= $type_filter == 'manual' ? 'selected' : '' ?>>Manual</option>
                    <option value="panduan" <?= $type_filter == 'panduan' ? 'selected' : '' ?>>Panduan</option>
                    <option value="memo" <?= $type_filter == 'memo' ? 'selected' : '' ?>>Memo</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="kategori" class="form-select">
                    <option value="">-- Kategori --</option>
                    <option value="teknis" <?= $kategori_filter == 'teknis' ? 'selected' : '' ?>>Teknis</option>
                    <option value="administrasi" <?= $kategori_filter == 'administrasi' ? 'selected' : '' ?>>Administrasi</option>
                    <option value="operasional" <?= $kategori_filter == 'operasional' ? 'selected' : '' ?>>Operasional</option>
                    <option value="lainnya" <?= $kategori_filter == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control" placeholder="Tahun" value="<?= $tahun_filter ?>" min="1900" max="2100">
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
                <th width="20%">Nama File</th>
                <th width="12%">Tipe</th>
                <th width="12%">Kategori</th>
                <th width="10%">Tahun</th>
                <th width="10%">Format</th>
                <th width="12%">Status</th>
                <th width="14%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($arsip)): ?>
                <?php foreach ($arsip as $dokumen): ?>
                    <tr>
                        <td>
                            <strong><?= substr($dokumen['nama_file'], 0, 25) ?></strong>
                            <br><small class="text-muted"><?= date('d/m/Y', strtotime($dokumen['tanggal_dokumen'])) ?></small>
                        </td>
                        <td><?= ucfirst(str_replace('_', ' ', $dokumen['tipe_dokumen'])) ?></td>
                        <td><?= ucfirst($dokumen['kategori']) ?></td>
                        <td><?= $dokumen['tahun_dokumen'] ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= strtoupper($dokumen['format_file']) ?></span>
                        </td>
                        <td>
                            <?php
                            $statusColor = [
                                'aktif' => 'success',
                                'arsip' => 'info',
                                'revisi' => 'warning'
                            ];
                            ?>
                            <span class="badge bg-<?= $statusColor[$dokumen['status']] ?? 'secondary' ?>">
                                <?= ucfirst($dokumen['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="/arsip/<?= $dokumen['id'] ?>" class="btn btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/arsip/<?= $dokumen['id'] ?>/download" class="btn btn-success" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="/arsip/<?= $dokumen['id'] ?>/edit" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/arsip/<?= $dokumen['id'] ?>/delete" class="btn btn-danger" 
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
                        <i class="fas fa-inbox"></i> Tidak ada dokumen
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
