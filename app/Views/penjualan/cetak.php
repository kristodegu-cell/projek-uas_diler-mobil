<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Faktur Penjualan - <?= esc($p['no_faktur']) ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 320px; margin: auto; font-size: 12px; }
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
        <a href="<?= base_url('penjualan') ?>">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">MUTIARA AUTO</h3>
        <p style="margin: 2px 0;">Dealer Mobil</p>
        <p style="margin: 2px 0;">Jl. Contoh No. 1, Jayapura</p>
    </div>

    <div class="line"></div>
    <p>Faktur: <?= esc($p['no_faktur']) ?><br>
        Tanggal: <?= esc(date('d-m-Y H:i', strtotime($p['created_at']))) ?><br>
        Pelanggan: <?= esc($p['nama_pelanggan']) ?><br>
        Sales: <?= esc((string) ($p['nama_sales'] ?? '-')) ?></p>
    <div class="line"></div>

    <table>
        <tr><td colspan="2"><?= esc($p['model_mobil']) ?> (<?= esc($p['warna']) ?>)</td></tr>
        <tr><td>Harga</td><td class="text-right"><?= rupiah($p['harga']) ?></td></tr>
        <?php if ($p['metode'] === 'kredit'): ?>
            <tr><td>Uang muka</td><td class="text-right"><?= rupiah($p['uang_muka']) ?></td></tr>
            <tr><td>Tenor</td><td class="text-right"><?= (int) $p['tenor'] ?> bulan</td></tr>
            <tr><td>Cicilan/bulan</td><td class="text-right"><?= rupiah($p['cicilan']) ?></td></tr>
        <?php endif; ?>
    </table>
    <div class="line"></div>
    <table>
        <tr><td>Metode</td><td class="text-right"><?= esc(strtoupper($p['metode'])) ?></td></tr>
        <tr><td>Total dibayar</td><td class="text-right"><?= rupiah($p['total_bayar']) ?></td></tr>
    </table>
    <div class="line"></div>

    <p class="text-center">-- Terima Kasih --<br>Selamat berkendara dengan aman</p>
</body>

</html>
