<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f0f2f5; }

        .table-hover tbody tr:hover { 
            background-color: #eef1f7; 
        }

        .btn-sm { 
            padding: 0.25rem 0.5rem; 
            font-size: 0.875rem; 
        }

        .card-header {
            font-weight: bold; 
            font-size: 1.15rem; 
            display: flex; 
            align-items: center;
            gap: 8px;
        }

        /* Icon kategori */
        .icon-produk {
            font-size: 1.3rem;
            color: #0d6efd;
        }

        /* Table header */
        thead.table-light {
            background: #e7edff;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
            <i class="bi bi-phone-vibrate-fill text-primary"></i> Data Produk Konter
        </h3>
        <div>
            <a href="index.php?c=produk&m=create" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
            <a href="index.php?c=dashboard" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Card Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-shop"></i> List Produk Konter
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Harga (Rp)</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $data->fetch_assoc()): ?>

                        <?php
                            // Tentukan ikon berdasarkan nama produk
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
                                <i class="<?= $icon ?> icon-produk"></i>
                                <?= htmlspecialchars($row['nama']) ?>
                            </td>

                            <td><?= number_format($row['harga']) ?></td>

                            <td>
                                <a href="index.php?c=produk&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a onclick="return confirm('Hapus produk ini?')" 
                                   href="index.php?c=produk&m=delete&id=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
