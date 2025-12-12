<?php
require_once "../app/Models/Produk.php";
// Memanggil model Produk agar bisa digunakan di controller

class ProdukController {

    // ==============================
    // TAMPILKAN SEMUA PRODUK
    // ==============================
    public function index() {
        $model = new Produk();      // Membuat objek model Produk
        $data = $model->getAll();   // Mengambil semua data produk dari database

        // Memanggil view untuk menampilkan daftar produk
        require_once "../app/Views/produk/index.php";
    }

    // ==============================
    // FORM TAMBAH PRODUK
    // ==============================
    public function create() {
        // Hanya menampilkan halaman form create
        require_once "../app/Views/produk/create.php";
    }

    // ==============================
    // SIMPAN PRODUK BARU
    // ==============================
    public function store() {
        // Menangkap data dari form POST
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];

        // Mengirimkan data ke model untuk disimpan
        $model = new Produk();
        $model->insert($nama, $harga);

        // Redirect ke halaman produk (daftar produk)
        header("Location: index.php?c=produk");
    }

    // ==============================
    // FORM EDIT PRODUK
    // ==============================
    public function edit() {
        $id = $_GET['id'];   // Menangkap ID produk dari URL

        $model = new Produk();
        $produk = $model->getById($id); // Mengambil data produk berdasarkan ID

        // Menampilkan halaman edit dengan data produk terpilih
        require_once "../app/Views/produk/edit.php";
    }

    // ==============================
    // UPDATE PRODUK
    // ==============================
    public function update() {
        // Data hasil submit form
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $Kategori=$_POST['kategori'];
        $harga = $_POST['harga'];

        // Update data melalui model
        $model = new Produk();
        $model->update($id,$Kategori, $nama,$harga);

        // Setelah update, kembali ke daftar produk
        header("Location: index.php?c=produk");
    }

    // ==============================
    // HAPUS PRODUK
    // ==============================
    public function delete() {
        $id = $_GET['id'];  // Ambil id dari URL

        $model = new Produk();
        $model->delete($id); // Hapus produk berdasarkan ID

        // Kembali ke halaman produk
        header("Location: index.php?c=produk");
    }
}
