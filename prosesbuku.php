<?php
require_once "koneksi.php";

$kode buku = $_POST['kode_buku'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$tahun terbit = $_POST['tahun_terbit'];
$jumlah stok = $_POST['jumlah_stokt'];

$sql = "INSERT INTO buku
(kode_buku, judul, pengarang, tahun_terbit, jumlah_stok)

VALUES

('$_POST[kode_buku]','$_POST[judul]','$_POST[pengarang]', '$_POST[tahun_terbit]', '$_POST[tahun_terbit]')";

$query = mysqli_query($conn, $sql);

if($query){

    echo "Buku berhasil ditambah";

}else{

    echo "Gagal tambah buku";

}
?>