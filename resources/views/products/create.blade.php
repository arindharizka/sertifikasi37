<x-app-layout>

<style>
.container {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    max-width: 600px;
    margin: auto;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

h2 {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

textarea {
    resize: vertical;
}

.btn {
    margin-top: 15px;
    padding: 10px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.btn-save {
    background: #4CAF50;
    color: white;
}

.btn-back {
    background: #777;
    color: white;
    text-decoration: none;
    padding: 10px;
    display: inline-block;
}
</style>

<div class="container">

<h2>➕ Tambah Produk</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/products" method="POST">
    @csrf

    <label>Nama Produk</label>
    <input type="text" name="nama_produk" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" required></textarea>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <button type="submit" class="btn btn-save">Simpan</button>
    <a href="/products" class="btn-back">Kembali</a>
</form>

</div>

</x-app-layout>