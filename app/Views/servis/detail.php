<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i>Detail Servis <?= esc($servis['kode_servis']) ?></h5>
        <a href="<?= base_url('servis') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-semibold"><?= esc($servis['nama_pelanggan']) ?> <small class="text-muted"><?= esc($servis['telepon_pelanggan']) ?></small></div>
                    <small class="text-muted">Mobil</small>
                    <div><?= esc($servis['model_mobil']) ?> · <?= esc($servis['plat_nomor']) ?> · <?= esc(ucfirst($servis['jenis'])) ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Mekanik</small>
                    <div class="fw-semibold"><?= esc($servis['nama_mekanik']) ?></div>
                    <small class="text-muted">Status</small>
                    <div>
                        <span class="badge <?= $servis['status'] === 'selesai' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc(ucfirst($servis['status'])) ?></span>
                        <span class="badge <?= $servis['status_bayar'] === 'lunas' ? 'bg-success' : 'bg-light text-dark border' ?>"><?= $servis['status_bayar'] === 'lunas' ? 'Lunas' : 'Belum dibayar' ?></span>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="border rounded p-3">
                    <small class="text-muted">Keluhan</small>
                    <div><?= nl2br(esc((string) $servis['keluhan'])) ?></div>
                </div>
            </div>
        </div>

        <h6 class="fw-bold">Sparepart yang Dipakai</h6>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark"><tr><th>Kode</th><th>Nama</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada sparepart pada servis ini.</td></tr>
                <?php else: foreach ($details as $item): ?>
                    <tr>
                        <td><?= esc($item['kode_sparepart']) ?></td>
                        <td><?= esc($item['nama_sparepart']) ?></td>
                        <td><?= (int) $item['jumlah'] ?> <?= esc($item['satuan']) ?></td>
                        <td><?= rupiah($item['harga_satuan']) ?></td>
                        <td><?= rupiah($item['subtotal']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-end">Total sparepart</th><th><?= rupiah($servis['total_sparepart']) ?></th></tr>
                    <tr><th colspan="4" class="text-end">Biaya jasa</th><th><?= rupiah($servis['biaya_jasa']) ?></th></tr>
                    <tr class="table-danger"><th colspan="4" class="text-end">Total biaya</th><th><?= rupiah($servis['total_biaya']) ?></th></tr>
                </tfoot>
            </table>
        </div>

        <?php if ($servis['status_bayar'] === 'lunas'): ?>
            <p class="mb-2">Dibayar <?= esc(strtoupper((string) $servis['metode_bayar'])) ?> sebesar <strong><?= rupiah($servis['jumlah_bayar']) ?></strong>, kembalian <?= rupiah($servis['kembalian']) ?>.</p>
            <a href="<?= base_url('servis/cetak/' . $servis['id']) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-printer"></i> Cetak Nota</a>
        <?php elseif ($servis['status'] === 'selesai'): ?>
            <hr>
            <h6 class="fw-bold">Pembayaran Servis</h6>
            <form action="<?= base_url('servis/bayar/' . $servis['id']) ?>" method="post" class="row g-2 align-items-end">
                <?= csrf_field() ?>
                <div class="col-md-4">
                    <label class="form-label">Metode</label>
                    <select name="metode_bayar" class="form-select" required>
                        <option value="cash">Cash</option>
                        <option value="qris">QRIS</option>
                        <option value="debit">Debit</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jumlah Bayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control" min="0" step="1" value="<?= (int) $servis['total_biaya'] ?>" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success"><i class="bi bi-wallet2"></i> Proses Pembayaran</button>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-info mb-0"><i class="bi bi-info-circle me-1"></i> Servis masih berjalan. Ubah status menjadi selesai untuk dapat memproses pembayaran.</div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
