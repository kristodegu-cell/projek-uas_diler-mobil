<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Edit Servis <?= esc($servis['kode_servis']) ?></h5></div>
    <div class="card-body">
        <p class="text-muted mb-3"><?= esc($servis['nama_pelanggan']) ?> · <?= esc($servis['model_mobil']) ?> (<?= esc($servis['plat_nomor']) ?>) · Mekanik <?= esc($servis['nama_mekanik']) ?></p>
        <form action="<?= base_url('servis/update/' . $servis['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Servis</label>
                    <select name="jenis" class="form-select" required>
                        <?php foreach (['berkala' => 'Servis Berkala', 'ringan' => 'Servis Ringan', 'berat' => 'Servis Berat'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= (string) old('jenis', $servis['jenis']) === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['proses' => 'Proses', 'selesai' => 'Selesai'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= (string) old('status', $servis['status']) === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" class="form-control" rows="3" required><?= esc((string) old('keluhan', $servis['keluhan'])) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Biaya Jasa Servis (Rp)</label>
                <input type="number" name="biaya_jasa" class="form-control" min="0" step="1" value="<?= esc((string) (int) old('biaya_jasa', $servis['biaya_jasa']), 'attr') ?>">
                <div class="form-text">Total sparepart saat ini: <?= rupiah($servis['total_sparepart']) ?> (tidak diubah di sini).</div>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Perubahan</button>
            <a href="<?= base_url('servis') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
