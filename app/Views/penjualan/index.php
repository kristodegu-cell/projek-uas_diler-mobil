<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $adminOwner = in_array((string) session()->get('role'), ['admin', 'owner'], true); ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-cash-coin"></i> Daftar Penjualan Mobil</h5>
        <a href="<?= base_url('penjualan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Penjualan Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr><th>#</th><th>Faktur</th><th>Pelanggan</th><th>Mobil</th><th>Metode</th><th class="text-end">Total</th><th>Tanggal</th><th width="170">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($penjualan)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada penjualan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($penjualan as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><span class="badge bg-dark"><?= esc($p['no_faktur']) ?></span></td>
                            <td><?= esc($p['nama_pelanggan']) ?></td>
                            <td><?= esc($p['model_mobil']) ?></td>
                            <td><span class="badge <?= $p['metode'] === 'kredit' ? 'bg-warning text-dark' : 'bg-success' ?>"><?= esc(ucfirst($p['metode'])) ?></span></td>
                            <td class="text-end"><?= rupiah($p['total_bayar']) ?></td>
                            <td><?= esc(date('d-m-Y H:i', strtotime($p['created_at']))) ?></td>
                            <td>
                                <a href="<?= base_url('penjualan/detail/' . $p['id']) ?>" class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="<?= base_url('penjualan/cetak/' . $p['id']) ?>" class="btn btn-outline-secondary btn-sm" target="_blank" title="Cetak faktur"><i class="bi bi-printer"></i></a>
                                <?php if ($adminOwner): ?>
                                    <?= tombol_hapus(base_url('penjualan/delete/' . $p['id']), 'Batalkan penjualan ini? Stok mobil akan dikembalikan.') ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
