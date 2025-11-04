<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">📘 Data Laptop</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Laptop</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Laptop</th>
                <th>Stok</th>
                <th>Harga (Rp)</th>
                <th width="180px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $result = mysqli_query($koneksi, "SELECT * FROM laptop ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr align="center">
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_laptop']) ?></td>
                <td><?= $row['stok'] ?></td>
                <td><?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="ubah.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Ubah</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
