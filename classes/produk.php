<?php
require_once 'config/database.php';

class Produk extends Database {
    private $table = 'produk';
    public function create($nama, $jenis, $stok, $harga){
        if($stok < 0){
            die("Stok tidak boleh negatif");
        }
        $qry = "INSERT INTO $this->table (nama, jenis, stok, harga) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("ssid", $nama, $jenis, $stok, $harga);
        return $stmt->execute();
    }
    public function read(){
        $qry = "SELECT * FROM $this->table";
        return $this->conn->query($qry);
    }
    public function readByID($id){
        $qry = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function update($id, $nama, $jenis, $stok, $harga){
        $qry = "UPDATE $this->table SET nama = ?, jenis = ?, stok = ?, harga = ? WHERE id = ?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("ssidi", $nama, $jenis, $stok, $harga, $id);
        return $stmt->execute();
    }
    public function delete($id){
        $qry = "DELETE FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function cekStok($stok){
        if($stok < 5){
            return "Stok Menipis";
        } else {
            return "Stok Aman";
        }
    }
}
?>