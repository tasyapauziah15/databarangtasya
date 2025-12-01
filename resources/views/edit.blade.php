<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial, sans-serif; }
        form { width: 400px; margin: 40px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; }
        button { margin-top: 16px; padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; }
        a { display: inline-block; margin-top: 16px; }
    </style>
</head>
<body>
    <h2 style="text-align:center">Edit Barang</h2>
    <form method="POST" action="{{ route('barang.update', $barang->id) }}">
        @csrf
        @method('PUT')
        <label>Kode Barang</label>
        <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        <label>Harga</label>
        <input type="number" name="harga" value="{{ old('harga', $barang->harga) }}" required>
        <button type="submit">Simpan</button>
    </form>
    <a href="/barang">&larr; Kembali ke Daftar Barang</a>
</body>
</html>
