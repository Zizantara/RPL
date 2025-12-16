<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Kas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
    <h4>Data Transaksi</h4>
    <div>
        <a href="../dashboard.php" class="btn btn-outline-dark">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Transaksi
        </a>
    </div>
</div>


    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Jumlah</th>
                        <th>Tipe</th>
                        <th>Keterangan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $q = mysqli_query($conn,"
                    SELECT p.*, u.nama 
                    FROM pembayaran_kas p 
                    LEFT JOIN users u ON p.user_id=u.user_id
                    ORDER BY p.tanggal DESC
                ");
                while ($t = mysqli_fetch_assoc($q)) {
                ?>
                    <tr>
                        <td><?= $t['tanggal'] ?></td>
                        <td><?= $t['nama'] ?></td>
                        <td>Rp <?= number_format($t['jumlah'],0,',','.') ?></td>
                        <td>
                            <span class="badge <?= $t['tipe']=='MASUK'?'bg-success':'bg-danger' ?>">
                                <?= $t['tipe'] ?>
                            </span>
                        </td>
                        <td><?= $t['keterangan'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $t['id_transaksi'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="hapus.php?id=<?= $t['id_transaksi'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus transaksi ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
