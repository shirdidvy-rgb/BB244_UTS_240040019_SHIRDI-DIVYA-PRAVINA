<?php
require_once 'classes/produk.php';
require_once 'classes/transaksi.php';

$product = new Produk();
$dataProduk = $product->read();
$transaction = new Transaksi();

if(isset($_POST['submit'])){
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    if($jumlah <= 0){
        die("Jumlah transaksi harus lebih dari 0");
    }

    $simpan = $transaction->reduceStok($id_produk, $jumlah);
    if($simpan){
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Gagal menambahkan transaksi";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
</head>
<body>
    <h2>Tambah Transaksi</h2>
    <hr>

    <form method="POST">
        <label>Pilih Produk</label> <br>
        <select name="id_produk" required>
            <option value="">Pilih Produk</option>
            <?php while($row = $dataProduk->fetch_assoc()) { ?>
            <option value="<?= $row['id']; ?>">
                <?= $row['nama']; ?>
            </option>
            <?php } ?>
        </select> <br><br>
        <label>Jumlah Transaksi</label> <br>
        <input type="number" name="jumlah" required> <br><br>
        <button type="submit" name="submit">
            Simpan Transaksi
        </button>
    </form>
    
    <a href="dashboard.php">Kembali ke Dashboard</a>
</body>
</html>