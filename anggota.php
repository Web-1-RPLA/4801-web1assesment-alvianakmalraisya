<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$sql = "SELECT * FROM anggota";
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

<h1>Data Anggota</h1>

<a href="index.php">Home</a>
<br><br>

<a href="tambahanggota.php">Tambah Anggota</a>

<br><br>

<?php

if(mysqli_num_rows($result) > 0){

?>

<table>

<tr>
    <th>Nama</th>
    <th>NIM</th>
    <th>Jurusan</th>
    <th>No Telp</th>
    <th>Aksi</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['nim_nip']; ?></td>
<td><?php echo $row['jurusan_prodi']; ?></td>
<td><?php echo $row['no_telepon']; ?></td>

<td>

<a href="editanggota.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="hapusanggota.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

<?php

}else{

    echo "Belum ada data anggota";

}

?>

</body>
</html>