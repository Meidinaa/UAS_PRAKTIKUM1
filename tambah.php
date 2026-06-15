<?php
include "database.php";

class BarangCreate {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function tambahBarang($nama, $satuan, $hargaModal) {
        $sql = "INSERT INTO barang (nama_barang, satuan, harga_modal) 
                VALUES ('$nama', '$satuan', '$hargaModal')";
        return $this->db->conn->query($sql);
    }
}
?>
