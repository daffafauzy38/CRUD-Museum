<?php
include 'koneksi.php';

$sql = "INSERT INTO barang_museum (nama_barang, kategori, asal_barang, kondisi) 
VALUES ('Kujang','Senjata','Jawa Barat','Baik')";

if ($conn->query($sql) === TRUE) {
    echo "data berhasil ditambah";
} else {
    echo "gagal";
}
?>

<br><a href="index.php">kembali</a>