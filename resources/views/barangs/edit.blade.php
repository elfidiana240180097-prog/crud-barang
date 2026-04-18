<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<h1>Edit Barang</h1>

<form action="/barangs/{{ $barang->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Barang:</label><br>
    <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}"><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" value="{{ $barang->harga }}"><br><br>

    <label>Stok:</label><br>
    <input type="number" name="stok" value="{{ $barang->stok }}"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>