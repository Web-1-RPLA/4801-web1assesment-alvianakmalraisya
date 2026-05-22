<title>4901 607062530016 ALVIAN AKMAL RAISYA</title>
<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM anggota WHERE id='$id'";
$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_assoc($result);
?>

<h1>Edit Anggota</h1>

<form action="proseseditanggota.php?id=<?php echo $data['id']; ?>" method="POST">

Nama:
<input type="text" name="nama"
value="<?php echo $data['nama']; ?>">
<br><br>

NIM:
<input type="text" name="nim_nip"
value="<?php echo $data['nim_nip']; ?>">
<br><br>

Jurusan:
<input type="text" name="jurusan_nip"
value="<?php echo $data['jurusan_prodi']; ?>">
<br><br>

No Telp:
<input type="text" name="no_telepon"
value="<?php echo $data['no_telepon']; ?>">
<br><br>

<input type="submit" value="Update">

</form>