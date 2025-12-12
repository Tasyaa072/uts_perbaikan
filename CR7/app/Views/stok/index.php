<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { 
            background-color: #eef2ff; /* biru keunguan muda */
        }

        .card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
        }

        /* Header biru lavender */
        .card-header {
            font-weight: bold; 
            font-size: 1.2rem; 
            display: flex; 
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #7286d3, #a5b4ff); /* biru → ungu muda */
            color: white;
        }

        .table thead {
            background: #dfe4ff; 
            font-weight: 600;
        }

        .table-hover tbody tr:hover { 
            background-color: #f1f3ff; 
        }

        .btn-sm { 
            padding: 0.3rem 0.6rem; 
            font-size: 0.85rem; 
        }

        /* Icon warna biru keunguan */
        .icon-stok {
            font-size: 1.2rem;
            margin-right: 6px;
            color: #6379c3;
        }

        /* Tombol biru lavender */
        .btn-lavender {
            background: #8194e8;
            border: none;
            color: white;
        }
        .btn-lavender:hover {
            background: #6a7cdb;
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
            <i class="bi bi-boxes" style="color:#6379c3"></i> Manajemen Stok
        </h3>
        <div>
            <a href="index.php?c=stok&m=create" class="btn btn-lavender">
                <i class="bi bi-plus-lg"></i> Tambah Stok
            </a>
            <a href="index.php?c=dashboard" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Card Table -->
    <div class="card shadow-sm">
        <div class="card-header">
            <i class="bi bi-clipboard-check"></i> List Stok Produk
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php while($row = $data->fetch_assoc()): ?>

                        <?php
                            // Icon otomatis berdasarkan nama produk
                            $nama = strtolower($row['nama']);
                            if (strpos($nama, 'pulsa') !== false) {
                                $icon = "bi bi-phone-fill";
                            } elseif (strpos($nama, 'data') !== false || strpos($nama, 'kuota') !== false) {
                                $icon = "bi bi-wifi";
                            } elseif (strpos($nama, 'token') !== false) {
                                $icon = "bi bi-lightning-charge-fill";
                            } elseif (strpos($nama, 'kartu') !== false || strpos($nama, 'sim') !== false) {
                                $icon = "bi bi-sim-fill";
                            } else {
                                $icon = "bi bi-box-seam";
                            }
                        ?>

                        <tr>
                            <td><?= $row['id'] ?></td>

                            <td>
                                <i class="<?= $icon ?> icon-stok"></i>
                                <?= htmlspecialchars($row['nama']) ?>
                            </td>

                            <td><?= $row['jumlah'] ?></td>

                            <td>
                                <?php if($row['jumlah'] > 5): ?>
                                    <span class="badge bg-success">Cukup</span>
                                <?php elseif($row['jumlah'] > 0): ?>
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="index.php?c=stok&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <a onclick="return confirm('Hapus stok ini?')" 
                                   href="index.php?c=stok&m=delete&id=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>

                        <?php endwhile; ?>

                        <?php if($data->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data stok.</td>
                        </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div class="container mt-4">

    <div class="alert alert-info shadow-sm" role="alert" style="border-radius: 10px;">
        <h5 class="mb-0">
            <i class="bi bi-bar-chart-fill me-2"></i> 
            Total Keseluruhan Stok (Unit): 
            <span class="fs-4 fw-bold float-end"><?= number_format($totalStok) ?> Unit</span>
        </h5>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
