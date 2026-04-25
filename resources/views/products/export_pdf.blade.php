<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
            font-size: 12px;
        }
        th {
            background: #ddd;
        }
    </style>
</head>
<body>

<h3>Data Produk</h3>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Dibuat</th>
        <th>Diperbarui</th>
    </tr>

    @foreach($products as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->nama_produk }}</td>
        <td>{{ $p->deskripsi }}</td>
        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
        <td>{{ $p->stok }}</td>
        <td>{{ $p->created_at->format('d/m/Y') }}</td>
        <td>{{ $p->updated_at->format('d/m/Y') }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>