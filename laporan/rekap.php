<?php
include "../config/koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM rekap_kas");
?>

<h2>Rekap Kas</h2>

<table border="1">
<tr>
    <th>Periode</th>
    <th>Total Masuk</th>
    <th>Total Keluar</th>
    <th>Saldo</th>
</tr>

<?php while ($r = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $r['periode'] ?></td>
    <td><?= $r['total_masuk'] ?></td>
    <td><?= $r['total_keluar'] ?></td>
    <td><?= $r['total_kas'] ?></td>
</tr>
<?php } ?>
</table>
