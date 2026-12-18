<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
// Nilai lama (jika validasi gagal) agar baris sparepart tidak hilang
$oldSp       = (array) (old('sparepart_id', null, false) ?? ['']);
$oldJumlah   = (array) (old('jumlah', null, false) ?? [1]);
$oldPelanggan = (string) old('pelanggan_id', null, false);
$oldMekanik  = (string) old('mekanik_id', null, false);
$oldJenis    = (string) old('jenis', null, false) ?: 'berkala';
?>
<div class="card shadow-sm col-md-10">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Daftarkan Servis Baru</h5></div>
    <div class="card-body">
        <?php if (empty($pelanggan)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada data pelanggan. Tambahkan pelanggan terlebih dahulu.</div>
        <?php endif; ?>
        <?php if (empty($mekanik)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Semua mekanik sedang menangani mobil. Servis baru dapat dibuat setelah ada mekanik yang tersedia.</div>
        <?php endif; ?>
        <form action="<?= base_url('servis/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $oldPelanggan === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?> - <?= esc($p['telepon']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mekanik (Status Tersedia)</label>
                    <select name="mekanik_id" class="form-select" required>
                        <option value="">-- Pilih Mekanik --</option>
                        <?php foreach ($mekanik as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= $oldMekanik === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['nama']) ?> (<?= esc($m['spesialisasi']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control" maxlength="15" placeholder="PA 1234 AB" value="<?= esc((string) old('plat_nomor'), 'attr') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Model Mobil</label>
                    <input type="text" name="model_mobil" class="form-control" maxlength="60" placeholder="Toyota Avanza 1.3 G" value="<?= esc((string) old('model_mobil'), 'attr') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jenis Servis</label>
                    <select name="jenis" class="form-select" required>
                        <?php foreach (['berkala' => 'Servis Berkala', 'ringan' => 'Servis Ringan', 'berat' => 'Servis Berat'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= $oldJenis === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" class="form-control" rows="2" placeholder="Mis. rem kurang pakem, tarikan berat" required><?= esc((string) old('keluhan')) ?></textarea>
            </div>

            <hr>
            <h6 class="fw-bold">Sparepart yang Dipakai <small class="text-muted fw-normal">(opsional, stok otomatis berkurang)</small></h6>
            <?php if (empty($sparepart)): ?>
                <div class="alert alert-info py-2"><i class="bi bi-info-circle me-1"></i> Tidak ada sparepart dengan stok tersedia.</div>
            <?php endif; ?>
            <div id="part-container">
                <?php foreach ($oldSp as $i => $oldId): ?>
                    <div class="row mb-2 part-row">
                        <div class="col-md-7">
                            <select name="sparepart_id[]" class="form-select part-select">
                                <option value="" data-harga="0" data-stok="0">-- Pilih Sparepart --</option>
                                <?php foreach ($sparepart as $o): ?>
                                    <option value="<?= $o['id'] ?>" data-harga="<?= (float) $o['harga_jual'] ?>" data-stok="<?= (int) $o['stok'] ?>" <?= (string) $oldId === (string) $o['id'] ? 'selected' : '' ?>><?= esc($o['nama_sparepart']) ?> - <?= rupiah($o['harga_jual']) ?> (stok <?= (int) $o['stok'] ?> <?= esc($o['satuan']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="jumlah[]" class="form-control jumlah-input" placeholder="Jumlah" min="1" max="9999" value="<?= esc((string) ($oldJumlah[$i] ?? 1)) ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-part" title="Hapus baris"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" id="add-part" class="btn btn-outline-secondary btn-sm mb-3">+ Tambah Sparepart Lain</button>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Biaya Jasa Servis (Rp)</label>
                    <input type="number" name="biaya_jasa" id="biaya_jasa" class="form-control" min="0" step="1" value="<?= esc((string) (old('biaya_jasa') ?? '0'), 'attr') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estimasi Total</label>
                    <input type="text" id="estimasi_total" class="form-control bg-light fw-bold text-danger" readonly value="Rp 0">
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan &amp; Mulai Servis</button>
            <a href="<?= base_url('servis') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const container = document.getElementById('part-container');

// Batasi jumlah sesuai stok sparepart yang dipilih
function aturBatas(row) {
    const opt = row.querySelector('.part-select').selectedOptions[0];
    const stok = opt ? parseInt(opt.dataset.stok, 10) || 0 : 0;
    const input = row.querySelector('.jumlah-input');
    if (stok > 0) {
        input.max = stok;
        if ((parseInt(input.value, 10) || 0) > stok) input.value = stok;
    } else {
        input.max = 9999;
    }
}

function hitungTotal() {
    let total = parseFloat(document.getElementById('biaya_jasa').value) || 0;
    container.querySelectorAll('.part-row').forEach(function (row) {
        const opt = row.querySelector('.part-select').selectedOptions[0];
        const harga = opt ? parseFloat(opt.dataset.harga) || 0 : 0;
        const qty = parseInt(row.querySelector('.jumlah-input').value, 10) || 0;
        total += harga * qty;
    });
    document.getElementById('estimasi_total').value = 'Rp ' + total.toLocaleString('id-ID');
}

document.getElementById('add-part').addEventListener('click', function () {
    const newRow = container.querySelector('.part-row').cloneNode(true);
    newRow.querySelector('.part-select').value = '';
    newRow.querySelector('.jumlah-input').value = 1;
    container.appendChild(newRow);
    aturBatas(newRow);
    hitungTotal();
});

container.addEventListener('click', function (e) {
    const tombol = e.target.closest('.remove-part');
    if (!tombol) return;
    if (container.querySelectorAll('.part-row').length > 1) {
        tombol.closest('.part-row').remove();
        hitungTotal();
    }
});

container.addEventListener('change', function (e) {
    const row = e.target.closest('.part-row');
    if (row && e.target.classList.contains('part-select')) aturBatas(row);
    hitungTotal();
});
container.addEventListener('input', function (e) {
    const row = e.target.closest('.part-row');
    if (row && e.target.classList.contains('jumlah-input')) aturBatas(row);
    hitungTotal();
});
document.getElementById('biaya_jasa').addEventListener('input', hitungTotal);

container.querySelectorAll('.part-row').forEach(aturBatas);
hitungTotal();
</script>
<?= $this->endSection() ?>
