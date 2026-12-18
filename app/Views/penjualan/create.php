<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$oldMetode = (string) old('metode', null, false) ?: 'tunai';
$oldTenor  = (string) old('tenor', null, false) ?: '24';
?>
<div class="card shadow-sm col-md-9">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Transaksi Penjualan Baru</h5></div>
    <div class="card-body">
        <?php if (empty($mobil)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Tidak ada mobil dengan stok tersedia.</div>
        <?php endif; ?>
        <form action="<?= base_url('penjualan/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= (string) old('pelanggan_id', null, false) === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?> - <?= esc($p['telepon']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobil (Stok Tersedia)</label>
                    <select name="mobil_id" id="mobil_id" class="form-select" required>
                        <option value="">-- Pilih Mobil --</option>
                        <?php foreach ($mobil as $m): ?>
                            <option value="<?= $m['id'] ?>" data-harga="<?= (float) $m['harga'] ?>" <?= (string) old('mobil_id', null, false) === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['model']) ?> · <?= esc($m['warna']) ?> - <?= rupiah($m['harga']) ?> (stok <?= (int) $m['stok'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Metode Pembayaran</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="metode" id="m_tunai" value="tunai" <?= $oldMetode === 'tunai' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="m_tunai">Tunai</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="metode" id="m_kredit" value="kredit" <?= $oldMetode === 'kredit' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="m_kredit">Kredit</label>
                </div>
            </div>

            <div id="blok-kredit" class="border rounded p-3 mb-3 bg-light" style="display:none">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Uang Muka / DP (Rp)</label>
                        <input type="number" name="uang_muka" id="uang_muka" class="form-control" min="0" step="1" value="<?= esc((string) old('uang_muka'), 'attr') ?>">
                        <div class="form-text">Minimal <?= (int) ($dpMin * 100) ?>% dari harga mobil.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tenor (bulan)</label>
                        <select name="tenor" id="tenor" class="form-select">
                            <?php foreach ($tenor as $t): ?>
                                <option value="<?= $t ?>" <?= $oldTenor === (string) $t ? 'selected' : '' ?>><?= $t ?> bulan</option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Bunga flat <?= rtrim(rtrim(number_format($bunga, 2, ',', '.'), '0'), ',') ?>% per tahun.</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6"><small class="text-muted">Cicilan per bulan</small><div class="fw-bold fs-5" id="out_cicilan">Rp 0</div></div>
                    <div class="col-md-6"><small class="text-muted">Total yang dibayar (DP + cicilan)</small><div class="fw-bold fs-5" id="out_total_kredit">Rp 0</div></div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Mobil</label>
                <input type="text" id="harga_tampil" class="form-control bg-light fw-bold text-danger" readonly value="Rp 0">
            </div>

            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Penjualan</button>
            <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const BUNGA = <?= json_encode((float) $bunga) ?>;
const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

function hitung() {
    const opt = document.getElementById('mobil_id').selectedOptions[0];
    const harga = opt ? parseFloat(opt.dataset.harga) || 0 : 0;
    document.getElementById('harga_tampil').value = fmt(harga);

    const kredit = document.getElementById('m_kredit').checked;
    document.getElementById('blok-kredit').style.display = kredit ? '' : 'none';
    if (!kredit) return;

    const dp = parseFloat(document.getElementById('uang_muka').value) || 0;
    const tenor = parseInt(document.getElementById('tenor').value, 10) || 0;
    const pokok = Math.max(0, harga - dp);
    const bunga = pokok * BUNGA / 100 * (tenor / 12);
    const cicilan = tenor > 0 ? Math.ceil(((pokok + bunga) / tenor) / 1000) * 1000 : 0;
    document.getElementById('out_cicilan').textContent = fmt(cicilan);
    document.getElementById('out_total_kredit').textContent = fmt(dp + cicilan * tenor);
}
['mobil_id', 'uang_muka', 'tenor', 'm_tunai', 'm_kredit'].forEach(function (id) {
    const el = document.getElementById(id);
    el.addEventListener('input', hitung);
    el.addEventListener('change', hitung);
});
hitung();
</script>
<?= $this->endSection() ?>
