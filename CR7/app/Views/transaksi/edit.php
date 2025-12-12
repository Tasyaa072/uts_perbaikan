<?php if(!isset($_SESSION)) session_start(); ?> 
<!-- Mengecek apakah session sudah dimulai. Jika belum, session_start() dijalankan -->

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="p-4">

<?php 
// Memanggil navbar dari folder partials
require_once "../app/Views/partials/navbar.php"; 
?>

<div class="container">
    <h3 class="mb-3">Edit Transaksi</h3>

    <!-- 
        Form untuk mengupdate transaksi
        Mengirim data ke: index.php?c=transaksi&m=update&id=ID_TRANSAKSI 
    -->
    <form action="index.php?c=transaksi&m=update&id=<?= $transaksi['id'] ?>" method="POST">

        <!-- Pilihan produk -->
        <div class="mb-3">
            <label>Produk</label>

            <!-- 
                Dropdown menampilkan semua produk
                Produk yang sama dengan transaksi akan otomatis terpilih (selected)
            -->
            <select name="id_produk" class="form-select" required>
                <?php while($p = $produk->fetch_assoc()): ?>
                    <option 
                        value="<?= $p['id'] ?>" 
                        <?= ($p['id'] == $transaksi['id_produk']) ? 'selected' : '' ?>
                    >
                        <!-- 
                            htmlspecialchars mencegah karakter aneh/HTML 
                            number_format menampilkan harga dengan format ribuan
                        -->
                        <?= htmlspecialchars($p['nama']) ?> (Rp <?= number_format($p['harga']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Input jumlah qty -->
        <div class="mb-3">
            <label>Qty</label>
            <input 
                type="number" 
                name="qty" 
                class="form-control" 
                min="1" 
                value="<?= $transaksi['qty'] ?>" 
                required
            >
        </div>

        <!-- Input harga per produk (readonly agar tidak bisa diubah manual) -->
        <div class="mb-3">
            <label>Harga</label>
            <input 
                type="number" 
                name="harga" 
                class="form-control" 
                value="<?= $transaksi['harga'] ?>" 
                readonly
            >
        </div>

        <!-- Tombol aksi -->
        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Update
            </button>

            <!-- Kembali ke halaman transaksi -->
            <a href="index.php?c=transaksi&m=index" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

    </form>
</div>

</body>
</html>
