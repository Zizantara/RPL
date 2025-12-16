<?php
include "../config/koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM pembayaran_kas WHERE id_transaksi='$id'");

header("Location: index.php");
