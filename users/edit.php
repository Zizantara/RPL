<?php
include "../config/koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Edit User</strong>
        </div>
        <div class="card-body">

            <form method="post">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select">
                        <option value="ADMIN" <?= $data['role']=='ADMIN'?'selected':'' ?>>ADMIN</option>
                        <option value="MAHASISWA" <?= $data['role']=='MAHASISWA'?'selected':'' ?>>MAHASISWA</option>
                    </select>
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
    mysqli_query($conn, "UPDATE users SET 
        nama='$_POST[nama]',
        role='$_POST[role]'
        WHERE user_id='$id'
    ");
    header("Location: index.php");
}
?>

</body>
</html>
