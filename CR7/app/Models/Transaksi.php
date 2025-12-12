<?php
class Transaksi {
    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    // mengambil semua transaksi lengkap
    public function getAll($produkFilter = '') {
    $sql = "SELECT 
                t.*, 
                p.nama, 
                p.harga, 
                COALESCE(s.total_stok, 0) AS jumlah_stok
            FROM transaksi t
            JOIN produk p ON t.produk_id = p.id
            LEFT JOIN (
                SELECT produk_id, SUM(
                    CASE 
                        WHEN tipe = 'masuk' THEN jumlah
                        WHEN tipe = 'keluar' THEN -jumlah
                        ELSE 0
                    END
                ) AS total_stok
                FROM stok
                GROUP BY produk_id
            ) s ON s.produk_id = p.id";

    if ($produkFilter != '') {
        $sql .= " WHERE t.produk_id = $produkFilter";
    }
        // urut dari ID terkecil → terbesar
        $sql .= " ORDER BY t.id ASC";

        return $this->db->query($sql);
    }

    // mengambil semua produk
    public function getProduk() {
        return $this->db->query("SELECT * FROM produk ORDER BY nama ASC");
    }

    // tambah transaksi
    public function insert($produk_id, $jumlah) {

        // ambil harga
        $produk = $this->db->query("SELECT harga FROM produk WHERE id = $produk_id")
                           ->fetch_assoc();

        if (!$produk) return false;

        $harga = $produk['harga'];
        $total_harga = $harga * $jumlah;

        // cek stok
        $stok = $this->db->query("SELECT jumlah FROM stok WHERE produk_id = $produk_id")
                         ->fetch_assoc()['jumlah'] ?? 0;

        if ($stok < $jumlah) {
            return false; // stok kurang
        }

        // kurangi stok
        $this->db->query("UPDATE stok 
                          SET jumlah = jumlah - $jumlah 
                          WHERE produk_id = $produk_id");

        // insert transaksi
        return $this->db->query("
            INSERT INTO transaksi (produk_id, jumlah, tanggal)
            VALUES ($produk_id, $jumlah, CURDATE())
        ");
    }

    // ambil transaksi by ID
    public function getById($id) {
        $sql = "SELECT 
                    t.id,
                    t.produk_id,
                    t.jumlah,
                    t.tanggal,
                    p.nama,
                    p.harga,
                    (t.jumlah * p.harga) AS total_harga
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                WHERE t.id = $id";

        return $this->db->query($sql)->fetch_assoc();
    }

    // update transaksi
    public function update($id, $produk_id, $jumlah) {
        $old = $this->getById($id);

        if (!$old) return false;

        // kembalikan stok lama
        $this->db->query("
            UPDATE stok
            SET jumlah = jumlah + {$old['jumlah']}
            WHERE produk_id = {$old['produk_id']}
        ");

        // cek stok baru
        $stok = $this->db->query("SELECT jumlah FROM stok WHERE produk_id = $produk_id")
                         ->fetch_assoc()['jumlah'] ?? 0;

        if ($stok < $jumlah) return false;

        // kurangi stok baru
        $this->db->query("
            UPDATE stok 
            SET jumlah = jumlah - $jumlah 
            WHERE produk_id = $produk_id
        ");

        // update transaksi
        return $this->db->query("
            UPDATE transaksi 
            SET produk_id = $produk_id, jumlah = $jumlah
            WHERE id = $id
        ");
    }

    // hapus transaksi
    public function delete($id) {
        $trans = $this->getById($id);

        if ($trans) {
            // kembalikan stok
            $this->db->query("
                UPDATE stok 
                SET jumlah = jumlah + {$trans['jumlah']} 
                WHERE produk_id = {$trans['produk_id']}
            ");
        }

        return $this->db->query("DELETE FROM transaksi WHERE id = $id");
    }
}
