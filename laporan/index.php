<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <?php
    $rekap = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT 
            SUM(IF(tipe='MASUK', jumlah, 0)) AS masuk,
            SUM(IF(tipe='KELUAR', jumlah, 0)) AS keluar
        FROM pembayaran_kas
    "));
    ?>

    <div class="row mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Laporan Kas</h4>
    <a href="../dashboard.php" class="btn btn-outline-dark">
        <i class="bi bi-house"></i> Dashboard
    </a>
</div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Pemasukan</h6>
                    <h4 class="text-success">Rp <?= number_format($rekap['masuk'],0,',','.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Pengeluaran</h6>
                    <h4 class="text-danger">Rp <?= number_format($rekap['keluar'],0,',','.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Saldo</h6>
                    <h4>Rp <?= number_format($rekap['masuk'] - $rekap['keluar'],0,',','.') ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
