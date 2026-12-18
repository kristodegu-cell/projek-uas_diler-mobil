<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3 shadow-sm rounded-3">
            <h5>Unit Mobil Tersedia</h5>
            <h2 class="fw-bold mb-0"><?= $unit_tersedia ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3 shadow-sm rounded-3">
            <h5>Pelanggan</h5>
            <h2 class="fw-bold mb-0"><?= $total_pelanggan ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3 shadow-sm rounded-3">
            <h5>Servis Berjalan</h5>
            <h2 class="fw-bold mb-0"><?= $servis_proses ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white p-3 shadow-sm rounded-3">
            <h5>Sparepart Menipis</h5>
            <h2 class="fw-bold mb-0"><?= $stok_tipis ?></h2>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card border-danger shadow-sm p-3 rounded-3">
            <h5 class="text-danger"><i class="bi bi-cash-coin"></i> Penjualan Bulan Ini</h5>
            <h2 class="fw-bold mb-0"><?= rupiah($jual_bulan_total) ?></h2>
            <small class="text-muted"><?= $jual_bulan_jml ?> unit terjual bulan ini</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-primary shadow-sm p-3 rounded-3">
            <h5 class="text-primary"><i class="bi bi-tools"></i> Pendapatan Servis Hari Ini</h5>
            <h2 class="fw-bold mb-0"><?= rupiah($servis_hari) ?></h2>
            <small class="text-muted">Dari servis berstatus lunas</small>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-tools"></i> Servis Sedang Berjalan</h5>
                <a href="<?= base_url('servis') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Mobil</th><th>Mekanik</th><th>Masuk</th></tr></thead>
                        <tbody>
                            <?php if (empty($servis_aktif)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada servis yang sedang berjalan.</td></tr>
                            <?php else: foreach ($servis_aktif as $s): ?>
                                <tr>
                                    <td><a href="<?= base_url('servis/detail/' . $s['id']) ?>"><span class="badge bg-dark"><?= esc($s['kode_servis']) ?></span></a></td>
                                    <td><?= esc($s['model_mobil']) ?> <small class="text-muted">(<?= esc($s['plat_nomor']) ?> · <?= esc($s['nama_pelanggan']) ?>)</small></td>
                                    <td><?= esc($s['nama_mekanik']) ?></td>
                                    <td><?= esc(date('H:i', strtotime($s['created_at']))) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle text-danger"></i> Sparepart Menipis</h5>
                <?php if (in_array((string) session()->get('role'), ['admin', 'owner'], true)): ?>
                    <a href="<?= base_url('sparepart') ?>" class="btn btn-outline-primary btn-sm">Kelola Stok</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead><tr><th>Sparepart</th><th class="text-end">Sisa</th></tr></thead>
                        <tbody>
                            <?php if (empty($sparepart_tipis)): ?>
                                <tr><td colspan="2" class="text-center text-muted py-3">Semua stok aman.</td></tr>
                            <?php else: foreach ($sparepart_tipis as $o): ?>
                                <tr>
                                    <td><?= esc($o['nama_sparepart']) ?></td>
                                    <td class="text-end"><span class="badge <?= (int) $o['stok'] === 0 ? 'bg-danger' : 'bg-warning text-dark' ?>"><?= (int) $o['stok'] ?> <?= esc($o['satuan']) ?></span></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-cash-coin"></i> Penjualan Terbaru</h5>
        <a href="<?= base_url('penjualan') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead><tr><th>Faktur</th><th>Pelanggan</th><th>Mobil</th><th>Metode</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                    <?php if (empty($penjualan_baru)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada penjualan.</td></tr>
                    <?php else: foreach ($penjualan_baru as $p): ?>
                        <tr>
                            <td><a href="<?= base_url('penjualan/detail/' . $p['id']) ?>"><span class="badge bg-dark"><?= esc($p['no_faktur']) ?></span></a></td>
                            <td><?= esc($p['nama_pelanggan']) ?></td>
                            <td><?= esc($p['model_mobil']) ?></td>
                            <td><span class="badge <?= $p['metode'] === 'kredit' ? 'bg-warning text-dark' : 'bg-success' ?>"><?= esc(ucfirst($p['metode'])) ?></span></td>
                            <td class="text-end"><?= rupiah($p['total_bayar']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
