<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "DELETE FROM anggota WHERE id='$id'";

$query = mysqli_query($conn, $sql);

if($query){

    echo "Data berhasil dihapus";

}else{

    echo "Gagal hapus data";

}
?>