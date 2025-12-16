<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Tambah Transaksi</strong>
        </div>
        <div class="card-body">

            <form method="post">
                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Tipe</label>
                    <select name="tipe" class="form-select">
                        <option value="MASUK">MASUK</option>
                        <option value="KELUAR">KELUAR</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>User</label>
                    <select name="user_id" class="form-select">
                        <?php
                        $u = mysqli_query($conn, "SELECT * FROM users");
                        while ($r = mysqli_fetch_assoc($u)) {
                            echo "<option value='$r[user_id]'>$r[nama]</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" class="form-control">
                </div>

                <button name="simpan" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <a href="../dashboard.php" class="btn btn-outline-dark">Dashboard</a>
            </form>

        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO pembayaran_kas VALUES (
        NULL,
        '$_POST[tanggal]',
        '$_POST[jumlah]',
        '$_POST[tipe]',
        '$_POST[keterangan]',
        '$_POST[user_id]'
    )");
    header("Location: index.php");
}
?>

</body>
</html>
