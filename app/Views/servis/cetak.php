<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota Servis - <?= esc($servis['kode_servis']) ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: auto; font-size: 12px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Cetak</button>
        <a href="<?= base_url('servis') ?>">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">MUTIARA AUTO</h3>
        <p style="margin: 2px 0;">Dealer Mobil - Bengkel</p>
        <p style="margin: 2px 0;">Jl. Contoh No. 1, Jayapura</p>
    </div>

    <div class="line"></div>
    <p>Kode: <?= esc($servis['kode_servis']) ?><br>
        Tanggal: <?= esc(date('d-m-Y H:i', strtotime((string) $servis['dibayar_pada']))) ?><br>
        Pelanggan: <?= esc($servis['nama_pelanggan']) ?><br>
        Mobil: <?= esc($servis['model_mobil']) ?> (<?= esc($servis['plat_nomor']) ?>)<br>
        Mekanik: <?= esc($servis['nama_mekanik']) ?><br>
        Kasir: <?= esc($kasir) ?></p>
    <div class="line"></div>

    <table>
        <?php foreach ($details as $item): ?>
            <tr><td colspan="3"><?= esc($item['nama_sparepart']) ?></td></tr>
            <tr>
                <td><?= (int) $item['jumlah'] ?> x <?= rupiah($item['harga_satuan'], false) ?></td>
                <td></td>
                <td class="text-right"><?= rupiah($item['subtotal'], false) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ((float) $servis['biaya_jasa'] > 0): ?>
            <tr><td colspan="2">Jasa Servis</td><td class="text-right"><?= rupiah($servis['biaya_jasa'], false) ?></td></tr>
        <?php endif; ?>
    </table>

    <div class="line"></div>
    <table>
        <tr><td>Total Tagihan</td><td class="text-right"><?= rupiah($servis['total_biaya']) ?></td></tr>
        <tr><td>Bayar (<?= esc(strtoupper((string) $servis['metode_bayar'])) ?>)</td><td class="text-right"><?= rupiah($servis['jumlah_bayar']) ?></td></tr>
        <tr><td>Kembali</td><td class="text-right"><?= rupiah($servis['kembalian']) ?></td></tr>
    </table>
    <div class="line"></div>

    <p class="text-center">-- Terima Kasih --<br>Selamat berkendara dengan aman</p>
</body>

</html>
