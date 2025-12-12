<!DOCTYPE html>
<html>
<head>
    <title>Edit Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>Edit Stok</h3>

<form action="index.php?c=stok&m=update" method="POST">
    <input type="hidden" name="id" value="<?= $stok['id'] ?>">

    <label>Jumlah Stok</label>
    <input type="number" name="jumlah" value="<?= $stok['jumlah'] ?>" class="form-control mb-2">

    <button class="btn btn-primary">Update</button>
    <a href="index.php?c=stok" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>
