<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<h1>Tambah Barang</h1>

<form action="/barangs" method="POST">
    @csrf

    <label>Nama Barang:</label><br>
    <input type="text" name="nama_barang"><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga"><br><br>

    <label>Stok:</label><br>
    <input type="number" name="stok"><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
<html>
