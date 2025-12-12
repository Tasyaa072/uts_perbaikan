<?php
require_once "../config/database.php";   // Memanggil file koneksi database
require_once "../app/Models/Stok.php";   // Memanggil model Stok

class StokController {

    public function index() {
        $db = new Database();            // Membuat objek database
        $model = new Stok($db);          // Mengirim koneksi ke model
        $data = $model->getAll();        // Ambil semua data stok + join produk

        // === BARIS BARU DITAMBAHKAN UNTUK TOTAL STOK ===
        $totalStok = $model->getTotalStokKeseluruhan();
        // ================================================

        // Memanggil tampilan stok/index.php.
        // Sekarang variabel $data dan $totalStok sudah tersedia di index.php
        require_once "../app/Views/stok/index.php";
    }
    // =====================================================
    // HALAMAN FORM TAMBAH STOK
    // =====================================================
    public function create() {
        $db = new Database();          // Koneksi database
        $model = new Stok($db);
        $produk = $model->getProduk(); // Ambil daftar produk untuk dropdown

        // Memanggil view form create
        require_once "../app/Views/stok/create.php";
    }

    // =====================================================
    // MENYIMPAN DATA STOK BARU
    // =====================================================
    public function store() {
        $id_produk = $_POST['id_produk']; // Produk yang dipilih
        $jumlah = $_POST['jumlah'];       // Jumlah stok

        $db = new Database();
        $model = new Stok($db);
        $model->create($id_produk, $jumlah); // Simpan ke database

        // Kembali ke halaman stok
        header("Location: index.php?c=stok");
    }

    // =====================================================
    // HALAMAN EDIT STOK
    // =====================================================
    public function edit() {
        $id = $_GET['id'];              // Ambil ID stok dari URL

        $db = new Database();
        $model = new Stok($db);
        $stok = $model->getById($id);   // Ambil data stok berdasarkan ID

        // Panggil form edit
        require_once "../app/Views/stok/edit.php";
    }

    // =====================================================
    // UPDATE DATA STOK DI DATABASE
    // =====================================================
    public function update() {
        $id = $_POST['id'];            // ID stok yang akan di-update
        $jumlah = $_POST['jumlah'];    // Jumlah stok baru

        $db = new Database();
        $model = new Stok($db);
        $model->update($id, $jumlah);  // Proses update stok

        // Kembali ke halaman stok
        header("Location: index.php?c=stok");
    }

    // =====================================================
    // HAPUS DATA STOK
    // =====================================================
    public function delete() {
        $id = $_GET['id'];            // ID stok yang akan dihapus

        $db = new Database();
        $model = new Stok($db);
        $model->delete($id);          // Hapus dari database

        // Kembali ke halaman stok
        header("Location: index.php?c=stok");
    }
}
