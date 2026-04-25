<x-app-layout>

<style>
    body {
        font-family: Arial, sans-serif;
    }

    h2 {
        margin-bottom: 10px;
    }

    .container {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .btn {
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        color: white;
        font-size: 14px;
    }

    .btn-add { background: #4CAF50; }
    .btn-edit { background: #2196F3; }
    .btn-delete { background: #f44336; border: none; }
    .btn-view { background: #9C27B0; }

    .btn:hover {
        opacity: 0.8;
    }

    input[type="text"] {
        padding: 6px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    button {
        padding: 6px 10px;
        border-radius: 5px;
        border: none;
        background: #333;
        color: white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th {
        background: #f4f6f9;
    }

    th a {
        text-decoration: none;
        color: black;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    tr:hover {
        background: #f9f9f9;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 5px;
        color: white;
    }

    .stok-aman { background: green; }
    .stok-habis { background: red; }
</style>

<div class="container">

<h2>📦 Data Produk</h2>

@if(session('success'))
    <div style="color: green; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

<!-- SEARCH -->
<form method="GET" action="/products" style="margin-bottom: 15px;">
    <input 
        type="text" 
        name="search" 
        placeholder="Cari produk..."
        value="{{ request('search') }}"
    >
    <button type="submit">Cari</button>
</form>

<!-- BUTTON -->
<a href="/products/create" class="btn btn-add">+ Tambah</a>
<a href="/products/export/pdf" class="btn" style="background:#ff9800;">PDF</a>
<a href="/products/export/excel" class="btn" style="background:#009688;">Excel</a>

<br><br>

<table>
<tr>

    <!-- ID -->
    <th>
        <a href="?sort=id&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            ID
        </a>
    </th>

    <!-- NAMA -->
    <th>
        <a href="?sort=nama_produk&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            Nama
        </a>
    </th>

    <!-- DESKRIPSI -->
    <th>
        <a href="?sort=deskripsi&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            Deskripsi
        </a>
    </th>

    <!-- HARGA -->
    <th>
        <a href="?sort=harga&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            Harga
        </a>
    </th>

    <!-- STOK -->
    <th>
        <a href="?sort=stok&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            Stok
        </a>
    </th>

    <!-- CREATED -->
    <th>
        <a href="?sort=created_at&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            Dibuat
        </a>
    </th>

    <!-- UPDATED -->
    <th>
        <a href="?sort=updated_at&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}">
            Diperbarui
        </a>
    </th>

    <th>Aksi</th>
</tr>

@forelse($products as $p)
<tr>
    <td>{{ $p->id }}</td>
    <td>{{ $p->nama_produk }}</td>
    <td>{{ $p->deskripsi }}</td>
    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
    <td>
        <span class="badge {{ $p->stok > 0 ? 'stok-aman' : 'stok-habis' }}">
            {{ $p->stok }}
        </span>
    </td>
    <td>{{ $p->created_at->format('d/m/Y') }}</td>
    <td>{{ $p->updated_at->format('d/m/Y') }}</td>
    <td>
        <a href="/products/{{ $p->id }}" class="btn btn-view">Lihat</a>
        <a href="/products/{{ $p->id }}/edit" class="btn btn-edit">Edit</a>

        <form action="/products/{{ $p->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn-delete" onclick="return confirm('Yakin hapus?')">
                Hapus
            </button>
        </form>
    </td>
</tr>

@empty
<tr>
    <td colspan="8">Data belum ada</td>
</tr>
@endforelse

</table>

<br>

<!-- ✅ PAGINATION FIX -->
{{ $products->appends(request()->query())->links() }}

</div>

</x-app-layout>