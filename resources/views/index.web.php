<?php
// Data barang
$barang = [
    ["kode" => "BRG001", "nama" => "Pulpen", "harga" => 3000],
    ["kode" => "BRG002", "nama" => "Buku Tulis", "harga" => 8000],
    ["kode" => "BRG003", "nama" => "Penggaris", "harga" => 4000],
    ["kode" => "BRG004", "nama" => "Penghapus", "harga" => 2000]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 60%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #333; text-align: center; }
        th { background-color: #f0f0f0; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Daftar Barang</h2>

<table>
    <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga</th>
    </tr>

    <?php foreach ($barang as $b) : ?>
    <tr>
        <td><?= $b["kode_barang"]; ?></td>
        <td><?= $b["nama_barang"]; ?></td>
        <td>Rp <?= number_format($b["harga"], 0, ',', '.'); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
