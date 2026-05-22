<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$sql = "SELECT * FROM buku";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

<style>
table, th, td{
    border:1px solid black;
    border-collapse:collapse;
    padding:8px;
}
</style>

</head>
<body>

<h1>Data Buku</h1>

<a href="index.php">Home</a>
<br><br>

<a href="tambahbuku.php">Tambah Buku</a>

<br><br>

<?php

if(mysqli_num_rows($result) > 0){

?>
<table>
 
<tr>
    <th>kode buku</th>
    <th>judul</th>
    <th>pengarang</th>
    <th>tahun terbit</th>
    <th>jumlah stok</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
    ?>

    <tr>

    <td><?php echo $row['kode_buku']; ?></td>
    <td><?php echo $row['judul']; ?></td>
    <td><?php echo $row['pengrang']; ?></td>
    <td><?php echo $row['tahun_terbit']; ?></td>
    <td><?php echo $row['jumlah_stok']; ?></td>


</tr>
<?php } ?>

</table>

<?php 

}else{

    echo "Belum ada data buku";

}
?>

</body>
</html>