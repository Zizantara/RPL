<?php
include "../config/koneksi.php";
mysqli_query($conn, "DELETE FROM users WHERE user_id='$_GET[id]'");
header("Location: index.php");
