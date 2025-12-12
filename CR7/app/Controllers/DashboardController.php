<?php
require_once "../app/Models/Laporan.php";

class DashboardController {
    private $model;

    public function __construct($db) {
        $this->model = new Laporan($db);
    }

    public function index() {

        // ====== DATA STATISTIK DASHBOARD ======
        $totalTransaksi = $this->model->totalTransaksi();
        $totalPenjualan = $this->model->totalPenjualan();
        $perProduk      = $this->model->transaksiPerProduk();
        $terbaru        = $this->model->transaksiTerbaru();

        // Total produk yang terjual (jumlah jenis produk)
        $totalProduk    = $perProduk->num_rows;

        // ====== DATA GRAFIK PENJUALAN BULANAN ======
        $result = $this->model->penjualanBulanan();

        // Array untuk Chart.js
        $bulanChart = [];
        $totalChart = [];

        while ($row = $result->fetch_assoc()) {
            // Format bulan: 2025-01 -> Jan 2025
            $bulan = date("M Y", strtotime($row['bulan'] . "-01"));

            $bulanChart[] = $bulan;
            $totalChart[] = (int)$row['total'];
        }

        // Kirim data ke view
        require_once "../app/Views/dashboard/index.php";
    }
}
