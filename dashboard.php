<?php
include "config/koneksi.php";

// Statistik utama
$stat = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        SUM(IF(tipe='MASUK', jumlah, 0)) AS total_masuk,
        SUM(IF(tipe='KELUAR', jumlah, 0)) AS total_keluar,
        COUNT(*) AS total_transaksi
    FROM pembayaran_kas
"));
$saldo = $stat['total_masuk'] - $stat['total_keluar'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_user FROM users"));
$transaksi = mysqli_query($conn, "
    SELECT p.*, u.nama 
    FROM pembayaran_kas p 
    LEFT JOIN users u ON p.user_id = u.user_id 
    ORDER BY p.tanggal DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Uang Kas Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f5f7fa; }
        .sidebar { min-height:100vh; background:#1f2937; }
        .sidebar a { color:#cbd5e1; text-decoration:none; display:block; padding:12px; }
        .sidebar a:hover { background:#374151; color:#fff; }
        .card-icon { font-size:2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar p-0">
    <h5 class="text-white text-center py-3">💰 Uang Kas</h5>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="users/index.php"><i class="bi bi-people"></i> Users</a>
    <a href="transaksi/index.php"><i class="bi bi-cash-stack"></i> Transaksi</a>
    <a href="laporan/index.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">
    <h3 class="mb-4">Dashboard</h3>

    <!-- CARDS -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Saldo</h6>
                            <h4>Rp <?= number_format($saldo,0,',','.') ?></h4>
                        </div>
                        <i class="bi bi-wallet2 card-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Pemasukan</h6>
                            <h4 class="text-success">Rp <?= number_format($stat['total_masuk'],0,',','.') ?></h4>
                        </div>
                        <i class="bi bi-arrow-down-circle card-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Pengeluaran</h6>
                            <h4 class="text-danger">Rp <?= number_format($stat['total_keluar'],0,',','.') ?></h4>
                        </div>
                        <i class="bi bi-arrow-up-circle card-icon text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>Total User</h6>
                            <h4><?= $user['total_user'] ?></h4>
                        </div>
                        <i class="bi bi-people-fill card-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Transaksi Terbaru</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Jumlah</th>
                        <th>Tipe</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($t = mysqli_fetch_assoc($transaksi)) { ?>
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
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>
</body>
</html>