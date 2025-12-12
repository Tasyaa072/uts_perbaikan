<!DOCTYPE html>
<html>
<head>
    <title>Tambah Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>Tambah Stok</h3>

<form action="index.php?c=stok&m=store" method="POST">

    <label>Produk</label>
    <select name="id_produk" class="form-control mb-2">
        <?php while($p = $produk->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= $p['nama'] ?></option>
        <?php endwhile; ?>
    </select>

    <label>Jumlah</label>
    <input type="number" name="jumlah" class="form-control mb-2">

    <button class="btn btn-success">Simpan</button>
    <a href="index.php?c=stok" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>
