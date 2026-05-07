<?php
require_once 'config/database.php';

class Transaksi extends Database {
    private $table = 'transaksi';
    public function reduceStok($id_produk, $jumlah){
        $qry = "SELECT stok FROM produk WHERE id = ?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("i", $id_produk);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if(!$result){
            die("Produk tidak ditemukan");
        }
        $stokSekarang = $result['stok'];

        if($jumlah > $stokSekarang){
            die("Stok tidak mencukupi");
        }
        $stokBaru = $stokSekarang - $jumlah;

        $qryUpdate = "UPDATE produk SET stok = ? WHERE id = ?";
        $stmtUpdate = $this->conn->prepare($qryUpdate);
        $stmtUpdate->bind_param("ii", $stokBaru, $id_produk);
        $stmtUpdate->execute();

        $qryInsert = "INSERT INTO transaksi (id_produk, jumlah) VALUES (?, ?)";
        $stmtInsert = $this->conn->prepare($qryInsert);
        $stmtInsert->bind_param("ii", $id_produk, $jumlah);
        return $stmtInsert->execute();
    }
    public function history(){
        $qry = "SELECT transaksi.id, produk.nama, transaksi.jumlah, transaksi.tanggal FROM transaksi JOIN produk ON transaksi.id_produk = produk.id";
        return $this->conn->query($qry);
    }
}
?>