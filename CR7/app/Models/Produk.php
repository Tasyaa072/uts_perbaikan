<?php
require_once "../config/database.php"; 
// Memanggil file database agar class Database bisa digunakan

class Produk {
    private $conn;      // Properti untuk menyimpan koneksi database
    private $table = "produk"; // Nama tabel yang dipakai

    public function __construct() {
        // Membuat instance baru dari Database
        // lalu mengambil koneksi ke MySQL dan menyimpannya ke $this->conn
        $db = new Database();
        $this->conn = $db->conn; // Koneksi database siap dipakai
    }

    // Mengambil semua data produk dari tabel
    public function getAll() {
        return $this->conn->query("SELECT * FROM $this->table");
    }

    // Menambah data produk baru
    public function insert($nama, $harga) {
        return $this->conn->query("
            INSERT INTO $this->table(nama, harga) 
            VALUES('$nama', '$harga')
        ");
    }

    // Mengambil satu data produk berdasarkan id
    public function getById($id) {
        return $this->conn
            ->query("SELECT * FROM $this->table WHERE id=$id")
            ->fetch_assoc(); // Mengubah hasil query menjadi array asosiatif
    }

    // Mengupdate data produk berdasarkan id
    public function update($id, $nama,$Kategori, $harga) {
        return $this->conn->query("
            UPDATE $this->table 
            SET nama='$nama', harga='$harga' 
            WHERE id=$id
        ");
    }

    // Menghapus data produk berdasarkan id
    public function delete($id) {
        return $this->conn->query("
            DELETE FROM $this->table 
            WHERE id=$id
        ");
    }
}
