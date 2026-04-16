<?php
include 'koneksi.php';

$query = "SELECT * FROM barang_museum";
$data = $conn->query($query);
?>

<h3>List Barang Museum</h3>

<?php
if($data->num_rows > 0){
    foreach($data->fetch_all(MYSQLI_ASSOC) as $row){
        echo $row['id']." ".
             $row['nama_barang']." ".
             $row['kategori']." ".
             $row['asal_barang']." ".
             $row['kondisi'];
        
        echo " <a href='edit.php?id=".$row['id']."'>Edit</a>";
        echo " <a href='hapus.php?id=".$row['id']."'>Hapus</a>";
        echo "<br>";
    }
}
?>

<br>
<a href="tambah.php">Tambah</a>