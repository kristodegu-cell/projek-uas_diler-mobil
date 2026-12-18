<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $adminOwner = in_array((string) session()->get('role'), ['admin', 'owner'], true); ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-tools"></i> Daftar Servis &amp; Booking</h5>
        <a href="<?= base_url('servis/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Daftarkan Servis</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr><th>#</th><th>Kode</th><th>Pelanggan</th><th>Mobil</th><th>Mekanik</th><th class="text-end">Total</th><th>Status</th><th>Bayar</th><th width="210">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($servis)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data servis.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($servis as $i => $s): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><span class="badge bg-dark"><?= esc($s['kode_servis']) ?></span></td>
                            <td><?= esc($s['nama_pelanggan']) ?></td>
                            <td><?= esc($s['model_mobil']) ?> <small class="text-muted">(<?= esc($s['plat_nomor']) ?>)</small></td>
                            <td><?= esc($s['nama_mekanik']) ?></td>
                            <td class="text-end"><?= rupiah($s['total_biaya']) ?></td>
                            <td><span class="badge <?= $s['status'] === 'selesai' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc(ucfirst($s['status'])) ?></span></td>
                            <td><span class="badge <?= $s['status_bayar'] === 'lunas' ? 'bg-success' : 'bg-light text-dark border' ?>"><?= $s['status_bayar'] === 'lunas' ? 'Lunas' : 'Belum' ?></span></td>
                            <td>
                                <a href="<?= base_url('servis/detail/' . $s['id']) ?>" class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                <?php if ($s['status_bayar'] !== 'lunas'): ?>
                                    <a href="<?= base_url('servis/edit/' . $s['id']) ?>" class="btn btn-warning btn-sm text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <?php if ($adminOwner): ?>
                                        <?= tombol_hapus(base_url('servis/delete/' . $s['id']), 'Batalkan servis ini? Stok sparepart akan dikembalikan.') ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="<?= base_url('servis/cetak/' . $s['id']) ?>" class="btn btn-outline-secondary btn-sm" target="_blank" title="Cetak nota"><i class="bi bi-printer"></i></a>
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
