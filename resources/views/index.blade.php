

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 70%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #333; text-align: center; }
        th { background-color: #f0f0f0; }
        h2 { text-align: center; }

        /* Tombol Edit */
        .btn-edit {
            background-color: #ffc107;
            padding: 5px 10px;
            border-radius: 5px;
            color: black;
            text-decoration: none;
        }

        /* Tombol Hapus */
        .btn-delete {
            background-color: #dc3545;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

        /* Ikon Trash dan Edit */
        .icon {
            font-size: 18px;
            margin-right: 4px;
        }
    </style>
</head>
<body>

<h2>Daftar Barang</h2>

<table>
    <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach ($data as $b)
    @php
        $id = isset($b->id) ? $b->id : (is_array($b) && isset($b['id']) ? $b['id'] : null);
        $kode = is_object($b) ? ($b->kode_barang ?? '-') : ($b['kode_barang'] ?? '-');
        $nama = is_object($b) ? ($b->nama_barang ?? '-') : ($b['nama_barang'] ?? '-');
        $harga = is_object($b) ? ($b->harga ?? 0) : ($b['harga'] ?? 0);
    @endphp
    <tr>
        <td>{{ $kode }}</td>
        <td>{{ $nama }}</td>
        <td>Rp {{ number_format($harga, 0, ',', '.') }}</td>
        <td>
            @if($id)
                <a href="{{ route('barang.edit', $id) }}" class="btn-edit">✏ Edit</a>
                <form action="{{ route('barang.destroy', $id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">🗑 Hapus</button>
                </form>
            @else
                <span style="color:#999">(ID tidak tersedia)</span>
            @endif
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>
