<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";
?>

<h1>Tambah Peminjaman</h1>

<form action="prosespeminjaman.php" method="POST">

Anggota:
<select name="id_anggota">

<?php

$sql = "SELECT * FROM anggota";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['nama']; ?>
</option>

<?php
}

}else{

echo "<option>Tidak ada anggota</option>";

}
?>

</select>

<br><br>

buku: 
<select name="id_buku">

<?php

$sql2 = "SELECT * FROM buku";
$result2 = mysqli_query($conn, $sql2);

if(mysqli_num_rows($result2) > 0){

while($row2 = mysqli_fetch_assoc($result2)){

?>

<option value="<?php echo $row2['id']; ?>">
<?php echo $row2['judul_buku']; ?>
</option>

<?php
}

}else{

echo "<option>Tidak ada buku</option>";

}
?>

</select>

<br><br>

Tanggal Pinjam:
<input type="date" name="tanggal">

<br><br>

Status:

<br><br>

<button type="submit">Simpan</button>

</form>


