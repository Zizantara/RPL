<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Tambah User</strong>
        </div>
        <div class="card-body">

            <form method="post">
                <div class="mb-3">
                    <label>ID User</label>
                    <input type="text" name="user_id" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select">
                        <option value="ADMIN">ADMIN</option>
                        <option value="MAHASISWA">MAHASISWA</option>
                    </select>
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
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users VALUES (
        '$_POST[user_id]',
        '$_POST[nama]',
        '$pass',
        '$_POST[role]'
    )");
    header("Location: index.php");
}
?>

</body>
</html>
