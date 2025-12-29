<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi #<?= $transaksi['id'] ?></title>
    <style>
        body { font-family: monospace; width: 300px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .item { display: flex; justify-content: space-between; }
        .total { border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px; font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h3>WISHY WASHY</h3>
        <p>Jl. Raya Merdeka No. 123</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="content">
        <p>No. Antrian: <strong><?= esc($transaksi['queue_no']) ?></strong></p>
        <p>Tanggal: <?= $transaksi['created_at'] ?></p>
        <p>Pelanggan: <?= esc($transaksi['nama_pelanggan']) ?></p>
        <p>Plat: <?= esc($transaksi['plat_nomor']) ?></p>
        <hr>
        <?php foreach($services as $service): ?>
            <div class="item">
                <span><?= esc($service['nama_layanan']) ?></span>
                <span>Rp <?= number_format($service['harga'], 0, ',', '.') ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="total item">
        <span>TOTAL</span>
        <span>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <p>Terima Kasih</p>
        <button class="no-print" onclick="window.print()">Cetak Nota</button>
        <a href="<?= site_url('transaksi') ?>" class="no-print">Kembali</a>
    </div>
</body>
</html>