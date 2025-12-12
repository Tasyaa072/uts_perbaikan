<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Tambah Produk</h3>

    <form action="index.php?c=produk&m=store" method="POST" class="col-md-4">
        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-control mb-2">

        <label>Harga</label>
        <input type="number" name="harga" class="form-control mb-2">

        <button class="btn btn-success">Simpan</button>
        <a href="index.php?c=produk" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
