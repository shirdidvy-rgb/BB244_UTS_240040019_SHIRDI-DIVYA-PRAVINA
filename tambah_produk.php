<?php
require_once 'classes/produk.php';

$product = new Produk();
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    if($stok < 0){
        die("Stok tidak boleh negatif");
    }

    $simpan = $product->create($nama, $jenis, $stok, $harga);
    if($simpan){
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Gagal menambahkan produk";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
</head>
<body>
    <h2>Tambah Produk</h2>
    <hr>

    <form method="POST">
        <label>Nama Produk</label> <br>
        <input type="text" name="nama" required> <br><br>
        <label>Jenis Produk</label> <br>
        <input type="text" name="jenis" required> <br><br>
        <label>Stok</label> <br>
        <input type="number" name="stok" required> <br><br>
        <label>Harga</label> <br>
        <input type="number" name="harga" required> <br><br>
        <button type="submit" name="submit"> Simpan Produk </button>
    </form> 
    <a href="dashboard.php">Kembali ke Dashboard</a>
</body>
</html>