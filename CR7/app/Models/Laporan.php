<?php
class Laporan {
    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    // ==============================
    // TOTAL TRANSAKSI
    // ==============================
    public function totalTransaksi() {
        $sql = "SELECT COUNT(*) AS total FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total'];
    }

    // ==============================
    // TOTAL PENJUALAN (total_harga)
    // ==============================
    public function totalPenjualan() {
        $sql = "SELECT SUM(total_harga) AS total FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total'] ?? 0;
    }

    // ==============================
    // TRANSAKSI PER PRODUK
    // ==============================
    public function transaksiPerProduk() {
        $sql = "SELECT p.nama AS nama, 
                       COUNT(t.id) AS jumlah, 
                       SUM(t.total_harga) AS total
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                GROUP BY t.produk_id
                ORDER BY total DESC";
        return $this->db->query($sql);
    }

    // ==============================
    // TRANSAKSI TERBARU
    // ==============================
    public function transaksiTerbaru($limit = 5) {
        $sql = "SELECT t.id, t.jumlah, t.total_harga, 
                       p.nama AS nama
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                ORDER BY t.id DESC
                LIMIT $limit";
        return $this->db->query($sql);
    }

    // ==============================
    // TOTAL UNIT PRODUK TERJUAL
    // ==============================
    public function totalUnitProdukTerjual() {
        $sql = "SELECT SUM(jumlah) AS total_unit FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total_unit'] ?? 0;
    }

    // ==============================
    // LAPORAN BULANAN
    // ==============================
    public function laporanBulanan($bulan, $tahun) {
        $sql = "SELECT 
                    COUNT(*) AS total_transaksi, 
                    SUM(total_harga) AS total_pendapatan
                FROM transaksi
                WHERE MONTH(tanggal) = $bulan 
                AND YEAR(tanggal) = $tahun";
        return $this->db->query($sql)->fetch_assoc();
    }

    // ==============================
    // STOK BULANAN (PASTI COCOK)
    // ==============================
    public function stokBulanan($bulan, $tahun) {
    $sql = "SELECT 
                p.nama,
                SUM(t.jumlah) AS total_terjual
            FROM transaksi t
            JOIN produk p ON p.id = t.produk_id
            WHERE MONTH(t.tanggal) = $bulan 
            AND YEAR(t.tanggal) = $tahun
            GROUP BY p.id";

    return $this->db->query($sql);
}
public function penjualanBulanan()
{
    $sql = "
        SELECT 
            DATE_FORMAT(t.tanggal, '%Y-%m') AS bulan,
            SUM(t.total_harga) AS total
        FROM transaksi t
        GROUP BY DATE_FORMAT(t.tanggal, '%Y-%m')
        ORDER BY bulan ASC
    ";

    return $this->db->query($sql);
}
}
