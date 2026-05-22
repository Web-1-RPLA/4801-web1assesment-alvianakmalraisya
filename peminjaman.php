<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$sql = "SELECT
peminjaman.id,
anggota.nama,
buku.judul_buku,
peminjaman.tanggal_pinjam

FROM peminjaman

INNER JOIN anggota
ON peminjaman.id_anggota = anggota.id

INNER JOIN buku
ON peminjaman.id_buku = buku.id";

$result = mysqli_query($conn, $sql);
?>

<h1>Data Peminjaman</h1>

<a href="index.php">Home</a>
<br><br>

<a href="tambahpeminjaman.php">
Tambah Peminjaman
</a>

<br><br>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

echo "Nama : ".$row['nama']."<br>";
echo "Buku : ".$row['judul_buku']."<br>";
echo "Tanggal : ".$row['tanggal_pinjam']."<br>";

echo "<hr>";

}

}else{

echo "Belum ada data peminjaman";

}
?>