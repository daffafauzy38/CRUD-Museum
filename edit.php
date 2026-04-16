<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "UPDATE barang_museum 
        SET nama_barang='kelewang' 
        WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    echo "data berhasil diubah";
} else {
    echo "gagal edit";
}
?>

<br><a href="index.php">kembali</a>