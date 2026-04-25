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

.btn-update {
    background: #2196F3;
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

<h2>✏️ Edit Produk</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/products/{{ $product->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" required>{{ $product->deskripsi }}</textarea>

    <label>Harga</label>
    <input type="number" name="harga" value="{{ $product->harga }}" required>

    <label>Stok</label>
    <input type="number" name="stok" value="{{ $product->stok }}" required>

    <button type="submit" class="btn btn-update">Update</button>
    <a href="/products" class="btn-back">Kembali</a>
</form>

</div>

</x-app-layout>