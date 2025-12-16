<?php
include "../config/koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pembayaran_kas WHERE id_transaksi='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Edit Transaksi</strong>
        </div>
        <div class="card-body">

            <form method="post">
                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>">
                </div>

                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>">
                </div>

                <div class="mb-3">
                    <label>Tipe</label>
                    <select name="tipe" class="form-select">
                        <option value="MASUK" <?= $data['tipe']=='MASUK'?'selected':'' ?>>MASUK</option>
                        <option value="KELUAR" <?= $data['tipe']=='KELUAR'?'selected':'' ?>>KELUAR</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>User</label>
                    <select name="user_id" class="form-select">
                        <?php
                        $u = mysqli_query($conn, "SELECT * FROM users");
                        while ($r = mysqli_fetch_assoc($u)) {
                            $sel = $r['user_id']==$data['user_id']?'selected':'';
                            echo "<option value='$r[user_id]' $sel>$r[nama]</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="<?= $data['keterangan'] ?>">
                </div>

                <button name="update" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <a href="../dashboard.php" class="btn btn-outline-dark">Dashboard</a>
            </form>

        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE pembayaran_kas SET
        tanggal='$_POST[tanggal]',
        jumlah='$_POST[jumlah]',
        tipe='$_POST[tipe]',
        keterangan='$_POST[keterangan]',
        user_id='$_POST[user_id]'
        WHERE id_transaksi='$id'
    ");
    header("Location: index.php");
}
?>

</body>
</html>
