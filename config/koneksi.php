<?php
$conn = mysqli_connect("localhost", "root", "", "uang_kas");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
