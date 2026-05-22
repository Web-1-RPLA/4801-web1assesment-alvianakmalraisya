<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$nama = $_POST['nama'];
$nim = $_POST['nim_nip'];
$jurusan = $_POST['jurusan_prodi'];
$no_telp = $_POST['no_telepon'];

$sql = "INSERT INTO anggota
(nama, nim_nip, jurusan_prodi, no_telepon)

VALUES

('$_POST[nama]','$_POST[nim_nip]','$_POST[jurusan_prodi]','$_POST[no_telepon]')";

$query = mysqli_query($conn, $sql);

if($query){

    echo "Data berhasil ditambah";

}else{

    echo "Gagal tambah data";

}
?>