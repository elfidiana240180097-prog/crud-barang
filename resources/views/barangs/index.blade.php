<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>
<body>
    <h1>Data Barang</h1>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        <tr>

        @foreach ($barangs as $barang)
        <tr>
            <td>{{ $barang->id }}</td>
            <td>{{ $barang->nama_barang }}</td>
            <td>{{ $barang->harga }}</td>
            <td>{{ $barang->stok }}</td>
        <td>
            <a href="/barangs/{{ $barang->id }}/edit">Edit</a>

            <form action="/barangs/{{ $barang->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
        @endforeach

</table>

<a href="/barangs/create" class="tambah">Tambah Barang</a>
<br><br>
</body>
</html>