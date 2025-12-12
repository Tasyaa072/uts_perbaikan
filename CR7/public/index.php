<?php
session_start();
require_once "../config/database.php"; // koneksi database

$controller = $_GET['c'] ?? 'dashboard';
$method     = $_GET['m'] ?? 'index';

$db = new Database(); // sudah otomatis konek
$conn = $db->conn;    // ambil koneksi

switch($controller) {

    case 'auth':
        require_once "../app/Controllers/AuthController.php";
        $obj = new AuthController();
        break;

    case 'dashboard':
        require_once "../app/Controllers/DashboardController.php";
        $obj = new DashboardController($conn);
        break;

    case 'produk':
        require_once "../app/Controllers/ProdukController.php";
        $obj = new ProdukController($conn);
        break;

    case 'stok':
        require_once "../app/Controllers/StokController.php";
        $obj = new StokController($conn);
        break;

    case 'transaksi':
        require_once "../app/Controllers/TransaksiController.php";
        $obj = new TransaksiController($conn);
        break;

    case 'laporan':
        require_once "../app/Controllers/LaporanController.php";
        $obj = new LaporanController($conn);
        break;

    default:
        echo "Controller '$controller' tidak ditemukan!";
        exit;
}

// panggil method
if(method_exists($obj, $method)) {
    $obj->$method();
} else {
    echo "Method '$method' tidak ditemukan di controller '$controller'";
}
