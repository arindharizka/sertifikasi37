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
    margin-bottom: 20px;
}

.detail {
    margin-bottom: 12px;
}

.label {
    font-weight: bold;
    display: block;
    margin-bottom: 3px;
}

.value {
    background: #f4f6f9;
    padding: 8px;
    border-radius: 6px;
}

.badge {
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
}

.stok-aman { background: green; }
.stok-habis { background: red; }

.btn {
    margin-top: 15px;
    padding: 10px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    display: inline-block;
}

.btn-back { background: #777; }
.btn-edit { background: #2196F3; }
</style>

<div class="container">

<h2>🔍 Detail Produk</h2>

<div class="detail">
    <span class="label">ID Produk</span>
    <div class="value">{{ $product->id }}</div>
</div>

<div class="detail">
    <span class="label">Nama Produk</span>
    <div class="value">{{ $product->nama_produk }}</div>
</div>

<div class="detail">
    <span class="label">Deskripsi</span>
    <div class="value">{{ $product->deskripsi }}</div>
</div>

<div class="detail">
    <span class="label">Harga</span>
    <div class="value">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
</div>

<div class="detail">
    <span class="label">Stok</span>
    <div class="value">
        <span class="badge {{ $product->stok > 0 ? 'stok-aman' : 'stok-habis' }}">
            {{ $product->stok }}
        </span>
    </div>
</div>

<div class="detail">
    <span class="label">Tanggal Dibuat</span>
    <div class="value">{{ $product->created_at->format('d/m/Y H:i') }}</div>
</div>

<div class="detail">
    <span class="label">Tanggal Diperbarui</span>
    <div class="value">{{ $product->updated_at->format('d/m/Y H:i') }}</div>
</div>

<br>

<a href="/products" class="btn btn-back">← Kembali</a>
<a href="/products/{{ $product->id }}/edit" class="btn btn-edit">✏️ Edit</a>

</div>

</x-app-layout>