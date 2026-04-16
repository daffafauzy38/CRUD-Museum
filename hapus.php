<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM barang_museum WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    echo "data berhasil dihapus";
} else {
    echo "gagal hapus";
}
?>

<br><a href="index.php">kembali</a>