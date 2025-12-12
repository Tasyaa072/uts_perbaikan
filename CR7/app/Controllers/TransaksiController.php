<?php
require_once "../app/Models/Transaksi.php";

class TransaksiController {
    private $model;

    // Konstruktor: menerima koneksi database dari index.php
    // lalu membuat objek model Transaksi
    public function __construct($db) {
        $this->model = new Transaksi($db);
    }

    // ================================
    // TAMPIL SEMUA TRANSAKSI
    // ================================
    public function index() {
        // Ambil filter produk jika ada di URL (optional)
        $produkFilter = $_GET['produk'] ?? '';

        // Ambil semua transaksi dari model
        $data = $this->model->getAll($produkFilter);

        // Ambil daftar produk untuk dropdown filter
        $produk = $this->model->getProduk();

        // Tampilkan tampilan index transaksi
        require_once "../app/Views/transaksi/index.php";
    }

    // ================================
    // FORM TAMBAH TRANSAKSI
    // ================================
    public function create() {
        // Ambil semua produk untuk dropdown
        $produk = $this->model->getProduk();

        // Tampilkan halaman create transaksi
        require_once "../app/Views/transaksi/create.php";
    }

    // ================================
    // PROSES SIMPAN TRANSAKSI BARU
    // ================================
    public function store() {
        // Ambil input dari form
        $id_produk = $_POST['id_produk'];
        $qty = (int) $_POST['qty'];
        $harga = (int) $_POST['harga']; // harga diambil otomatis dari JS
        $total = $qty * $harga;         // hitung total harga

        // Simpan ke database, model juga mengecek stok
        $proses = $this->model->insert($id_produk, $qty, $total);

        // Jika stok kurang, tampilkan alert
        if (!$proses) {
            echo "<script>alert('Stok tidak cukup!');history.back();</script>";
            return;
        }

        // Kembali ke halaman transaksi
        header("Location: index.php?c=transaksi");
    }

    // ================================
    // FORM EDIT TRANSAKSI
    // ================================
    public function edit() {
        $id = $_GET['id'];

        // Ambil data transaksi berdasarkan ID
        $transaksi = $this->model->getById($id);

        // Ambil daftar produk untuk dropdown
        $produk = $this->model->getProduk();

        // Tampilkan tampilan edit
        require_once "../app/Views/transaksi/edit.php";
    }

    // ================================
    // PROSES UPDATE TRANSAKSI
    // ================================
    public function update() {
        $id = $_GET['id'];

        // Ambil input form
        $id_produk = $_POST['id_produk'];
        $qty = (int) $_POST['qty'];
        $harga = (int) $_POST['harga'];
        $total = $qty * $harga;  // hitung total baru

        // Update database
        $proses = $this->model->update($id, $id_produk, $qty, $total);

        // Jika stok tidak cukup
        if (!$proses) {
            echo "<script>alert('Stok tidak cukup!');history.back();</script>";
            return;
        }

        // Kembali ke halaman transaksi
        header("Location: index.php?c=transaksi");
    }

    // ================================
    // HAPUS TRANSAKSI
    // ================================
    public function delete() {
        $id = $_GET['id'];

        // Hapus data transaksi sesuai ID
        $this->model->delete($id);

        // Redirect ke halaman transaksi
        header("Location: index.php?c=transaksi");
    }
}
