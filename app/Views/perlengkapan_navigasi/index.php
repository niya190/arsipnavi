<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h1><i class="fas fa-compass"></i> Perlengkapan Navigasi</h1>
        </div>
        <div class="col-auto">
            <a href="/perlengkapan-navigasi/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Perlengkapan
            </a>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, nomor seri..." value="<?= $search ?>">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">-- Tipe --</option>
                    <option value="gps" <?= $type_filter == 'gps' ? 'selected' : '' ?>>GPS</option>
                    <option value="kompas" <?= $type_filter == 'kompas' ? 'selected' : '' ?>>Kompas</option>
                    <option value="peta" <?= $type_filter == 'peta' ? 'selected' : '' ?>>Peta</option>
                    <option value="alat_ukur" <?= $type_filter == 'alat_ukur' ? 'selected' : '' ?>>Alat Ukur</option>
                    <option value="radar" <?= $type_filter == 'radar' ? 'selected' : '' ?>>Radar</option>
                    <option value="sonar" <?= $type_filter == 'sonar' ? 'selected' : '' ?>>Sonar</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="kondisi" class="form-select">
                    <option value="">-- Kondisi --</option>
                    <option value="baik" <?= $kondisi_filter == 'baik' ? 'selected' : '' ?>>Baik</option>
                    <option value="cukup" <?= $kondisi_filter == 'cukup' ? 'selected' : '' ?>>Cukup</option>
                    <option value="rusak_ringan" <?= $kondisi_filter == 'rusak_ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                    <option value="rusak_berat" <?= $kondisi_filter == 'rusak_berat' ? 'selected' : '' ?>>Rusak Berat</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Status --</option>
                    <option value="aktif" <?= $status_filter == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="tidak_aktif" <?= $status_filter == 'tidak_aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                    <option value="perbaikan" <?= $status_filter == 'perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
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
                <th width="15%">Nama Perlengkapan</th>
                <th width="10%">Kode Barang</th>
                <th width="10%">Tipe</th>
                <th width="10%">Kondisi</th>
                <th width="10%">Total/Tersedia</th>
                <th width="10%">Status</th>
                <th width="25%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($perlengkapan)): ?>
                <?php foreach ($perlengkapan as $item): ?>
                    <tr>
                        <td><strong><?= $item['nama_perlengkapan'] ?></strong></td>
                        <td><?= $item['kode_barang'] ?></td>
                        <td>
                            <span class="badge bg-info">
                                <?= ucfirst(str_replace('_', ' ', $item['tipe_navigasi'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $kondisiColor = [
                                'baik' => 'success',
                                'cukup' => 'info',
                                'rusak_ringan' => 'warning',
                                'rusak_berat' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?= $kondisiColor[$item['kondisi']] ?? 'secondary' ?>">
                                <?= ucfirst(str_replace('_', ' ', $item['kondisi'])) ?>
                            </span>
                        </td>
                        <td>
                            <strong><?= $item['jumlah_total'] ?></strong> / <?= $item['jumlah_tersedia'] ?>
                        </td>
                        <td>
                            <?php
                            $statusColor = [
                                'aktif' => 'success',
                                'tidak_aktif' => 'secondary',
                                'perbaikan' => 'warning'
                            ];
                            ?>
                            <span class="badge bg-<?= $statusColor[$item['status']] ?? 'secondary' ?>">
                                <?= ucfirst(str_replace('_', ' ', $item['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="/perlengkapan-navigasi/<?= $item['id'] ?>" class="btn btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/perlengkapan-navigasi/<?= $item['id'] ?>/edit" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/perlengkapan-navigasi/<?= $item['id'] ?>/delete" class="btn btn-danger" 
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
                        <i class="fas fa-inbox"></i> Tidak ada perlengkapan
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
