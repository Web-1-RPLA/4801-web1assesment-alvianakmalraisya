<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$id_anggota = $_POST['id_anggota'];
$id_buku = $_POST['id_buku'];
$tanggal = $_POST['tanggal'];
$status = $_POST['status']

$sql = "INSERT INTO peminjaman
(id_anggota, id_buku, tanggal_pinjam)

VALUES

('$id_anggota','$id_buku','$tanggal')";

$query = mysqli_query($conn, $sql);

if($query){

    echo "Peminjaman berhasil";

}else{

    echo "Peminjaman gagal";

}
?>