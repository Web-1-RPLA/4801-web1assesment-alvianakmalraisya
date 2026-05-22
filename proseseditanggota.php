<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM anggota WHERE id='$id'";
$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_assoc($result);

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$no_telp = $_POST['no_telp'];


$sql = "UPDATE diary SET nama='$_POST[nama]', nim_nip='$_POST[nim_nip]',jurusan_prodi='$_POST[jurusan_prodi]',telepon='$_POST[no_telepon]' WHERE id='$_GET[id]'";

$query = mysqli_query($conn, $sql);

if($query){

    echo "Data berhasil ditambah";

}else{

    echo "Gagal tambah data";

}
?>