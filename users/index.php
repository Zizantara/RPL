<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
    <h4>Data Users</h4>
    <div>
        <a href="../dashboard.php" class="btn btn-outline-dark">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah User
        </a>
    </div>
</div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT * FROM users");
                while ($u = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td><?= $u['user_id'] ?></td>
                        <td><?= $u['nama'] ?></td>
                        <td>
                            <span class="badge <?= $u['role']=='ADMIN'?'bg-danger':'bg-success' ?>">
                                <?= $u['role'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $u['user_id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="hapus.php?id=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus user ini?')">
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
