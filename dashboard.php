<?php
require_once 'classes/produk.php';
require_once 'classes/transaksi.php';

$product = new Produk();
$dataProduk = $product->read();

$transaction = new Transaksi();
$dataTransaksi = $transaction->history();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventaris</title>
</head>
<body>
    <h2>Inventaris Produk</h2>
    <hr>
    <a href="tambah_produk.php">Tambah Produk</a> <br><br>
    <a href="tambah_transaksi.php">Tambah Transaksi</a> <br><br>

    <h2>Data Stok Produk</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Jenis Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
        </tr>
        <?php while($row = $dataProduk->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jenis']; ?></td>
            <td>
                Rp <?= number_format($row['harga'], 2, ',', '.'); ?>
            </td>
            <td><?= $row['stok']; ?></td>
            <td><?= $product->cekStok($row['stok']); ?></td>
        </tr>
        <?php } ?>
    </table> <br><br>

    <h2>Rekap Transaksi</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID Transaksi</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
        </tr>
        <?php while($row = $dataTransaksi->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['tanggal']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>