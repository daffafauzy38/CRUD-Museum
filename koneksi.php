<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "museum";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    echo "gagal koneksi";
} else {
    echo "berhasil koneksi";
}
?>