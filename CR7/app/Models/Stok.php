<?php
class Stok {
    private $conn;              
    private $table = "stok";    

    public function __construct($db) {
        $this->conn = $db->conn;
    }

    // =====================================================
    // AMBIL SEMUA DATA STOK (JOIN DENGAN PRODUK)
    // =====================================================
    public function getAll() {
        $sql = "SELECT stok.*, produk.nama 
                FROM stok 
                JOIN produk ON produk.id = stok.produk_id
                ORDER BY stok.id DESC";
        return $this->conn->query($sql);
    }

    // =====================================================
    // AMBIL SEMUA PRODUK
    // =====================================================
    public function getProduk() {
        $sql = "SELECT * FROM produk ORDER BY nama ASC";
        return $this->conn->query($sql);
    }

    // =====================================================
    // TAMBAH DATA STOK BARU
    // =====================================================
    public function create($produk_id, $jumlah) {
        $sql = "INSERT INTO stok (produk_id, jumlah) 
                VALUES ('$produk_id', '$jumlah')";
        return $this->conn->query($sql);
    }

    // =====================================================
    // AMBIL DATA PER ID
    // =====================================================
    public function getById($id) {
        $sql = "SELECT * FROM stok WHERE id = $id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    // =====================================================
    // UPDATE STOK
    // =====================================================
    public function update($id, $jumlah) {
        $sql = "UPDATE stok SET jumlah = $jumlah WHERE id = $id";
        return $this->conn->query($sql);
    }

    // =====================================================
    // DELETE STOK
    // =====================================================
    public function delete($id) {
        $sql = "DELETE FROM stok WHERE id = $id";
        return $this->conn->query($sql);
    }

   // =====================================================
    // FUNGSI BARU: MENGAMBIL TOTAL KESELURUHAN STOK
    // =====================================================
    public function getTotalStokKeseluruhan() {
        // Query SQL untuk menjumlahkan semua kolom 'jumlah' di tabel stok
        $sql = "SELECT SUM(jumlah) AS total FROM stok";
        
        // Asumsi $this->conn sudah disiapkan di constructor
        $result = $this->conn->query($sql);
        
        // Ambil hasil dan kembalikan nilainya. Jika kosong, kembalikan 0.
        return $result->fetch_assoc()['total'] ?? 0; 
    }
    
}
?>
