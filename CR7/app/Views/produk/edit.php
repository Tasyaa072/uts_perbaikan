<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Edit Produk</h3>

    <form action="index.php?c=produk&m=update" method="POST" class="col-md-4">
        <input type="hidden" name="id" value="<?= $produk['id'] ?>">

        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-control mb-2" value="<?= $produk['nama'] ?>">

        <label>Kategori</label>
        <input type="number" name="kategori" class="form-control mb-2" value="<?= $produk['Kategori'] ?>">

        <label>Harga</label>
        <input type="number" name="harga" class="form-control mb-2" value="<?= $produk['harga'] ?>">

        <button class="btn btn-success">Update</button>
        <a href="index.php?c=produk" class="btn btn-secondary">Kembali</a>
    </form>

</div>

</body>
</html>
