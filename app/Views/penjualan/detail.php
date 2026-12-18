<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i>Detail Penjualan <?= esc($p['no_faktur']) ?></h5>
        <a href="<?= base_url('penjualan') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-semibold"><?= esc($p['nama_pelanggan']) ?></div>
                    <small class="text-muted">Telepon</small>
                    <div><?= esc($p['telepon_pelanggan']) ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Mobil</small>
                    <div class="fw-semibold"><?= esc($p['model_mobil']) ?> · <?= esc($p['warna']) ?></div>
                    <small class="text-muted">Kode / Sales</small>
                    <div><?= esc($p['kode_mobil']) ?> · <?= esc((string) ($p['nama_sales'] ?? '-')) ?></div>
                </div>
            </div>
        </div>
        <table class="table table-bordered">
            <tr><th width="35%">Metode</th><td><span class="badge <?= $p['metode'] === 'kredit' ? 'bg-warning text-dark' : 'bg-success' ?>"><?= esc(ucfirst($p['metode'])) ?></span> <span class="badge bg-secondary"><?= esc(ucfirst($p['status'])) ?></span></td></tr>
            <tr><th>Harga mobil</th><td><?= rupiah($p['harga']) ?></td></tr>
            <?php if ($p['metode'] === 'kredit'): ?>
                <tr><th>Uang muka</th><td><?= rupiah($p['uang_muka']) ?></td></tr>
                <tr><th>Tenor</th><td><?= (int) $p['tenor'] ?> bulan (bunga flat <?= esc(rtrim(rtrim(number_format((float) $p['bunga_persen'], 2, ',', '.'), '0'), ',')) ?>% per tahun)</td></tr>
                <tr><th>Cicilan per bulan</th><td><?= rupiah($p['cicilan']) ?></td></tr>
            <?php endif; ?>
            <tr class="table-danger"><th>Total dibayar</th><td class="fw-bold"><?= rupiah($p['total_bayar']) ?></td></tr>
            <tr><th>Tanggal</th><td><?= esc(date('d-m-Y H:i', strtotime($p['created_at']))) ?></td></tr>
        </table>
        <a href="<?= base_url('penjualan/cetak/' . $p['id']) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-printer"></i> Cetak Faktur</a>
    </div>
</div>
<?= $this->endSection() ?>
